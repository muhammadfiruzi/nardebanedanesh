<?php
require __DIR__.'/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('exam.php');

verify_csrf();

$order = current_order($pdo);

if (!$order || $order['payment_status'] !== 'paid') {
    redirect('index.php');
}

if ($order['score'] !== null) {
    redirect('result.php');
}

$questions = require __DIR__.'/questions.php';
$answers = $_POST['answers'] ?? [];

if (!is_array($answers)) {
    exit('پاسخ‌ها معتبر نیستند.');
}

$score = 0;
$savedAnswers = [];

foreach ($questions as $i => $q) {

    // پاسخ‌نداده
    if (!isset($answers[$i]) || $answers[$i] === '') {
        $savedAnswers[$i] = null;
        continue;
    }

    // اعتبارسنجی پاسخ
    if (
        !is_scalar($answers[$i]) ||
        !ctype_digit((string)$answers[$i]) ||
        (int)$answers[$i] >= count($q['choices'])
    ) {
        exit('پاسخ‌ها معتبر نیستند.');
    }

    $selected = (int)$answers[$i];

    $savedAnswers[$i] = $selected;

    // محاسبه نمره
    if ($selected === (int)$q['answer']) {
        $score++;
    }
}

// ذخیره نمره و تمام پاسخ‌ها
$answerData = json_encode(
    $savedAnswers,
    JSON_UNESCAPED_UNICODE
);

$update = $pdo->prepare(
    'UPDATE exam_orders
     SET score = ?, answers_data = ?, completed_at = NOW()
     WHERE id = ?
     AND score IS NULL
     AND payment_status = "paid"'
);

$update->execute([
    $score,
    $answerData,
    (int)$order['id']
]);

redirect('result.php');
