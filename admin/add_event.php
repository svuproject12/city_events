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
            if (!is_dir($uploadsDir)) {
                @mkdir($uploadsDir, 0777, true);
            }
            // Get the temporary file path of the uploaded image
            $tmp = $_FILES['image_file']['tmp_name'];
            // Get the original name of the uploaded file
            $name = basename($_FILES['image_file']['name']);
            // Extract the file extension and convert it to lowercase
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            // Check if the uploaded file's extension is allowed
            if (in_array($ext, $allowed)) {
                // Generate a unique name for the file
                $safeName = uniqid('event_', true) . '.' . $ext;
                // Define the destination path for the uploaded file
                $destDisk = $uploadsDir . '/' . $safeName;
                // Move the uploaded file to the destination path
                if (move_uploaded_file($tmp, $destDisk)) {
                    // Set the image path for database insertion
                    $imagePath = 'uploads/' . $safeName;
                } else {
                    $error_message = 'تعذر حفظ الصورة المرفوعة';
                }
            } else {
                $error_message = 'صيغة الصورة غير مدعومة (الرجاء رفع jpg/png/gif/webp)';
            }
        }

        if ($error_message === '') {
            $stmt = $conn->prepare('INSERT INTO events (title, description, category, location, event_date, image) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssssss', $title, $description, $category, $location, $event_date, $imagePath);
            if ($stmt->execute()) {
                $success_message = 'تم إضافة الفعالية بنجاح';
            } else {
                $error_message = 'حدث خطأ أثناء إضافة الفعالية';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة فعالية</title>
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
                            <h1 class="mb-1"><i class="fas fa-calendar-plus me-2"></i>إضافة فعالية</h1>
                            <small>أدخل بيانات الفعالية الجديدة</small>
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

                        <form id="addEventForm" method="POST" action="" enctype="multipart/form-data">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">العنوان</label>
                                    <input type="text" name="title" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">الفئة</label>
                                    <select name="category" class="form-select" required>
                                        <option value="" disabled selected>اختر الفئة</option>
                                        <?php foreach ($categoryOptions as $opt): ?>
                                            <option value="<?php echo htmlspecialchars($opt); ?>"><?php echo htmlspecialchars($opt); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">الوصف</label>
                                    <textarea name="description" class="form-control" rows="4" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">الموقع</label>
                                    <input type="text" name="location" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">تاريخ الفعالية</label>
                                    <input type="date" id="eventDate" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">وقت الفعالية</label>
                                    <input type="time" id="eventTime" class="form-control" required>
                                </div>
                                <input type="hidden" name="event_date" id="eventDateTime">
                                <div class="col-md-6">
                                    <label class="form-label">رفع صورة</label>
                                    <input type="file" name="image_file" id="image_file" class="form-control" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">أو رابط الصورة</label>
                                    <input type="text" name="image" id="image_url" class="form-control" placeholder="uploads/event.jpg">
                                </div>
                                <div class="col-12">
                                    <img id="image_preview" src="" alt="preview" style="max-width: 240px; display: none; border-radius: 8px;" />
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-submit text-white"><i class="fas fa-save me-2"></i>حفظ الفعالية</button>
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
