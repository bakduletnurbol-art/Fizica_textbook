<?php
$errors = $data['errors'] ??  [];
$formData = $data['form_data'] ?? [];
?>

<div class="auth-container">
    <h2>📝 Регистрация</h2>
    
    <?php if (! empty($errors)): ?>
        <div style="background: rgba(255, 107, 107, 0.1); border: 1px solid rgba(255, 107, 107, 0. 3); border-radius: 8px; padding: 15px; margin-bottom: 20px; color: #c7254e;">
            <strong>❌ Ошибки:</strong>
            <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST" autocomplete="on">
        <!-- Выбор роли -->
        <div class="form-group">
            <label for="role">👤 Выберите роль</label>
            <div class="role-selector">
                <div class="role-option">
                    <input 
                        type="radio" 
                        id="role-teacher" 
                        name="role" 
                        value="teacher" 
                        required
                        <?= isset($formData['role']) && $formData['role'] === 'teacher' ? 'checked' : '' ?>
                    >
                    <label for="role-teacher" class="role-label">
                        <span class="role-icon">👨‍🏫</span>
                        <span class="role-text">
                            <strong>Учитель</strong>
                            <small>Создавайте уроки и управляйте классами</small>
                        </span>
                    </label>
                </div>
                
                <div class="role-option">
                    <input 
                        type="radio" 
                        id="role-student" 
                        name="role" 
                        value="student" 
                        required
                        <?= isset($formData['role']) && $formData['role'] === 'student' ? 'checked' : '' ?>
                    >
                    <label for="role-student" class="role-label">
                        <span class="role-icon">👨‍🎓</span>
                        <span class="role-text">
                            <strong>Ученик</strong>
                            <small>Изучайте новое и проходите уроки</small>
                        </span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="name">📛 Имя</label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                required
                autocomplete="name"
                placeholder="Введите ваше имя"
                value="<?= escape($formData['name'] ?? '') ?>"
                minlength="2"
                maxlength="50"
            >
        </div>
        
        <div class="form-group">
            <label for="email">📧 Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                required
                autocomplete="email"
                placeholder="example@email.com"
                value="<?= escape($formData['email'] ?? '') ?>"
            >
        </div>
        
        <div class="form-group">
            <label for="password">🔐 Пароль</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                required
                autocomplete="new-password"
                placeholder="Минимум 8 символов"
                minlength="8"
            >
            <small style="color: #666;">Пароль должен содержать минимум 8 символов</small>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">🔑 Подтвердите пароль</label>
            <input 
                type="password" 
                id="confirm_password" 
                name="confirm_password" 
                required
                autocomplete="new-password"
                placeholder="Повторите пароль"
                minlength="8"
            >
        </div>
        
        <div class="form-group" style="margin-top: 20px;">
            <input type="checkbox" id="terms" name="terms" required>
            <label for="terms" style="display: inline; margin-left: 8px;">
                Я согласен с <a href="#terms">условиями использования</a> и <a href="#privacy">политикой конфиденциальности</a>
            </label>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 20px; font-size: 16px;">
            Зарегистрироваться
        </button>
    </form>
    
    <div class="auth-links">
        Уже есть аккаунт? <a href="index.php?action=login">Войдите!</a>
    </div>
</div>

<style>
.role-selector {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

. role-option {
    flex: 1;
    position: relative;
}

.role-option input[type="radio"] {
    display: none;
}

.role-label {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    border: 2px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    background: #f9f9f9;
}

.role-label:hover {
    border-color: #4CAF50;
    background: #f0f8f0;
}

.role-option input[type="radio"]:checked + .role-label {
    border-color: #4CAF50;
    background: rgba(76, 175, 80, 0.1);
    font-weight: bold;
}

.role-icon {
    font-size: 32px;
}

.role-text {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.role-text small {
    font-weight: normal;
    color: #666;
    font-size: 12px;
}

@media (max-width: 600px) {
    .role-selector {
        flex-direction: column;
    }
}
</style>