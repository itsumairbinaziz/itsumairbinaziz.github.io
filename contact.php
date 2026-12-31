<?php
// Muhammad Umair portfolio — contact form handler
$to = 'itsumairbinaziz@adtaxify.com';
$back = 'index.html';

function redirect($ok) {
    global $back;
    header('Location: ' . $back . '?sent=' . ($ok ? '1' : '0') . '#contact');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(false);

// Spam protection: honeypot field must stay empty
if (!empty($_POST['website'])) redirect(true); // silently drop bots

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validation
if ($name === '' || mb_strlen($name) > 100) redirect(false);
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) redirect(false);
if ($message === '' || mb_strlen($message) > 5000) redirect(false);
// Header-injection guard
if (preg_match('/[\r\n]/', $name . $email)) redirect(false);
// Basic spam checks: too many links
if (substr_count(strtolower($message), 'http') > 3) redirect(false);

$subject = 'Portfolio message from ' . $name;
$body = "Name: $name\nEmail: $email\n\nMessage:\n$message\n";
$headers = "From: Portfolio <no-reply@itsumairbinaziz.adtaxify.com>\r\n"
         . "Reply-To: $email\r\n"
         . "Content-Type: text/plain; charset=UTF-8\r\n";

redirect(mail($to, $subject, $body, $headers));
