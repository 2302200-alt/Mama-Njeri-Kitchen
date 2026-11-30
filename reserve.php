<?php
declare(strict_types=1);
session_start();

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../html/index.html#reservation');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$date = trim($_POST['date'] ?? '');
$guests = filter_input(INPUT_POST, 'guests', FILTER_VALIDATE_INT);
$meal = trim($_POST['meal'] ?? '');
$requests = trim($_POST['requests'] ?? '');

$errors = [];
if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Enter a valid name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^(\\+254|0)[17][0-9]{8}$/', $phone)) $errors[] = 'Enter a valid Kenyan telephone number.';
$dateObject = DateTime::createFromFormat('Y-m-d', $date);
if (!$dateObject || $dateObject->format('Y-m-d') !== $date || $date < date('Y-m-d')) $errors[] = 'Choose a valid reservation date (today or later).';
if ($guests === false || $guests === null || $guests < 1 || $guests > 30) $errors[] = 'Guest count must be between 1 and 30.';
if (strlen($meal) > 80 || strlen($requests) > 1000) $errors[] = 'One of the fields is too long.';

if ($errors) {
    http_response_code(400);
    echo page('Reservation not submitted', '<h1>Please check your details</h1><ul><li>' . implode('</li><li>', array_map('e', $errors)) . '</li></ul><p><a href="../html/index.html#reservation">Return to the form</a></p>');
    exit;
}

try {
    require __DIR__ . '/db.php';
    $sql = 'INSERT INTO reservations (full_name, email, phone, reservation_date, guests, preferred_meal, special_requests)
            VALUES (:name, :email, :phone, :reservation_date, :guests, :meal, :requests)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name, ':email' => $email, ':phone' => $phone,
        ':reservation_date' => $date, ':guests' => $guests,
        ':meal' => $meal ?: null, ':requests' => $requests ?: null
    ]);
  echo page('Reservation received', '<h1>Thank you, ' . e($name) . '!</h1><p>Your reservation request has been received. Our team will contact you to confirm it.</p><p><a href="../html/index.html">Return to Mama Njeri Kitchen</a></p>');
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    echo page('System temporarily unavailable', '<h1>We could not save your reservation</h1><p>Please try again later or contact the restaurant directly.</p><p><a href="../html/index.html#reservation">Return to the reservation form</a></p>');
}

function page(string $title, string $body): string {
    return '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' .
        e($title) . '</title><style>body{font:16px Arial,sans-serif;background:#fff8ea;color:#302b25;padding:40px;line-height:1.6}main{max-width:650px;margin:8vh auto;background:white;padding:32px;border-radius:8px}h1{color:#263d2c}a{color:#263d2c;font-weight:bold}</style></head><body><main>' . $body . '</main></body></html>';
}
