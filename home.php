<div class="hero">
    <h1>🎓 Добро пожаловать в Интерактивный Учебник Физики!</h1>
    <h4>Изучайте физику в удобном темпе с нашей структурированной программой</h4>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="/index.php?action=courses" class="btn btn-primary btn-large">Начать обучение</a>
    <?php else: ?>
        <a href="/index.php?action=register" class="btn btn-primary btn-large">Присоединиться</a>
        <a href="/index.php? action=login" class="btn btn-secondary btn-large">Уже есть аккаунт?</a>
    <?php endif; ?>
</div>

<section class="features">
    <h2>Что ты здесь найдёшь:</h2>
    <div class="features-grid">
        <div class="feature-card">
            <h3>📖 Структурированные Курсы</h3>
            <p>От механики до квантовой физики - все по порядку</p>
        </div>
        <div class="feature-card">
            <h3>🎯 Интерактивные Уроки</h3>
            <p>Учись на своём темпе с проверкой прогресса</p>
        </div>
        <div class="feature-card">
            <h3>📊 Отслеживание Прогресса</h3>
            <p>Видь свой прогресс и достигай целей</p>
        </div>
        <div class="feature-card">
            <h3>⚡ Практические Примеры</h3>
            <p>Разберись с реальными примерами и задачами</p>
        </div>
    </div>
</section>