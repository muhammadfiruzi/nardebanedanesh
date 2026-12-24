<?php
require __DIR__.'/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('index.php');
verify_csrf();

$fullName = trim((string)($_POST['full_name'] ?? ''));
$mobile = preg_replace('/[\s\-]/u', '', (string)($_POST['mobile'] ?? ''));
$studentNumber = trim((string)($_POST['student_number'] ?? ''));

if (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 150 ||
    !preg_match('/^[0-9۰-۹٠-٩+]{10,15}$/u', $mobile) ||
    mb_strlen($studentNumber) < 1 || mb_strlen($studentNumber) > 40) {
    exit('اطلاعات واردشده معتبر نیست. <a href="index.php">بازگشت</a>');
}

// بررسی رایگان بودن دانش‌آموز
$check = $pdo->prepare("
    SELECT student_number
    FROM free_students
    WHERE student_number = ?
    AND is_active = 1
    LIMIT 1
");

$check->execute([$studentNumber]);

if ($check->fetch()) {

    // ثبت سفارش رایگان
    $insert = $pdo->prepare("
        INSERT INTO exam_orders
        (full_name, mobile, student_number, amount_rial, payment_status, paid_at)
        VALUES (?, ?, ?, 0, 'paid', NOW())
    ");

    $insert->execute([
        $fullName,
        $mobile,
        $studentNumber
    ]);

    $orderId = (int)$pdo->lastInsertId();

    $_SESSION['order_id'] = $orderId;

    redirect('exam.php');
}

$insert = $pdo->prepare("INSERT INTO exam_orders (full_name,mobile,student_number,amount_rial) VALUES (?,?,?,?)");
$insert->execute([$fullName,$mobile,$studentNumber,$config['amount_rial']]);
$orderId = (int)$pdo->lastInsertId();

$payload = [
    'merchant' => $config['zibal_merchant'],
    'amount' => (int)$config['amount_rial'],
    'callbackUrl' => rtrim($config['base_url'],'/').'/callback.php',
    'description' => 'هزینه شرکت در آزمون نردبان دانش',
    'orderId' => (string)$orderId,
];
$ch = curl_init('https://gateway.zibal.ir/v1/request');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 25,
]);
$response = curl_exec($ch);
$curlError = curl_error($ch);
curl_close($ch);
$data = $response ? json_decode($response, true) : null;

if (!$data || !isset($data['result']) || (int)$data['result'] !== 100 || empty($data['trackId'])) {
    $pdo->prepare("UPDATE exam_orders SET payment_status='failed' WHERE id=?")->execute([$orderId]);
    exit('در ایجاد پرداخت مشکلی پیش آمد. لطفاً بعداً دوباره تلاش کنید. '.h($curlError));
}
$trackId = (string)$data['trackId'];
$pdo->prepare("UPDATE exam_orders SET track_id=? WHERE id=?")->execute([$trackId,$orderId]);
$_SESSION['order_id'] = $orderId;
header('Location: https://gateway.zibal.ir/start/'.$trackId);
exit;
