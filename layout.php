<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Физика для всех</title>
    <!-- Подключаем выбранную тему -->
    <?php
    $theme = $_SESSION['theme'] ?? 'ocean';
    $theme_file = "css/theme-{$theme}.css";
    ?>
    <link rel="stylesheet" href="<?= $theme_file ?>">
</head>
<body>
    <!-- ХЕДЕР -->
    <header>
        <div class="header-content">
            <div class="logo">
                <span>⚡</span> Физика для всех
            </div>
            <nav>
                <a class="my-buttom" href="index.php">Главная</a>
                <a href="index.php?action=courses">Курсы</a>
                <!-- ЯЗЫКИ -->
                <div style="display: flex; gap: 10px; align-items: center;">
                    <?php
                    $languageModel = new Language($pdo);
                    $languages = $languageModel->getAll();
                    ?>
                    <?php foreach ($languages as $lang): ?>
                        <a href="index.php?action=set-language&lang=<?= $lang['code'] ?>&redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>"
                           style="text-decoration: none; padding: 8px 12px; border-radius: 6px; background: <?= $currentLanguage === $lang['code'] ? 'rgba(0, 150, 200, 0.2)' : 'transparent' ?>; color: #2c3e50; font-weight: 600; transition: all 0.3s ease;">
                            <?= $lang['flag'] ?> <?= substr($lang['code'], 0, 2) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="index.php?action=profile" class="user-info" style="text-decoration: none; cursor: pointer;">
                         👤 <?= escape($_SESSION['user_name']) ?>
                    </a>
                    <a href="index.php? action=logout">Выход</a>
                <?php else: ?>
                    <a href="index.php?action=login">Вход</a>
                    <a href="index.php? action=register">Регистрация</a>
                <?php endif; ?>

                <?php if (isset($_SESSION['user_id'])): ?>
                <?php 
                    $userModel = new User($pdo);
                    $isAdmin = $userModel->isAdmin($_SESSION['user_id']);
                ?>
                <?php if ($isAdmin): ?>
                    <a href="index.php?action=admin" style="color: #ff6b6b; font-weight: 600;">⚙️ Админ</a>
                <?php endif; ?>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <div class="container">
        <?php require_once __DIR__ . '/' . $view . '.php'; ?>
    </div>

    <!-- ФУТЕР -->
    <footer>
        <p>© 2025 Интерактивный учебник по физике. Все права защищены.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>