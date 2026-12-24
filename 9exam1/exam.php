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
?>
<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>آزمون | نردبان دانش</title><link rel="stylesheet" href="assets/style.css"><link rel="icon" href="assets/logo.webp"></head><body>
<main class="wrap wide"><header class="brand"><div class="logo">ن</div><div><strong><a href="https://nardebanedanesh.ir" class="no-link-style">نردبان دانش</a></strong><small><?=h($config['exam_title'])?></small></div></header>
<section class="panel"><div class="exam-head"><div><span class="eyebrow">آزمون فعال</span><h1>موفق باشید، <?=h($order['full_name'])?></h1></div><span class="count">۲۰ سؤال</span></div>
<form action="submit.php" method="post" id="examForm"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>">

<?php foreach($questions as $i=>$q): ?>
<article class="question">
<h2><span><?=($i+1)?></span><?=$q['text']?></h2>
<?php if (!empty($q['image'])): ?>
<div class="question-image">
    <img src="<?=h($q['image'])?>" alt="تصویر سؤال <?=($i+1)?>">
</div>
<?php endif; ?>

<?php if(isset($q['math'])): ?><div class="fraction"><span><?=h($q['math'][0])?></span><i></i><span><?=h($q['math'][1] ?? '')?></span></div><?php endif; ?>

<div class="choices">
<?php foreach($q['choices'] as $j=>$choice): ?>
<label class="choice">
<input type="radio" name="answers[<?=$i?>]" value="<?=$j?>">


<?php if (is_array($choice) && isset($choice['fraction'])): ?>

    <span class="choice-math" dir="ltr">

        <span class="fraction choice-fraction">
            <span><?=h($choice['fraction'][0])?></span>
            <i></i>
            <span><?=h($choice['fraction'][1])?></span>
        </span>

        <?php if (isset($choice['operator'], $choice['second_fraction'])): ?>

            <span><?=h($choice['operator'])?></span>

            <span class="fraction choice-fraction">
                <span><?=h($choice['second_fraction'][0])?></span>
                <i></i>
                <span><?=h($choice['second_fraction'][1])?></span>
            </span>

        <?php endif; ?>

    </span>

<?php else: ?>
    <span><?=h($choice)?></span>
<?php endif; ?>


</label>
<?php endforeach; ?>
</div>

</article><?php endforeach; ?>
<div class="submit-area"><p class="muted">پس از ثبت نهایی، امکان تغییر پاسخ‌ها وجود ندارد.</p><button class="primary" type="submit" onclick="return confirm('آیا از ثبت نهایی پاسخ‌ها مطمئن هستید؟')">پایان آزمون و مشاهده کارنامه</button></div>
</form></section><footer><br> <p class="tiny" align="center">برای دریافت راهنمایی، رفع مشکلات و پیشنهاد همکاری، از طریق آیدی @nardebane1danesh در تلگرام، شاد یا روبیکا با پشتیبان وبسایت در ارتباط باشید.</p> <footer><a href="https://nardebanedanesh.ir" class="no-link-style">© نردبان دانش</a></footer></footer></main>
<script>
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        window.location.replace('result.php');
    }
});
</script>
</body></html>