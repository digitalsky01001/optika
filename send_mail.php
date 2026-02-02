<?php
session_start();

// Configuration
$botToken = "8445282382:AAFBxn8_FQVUtiQBR24Ybq4KClmDMkUqXzg";
$chatId = "462433860";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = strip_tags(trim($_POST["name"]));
    $phone = strip_tags(trim($_POST["phone"]));
    $message = strip_tags(trim($_POST["message"]));
    
    // 1. Basic Empty Check
    if (empty($name) || empty($phone)) {
        $_SESSION['error'] = "Пожалуйста, заполните обязательные поля.";
        header("Location: contact.php");
        exit;
    }

    // 2. Robust Name Validation (Letters, spaces, hyphens only)
    if (!preg_match("/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u", $name)) {
        $_SESSION['error'] = "Имя может содержать только буквы, пробелы и дефис.";
        header("Location: contact.php");
        exit;
    }

    // 3. Robust Phone Validation (Digits only, length check)
    $cleanPhone = preg_replace('/\D/', '', $phone);
    if (strlen($cleanPhone) < 11) {
        $_SESSION['error'] = "Некорректный формат телефона. Введите полный номер.";
        header("Location: contact.php");
        exit;
    }

    // Prepare Message
    $txt = "<b>🔔 Новая заявка с сайта Optika</b>\n\n";
    $txt .= "👤 <b>Имя:</b> " . $name . "\n";
    $txt .= "📞 <b>Телефон:</b> " . $phone . "\n";
    if (!empty($message)) {
        $txt .= "📝 <b>Сообщение:</b> " . $message . "\n";
    }
    $txt .= "\n<i>Дата: " . date("d.m.Y H:i") . "</i>";

    // Send to Telegram
    $website = "https://api.telegram.org/bot" . $botToken;
    $params = [
        'chat_id' => $chatId,
        'text' => $txt,
        'parse_mode' => 'HTML'
    ];

    $ch = curl_init($website . '/sendMessage');
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($result && !$error) {
        $json = json_decode($result, true);
        if ($json['ok']) {
            $_SESSION['success'] = "Спасибо! Ваша заявка успешно отправлена.";
        } else {
            $_SESSION['error'] = "Ошибка отправки в Telegram: " . $json['description'];
        }
    } else {
        $_SESSION['error'] = "Ошибка соединения: " . $error;
    }
    
    header("Location: contact.php");
    exit;

} else {
    header("Location: contact.php");
    exit;
}
?>
