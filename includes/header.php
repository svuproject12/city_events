<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg appbar" dir="ltr">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="/city_events/index.php">City Events Guide</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link text-white" href="/city_events/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="/city_events/events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="/city_events/contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="/city_events/about.php">About</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button id="themeToggle" class="btn btn-outline-light" title="Toggle Theme"><i class="fas fa-palette"></i></button>
                <!-- Show dashboard link if admin is logged in -->
                <?php if (!empty($_SESSION['admin_id'])): ?>
                    <a href="/city_events/admin/dashboard.php" class="btn btn-light">Enter Dashboard</a>
                <?php else: ?>
                    <a href="/city_events/admin/login.php" class="btn btn-outline-light">Login / Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
