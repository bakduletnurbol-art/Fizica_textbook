<?php
$users = $data['users'] ?? [];
?>

<div style="max-width: 1200px; margin: 0 auto;">
    <h1>👥 Управление пользователями</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div style="background: rgba(107, 207, 127, 0.1); border: 1px solid rgba(107, 207, 127, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 20px; color: #2d5016;">
            ✅ Операция успешна!
        </div>
    <?php endif; ?>
    
    <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0. 05); border: 1px solid #e8eef5; overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e8eef5;">
                    <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: 600;">ID</th>
                    <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: 600;">Имя</th>
                    <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: 600;">Email</th>
                    <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: 600;">Роль</th>
                    <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: 600;">Дата регистрации</th>
                    <th style="padding: 15px; text-align: left; color: #2c3e50; font-weight: 600;">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr style="border-bottom: 1px solid #e8eef5;">
                        <td style="padding: 15px;"><?= $user['id'] ?></td>
                        <td style="padding: 15px;"><?= escape($user['name']) ?></td>
                        <td style="padding: 15px;"><?= escape($user['email']) ?></td>
                        <td style="padding: 15px;">
                            <span style="display: inline-block; padding: 6px 12px; border-radius: 20px; background: <?= $user['role'] === 'admin' ? 'rgba(255, 107, 107, 0.1)' : 'rgba(0, 150, 200, 0.1)' ?>; color: <?= $user['role'] === 'admin' ? '#c7254e' : '#01579b' ?>; font-weight: 600; font-size: 13px;">
                                <?= $user['role'] === 'admin' ? '👑 Админ' : '👤 Пользователь' ?>
                            </span>
                        </td>
                        <td style="padding: 15px; color: #999;">
                            <?= date('d.m.Y', strtotime($user['created_at'])) ?>
                        </td>
                        <td style="padding: 15px;">
                            <form method="POST" action="index.php?action=change-user-role" style="display: inline;">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <select name="role" onchange="this.form.submit()" style="padding: 6px 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; cursor: pointer;">
                                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>👤 Пользователь</option>
                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>👑 Админ</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <a href="index.php? action=admin" class="btn btn-secondary" style="margin-top: 20px;">
        ← Назад
    </a>
</div>