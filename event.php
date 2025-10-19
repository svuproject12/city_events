<?php
// start session and include database connection
session_start();
require_once __DIR__ . '/db.php';

// get event id from url, redirect if invalid
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: events.php');
    exit;
}

// fetch event details
$stmt = $conn->prepare('SELECT id, title, description, category, location, event_date, image FROM events WHERE id = ? LIMIT 1');
// sql injection protection
$stmt->bind_param('i', $id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    header('Location: events.php');
    exit;
}

// fetch related events (same category, not this event)
$related = [];
$rel = $conn->prepare('SELECT id, title, location, event_date, image FROM events WHERE category = ? AND id <> ? ORDER BY event_date DESC LIMIT 4');
$rel->bind_param('si', $event['category'], $id);
$rel->execute();
$related = $rel->get_result()->fetch_all(MYSQLI_ASSOC);
$rel->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - تفاصيل الفعالية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-container">
                    <div class="contact-header">
                        <h1 class="mb-2"><?php echo htmlspecialchars($event['title']); ?></h1>
                        <div class="d-flex flex-wrap gap-3">
                            <span class="badge bg-primary"><?php echo htmlspecialchars($event['category']); ?></span>
                            <small class="text-white"><i class="far fa-clock ms-1"></i><?php echo htmlspecialchars($event['event_date']); ?></small>
                            <small class="text-white"><i class="fas fa-map-marker-alt ms-1"></i><?php echo htmlspecialchars($event['location']); ?></small>
                        </div>
                    </div>

                    <div class="p-4">
                        <?php if (!empty($event['image'])): ?>
                            <img src="<?php echo htmlspecialchars($event['image']); ?>" class="w-100 mb-4" style="max-height:360px;object-fit:cover;border-radius:12px;" alt="cover">
                        <?php endif; ?>

                        <p class="lead"><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>

                        <div class="d-flex flex-wrap gap-2 mt-3 mb-4">
                            <!-- add to calendar button -->
                            <a href="event_ics.php?id=<?php echo (int)$event['id']; ?>" class="btn btn-outline-secondary"><i class="fas fa-calendar-plus me-1"></i>أضف للتقويم</a>
                            <!-- share button -->
                            <button type="button" class="btn btn-outline-success share-btn" data-link="<?php echo htmlspecialchars('http://localhost/city_events/event.php?id='.(int)$event['id']); ?>">
                                <i class="fas fa-share-alt me-1"></i>شارك
                            </button>
                        </div>

                        <h5 class="mb-3"><i class="fas fa-link me-2"></i>فعاليات ذات صلة</h5>
                        <?php if (!$related): ?>
                            <div class="alert alert-info">لا توجد فعاليات ذات صلة حالياً.</div>
                        <?php else: ?>
                            <div class="row g-3">
                                <?php foreach ($related as $ev): ?>
                                    <div class="col-12 col-md-6 col-lg-3">
                                        <div class="card h-100 border-0 shadow-sm">
                                            <?php if (!empty($ev['image'])): ?>
                                                <img src="<?php echo htmlspecialchars($ev['image']); ?>" class="card-img-top" style="height:120px;object-fit:cover;" alt="event">
                                            <?php endif; ?>
                                            <div class="card-body d-flex flex-column">
                                                <h6 class="card-title mb-1"><?php echo htmlspecialchars($ev['title']); ?></h6>
                                                <small class="text-muted mb-2"><i class="fas fa-map-marker-alt ms-1"></i><?php echo htmlspecialchars($ev['location']); ?></small>
                                                <small class="text-muted"><i class="far fa-clock ms-1"></i><?php echo htmlspecialchars($ev['event_date']); ?></small>
                                                <div class="mt-auto pt-2">
                                                    <a href="event.php?id=<?php echo (int)$ev['id']; ?>" class="btn btn-outline-primary w-100">تفاصيل</a>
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

    <!-- scroll to top button -->
    <button id="scrollTopBtn" class="scroll-top-btn"><i class="fas fa-arrow-up"></i></button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
    // Simple share button functionality
    document.addEventListener('DOMContentLoaded', function() {
        var shareBtn = document.querySelector('.share-btn');
        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                var link = this.getAttribute('data-link');
                // Try Web Share API if available
                if (navigator.share) {
                    navigator.share({
                        title: document.title,
                        text: '<?php echo htmlspecialchars($event['title']); ?>',
                        url: link
                    }).catch(function(){
                        alert('حدث خطأ أثناء المشاركة.');
                    });
                } else {
                    // Fallback: copy to clipboard
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(link).then(function() {
                            alert('تم نسخ الرابط!');
                        }, function() {
                            alert('فشل نسخ الرابط!');
                        });
                    } else {
                        // Fallback for very old browsers or non-secure context
                        var copied = false;
                        try {
                            var tempInput = document.createElement('input');
                            tempInput.value = link;
                            document.body.appendChild(tempInput);
                            tempInput.select();
                            document.execCommand('copy');
                            document.body.removeChild(tempInput);
                            copied = true;
                        } catch (e) {}
                        if (copied) {
                            alert('تم نسخ الرابط!');
                        } else {
                            prompt('انسخ هذا الرابط:', link);
                        }
                    }
                }
            });
        }

    });
    </script>
</body>
</html>
