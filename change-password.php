<?php
$errors = $data['errors'] ?? [];
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h1>🔐 Изменить пароль</h1>
    
    <?php if (!empty($errors)): ?>
        <div style="background: rgba(255, 107, 107, 0.1); border: 1px solid rgba(255, 107, 107, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 20px; color: #c7254e;">
            <strong>Ошибки:</strong>
            <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                <?php foreach ($errors as $error): ?>
                    <li><?= escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <form method="POST" style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <div class="form-group">
            <label for="old_password">Старый пароль</label>
            <input type="password" id="old_password" name="old_password" required>
        </div>
        
        <div class="form-group">
            <label for="new_password">Новый пароль</label>
            <input type="password" id="new_password" name="new_password" required>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Подтвердите пароль</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        
        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn btn-success">🔓 Изменить пароль</button>
            <a href="index.php?action=profile" class="btn btn-ghost">Отменить</a>
        </div>
    </form>
</div>