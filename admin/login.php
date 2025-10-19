<?php
session_start();
require_once __DIR__ . '/../db.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error_message = 'الرجاء إدخال اسم المستخدم وكلمة المرور';
        } else {
            $stmt = $conn->prepare('SELECT id, password FROM users WHERE username = ? LIMIT 1');
            // additional to prevent sql injection
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            // Verify the user's password against the stored hashed password
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = (int)$user['id'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error_message = 'بيانات تسجيل الدخول غير صحيحة';
            }
        }
    } elseif ($action === 'signup') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirm  = trim($_POST['confirm_password'] ?? '');

        if ($username === '' || $password === '' || $confirm === '') {
            $error_message = 'جميع الحقول مطلوبة';
        } elseif ($password !== $confirm) {
            $error_message = 'كلمتا المرور غير متطابقتين';
        } else {
            $check = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
            $check->bind_param('s', $username);
            $check->execute();
            $check->store_result();
            if ($check->num_rows > 0) {
                $error_message = 'اسم المستخدم مستخدم بالفعل';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
                $stmt->bind_param('ss', $username, $hash);
                if ($stmt->execute()) {
                    $success_message = 'تم إنشاء الحساب بنجاح، يمكنك تسجيل الدخول الآن';
                } else {
                    $error_message = 'حدث خطأ أثناء إنشاء الحساب';
                }
                $stmt->close();
            }
            $check->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول / إنشاء حساب</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="contact-container">
                    <div class="contact-header d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="mb-3"><i class="fas fa-user-shield me-2"></i>لوحة الإدارة</h1>
                            <p class="mb-0">تسجيل الدخول أو إنشاء حساب للمشرفين</p>
                        </div>
                        <a href="../index.php" class="btn btn-light"><i class="fas fa-home me-1"></i>Home</a>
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

                        <ul class="nav nav-tabs mb-4" id="authTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">تسجيل الدخول</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup" type="button" role="tab">إنشاء حساب</button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="login" role="tabpanel">
                                <form id="loginForm" method="POST" action="">
                                    <input type="hidden" name="action" value="login">
                                    <div class="mb-3">
                                        <label for="loginUsername" class="form-label"><i class="fas fa-user me-1"></i>اسم المستخدم</label>
                                        <input type="text" class="form-control" id="loginUsername" name="username" required>
                                        <div class="invalid-feedback" id="loginUsernameError"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="loginPassword" class="form-label"><i class="fas fa-lock me-1"></i>كلمة المرور</label>
                                        <input type="password" class="form-control" id="loginPassword" name="password" required>
                                        <div class="invalid-feedback" id="loginPasswordError"></div>
                                    </div>
                                    <button type="submit" class="btn btn-submit text-white w-100"><i class="fas fa-sign-in-alt me-2"></i>دخول</button>
                                </form>
                            </div>

                            <div class="tab-pane fade" id="signup" role="tabpanel">
                                <form id="signupForm" method="POST" action="">
                                    <input type="hidden" name="action" value="signup">
                                    <div class="mb-3">
                                        <label for="signupUsername" class="form-label"><i class="fas fa-user me-1"></i>اسم المستخدم</label>
                                        <input type="text" class="form-control" id="signupUsername" name="username" required>
                                        <div class="invalid-feedback" id="signupUsernameError"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="signupPassword" class="form-label"><i class="fas fa-lock me-1"></i>كلمة المرور</label>
                                        <input type="password" class="form-control" id="signupPassword" name="password" required>
                                        <div class="invalid-feedback" id="signupPasswordError"></div>
                                    </div>
                                    <div class="mb-4">
                                        <label for="signupConfirm" class="form-label"><i class="fas fa-lock me-1"></i>تأكيد كلمة المرور</label>
                                        <input type="password" class="form-control" id="signupConfirm" name="confirm_password" required>
                                        <div class="invalid-feedback" id="signupConfirmError"></div>
                                    </div>
                                    <button type="submit" class="btn btn-submit text-white w-100"><i class="fas fa-user-plus me-2"></i>إنشاء حساب</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
