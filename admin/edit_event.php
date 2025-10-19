<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../db.php';

$success_message = '';
$error_message = '';

$categoryOptions = ['ثقافة','رياضة','موسيقى','عائلي','تعليم','فن'];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $conn->prepare('SELECT id, title, description, category, location, event_date, image FROM events WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');
    $imagePath = trim($_POST['image'] ?? '');

    if ($title === '' || $description === '' || $category === '' || $location === '' || $event_date === '') {
        $error_message = 'جميع الحقول المطلوبة يجب تعبئتها';
    } else {
        if (!empty($_FILES['image_file']['name'])) {
            $uploadsDir = __DIR__ . '/../uploads';
            // Create uploads directory if it doesn't exist
            if (!is_dir($uploadsDir)) {
                @mkdir($uploadsDir, 0777, true);
            }
            $tmp = $_FILES['image_file']['tmp_name']; // Get the temporary file path for the uploaded image
            $name = basename($_FILES['image_file']['name']); // Get the base name of the uploaded image file
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION)); // Get the file extension of the uploaded image
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed)) {
                $safeName = uniqid('event_', true) . '.' . $ext; // Generate a unique name for the uploaded image
                $destDisk = $uploadsDir . '/' . $safeName; // Set the destination path for the uploaded image
                // Move the uploaded file to the destination directory
                if (move_uploaded_file($tmp, $destDisk)) {
                    $imagePath = 'uploads/' . $safeName;
                } else {
                    $error_message = 'تعذر حفظ الصورة المرفوعة';
                }
            } else {
                $error_message = 'صيغة الصورة غير مدعومة (الرجاء رفع jpg/png/gif/webp)';
            }
        }
        if ($imagePath === '') {
            $imagePath = $event['image'];
        }

        if ($error_message === '') {
            $up = $conn->prepare('UPDATE events SET title=?, description=?, category=?, location=?, event_date=?, image=? WHERE id = ?');
            $up->bind_param('ssssssi', $title, $description, $category, $location, $event_date, $imagePath, $id);
            if ($up->execute()) {
                $success_message = 'تم تحديث الفعالية بنجاح';
                $event = [
                    'id' => $id,
                    'title' => $title,
                    'description' => $description,
                    'category' => $category,
                    'location' => $location,
                    'event_date' => $event_date,
                    'image' => $imagePath,
                ];
            } else {
                $error_message = 'حدث خطأ أثناء التحديث';
            }
            $up->close();
        }
    }
}

// Prefill date/time parts
$datePart = '';
$timePart = '';
if (!empty($event['event_date'])) {
    $dt = strtotime($event['event_date']);
    if ($dt) {
        $datePart = date('Y-m-d', $dt);
        $timePart = date('H:i', $dt);
    }
}

// Build preview src for existing image 
$previewSrc = '';
if (!empty($event['image'])) {
    $previewSrc = $event['image'];
    if (!preg_match('~^(https?://|/)~i', $previewSrc)) {
        $previewSrc = '../' . $previewSrc; // from admin to project root
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل فعالية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-container">
                    <div class="contact-header d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="mb-1"><i class="fas fa-pen me-2"></i>تعديل فعالية</h1>
                            <small>تحديث بيانات الفعالية</small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="dashboard.php" class="btn btn-light"><i class="fas fa-sliders-h me-1"></i>لوحة التحكم</a>
                            <a href="../index.php" class="btn btn-outline-light text-white border-white"><i class="fas fa-home me-1"></i>Home</a>
                        </div>
                    </div>

                    <div class="p-4">
                        <?php if ($success_message): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo htmlspecialchars($success_message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($error_message): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo htmlspecialchars($error_message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form id="editEventForm" method="POST" action="" enctype="multipart/form-data">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">العنوان</label>
                                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($event['title']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">الفئة</label>
                                    <select name="category" class="form-select" required>
                                        <option value="" disabled>اختر الفئة</option>
                                        <?php foreach ($categoryOptions as $opt): ?>
                                            <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo ($event['category']===$opt)?'selected':''; ?>><?php echo htmlspecialchars($opt); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">الوصف</label>
                                    <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">الموقع</label>
                                    <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($event['location']); ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">تاريخ الفعالية</label>
                                    <input type="date" id="eventDate" class="form-control" value="<?php echo htmlspecialchars($datePart); ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">وقت الفعالية</label>
                                    <input type="time" id="eventTime" class="form-control" value="<?php echo htmlspecialchars($timePart); ?>" required>
                                </div>
                                <input type="hidden" name="event_date" id="eventDateTime" value="<?php echo htmlspecialchars($event['event_date']); ?>">
                                <div class="col-md-6">
                                    <label class="form-label">رفع صورة</label>
                                    <input type="file" name="image_file" id="image_file" class="form-control" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">أو رابط الصورة</label>
                                    <input type="text" name="image" id="image_url" class="form-control" value="<?php echo htmlspecialchars($event['image']); ?>" placeholder="uploads/event.jpg">
                                </div>
                                <div class="col-12">
                                    <img id="image_preview" src="<?php echo htmlspecialchars($previewSrc); ?>" alt="preview" style="max-width: 240px; <?php echo $previewSrc? 'display:block;' : 'display:none;'; ?> border-radius: 8px;" />
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-submit text-white"><i class="fas fa-save me-2"></i>تحديث</button>
                                <a href="dashboard.php" class="btn btn-secondary ms-2">إلغاء</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
