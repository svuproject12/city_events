<?php
session_start();
require_once __DIR__ . '/db.php';

// events within next 7 days
$featured = [];
$featuredStmt = $conn->prepare("SELECT id, title, category, location, event_date, image FROM events WHERE event_date >= NOW() AND event_date <= DATE_ADD(NOW(), INTERVAL 7 DAY) ORDER BY event_date ASC LIMIT 10");
$featuredStmt->execute();
$featured = $featuredStmt->get_result()->fetch_all(MYSQLI_ASSOC);
$featuredStmt->close();

// Latest events (by created_at desc fallback - to event_date)
$latest = [];
$latestRes = $conn->query("SELECT id, title, category, location, event_date, image FROM events ORDER BY created_at DESC, event_date DESC LIMIT 8");
if ($latestRes) { $latest = $latestRes->fetch_all(MYSQLI_ASSOC); }

$categories = [
    ['name' => 'ثقافة', 'icon' => 'fa-book-open'],
    ['name' => 'رياضة', 'icon' => 'fa-football'],
    ['name' => 'موسيقى', 'icon' => 'fa-music'],
    ['name' => 'عائلي', 'icon' => 'fa-people-group'],
    ['name' => 'تعليم', 'icon' => 'fa-graduation-cap'],
    ['name' => 'فن', 'icon' => 'fa-palette'],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرئيسية - دليل فعاليات المدينة</title>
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
                <div class="contact-container mb-4">
                    <div class="contact-header text-center">
                        <h1 class="mb-3"><i class="fas fa-city me-2"></i>دليل فعاليات المدينة</h1>
                        <p class="mb-0">اكتشف آخر الفعاليات الثقافية والفنية والتعليمية في مدينتك</p>
                    </div>
                    <div class="p-4 text-center">
                        <a href="events.php" class="btn btn-submit text-white btn-lg"><i class="fas fa-calendar-alt me-2"></i>استعرض الفعاليات</a>
                    </div>
                </div>

                <div class="contact-container mb-4">
                    <div class="contact-header">
                        <h3 class="mb-0"><i class="fas fa-star me-2"></i>فعاليات بارزة هذا الأسبوع</h3>
                    </div>
                    <div class="p-4">
                        <?php if (!$featured): ?>
                            <div class="alert alert-info mb-0">لا توجد فعاليات بارزة خلال هذا الأسبوع حالياً.</div>
                        <?php else: ?>
                            <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <?php foreach ($featured as $index => $ev): ?>
                                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                            <div class="row justify-content-center">
                                                <div class="col-md-10">
                                                    <div class="card border-0 shadow-sm overflow-hidden">
                                                        <?php if (!empty($ev['image'])): ?>
                                                            <img src="<?php echo htmlspecialchars($ev['image']); ?>" class="w-100" style="max-height:340px;object-fit:cover;" alt="event">
                                                        <?php endif; ?>
                                                        <div class="card-body">
                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                <span class="badge bg-primary"><?php echo htmlspecialchars($ev['category']); ?></span>
                                                                <small class="text-muted"><i class="far fa-clock ms-1"></i><?php echo htmlspecialchars($ev['event_date']); ?></small>
                                                            </div>
                                                            <h5 class="card-title mb-2"><?php echo htmlspecialchars($ev['title']); ?></h5>
                                                            <p class="card-text text-muted mb-3"><i class="fas fa-map-marker-alt ms-1"></i><?php echo htmlspecialchars($ev['location']); ?></p>
                                                            <a class="btn btn-submit text-white" href="events.php#event-<?php echo (int)$ev['id']; ?>">تفاصيل</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">السابق</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">التالي</span>
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="contact-container mb-4">
                    <div class="contact-header">
                        <h3 class="mb-0"><i class="fas fa-list-ul me-2"></i>تصنيفات سريعة</h3>
                    </div>
                    <div class="p-4">
                        <div class="row g-3">
                            <?php foreach ($categories as $cat): ?>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <a class="btn btn-light w-100 d-flex align-items-center justify-content-between" href="events.php?q=<?php echo urlencode($cat['name']); ?>">
                                        <span><?php echo htmlspecialchars($cat['name']); ?></span>
                                        <i class="fas <?php echo htmlspecialchars($cat['icon']); ?> text-primary"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="contact-container mb-4">
                    <div class="contact-header">
                        <h3 class="mb-0"><i class="fas fa-bolt me-2"></i>أحدث الفعاليات</h3>
                    </div>
                    <div class="p-4">
                        <?php if (!$latest): ?>
                            <div class="alert alert-info mb-0">لا توجد فعاليات مضافة بعد.</div>
                        <?php else: ?>
                            <div class="row g-3">
                                <?php foreach ($latest as $ev): ?>
                                    <div class="col-12 col-md-6 col-lg-3">
                                        <div class="card h-100 border-0 shadow-sm">
                                            <?php if (!empty($ev['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($ev['image']); ?>" class="card-img-top" style="height:160px;object-fit:cover;" alt="event">
                                            <?php endif; ?>
                                            <div class="card-body d-flex flex-column">
                                                <span class="badge bg-primary mb-2 align-self-start"><?php echo htmlspecialchars($ev['category']); ?></span>
                                                <h6 class="card-title mb-1"><?php echo htmlspecialchars($ev['title']); ?></h6>
                                                <small class="text-muted mb-2"><i class="fas fa-map-marker-alt ms-1"></i><?php echo htmlspecialchars($ev['location']); ?></small>
                                                <small class="text-muted"><i class="far fa-clock ms-1"></i><?php echo htmlspecialchars($ev['event_date']); ?></small>
                                                <div class="mt-auto pt-2">
                                                    <a href="events.php#event-<?php echo (int)$ev['id']; ?>" class="btn btn-outline-primary w-100">تفاصيل</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <footer class="contact-container">
                    <div class="contact-header text-center">
                        <h5 class="mb-1">City Events Guide</h5>
                        <small class="d-block">تواصل: <a class="text-white" href="mailto:info@cityevents.com">info@cityevents.com</a></small>
                    </div>
                    <div class="p-3 text-center text-muted">
                        <small>© <?php echo date('Y'); ?> جميع الحقوق محفوظة</small>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <button id="scrollTopBtn" class="scroll-top-btn"><i class="fas fa-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
