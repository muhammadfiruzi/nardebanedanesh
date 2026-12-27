<?php require __DIR__.'/bootstrap.php'; ?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=h($config['exam_title'])?></title>
<link rel="stylesheet" href="assets/style.css">
<link rel="icon" href="assets/logo.webp">
</head>
<body>
<main class="wrap">
<header class="brand">
    <div class="logo">ن</div>
    <div><strong><a href="https://nardebanedanesh.ir" class="no-link-style">نردبان دانش</a></strong><small>بستری برای برگزاری امن آزمون‌ها</small></div>
</header>
<section class="panel">
    <span class="eyebrow">آزمون آنلاین</span>
    <h1><?=h($config['exam_title'])?></h1>
    <p class="muted">برای شرکت در آزمون، مشخصات خود را وارد کنید.</p>
    <form action="create_payment.php" method="post" class="form">
        <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
        <label>نام و نام خانوادگی<input name="full_name" required maxlength="150" autocomplete="name" placeholder="مثلاً علی رضایی"></label>
        <label>شماره همراه<input name="mobile" required inputmode="tel" maxlength="20" placeholder="۰۹۱۲۱۲۳۴۵۶۷"></label>
        <label>رمز<input name="student_number" required maxlength="40" placeholder="یک رمز دلخواه که یادتان بماند"></label>
        <button class="primary" type="submit">پرداخت و شروع آزمون</button>
        <div class="notice">
            <strong>هزینه شرکت در آزمون: <?=number_format((int)$config['amount_rial'] / 10)?> تومان</strong>
            <span>پس از پرداخت موفق، به صفحه آزمون منتقل می‌شوید.</span>
        </div>
    </form>
</section> <p class="tiny" align="center">برای دریافت راهنمایی، رفع مشکلات و پیشنهاد همکاری، از طریق آیدی @nardebane1danesh در تلگرام، شاد یا روبیکا با پشتیبان وبسایت در ارتباط باشید.</p> <footer><a href="https://nardebanedanesh.ir" class="no-link-style">© نردبان دانش</a></footer> </main> </body> </html>