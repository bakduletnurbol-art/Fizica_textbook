<?php
$errors = $data['errors'] ?? [];
$formData = $data['form_data'] ?? [];
?>

<div class="auth-container">
    <h2>🔐 Вход</h2>
    
    <?php if (isset($_GET['success'])): ?>
        <div style="background: rgba(107, 207, 127, 0.1); border: 1px solid rgba(107, 207, 127, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 20px; color: #2d5016; border-radius: 8px;">
            ✅ Регистрация успешна!  Теперь войдите в систему.
        </div>
    <?php endif; ?>
    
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
                autocomplete="current-password"
                placeholder="Введите ваш пароль"
            >
        </div>
        
        <div class="form-group" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <label style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" id="remember" name="remember">
                Помните меня
            </label>
            <a href="index.php?action=forgot-password" style="font-size: 14px;">Забыли пароль?</a>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 20px; font-size: 16px;">
            Войти
        </button>
    </form>
    
    <div class="auth-links">
        Нет аккаунта? <a href="index. php?action=register">Зарегистрируйтесь!</a>
    </div>
</div>