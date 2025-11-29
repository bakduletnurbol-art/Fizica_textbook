<?php
// Получаем данные из $data
$courses = $data['courses'] ?? [];
$progress = $data['progress'] ?? [];
?>

<h1>📚 Ваши Курсы</h1>

<div class="courses-grid">
    <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $course): ?>
            <?php 
            $prog = $progress[$course['id']] ?? ['total' => 0, 'completed' => 0];
            $percent = $prog['total'] > 0 ? round(($prog['completed'] / $prog['total']) * 100) : 0;
            ?>
            
            <div class="course-card">
                <h2><?= escape($course['title']) ?></h2>
                <p><?= escape($course['description']) ?></p>
                
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $percent ?>%"></div>
                </div>
                <p class="progress-text">Прогресс: <?= $percent ?>% (<?= $prog['completed'] ?>/<?= $prog['total'] ?> уроков)</p>
                
                <a href="index.php?action=courses&course_id=<?= $course['id'] ?>" class="btn btn-primary">
                    Учиться →
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Курсы не найдены.</p>
    <?php endif; ?>
</div>

<!-- БЛОК УРОКОВ ПРИ ВЫБОРЕ КУРСА -->
<?php if (isset($_GET['course_id'])): ?>
    <?php 
    $course_id = (int)$_GET['course_id'];
    
    // Используем переданные модели
    $courseModel = $data['courseModel'];
    $progressModel = $data['progressModel'];
    
    // Создаём временный объект CourseModel для получения данных
    $courseModel = new Course($GLOBALS['pdo']);
    $progressModel = new Progress($GLOBALS['pdo']);
    
    $course = $courseModel->getById($course_id);
    
    if ($course):
        $lessons = $courseModel->getLessons($course_id);
    ?>
        <h2 style="margin-top: 40px;"><?= escape($course['title']) ?></h2>
        
        <div class="lessons-list">
            <?php foreach ($lessons as $lesson): ?>
                <?php $is_done = $progressModel->isComplete($_SESSION['user_id'], $lesson['id']); ?>
                
                <a href="index.php?action=lesson&slug=<?= urlencode($lesson['slug']) ?>" 
                   class="lesson-item <?= $is_done ? 'completed' : '' ?>">
                    <span class="lesson-marker"><?= $is_done ? '✅' : '📖' ?></span>
                    <span class="lesson-title"><?= escape($lesson['title']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>