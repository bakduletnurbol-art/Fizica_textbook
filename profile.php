<?php
$user = $data['user'] ?? [];
$stats = $data['stats'] ?? [];
$course_progress = $data['course_progress'] ?? [];
?>

<div style="max-width: 900px; margin: 0 auto;">
    <!-- ЗАГОЛОВОК -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <div>
            <h1>👤 Мой Профиль</h1>
            <p style="color: #666; font-size: 16px; margin-top: 10px;">Добро пожаловать, <strong><?= escape($user['name']) ?></strong>!</p>
        </div>
        <a href="index.php?action=edit-profile" class="btn btn-primary">Редактировать</a>
        <a href="index.php?action=change-theme" class="btn btn-secondary">🎨 Выбрать тему</a>
    </div>

    <!-- ИНФОРМАЦИЯ ПОЛЬЗОВАТЕЛЯ -->
    <div style="background: white; border-radius: 12px; padding: 30px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <h2 style="margin-top: 0; color: #2c3e50; font-size: 22px;">Информация профиля</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 25px;">
            <div>
                <label style="color: #999; font-size: 12px; text-transform: uppercase; font-weight: 600;">Имя</label>
                <p style="color: #2c3e50; font-size: 16px; font-weight: 500; margin: 8px 0 0 0;">
                    <?= escape($user['name']) ?>
                </p>
            </div>
            
            <div>
                <label style="color: #999; font-size: 12px; text-transform: uppercase; font-weight: 600;">Email</label>
                <p style="color: #2c3e50; font-size: 16px; font-weight: 500; margin: 8px 0 0 0;">
                    <?= escape($user['email']) ?>
                </p>
            </div>
            
            <div>
                <label style="color: #999; font-size: 12px; text-transform: uppercase; font-weight: 600;">Дата регистрации</label>
                <p style="color: #2c3e50; font-size: 16px; font-weight: 500; margin: 8px 0 0 0;">
                    <?= date('d.m.Y', strtotime($user['created_at'])) ?>
                </p>
            </div>
            
            <div>
                <a href="index.php?action=change-password" class="btn btn-secondary" style="text-decoration: none; display: inline-block;">
                    🔐 Изменить пароль
                </a>
            </div>
        </div>
    </div>

    <!-- СТАТИСТИКА -->
    <div style="background: white; border-radius: 12px; padding: 30px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <h2 style="margin-top: 0; color: #2c3e50; font-size: 22px;">📊 Статистика</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 25px;">
            <div style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.1), rgba(255, 157, 77, 0.1)); border-radius: 10px; padding: 20px; text-align: center; border: 1px solid rgba(255, 107, 107, 0.2);">
                <div style="font-size: 32px; font-weight: 700; color: #ff6b6b;">
                    <?= $stats['courses_started'] ?? 0 ?>
                </div>
                <div style="color: #666; font-size: 14px; margin-top: 8px;">Начато курсов</div>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1)); border-radius: 10px; padding: 20px; text-align: center; border: 1px solid rgba(102, 126, 234, 0.2);">
                <div style="font-size: 32px; font-weight: 700; color: #667eea;">
                    <?= $stats['lessons_completed'] ?? 0 ?>
                </div>
                <div style="color: #666; font-size: 14px; margin-top: 8px;">Уроков завершено</div>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(107, 207, 127, 0.1), rgba(82, 183, 136, 0.1)); border-radius: 10px; padding: 20px; text-align: center; border: 1px solid rgba(107, 207, 127, 0.2);">
                <div style="font-size: 32px; font-weight: 700; color: #6bcf7f;">
                    <?= round(($stats['lessons_completed'] / max(1, $stats['total_lessons'])) * 100) ?>%
                </div>
                <div style="color: #666; font-size: 14px; margin-top: 8px;">Общий прогресс</div>
            </div>
        </div>
    </div>

    <!-- ПРОГРЕСС ПО КУРСАМ -->
    <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <h2 style="margin-top: 0; color: #2c3e50; font-size: 22px;">📚 Прогресс по курсам</h2>
        
        <div style="margin-top: 25px;">
            <?php if (! empty($course_progress)): ?>
                <?php foreach ($course_progress as $item): ?>
                    <div style="margin-bottom: 30px; padding-bottom: 30px; border-bottom: 1px solid #e8eef5;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <h3 style="margin: 0; color: #2c3e50; font-size: 18px;">
                                <?= escape($item['course']['title']) ?>
                            </h3>
                            <span style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.1), rgba(255, 157, 77, 0. 1)); color: #ff6b6b; padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 14px;">
                                <?= $item['percent'] ?>%
                            </span>
                        </div>
                        
                        <div style="background: #e8eef5; height: 8px; border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; background: linear-gradient(90deg, #ff6b6b, #ffd93d); width: <?= $item['percent'] ?>%; transition: width 0.5s ease;"></div>
                        </div>
                        
                        <p style="color: #999; font-size: 13px; margin-top: 8px;">
                            <?= $item['completed'] ?> из <?= $item['total'] ?> уроков завершено
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #999; text-align: center; padding: 30px;">Вы ещё не начали ни один курс. <a href="index.php?action=courses" style="color: #ff6b6b; text-decoration: none;">Начните учиться!</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <script>
        alert('✅ Профиль успешно обновлён!');
    </script>
<?php endif; ?>

<?php if (isset($_GET['password_changed'])): ?>
    <script>
        alert('✅ Пароль успешно изменён!');
    </script>
<?php endif; ?>