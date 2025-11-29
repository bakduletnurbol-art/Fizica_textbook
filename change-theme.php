<?php
$current_theme = $data['current_theme'] ?? 'ocean';
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h1>🎨 Выбрать тему</h1>
    
    <div style="background: white; border-radius: 12px; padding: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e8eef5;">
        <form method="POST">
            <div style="display: grid; grid-template-columns: 1fr; gap: 20px;">
                
                <!-- OCEAN THEME -->
                <label style="display: flex; align-items: center; padding: 20px; border: 2px solid #e8eef5; border-radius: 10px; cursor: pointer; transition: all 0.3s ease; <?= $current_theme === 'ocean' ? 'border-color: #0097a7; background: rgba(0, 150, 200, 0.05);' : '' ?>">
                    <input type="radio" name="theme" value="ocean" <?= $current_theme === 'ocean' ? 'checked' : '' ?> style="margin-right: 15px; width: 20px; height: 20px; cursor: pointer;">
                    <div>
                        <strong style="display: block; margin-bottom: 5px;">🌊 Ocean</strong>
                        <span style="color: #999; font-size: 14px;">Спокойный, водный стиль для концентрации</span>
                    </div>
                </label>
                
                <!-- DARK THEME -->
                <label style="display: flex; align-items: center; padding: 20px; border: 2px solid #e8eef5; border-radius: 10px; cursor: pointer; transition: all 0. 3s ease; <?= $current_theme === 'dark' ?  'border-color: #8a2be2; background: rgba(138, 43, 226, 0.05);' : '' ?>">
                    <input type="radio" name="theme" value="dark" <?= $current_theme === 'dark' ? 'checked' : '' ?> style="margin-right: 15px; width: 20px; height: 20px; cursor: pointer;">
                    <div>
                        <strong style="display: block; margin-bottom: 5px;">🌑 Dark</strong>
                        <span style="color: #999; font-size: 14px;">Тёмный режим, удобен вечером и ночью</span>
                    </div>
                </label>
                
                <!-- GREEN THEME -->
                <label style="display: flex; align-items: center; padding: 20px; border: 2px solid #e8eef5; border-radius: 10px; cursor: pointer; transition: all 0.3s ease; <?= $current_theme === 'green' ?  'border-color: #4ca938; background: rgba(76, 159, 56, 0.05);' : '' ?>">
                    <input type="radio" name="theme" value="green" <?= $current_theme === 'green' ?  'checked' : '' ?> style="margin-right: 15px; width: 20px; height: 20px; cursor: pointer;">
                    <div>
                        <strong style="display: block; margin-bottom: 5px;">🌿 Nature</strong>
                        <span style="color: #999; font-size: 14px;">Естественные цвета, экологичный стиль</span>
                    </div>
                </label>
                
            </div>
            
            <div style="margin-top: 30px; display: flex; gap: 15px;">
                <button type="submit" class="btn btn-primary" style="flex: 1; text-align: center;">💾 Сохранить тему</button>
                <a href="index.php?action=profile" class="btn btn-ghost" style="flex: 1; text-align: center; text-decoration: none;">← Вернуться</a>
            </div>
        </form>
    </div>
</div>

<?php if (isset($_GET['theme_changed'])): ?>
    <script>
        alert('✅ Тема успешно изменена!');
    </script>
<?php endif; ?>