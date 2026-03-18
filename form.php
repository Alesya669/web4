<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма обратной связи</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Дополнительные стили для сообщений и подсветки ошибок */
        .success-message, .error-message {
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            text-align: center;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        input.error, select.error, textarea.error {
            border: 2px solid red !important;
        }
        .gender-group.error {
            border: 2px solid red;
            padding: 5px;
            border-radius: 4px;
        }
        .checkbox-group.error {
            border: 2px solid red;
            padding: 5px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Форма обратной связи</h1>
    
    <?php if (!empty($messages)): ?>
        <div id="messages">
            <?php foreach ($messages as $message): ?>
                <?php echo $message; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form action="" method="POST">
        <div class="form-group">
            <label for="fullName">ФИО *</label>
            <input type="text" 
                   id="fullName" 
                   name="fullName" 
                   value="<?php echo htmlspecialchars($values['fullName']); ?>"
                   class="<?php echo $errors['fullName'] ? 'error' : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   value="<?php echo htmlspecialchars($values['email']); ?>"
                   class="<?php echo $errors['email'] ? 'error' : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="phone">Телефон *</label>
            <input type="tel" 
                   id="phone" 
                   name="phone" 
                   value="<?php echo htmlspecialchars($values['phone']); ?>"
                   class="<?php echo $errors['phone'] ? 'error' : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="birthdate">Дата рождения *</label>
            <input type="date" 
                   id="birthdate" 
                   name="birthdate" 
                   value="<?php echo htmlspecialchars($values['birthdate']); ?>"
                   class="<?php echo $errors['birthdate'] ? 'error' : ''; ?>">
        </div>
        
        <div class="form-group <?php echo $errors['gender'] ? 'error' : ''; ?>" id="gender-group">
            <label>Пол *</label>
            <div class="radio-group">
                <input type="radio" id="male" name="gender" value="male" 
                       <?php echo ($values['gender'] == 'male') ? 'checked' : ''; ?>>
                <label for="male">Мужской</label>
            </div>
            <div class="radio-group">
                <input type="radio" id="female" name="gender" value="female" 
                       <?php echo ($values['gender'] == 'female') ? 'checked' : ''; ?>>
                <label for="female">Женский</label>
            </div>
        </div>
        
        <div class="form-group">
            <label for="languages">Любимый язык программирования *</label>
            <select id="languages" name="languages[]" multiple size="6" 
                    class="<?php echo $errors['languages'] ? 'error' : ''; ?>">
                <?php
                $languages = [
                    'pascal' => 'Pascal',
                    'c' => 'C',
                    'cpp' => 'C++',
                    'javascript' => 'JavaScript',
                    'php' => 'PHP',
                    'python' => 'Python',
                    'java' => 'Java',
                    'haskell' => 'Haskell',
                    'clojure' => 'Clojure',
                    'prolog' => 'Prolog',
                    'scala' => 'Scala',
                    'go' => 'Go'
                ];
                foreach ($languages as $value => $label):
                ?>
                    <option value="<?php echo $value; ?>" 
                        <?php echo in_array($value, $values['languages']) ? 'selected' : ''; ?>>
                        <?php echo $label; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="hint">Для выбора нескольких: Ctrl + клик (Cmd + клик на Mac)</small>
        </div>
        
        <div class="form-group">
            <label for="message">Биография *</label>
            <textarea id="message" 
                      name="message" 
                      class="<?php echo $errors['message'] ? 'error' : ''; ?>"><?php echo htmlspecialchars($values['message']); ?></textarea>
        </div>
        
        <div class="checkbox-group <?php echo $errors['contract'] ? 'error' : ''; ?>">
            <input type="checkbox" id="contract" name="contract" 
                   <?php echo $values['contract'] ? 'checked' : ''; ?>>
            <label for="contract">С контрактом ознакомлен(а) *</label>
        </div>
        
        <button type="submit" class="submit-btn">Сохранить</button>
    </form>
</div>
</body>
</html>
