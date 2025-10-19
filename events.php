<?php
session_start();
require_once __DIR__ . '/db.php';

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');

$sql = 'SELECT id, title, description, category, location, event_date, image FROM events WHERE 1=1';
$params = [];
$types = '';
// build query filters
if ($q !== '') {
    $sql .= ' AND (title LIKE ? OR description LIKE ? OR location LIKE ?)';
    $like = "%$q%";
    // 3 times for title, description, location
    $params = array_merge($params, array_fill(0, 3, $like));
    $types .= str_repeat('s', 3);
}
// filter by category
if ($category !== '') {
    $sql .= ' AND category = ?';
    $params[] = $category; $types .= 's';
}
// filter by start date
if ($from !== '') {
    $sql .= ' AND event_date >= ?';
    $params[] = $from . ' 00:00:00'; $types .= 's';
}
// filter by end date
if ($to !== '') {
    $sql .= ' AND event_date <= ?';
    $params[] = $to . ' 23:59:59'; $types .= 's';
}
// sort by date desc
$sql .= ' ORDER BY event_date DESC';

$events = [];
if ($types !== '') {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $res = $conn->query($sql);
    $events = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

$categoryOptions = ['ثقافة','رياضة','موسيقى','عائلي','تعليم','فن'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الفعاليات - دليل فعاليات المدينة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <!-- header -->
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="container py-5">
        <!-- main content -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-container">
                    <div class="contact-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <div class="mb-3 mb-md-0">
                            <h1 class="mb-1"><i class="fas fa-calendar-alt me-2"></i>الفعاليات</h1>
                            <small>ابحث وصفِّ حسب التاريخ أو التصنيف</small>
                        </div>
                        <a href="admin/dashboard.php" class="btn btn-light"><i class="fas fa-sliders-h me-1"></i>لوحة التحكم</a>
                    </div>

                    <div class="p-4">
                        <form class="row g-2 align-items-end mb-3" method="GET" action="">
                            <div class="col-md-4">
                                <label class="form-label">بحث</label>
                                <input type="text" class="form-control" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="عنوان، وصف، موقع">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">التصنيف</label>
                                <select class="form-select" name="category">
                                    <option value="">الكل</option>
                                    <?php foreach ($categoryOptions as $opt): ?>
                                        <option value="<?php echo htmlspecialchars($opt); ?>" <?php echo $category===$opt?'selected':''; ?>><?php echo htmlspecialchars($opt); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">من</label>
                                <input type="date" class="form-control" name="from" value="<?php echo htmlspecialchars($from); ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">إلى</label>
                                <input type="date" class="form-control" name="to" value="<?php echo htmlspecialchars($to); ?>">
                            </div>
                            <div class="col-md-1 d-grid">
                                <button class="btn btn-submit text-white" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>

                        <?php if (!$events): ?>
                            <div class="alert alert-info">لا توجد نتائج مطابقة.</div>
                        <?php else: ?>
                            <div class="row g-3">
                                <?php foreach ($events as $ev): ?>
                                    <div class="col-12 col-md-6">
                                        <div class="card h-100 border-0 shadow-sm" id="event-<?php echo (int)$ev['id']; ?>">
                                            <?php if (!empty($ev['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($ev['image']); ?>" class="card-img-top" style="height:220px;object-fit:cover;" alt="event">
                                            <?php endif; ?>
                                            <div class="card-body d-flex flex-column">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="badge bg-primary"><?php echo htmlspecialchars($ev['category']); ?></span>
                                                    <small class="text-muted"><i class="far fa-clock ms-1"></i><?php echo htmlspecialchars($ev['event_date']); ?></small>
                                                </div>
                                                <h5 class="card-title mb-2"><?php echo htmlspecialchars($ev['title']); ?></h5>
                                                <p class="text-muted mb-2"><i class="fas fa-map-marker-alt ms-1"></i><?php echo htmlspecialchars($ev['location']); ?></p>
                                                <p class="card-text text-truncate" style="max-height:3.6em;">
                                                    <?php echo htmlspecialchars(mb_substr($ev['description'], 0, 160)); ?>
                                                </p>
                                                <div class="mt-auto d-flex gap-2">
                                                    <a href="event.php?id=<?php echo (int)$ev['id']; ?>" class="btn btn-outline-primary"><i class="fas fa-info-circle me-1"></i>التفاصيل</a>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button id="scrollTopBtn" class="scroll-top-btn"><i class="fas fa-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
