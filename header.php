<?php 
require_once 'db.php'; 

// РАБОТА С COOKIES 
if (isset($_POST['accept_cookies'])) {
  
    setcookie('joy_privacy', 'agreed', time() + (86400 * 30), "/");
    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}


$user = getCurrentUser($pdo); 
$currentPage = basename($_SERVER['PHP_SELF']);
$isCatalogPage = ($currentPage == 'catalog.php' || $currentPage == 'publications.php' || $currentPage == 'article.php');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>J.O.Y.</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Tenor+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="joy.css">
    <!-- Библиотека маски ввода (IMask) -->
    <script src="https://unpkg.com/imask@7.1.3/dist/imask.min.js"></script>
    <script>
    // Передаем статус авторизации в JavaScript
    const isLoggedIn = <?= $user ? 'true' : 'false' ?>;
</script>
</head>
<body class="<?= $isCatalogPage ? 'catalog-body' : '' ?>">

   <!-- НАВИГАЦИЯ -->
   <div class="nav-container">
    <div class="address d-none d-lg-block">
        <a href="#"><i class="fa fa-map-marker"></i> г. Москва, ул.Большая Полянка 42с1</a>
    </div>
    <div class="nav-bar">
        <a href="index.php" class="logo-link"><img src="img/Frame.svg" alt="Logo" class="logo"></a>
        <div class="nav-links d-none d-md-flex">
            <a href="catalog.php" class="<?= $currentPage == 'catalog.php' ? 'active-link' : '' ?>">Каталог</a>
            <a href="index.php#section-2">О компании</a>
            <a href="index.php#section-3">Обо мне</a>
            <a href="index.php#section-4">Услуги</a>
            <a href="index.php#section-6">Как всё будет?</a>
            <a href="publications.php" class="<?= $currentPage == 'publications.php' ? 'active-link' : '' ?>">Публикации</a> 
        </div>
        <div class="d-flex align-items-center">
            <div class="social-icons d-none d-md-flex">
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-telegram-plane"></i></a>
                
                <a href="cabinet.php" title="Корзина">
                    <i class="fas fa-shopping-basket"></i>
                    <span id="cartCount" class="badge badge-light" style="position:absolute; top:-5px; right:-5px; font-size: 0.6rem; display:none;">0</span>
                </a>

                <?php if($user): ?>
                    <a href="cabinet.php" title="Кабинет"><i class="fas fa-user"></i></a>
                <?php else: ?>
                    <a href="#" onclick="openAuthModal(event)"><i class="fas fa-user"></i></a>
                <?php endif; ?>
            </div>
            <a href="#" class="appointment-button d-none d-md-flex" onclick="document.getElementById('appointmentModal').style.display='flex'">Записаться</a>
        </div>
    </div>
</div>

<!-- МОБИЛЬНОЕ МЕНЮ -->
<div class="mobile-menu d-md-none">
    <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
    <div class="mobile-nav" id="mobileNav">
        <div class="mobile-nav-links">
            <a href="catalog.php">Каталог</a>
            <a href="index.php#section-2">О компании</a>
            <a href="index.php#section-3">Обо мне</a>
            <a href="index.php#section-4">Услуги</a>
            <a href="index.php#section-6">Как всё будет?</a>
            <a href="publications.php">Публикации</a>
            <a href="#" class="mobile-appointment-button" onclick="document.getElementById('appointmentModal').style.display='flex'">Записаться</a>
            <a href="cabinet.php">Личный кабинет</a>
        </div>
    </div>
</div>