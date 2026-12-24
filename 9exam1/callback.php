<?php
require __DIR__.'/bootstrap.php';

$trackId = (string)($_GET['trackId'] ?? '');
$success = (string)($_GET['success'] ?? '0');
if ($trackId === '') exit('شناسه پرداخت دریافت نشد.');

$q = $pdo->prepare('SELECT * FROM exam_orders WHERE track_id=? LIMIT 1');
$q->execute([$trackId]);
$order = $q->fetch();
if (!$order) exit('سفارش پیدا نشد.');

if ($order['payment_status'] === 'paid') {
    $_SESSION['order_id'] = (int)$order['id'];
    redirect('exam.php');
}
if ($success !== '1') {
    $pdo->prepare("UPDATE exam_orders SET payment_status='failed' WHERE id=? AND payment_status='pending'")->execute([$order['id']]);
    exit('پرداخت انجام نشد یا توسط شما لغو شد. <a href="index.php">بازگشت</a>');
}

// نتیجه برگشت مرورگر قابل اعتماد نیست؛ تأیید نهایی حتماً از سرور به زیبال ارسال می‌شود.
$payload = ['merchant'=>$config['zibal_merchant'], 'trackId'=>(int)$trackId];
$ch = curl_init('https://gateway.zibal.ir/v1/verify');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT => 25,
]);
$response = curl_exec($ch);
curl_close($ch);
$data = $response ? json_decode($response, true) : null;

if ($data && isset($data['result']) && (int)$data['result'] === 100
    && isset($data['amount']) && (int)$data['amount'] === (int)$order['amount_rial']) {
    $pdo->prepare("UPDATE exam_orders SET payment_status='paid', paid_at=NOW() WHERE id=? AND payment_status='pending'")
        ->execute([$order['id']]);
    $_SESSION['order_id'] = (int)$order['id'];
    redirect('exam.php');
}
$pdo->prepare("UPDATE exam_orders SET payment_status='failed' WHERE id=? AND payment_status='pending'")->execute([$order['id']]);
exit('تأیید پرداخت از طرف درگاه انجام نشد. اگر مبلغ از حساب شما کسر شده، با پشتیبانی تماس بگیرید.');
