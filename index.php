<?php
/**
 * Реализовать проверку заполнения обязательных полей формы
 * с использованием Cookies, а также заполнение формы по умолчанию ранее
 * введенными значениями.
 */

header('Content-Type: text/html; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $messages = array();
    
    // Сообщение об успешном сохранении
    if (!empty($_COOKIE['save'])) {
        setcookie('save', '', 100000);
        $messages[] = '<div class="success-message">Спасибо, результаты сохранены.</div>';
    }
    
    // Собираем ошибки из Cookies
    $errors = array();
    $errors['fullName'] = !empty($_COOKIE['fullName_error']);
    $errors['email'] = !empty($_COOKIE['email_error']);
    $errors['phone'] = !empty($_COOKIE['phone_error']);
    $errors['birthdate'] = !empty($_COOKIE['birthdate_error']);
    $errors['gender'] = !empty($_COOKIE['gender_error']);
    $errors['languages'] = !empty($_COOKIE['languages_error']);
    $errors['message'] = !empty($_COOKIE['message_error']);
    $errors['contract'] = !empty($_COOKIE['contract_error']);
    
    // Выводим сообщения об ошибках и удаляем куки
    if ($errors['fullName']) {
        setcookie('fullName_error', '', 100000);
        setcookie('fullName_value', '', 100000);
        $messages[] = '<div class="error-message">ФИО должно содержать только буквы, пробелы и дефисы. Длина не более 150 символов.</div>';
    }
    
    if ($errors['email']) {
        setcookie('email_error', '', 100000);
        setcookie('email_value', '', 100000);
        $messages[] = '<div class="error-message">Email должен быть корректным (например: name@domain.com). Длина не более 100 символов.</div>';
    }
    
    if ($errors['phone']) {
        setcookie('phone_error', '', 100000);
        setcookie('phone_value', '', 100000);
        $messages[] = '<div class="error-message">Телефон может содержать только цифры, пробелы, дефисы, скобки и символ +. Должен содержать 10 или 11 цифр.</div>';
    }
    
    if ($errors['birthdate']) {
        setcookie('birthdate_error', '', 100000);
        setcookie('birthdate_value', '', 100000);
        $messages[] = '<div class="error-message">Дата рождения должна быть корректной в формате ГГГГ-ММ-ДД.</div>';
    }
    
    if ($errors['gender']) {
        setcookie('gender_error', '', 100000);
        setcookie('gender_value', '', 100000);
        $messages[] = '<div class="error-message">Выберите пол (Мужской или Женский).</div>';
    }
    
    if ($errors['languages']) {
        setcookie('languages_error', '', 100000);
        setcookie('languages_value', '', 100000);
        $messages[] = '<div class="error-message">Выберите хотя бы один язык программирования из списка.</div>';
    }
    
    if ($errors['message']) {
        setcookie('message_error', '', 100000);
        setcookie('message_value', '', 100000);
        $messages[] = '<div class="error-message">Биография должна содержать минимум 4 символа и не более 65535 символов.</div>';
    }
    
    if ($errors['contract']) {
        setcookie('contract_error', '', 100000);
        setcookie('contract_value', '', 100000);
        $messages[] = '<div class="error-message">Необходимо подтвердить ознакомление с контрактом.</div>';
    }
    
    // Получаем сохраненные значения из Cookies (на год)
    $values = array();
    $values['fullName'] = $_COOKIE['fullName_value'] ?? '';
    $values['email'] = $_COOKIE['email_value'] ?? '';
    $values['phone'] = $_COOKIE['phone_value'] ?? '';
    $values['birthdate'] = $_COOKIE['birthdate_value'] ?? '';
    $values['gender'] = $_COOKIE['gender_value'] ?? '';
    $values['languages'] = isset($_COOKIE['languages_value']) ? explode(',', $_COOKIE['languages_value']) : [];
    $values['message'] = $_COOKIE['message_value'] ?? '';
    $values['contract'] = !empty($_COOKIE['contract_value']);
    
    include('form.php');
}
else {
    // POST запрос - проверяем данные
    $errors = FALSE;
    
    // Проверка ФИО
    if (empty($_POST['fullName'])) {
        setcookie('fullName_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        $fullName = $_POST['fullName'];
        if (strlen($fullName) > 150) {
            setcookie('fullName_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        } elseif (!preg_match('/^[а-яА-ЯёЁa-zA-Z\s-]+$/u', $fullName)) {
            setcookie('fullName_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        }
    }
    setcookie('fullName_value', $_POST['fullName'], time() + 365 * 24 * 60 * 60);
    
    // Проверка email
    if (empty($_POST['email'])) {
        setcookie('email_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        $email = $_POST['email'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setcookie('email_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        } elseif (strlen($email) > 100) {
            setcookie('email_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        }
    }
    setcookie('email_value', $_POST['email'], time() + 365 * 24 * 60 * 60);
    
    // Проверка телефона
    if (empty($_POST['phone'])) {
        setcookie('phone_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        $phone = $_POST['phone'];
        $digitsOnly = preg_replace('/[^0-9]/', '', $phone);
        
        if (!preg_match('/^[\d\s\-\+\(\)]+$/', $phone)) {
            setcookie('phone_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        } elseif (strlen($digitsOnly) < 10 || strlen($digitsOnly) > 11) {
            setcookie('phone_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        } elseif (strlen($phone) > 20) {
            setcookie('phone_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        }
    }
    setcookie('phone_value', $_POST['phone'], time() + 365 * 24 * 60 * 60);
    
    // Проверка даты рождения
    if (empty($_POST['birthdate'])) {
        setcookie('birthdate_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $_POST['birthdate']);
        if (!$date || $date->format('Y-m-d') !== $_POST['birthdate']) {
            setcookie('birthdate_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        }
    }
    setcookie('birthdate_value', $_POST['birthdate'], time() + 365 * 24 * 60 * 60);
    
    // Проверка пола
    if (empty($_POST['gender'])) {
        setcookie('gender_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } elseif (!in_array($_POST['gender'], ['male', 'female'])) {
        setcookie('gender_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    }
    setcookie('gender_value', $_POST['gender'] ?? '', time() + 365 * 24 * 60 * 60);
    
    // Проверка языков
    if (empty($_POST['languages']) || !is_array($_POST['languages'])) {
        setcookie('languages_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        $allowed_langs = ['pascal','c','cpp','javascript','php','python','java','haskell','clojure','prolog','scala','go'];
        foreach ($_POST['languages'] as $lang) {
            if (!in_array($lang, $allowed_langs)) {
                setcookie('languages_error', '1', time() + 24 * 60 * 60);
                $errors = TRUE;
                break;
            }
        }
    }
    // Сохраняем языки как строку через запятую
    if (!empty($_POST['languages']) && is_array($_POST['languages'])) {
        setcookie('languages_value', implode(',', $_POST['languages']), time() + 365 * 24 * 60 * 60);
    }
    
    // Проверка биографии
    if (empty($_POST['message'])) {
        setcookie('message_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        $message = $_POST['message'];
        if (strlen($message) < 4) {
            setcookie('message_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        } elseif (strlen($message) > 65535) {
            setcookie('message_error', '1', time() + 24 * 60 * 60);
            $errors = TRUE;
        }
    }
    setcookie('message_value', $_POST['message'], time() + 365 * 24 * 60 * 60);
    
    // Проверка чекбокса
    if (!isset($_POST['contract']) || $_POST['contract'] !== 'on') {
        setcookie('contract_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    }
    setcookie('contract_value', isset($_POST['contract']) ? '1' : '', time() + 365 * 24 * 60 * 60);
    
    if ($errors) {
        header('Location: index.php');
        exit();
    }
    
    // Удаляем все куки с ошибками
    setcookie('fullName_error', '', 100000);
    setcookie('email_error', '', 100000);
    setcookie('phone_error', '', 100000);
    setcookie('birthdate_error', '', 100000);
    setcookie('gender_error', '', 100000);
    setcookie('languages_error', '', 100000);
    setcookie('message_error', '', 100000);
    setcookie('contract_error', '', 100000);
    
    // Сохранение в БД (как в прошлой лабе)
    $user = 'u82278';
    $pass = '3700374';
    $db = new PDO('mysql:host=localhost;dbname=u82278', $user, $pass,
        [PDO::ATTR_PERSISTENT => true, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    try {
        $db->beginTransaction();
        
        $stmt = $db->prepare("INSERT INTO application (fio, phone, email, birth_date, gender, bio, contract) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['fullName'],
            $_POST['phone'] ?? '',
            $_POST['email'],
            $_POST['birthdate'],
            $_POST['gender'],
            $_POST['message'],
            isset($_POST['contract']) && $_POST['contract'] === 'on' ? 1 : 0
        ]);
        
        $app_id = $db->lastInsertId();
        
        $lang_map = [];
        $stmt = $db->query("SELECT id, code FROM languages");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lang_map[$row['code']] = $row['id'];
        }
        
        $stmt = $db->prepare("INSERT INTO app_languages (app_id, lang_id) VALUES (?, ?)");
        foreach ($_POST['languages'] as $lang) {
            if (isset($lang_map[$lang])) {
                $stmt->execute([$app_id, $lang_map[$lang]]);
            }
        }
        
        $db->commit();
        
        setcookie('save', '1');
        header('Location: index.php');
        exit();
        
    } catch(PDOException $e) {
        $db->rollBack();
        print('Ошибка базы данных: ' . $e->getMessage());
        exit();
    }
}
