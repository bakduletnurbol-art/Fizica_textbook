<?php
$user = $data['user'] ?? [];
$errors = $data['errors'] ?? [];
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h1>✏️ Редактировать профиль</h1>
    
    <?php if (! empty($errors)): ?>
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
            <label for="name">Имя</label>
            <input type="text" id="name" name="name" value="<?= escape($user['name'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= escape($user['email'] ?? '') ?>" required>
        </div>
        
        <div style="display: flex; gap: 15px;">
            <button type="submit" class="btn btn-primary">💾 Сохранить изменения</button>
            <a href="index.php?action=profile" class="btn btn-ghost">Отменить</a>
        </div>
    </form>
</div>
