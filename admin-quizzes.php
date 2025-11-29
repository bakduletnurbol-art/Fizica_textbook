<?php
$quizzes = $data['quizzes'] ?? [];
$errors = $data['errors'] ?? [];
$lessons = $data['lessons'] ??  [];
?>

<div style="max-width: 1200px; margin: 0 auto;">
    <h1>✅ Управление тестами</h1>
    
    <a href="javascript:document.getElementById('quiz-form').scrollIntoView(true)" class="btn btn-primary" style="margin-bottom: 20px;">
        ➕ Создать тест
    </a>
    
    <?php if (isset($_GET['success'])): ?>
        <div style="background: rgba(107, 207, 127, 0.1); border: 1px solid rgba(107, 207, 127, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 20px; color: #2d5016;">
            ✅ Тест успешно создан!
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['deleted'])): ?>
        <div style="background: rgba(107, 207, 127, 0.1); border: 1px solid rgba(107, 207, 127, 0.3); border-radius: 8px; padding: 15px; margin-bottom: 20px; color: #2d5016;">
            ✅ Тест удалён!
        </div>
    <?php endif; ?>
    
    <!-- Список тестов -->
    <div style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <h2 style="margin-top: 0; margin-bottom: 20px;">Существующие тесты</h2>
        
        <?php if (!empty($quizzes)): ?>
            <?php foreach ($quizzes as $quiz): ?>
                <div style="background: #f8f9fa; border-radius: 10px; padding: 15px; margin-bottom: 15px; border-left: 4px solid #667eea;">
                    <div style="display: flex; justify-content: space-between; align-items: start;">
                        <div>
                            <h3 style="margin: 0 0 8px 0; color: #2c3e50;">
                                <?= escape($quiz['title']) ?>
                            </h3>
                            <p style="margin: 0 0 8px 0; color: #999; font-size: 14px;">
                                Курс: <strong><?= escape($quiz['course_title']) ?></strong> → Урок: <strong><?= escape($quiz['lesson_title']) ?></strong>
                            </p>
                            <?php if ($quiz['description']): ?>
                                <p style="margin: 0; color: #666; font-size: 14px;">
                                    <?= escape($quiz['description']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <form method="POST" action="index.php?action=delete-quiz" style="display: inline;" onsubmit="return confirm('Удалить этот тест?');">
                            <input type="hidden" name="quiz_id" value="<?= $quiz['id'] ?>">
                            <button type="submit" class="btn btn-ghost" style="padding: 8px 15px; font-size: 13px;">
                                🗑️ Удалить
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #999; text-align: center;">Тестов ещё нет</p>
        <?php endif; ?>
    </div>
    
    <!-- Форма создания теста -->
    <div id="quiz-form" style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0. 05); border: 1px solid #e8eef5;">
        <h2 style="margin-top: 0; margin-bottom: 20px;">Создать новый тест</h2>
        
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
        
        <form method="POST">
            <div class="form-group">
                <label for="lesson_id">Урок *</label>
                <select id="lesson_id" name="lesson_id" required style="width: 100%; padding: 12px 15px; border: 2px solid #e8eef5; border-radius: 8px; font-size: 14px; font-family: inherit;">
                    <option value="">-- Выберите урок --</option>
                    <?php foreach ($lessons as $lesson): ?>
                        <option value="<?= $lesson['id'] ?>">
                            <?= escape($lesson['course_title']) ?> → <?= escape($lesson['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="title">Название теста *</label>
                <input type="text" id="title" name="title" required placeholder="Например: Тест по законам Ньютона">
            </div>
            
            <div class="form-group">
                <label for="description">Описание (опционально)</label>
                <textarea id="description" name="description" rows="3" placeholder="Описание теста"></textarea>
            </div>
            
            <h3 style="margin-top: 30px; margin-bottom: 20px;">📋 Вопросы</h3>
            
            <div id="questions-container"></div>
            
            <button type="button" class="btn btn-secondary" onclick="addQuestion()" style="margin-top: 15px;">
                ➕ Добавить вопрос
            </button>
            
            <div style="display: flex; gap: 15px; margin-top: 30px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; padding: 12px;">
                    💾 Создать тест
                </button>
                <a href="index.php? action=admin-quizzes" class="btn btn-ghost" style="flex: 1; padding: 12px; text-align: center; text-decoration: none;">
                    ← Отмена
                </a>
            </div>
        </form>
    </div>
</div>

<script>
let questionCount = 0;

function addQuestion() {
    questionCount++;
    const container = document.getElementById('questions-container');
    
    const questionDiv = document.createElement('div');
    questionDiv.id = 'question-' + questionCount;
    questionDiv.style.cssText = `
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        border: 2px solid #e8eef5;
    `;
    
    questionDiv.innerHTML = `
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h4 style="margin: 0; color: #2c3e50;">❓ Вопрос ${questionCount}</h4>
            <button type="button" onclick="removeQuestion(${questionCount})" class="btn btn-ghost" style="padding: 6px 12px; font-size: 12px;">
                🗑️ Удалить
            </button>
        </div>
        
        <div class="form-group">
            <label>Текст вопроса *</label>
            <textarea name="question_text_${questionCount}" required placeholder="Введите вопрос" style="width: 100%; padding: 10px; border: 2px solid #e8eef5; border-radius: 6px; font-family: inherit; resize: vertical;"></textarea>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 10px; font-weight: 600;">Варианты ответов *</label>
            <div id="answers-${questionCount}" style="margin-bottom: 10px;"></div>
            <button type="button" onclick="addAnswer(${questionCount})" class="btn btn-secondary" style="padding: 8px 15px; font-size: 14px;">
                ➕ Добавить вариант
            </button>
        </div>
    `;
    
    container. appendChild(questionDiv);
    addAnswer(questionCount);
}

function addAnswer(questionNum) {
    const answersContainer = document.getElementById('answers-' + questionNum);
    const answerCount = answersContainer.children.length + 1;
    
    const answerDiv = document.createElement('div');
    answerDiv. id = 'answer-' + questionNum + '-' + answerCount;
    answerDiv.style.cssText = `
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
        align-items: center;
    `;
    
    answerDiv.innerHTML = `
        <input type="text" name="answer_text_${questionNum}_${answerCount}" required placeholder="Вариант ответа" style="flex: 1; padding: 10px; border: 2px solid #e8eef5; border-radius: 6px;">
        
        <label style="display: flex; align-items: center; gap: 5px; cursor: pointer; white-space: nowrap;">
            <input type="radio" name="correct_answer_${questionNum}" value="${answerCount}" required style="cursor: pointer;">
            <span style="font-size: 14px;">✅ Верно? </span>
        </label>
        
        <button type="button" onclick="removeAnswer(${questionNum}, ${answerCount})" class="btn btn-ghost" style="padding: 6px 12px; font-size: 12px;">
            🗑️
        </button>
    `;
    
    answersContainer. appendChild(answerDiv);
}

function removeQuestion(questionNum) {
    const questionDiv = document.getElementById('question-' + questionNum);
    if (questionDiv) {
        questionDiv.remove();
    }
}

function removeAnswer(questionNum, answerNum) {
    const answerDiv = document.getElementById('answer-' + questionNum + '-' + answerNum);
    if (answerDiv) {
        answerDiv.remove();
    }
}

// Добавляем первый вопрос при загрузке
document.addEventListener('DOMContentLoaded', function() {
    addQuestion();
});
</script>