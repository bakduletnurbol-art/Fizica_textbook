<?php
$stats = $data ??  [];
?>

<div style="max-width: 1200px; margin: 0 auto;">
    <h1>⚙️ Админ-панель</h1>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 30px 0;">
        <!-- Пользователи -->
        <a href="index.php?action=admin-users" style="text-decoration: none;">
            <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-left: 4px solid #0097a7; cursor: pointer; transition: all 0.3s ease;">
                <div style="font-size: 32px; font-weight: 700; color: #0097a7; margin-bottom: 10px;">
                    👥
                </div>
                <div style="color: #999; font-size: 14px; margin-bottom: 8px;">ПОЛЬЗОВАТЕЛЕЙ</div>
                <div style="font-size: 28px; font-weight: 700; color: #2c3e50;">
                    <?= $stats['users_count'] ??  0 ?>
                </div>
            </div>
        </a>
        
        <!-- Курсы -->
        <a href="index.php?action=admin-courses" style="text-decoration: none;">
            <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-left: 4px solid #667eea; cursor: pointer; transition: all 0.3s ease;">
                <div style="font-size: 32px; font-weight: 700; color: #667eea; margin-bottom: 10px;">
                    📚
                </div>
                <div style="color: #999; font-size: 14px; margin-bottom: 8px;">КУРСОВ</div>
                <div style="font-size: 28px; font-weight: 700; color: #2c3e50;">
                    <?= $stats['courses_count'] ?? 0 ?>
                </div>
            </div>
        </a>
        
        <!-- Уроки -->
        <a href="index.php?action=admin-lessons" style="text-decoration: none;">
            <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-left: 4px solid #ff6b6b; cursor: pointer; transition: all 0.3s ease;">
                <div style="font-size: 32px; font-weight: 700; color: #ff6b6b; margin-bottom: 10px;">
                    📖
                </div>
                <div style="color: #999; font-size: 14px; margin-bottom: 8px;">УРОКОВ</div>
                <div style="font-size: 28px; font-weight: 700; color: #2c3e50;">
                    <?= $stats['lessons_count'] ??  0 ?>
                </div>
            </div>
        </a>
        
        <!-- Тесты -->
        <a href="index.php?action=admin-quizzes" style="text-decoration: none;">
            <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-left: 4px solid #6bcf7f; cursor: pointer; transition: all 0.3s ease;">
                <div style="font-size: 32px; font-weight: 700; color: #6bcf7f; margin-bottom: 10px;">
                    ✅
                </div>
                <div style="color: #999; font-size: 14px; margin-bottom: 8px;">ТЕСТОВ</div>
                <div style="font-size: 28px; font-weight: 700; color: #2c3e50;">
                    <?= $stats['quizzes_count'] ?? 0 ?>
                </div>
            </div>
        </a>
    </div>
</div>