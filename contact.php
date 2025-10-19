<?php
session_start();

// initialize messages
$success_message = '';
$error_message = '';

// handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // check required fields
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = 'جميع الحقول مطلوبة';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // validate email format
        $error_message = 'صيغة البريد الإلكتروني غير صحيحة';
    } else {
        // success
        $success_message = 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.';
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <!-- Contact page content -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-container">
                    <div class="contact-header text-center">
                        <h1 class="mb-3"><i class="fas fa-envelope me-2"></i>اتصل بنا</h1>
                        <p class="mb-0">نحن هنا لمساعدتك! تواصل معنا وسنرد عليك في أقرب وقت ممكن</p>
                    </div>
                    
                    <div class="row p-4">
                        <div class="col-lg-8">
                            <div class="mb-4">
                                <h3 class="mb-3"><i class="fas fa-paper-plane me-2 text-primary"></i>أرسل لنا رسالة</h3>
                                
                                <?php if ($success_message): ?>
                                    <!-- show success alert -->
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <?php echo htmlspecialchars($success_message); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($error_message): ?>
                                    <!-- show error alert -->
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                        <?php echo htmlspecialchars($error_message); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <form id="contactForm" method="POST" action="">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-user me-1"></i>الاسم الكامل 
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" 
                                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                                        <div class="invalid-feedback" id="nameError"></div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-1"></i>البريد الإلكتروني 
                                        </label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                        <div class="invalid-feedback" id="emailError"></div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="message" class="form-label">
                                            <i class="fas fa-comment me-1"></i>الرسالة 
                                        </label>
                                        <textarea class="form-control" id="message" name="message" rows="5" 
                                                  placeholder="اكتب رسالتك هنا..." required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                        <div class="invalid-feedback" id="messageError"></div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-submit text-white w-100">
                                        <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="col-lg-4">
                            <h3 class="mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>معلومات التواصل</h3>
                            
                            <div class="contact-info-card">
                                <h5><i class="fas fa-envelope me-2 text-primary"></i>البريد الإلكتروني</h5>
                                <p class="mb-0">
                                    <a href="mailto:info@cityevents.com" class="text-decoration-none">
                                        info@cityevents.com
                                    </a>
                                </p>
                            </div>
                            
                            <div class="contact-info-card">
                                <h5><i class="fas fa-phone me-2 text-primary"></i>الهاتف</h5>
                                <p class="mb-0">+963 999 666 333</p>
                            </div>
                            
                            <div class="contact-info-card">
                                <h5><i class="fas fa-map-marker-alt me-2 text-primary"></i>العنوان</h5>
                                <p class="mb-0">دمشق، سوريا</p>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
