<?php
session_start();
// Check if the admin is logged in; if not, redirect to the login page
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../db.php';

$search = trim($_GET['q'] ?? '');
$sql = 'SELECT id, title, category, location, event_date FROM events';
$params = [];
$types = '';
if ($search !== '') {
    $sql .= ' WHERE title LIKE ? OR category LIKE ? OR location LIKE ?';
    $like = "%$search%";
    $params = [$like, $like, $like];
    $types = 'sss';
}
$sql .= ' ORDER BY event_date DESC';

$events = [];
if ($types) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $result = $conn->query($sql);
    $events = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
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
                            <h1 class="mb-1"><i class="fas fa-sliders-h me-2"></i>لوحة التحكم</h1>
                            <small>مرحباً بك في لوحة إدارة الفعاليات</small>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="../index.php" class="btn btn-light"><i class="fas fa-home me-1"></i>Home</a>
                            <a href="logout.php" class="btn btn-light"><i class="fas fa-sign-out-alt me-1"></i>تسجيل الخروج</a>
                        </div>
                    </div>

                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <a href="add_event.php" class="btn btn-submit text-white"><i class="fas fa-plus me-1"></i>إضافة فعالية</a>
                            <form class="d-flex" method="GET" action="">
                                <input class="form-control me-2" type="search" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="ابحث بالعنوان أو الفئة أو الموقع">
                                <button class="btn btn-secondary" type="submit">بحث</button>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>العنوان</th>
                                        <th>الفئة</th>
                                        <th>الموقع</th>
                                        <th>التاريخ</th>
                                        <th class="text-center">إجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!$events): ?>
                                        <tr><td colspan="6" class="text-center text-muted">لا توجد فعاليات</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($events as $row): ?>
                                            <tr>
                                                <td><?php echo (int)$row['id']; ?></td>
                                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                                <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                                                <td class="text-center">
                                                    <a class="btn btn-sm btn-primary" href="edit_event.php?id=<?php echo (int)$row['id']; ?>"><i class="fas fa-edit"></i></a>
                                                    <a class="btn btn-sm btn-danger" href="delete_event.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('هل تريد حذف الفعالية؟');"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button id="scrollTopBtn" class="scroll-top-btn"><i class="fas fa-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
