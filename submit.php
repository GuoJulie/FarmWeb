<?php
session_start();

$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'zh';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    $errors = [];

    if (empty($name)) {
        $errors[] = $lang === 'zh' ? '请输入您的姓名' : 'Please enter your name';
    }

    if (empty($email)) {
        $errors[] = $lang === 'zh' ? '请输入电子邮箱' : 'Please enter your email';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = $lang === 'zh' ? '请输入有效的电子邮箱' : 'Please enter a valid email';
    }

    if (empty($message)) {
        $errors[] = $lang === 'zh' ? '请输入留言内容' : 'Please enter your message';
    }

    if (empty($errors)) {
        $to = 'info@farmweb.com';
        $subject = $lang === 'zh' ? '新的联系表单提交' : 'New Contact Form Submission';
        
        $emailContent = "
        <html>
        <head>
            <title>{$subject}</title>
        </head>
        <body>
            <h2>{$subject}</h2>
            <p><strong>姓名:</strong> {$name}</p>
            <p><strong>邮箱:</strong> {$email}</p>
            <p><strong>电话:</strong> {$phone}</p>
            <p><strong>留言:</strong><br>{$message}</p>
        </body>
        </html>
        ";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: {$name} <{$email}>" . "\r\n";
        $headers .= "Reply-To: {$email}" . "\r\n";

        $emailSent = mail($to, $subject, $emailContent, $headers);

        $successMessage = $lang === 'zh' ? '消息已发送成功！我们会尽快与您联系。' : 'Message sent successfully! We will contact you soon.';
        $_SESSION['form_success'] = $successMessage;
        
        header('Location: index.php?lang=' . $lang . '#contact');
        exit;
    } else {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        
        header('Location: index.php?lang=' . $lang . '#contact');
        exit;
    }
} else {
    header('Location: index.php?lang=' . $lang);
    exit;
}
