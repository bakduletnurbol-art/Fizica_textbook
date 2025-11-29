<?php
$quiz = $data['quiz'] ?? [];
$questions = $data['questions'] ?? [];
$total = $data['total_questions'] ?? 0;
?>

<div style="max-width: 800px; margin: 0 auto;">
    <h1>📝 <?= escape($quiz['title']) ?></h1>
    
    <?php if ($quiz['description']): ?>
        <p style="color: #666; font-size: 16px; margin-bottom: 20px;">
            <?= escape($quiz['description']) ?>
        </p>
    <?php endif; ?>
    
    <div style="background: rgba(255, 107, 107, 0.1); border: 1px solid rgba(255, 107, 107, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 30px;">
        <strong>ℹ️ Информация:</strong>
        <ul style="margin: 10px 0 0 0; padding-left: 20px;">
            <li>Вопросов: <?= $total ?></li>
            <li>Минимальный результат для прохождения: 70%</li>
            <li>Попытки не ограничены</li>
        </ul>
    </div>
    
    <form method="POST" action="index.php?action=quiz-submit">
        <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">
        
        <?php foreach ($questions as $index => $question): ?>
            <div style="background: white; border-radius: 12px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
                <h3 style="margin-top: 0; margin-bottom: 20px; color: #2c3e50;">
                    <?= ($index + 1) ?>. <?= escape($question['question']) ?>
                </h3>
                
                <?php foreach ($question['answers'] as $answer): ?>
                    <label style="display: block; padding: 12px; margin-bottom: 10px; background: #f8f9fa; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; border: 2px solid transparent;">
                        <input type="radio" name="question_<?= $question['id'] ?>" value="<?= $answer['id'] ?>" style="margin-right: 10px; cursor: pointer;">
                        <span><?= escape($answer['answer_text']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="flex: 1; padding: 15px; font-size: 16px;">
                ✅ Отправить тест
            </button>
            <a href="javascript:history.back()" class="btn btn-ghost" style="flex: 1; padding: 15px; font-size: 16px; text-align: center; text-decoration: none;">
                ← Вернуться
            </a>
        </div>
    </form>
</div>