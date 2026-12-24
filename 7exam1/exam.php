<?php
require __DIR__.'/bootstrap.php';
// جلوگیری از ذخیره صفحه آزمون در حافظه مرورگر
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$order = current_order($pdo);
if (!$order || $order['payment_status'] !== 'paid') redirect('index.php');
if ($order['score'] !== null) redirect('result.php');
$questions = require __DIR__.'/questions.php';
$total = count($questions);
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>آزمون | نردبان دانش</title>
<link rel="stylesheet" href="assets/style.css">
<link rel="icon" href="assets/logo.webp">
<style>
.image-question { padding: 24px 0; border-bottom: 1px solid var(--line); }
.image-question-title { display:flex; align-items:center; gap:10px; margin:0 0 16px; font-size:16px; }
.image-question-title span { background:#f0edff; color:var(--purple); border-radius:9px; min-width:30px; height:30px; display:grid; place-items:center; font-size:14px; }
.image-question .question-image { margin: 0 0 18px; }
.image-question .question-image img { max-width:100%; max-height:none; width:auto; }
.option-buttons { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:10px; }
.option-button { position:relative; display:block; cursor:pointer; }
.option-button input { position:absolute; opacity:0; pointer-events:none; }
.option-button span { display:grid; place-items:center; min-height:52px; border:1px solid var(--line); border-radius:12px; font-weight:800; font-size:17px; background:#fff; transition:.15s; }
.option-button input:checked + span { border:2px solid var(--purple); color:var(--purple); background:#f5f2ff; box-shadow:0 0 0 3px #4425b812; }
.option-button input:focus-visible + span { outline:3px solid #a99aef; outline-offset:2px; }
@media(max-width:560px) { .option-buttons { grid-template-columns:repeat(4,minmax(0,1fr)); gap:7px; } .option-button span { min-height:48px; } }
</style>
</head>
<body>
<main class="wrap wide">
<header class="brand">
    <div class="logo">ن</div>
    <div><strong><a href="https://nardebanedanesh.ir" class="no-link-style">نردبان دانش</a></strong><small><?=h($config['exam_title'])?></small></div>
</header>
<section class="panel">
    <div class="exam-head">
        <div><span class="eyebrow">آزمون فعال</span><h1>موفق باشید، <?=h($order['full_name'])?></h1></div>
        <span class="count"><?=number_format($total)?> سؤال</span>
    </div>
    <form action="submit.php" method="post" id="examForm">
        <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
        <?php foreach ($questions as $i => $q): ?>
        <article class="image-question">
            <h2 class="image-question-title"><span><?=($i+1)?></span>سؤال <?=($i+1)?></h2>
            <div class="question-image">
                <img src="<?=h($q['image'])?>" alt="تصویر سؤال <?=($i+1)?>" loading="lazy">
            </div>
            <div class="option-buttons" role="radiogroup" aria-label="گزینه‌های سؤال <?=($i+1)?>">
                <?php for ($j=0; $j<4; $j++): ?>
                <label class="option-button">
                    <input type="radio" name="answers[<?=$i?>]" value="<?=$j?>">
                    <span><?=($j+1)?></span>
                </label>
                <?php endfor; ?>
            </div>
        </article>
        <?php endforeach; ?>
        <div class="submit-area">
            <p class="muted">پس از ثبت نهایی، امکان تغییر پاسخ‌ها وجود ندارد.</p>
            <button class="primary" type="submit" onclick="return confirm('آیا از ثبت نهایی پاسخ‌ها مطمئن هستید؟')">پایان آزمون و مشاهده کارنامه</button>
        </div>
    </form>
</section> <footer><p class="tiny">برای دریافت راهنمایی، رفع مشکلات و پیشنهاد همکاری، از طریق آیدی @nardebane1danesh در تلگرام، شاد یا روبیکا با پشتیبان وبسایت در ارتباط باشید.</p><a href="https://nardebanedanesh.ir" class="no-link-style">© نردبان دانش</a></footer> </main>
<script>
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        window.location.replace('result.php');
    }
});
</script>
</body> </html>