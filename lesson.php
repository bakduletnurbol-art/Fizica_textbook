<?php
// Распаковываем переменные из $data
$lesson = $data['lesson'] ?? null;
$course = $data['course'] ?? null;
$lessons = $data['lessons'] ?? [];
$is_complete = $data['is_complete'] ?? false;

// Если урок не найден
if (!$lesson || !$course) {
    die('Урок не найден');
}
?>

<div class="lesson-container">
    <div class="lesson-sidebar">
        <h3><?= escape($course['title']) ?></h3>
        <ul class="lesson-nav">
            <?php foreach ($lessons as $l): ?>
                <li>
                    <a href="index.php?action=lesson&slug=<?= urlencode($l['slug']) ?>"
                       class="<?= $l['id'] == $lesson['id'] ?  'active' : '' ?> <?= $l['id'] == $lesson['id'] && $is_complete ? 'completed' : '' ?>">
                        <?= $l['id'] == $lesson['id'] && $is_complete ? '✅' : '📖' ?>
                        <?= escape($l['title']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    
    <div class="lesson-content">
        <h1><?= escape($lesson['title']) ?></h1>
        
        <div class="lesson-body">
            <?= $lesson['content'] ?>
        </div>
        
        <div class="lesson-actions">
            <?php if (!$is_complete): ?>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="complete">
                    <button type="submit" class="btn btn-success">✅ Отметить как прочитано</button>
                </form>
            <?php else: ?>
                <span class="badge badge-success">✅ Вы уже прочитали этот урок</span>
            <?php endif; ?>
        </div>
        
        <div class="lesson-nav-buttons">
            <!-- Предыдущий урок -->
            <?php 
            $current_key = array_search($lesson['id'], array_column($lessons, 'id'));
            if ($current_key > 0): 
                $prev = $lessons[$current_key - 1];
            ?>
                <a href="index.php? action=lesson&slug=<?= urlencode($prev['slug']) ?>" class="btn btn-secondary">
                    ← Предыдущий
                </a>
            <?php endif; ?>
            
            <!-- Следующий урок -->
            <?php if ($current_key < count($lessons) - 1): 
                $next = $lessons[$current_key + 1];
            ?>
                <a href="index.php?action=lesson&slug=<?= urlencode($next['slug']) ?>" class="btn btn-primary">
                    Следующий →
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>