<?php
$result = $data['result'] ?? [];
$answers = $data['answers'] ??  [];
?>

<div style="max-width: 800px; margin: 0 auto;">
    <h1>📊 Результаты теста</h1>
    
    <div style="background: white; border-radius: 12px; padding: 30px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <h2 style="margin-top: 0; margin-bottom: 20px;">
            <?= escape($result['quiz_title']) ?>
        </h2>
        
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
            <div style="background: linear-gradient(135deg, rgba(255, 107, 107, 0.1), rgba(255, 157, 77, 0.1)); border-radius: 10px; padding: 20px; text-align: center; border: 1px solid rgba(255, 107, 107, 0.2);">
                <div style="font-size: 24px; font-weight: 700; color: #ff6b6b;">
                    <?= $result['score'] ?>
                </div>
                <div style="color: #666; font-size: 14px;">Правильных</div>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1)); border-radius: 10px; padding: 20px; text-align: center; border: 1px solid rgba(102, 126, 234, 0.2);">
                <div style="font-size: 24px; font-weight: 700; color: #667eea;">
                    <?= $result['total_questions'] ?>
                </div>
                <div style="color: #666; font-size: 14px;">Всего вопросов</div>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(107, 207, 127, 0.1), rgba(82, 183, 136, 0.1)); border-radius: 10px; padding: 20px; text-align: center; border: 1px solid rgba(107, 207, 127, 0.2);">
                <div style="font-size: 24px; font-weight: 700; color: #6bcf7f;">
                    <?= $result['percentage'] ?>%
                </div>
                <div style="color: #666; font-size: 14px;">Процент</div>
            </div>
            
            <div style="background: <?= $result['passed'] ? 'linear-gradient(135deg, rgba(107, 207, 127, 0.1), rgba(82, 183, 136, 0.1))' : 'linear-gradient(135deg, rgba(255, 107, 107, 0. 1), rgba(255, 157, 77, 0.1))' ?>; border-radius: 10px; padding: 20px; text-align: center; border: 1px solid <?= $result['passed'] ? 'rgba(107, 207, 127, 0.2)' : 'rgba(255, 107, 107, 0.2)' ?>;">
                <div style="font-size: 24px; font-weight: 700; color: <?= $result['passed'] ? '#6bcf7f' : '#ff6b6b' ?>;">
                    <?= $result['passed'] ? '✅ ПРОШЛИ' : '❌ НЕ ПРОШЛИ' ?>
                </div>
                <div style="color: #666; font-size: 14px;">Статус</div>
            </div>
        </div>
        
        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; border-left: 4px solid #ff6b6b;">
            <strong>Требуется 70% для прохождения</strong>
        </div>
    </div>
    
    <h2>📋 Детали ответов</h2>
    
    <?php foreach ($answers as $index => $answer): ?>
        <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-left: 4px solid <?= $answer['is_correct'] ? '#6bcf7f' : '#ff6b6b' ?>;">
            <h3 style="margin-top: 0; margin-bottom: 15px; color: #2c3e50;">
                <?= ($index + 1) ?>. <?= escape($answer['question']) ?>
            </h3>
            
            <div style="margin-bottom: 10px;">
                <span style="display: inline-block; padding: 6px 12px; border-radius: 20px; background: <?= $answer['is_correct'] ? 'rgba(107, 207, 127, 0.1)' : 'rgba(255, 107, 107, 0.1)' ?>; color: <?= $answer['is_correct'] ? '#2d5016' : '#c7254e' ?>; font-weight: 600; font-size: 14px;">
                    <?= $answer['is_correct'] ? '✅ Правильно' : '❌ Неправильно' ?>
                </span>
            </div>
            
            <p style="margin: 10px 0; color: #666;">
                <strong>Ваш ответ:</strong> <?= $answer['answer_text'] ?  escape($answer['answer_text']) : '<em>Не ответили</em>' ?>
            </p>
        </div>
    <?php endforeach; ?>
    
    <div style="display: flex; gap: 15px; margin-top: 30px;">
        <a href="javascript:history.back()" class="btn btn-primary" style="flex: 1; padding: 15px; font-size: 16px; text-align: center; text-decoration: none;">
            ← Вернуться к уроку
        </a>
        <a href="index.php? action=courses" class="btn btn-secondary" style="flex: 1; padding: 15px; font-size: 16px; text-align: center; text-decoration: none;">
            📚 В курсы
        </a>
    </div>
</div>