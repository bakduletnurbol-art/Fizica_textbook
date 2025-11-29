<?php
$courses = $data['courses'] ?? [];
$errors = $data['errors'] ?? [];
?>

<div style="max-width: 1200px; margin: 0 auto;">
    <h1>📚 Управление курсами</h1>
    
    <a href="javascript:document.getElementById('course-form').scrollIntoView(true)" class="btn btn-primary" style="margin-bottom: 20px;">
        ➕ Создать курс
    </a>
    
    <?php if (isset($_GET['success'])): ?>
        <div style="background: rgba(107, 207, 127, 0.1); border: 1px solid rgba(107, 207, 127, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 20px; color: #2d5016;">
            ✅ Курс успешно создан! 
        </div>
    <?php endif; ?>
    
    <!-- Список курсов -->
    <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0. 05); border: 1px solid #e8eef5;">
        <h2 style="margin-top: 0; margin-bottom: 20px;">Существующие курсы</h2>
        
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
                <div style="background: #f8f9fa; border-radius: 10px; padding: 15px; margin-bottom: 15px; border-left: 4px solid #0097a7;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <h3 style="margin: 0 0 8px 0; color: #2c3e50;"><?= escape($course['title']) ?></h3>
                            <p style="margin: 0; color: #999; font-size: 14px;">
                                <?= escape($course['description']) ?>
                            </p>
                        </div>
                        <a href="index.php?action=admin-lessons&course_id=<?= $course['id'] ?>" class="btn btn-secondary" style="padding: 8px 15px; font-size: 13px;">
                            📖 Уроки
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #999; text-align: center;">Курсов ещё нет</p>
        <?php endif; ?>
    </div>
    
    <!-- Форма создания курса -->
    <div id="course-form" style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <h2 style="margin-top: 0; margin-bottom: 20px;">Создать новый курс</h2>
        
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
        
        <form method="POST">
            <div class="form-group">
                <label for="title">Название курса *</label>
                <input type="text" id="title" name="title" required>
            </div>
            
            <div class="form-group">
                <label for="description">Описание</label>
                <textarea id="description" name="description" rows="4"></textarea>
            </div>
            
            <div style="display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary">💾 Создать курс</button>
                <a href="index.php?action=admin" class="btn btn-ghost">← Назад</a>
            </div>
        </form>
    </div>
</div>