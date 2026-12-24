<?php
require __DIR__.'/bootstrap.php';
$order = current_order($pdo);
if (!$order || $order['payment_status'] !== 'paid' || $order['score'] === null) redirect('index.php');

$questions = require __DIR__.'/questions.php';
$answers = json_decode($order['answers_data'] ?? '{}', true);
if (!is_array($answers)) $answers = [];

$total = count($questions);
$score = (int)$order['score'];
$percent = $total > 0 ? (int)round(($score / $total) * 100) : 0;
$unanswered = 0;
foreach ($questions as $i => $q) if (!isset($answers[$i])) $unanswered++;
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>کارنامه آزمون</title>
<link rel="stylesheet" href="assets/style.css">
<link rel="icon" href="assets/logo.webp">
<style>
.result-score{--score-progress:<?=$percent?>%;display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:24px;max-width:680px;margin:28px auto;padding:24px;border:1px solid #e8e4f5;border-radius:22px;background:#f8f7ff}
.result-score-number{display:flex;align-items:baseline;gap:8px;color:#21105f}.result-score-number strong{font-size:clamp(3rem,9vw,5rem);line-height:1.2}.result-score-number span,.result-score-caption{color:var(--muted)}
.result-score-progress{height:9px;margin-top:14px;border-radius:20px;background:#e6e2f2;overflow:hidden}.result-score-progress span{display:block;width:var(--score-progress);height:100%;background:linear-gradient(90deg,#3b17b0,#7558e8)}
.result-score-percent{display:grid;place-items:center;width:108px;height:108px;border-radius:50%;background:conic-gradient(#5632c4 var(--score-progress),#e6e2f2 0);color:#35169a;position:relative;isolation:isolate}.result-score-percent:before{content:"";position:absolute;inset:7px;border-radius:50%;background:#fff;z-index:-1}.result-score-percent strong{font-size:1.6rem}
.result-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:22px 0}.result-grid div{display:grid;text-align:center;padding:14px;background:#f8f7fc;border-radius:13px}.result-grid small{color:var(--muted)}.result-grid strong{font-size:24px}
.review-question{padding:22px 0;border-bottom:1px solid var(--line)}.review-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.review-heading h2{display:flex;gap:10px;align-items:center}.review-heading h2 span{background:#f0edff;color:var(--purple);border-radius:9px;min-width:30px;height:30px;display:grid;place-items:center;font-size:14px}
.answer-status{border-radius:20px;padding:4px 11px;font-size:12px;font-weight:700}.correct-status{color:#168044;background:#e8f8ee}.wrong-status{color:#c52d36;background:#fff0f0}.unanswered{color:#777;background:#f0f0f0}
.review-options{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:9px;margin-top:14px}.review-option{display:flex;align-items:center;justify-content:center;gap:7px;min-height:45px;border:1px solid var(--line);border-radius:11px;font-weight:700}.review-correct{border-color:#24a45a;background:#eaf8ef;color:#176b38}.review-wrong{border-color:#e04b50;background:#fff0f0;color:#b72e35}
@media(max-width:560px){.result-score{padding:17px;gap:10px}.result-score-percent{width:82px;height:82px}.result-grid{gap:6px}.review-options{gap:6px}.review-option{font-size:13px}}
</style>
</head>
<body>
<main class="wrap wide">
<header class="brand"><div class="logo">ن</div><div><strong><a href="https://nardebanedanesh.ir" class="no-link-style">نردبان دانش</a></strong><small>کارنامه آزمون</small></div></header>
<section class="panel">
    <span class="eyebrow">کارنامه نهایی</span>
    <h1><?=h($order['full_name'])?></h1>
    <p class="muted">رمز/شماره دانش‌آموزی: <?=h($order['student_number'])?></p>
    <div class="result-score">
        <div><span class="eyebrow">نمره نهایی شما</span><div class="result-score-number"><strong><?=$score?></strong><span>از <?=$total?> سؤال</span></div><div class="result-score-progress"><span></span></div><small class="result-score-caption">تعداد پاسخ‌های صحیح از کل سؤال‌ها</small></div>
        <div class="result-score-percent"><strong><?=$percent?>٪</strong></div>
    </div>
    <h2>آزمون به پایان رسید</h2>
    <div class="result-grid">
        <div><small>تعداد سؤال</small><strong><?=$total?></strong></div>
        <div><small>پاسخ صحیح</small><strong><?=$score?></strong></div>
        <div><small>بی‌پاسخ</small><strong><?=$unanswered?></strong></div>
    </div>
    <p class="muted">در بررسی هر سؤال، گزینه صحیح با رنگ سبز و گزینه اشتباه انتخاب‌شده با رنگ قرمز مشخص شده است.</p>
</section>
<section class="panel review-panel">
    <h2>بررسی پاسخ‌ها</h2>
    <?php foreach ($questions as $i => $q):
        $correct = (int)$q['answer'];
        $selected = $answers[$i] ?? null;
        $isUnanswered = $selected === null;
        $isCorrect = !$isUnanswered && (int)$selected === $correct;
    ?>
    <article class="review-question">
        <div class="review-heading">
            <h2><span><?=($i+1)?></span>سؤال <?=($i+1)?></h2>
            <?php if ($isUnanswered): ?><span class="answer-status unanswered">بی‌پاسخ</span>
            <?php elseif ($isCorrect): ?><span class="answer-status correct-status">پاسخ صحیح</span>
            <?php else: ?><span class="answer-status wrong-status">پاسخ نادرست</span><?php endif; ?>
        </div>
        <div class="question-image"><img src="<?=h($q['image'])?>" alt="تصویر سؤال <?=($i+1)?>" loading="lazy"></div>
        <div class="review-options">
            <?php for ($j=0; $j<4; $j++):
                $class = $j === $correct ? 'review-correct' : ((!$isUnanswered && $j === (int)$selected) ? 'review-wrong' : '');
            ?>
            <div class="review-option <?=$class?>">گزینه <?=($j+1)?><?php if ($j === $correct): ?> ✓<?php elseif (!$isUnanswered && $j === (int)$selected): ?> ✕<?php endif; ?></div>
            <?php endfor; ?>
        </div>
    </article>
    <?php endforeach; ?>
</section> <footer><p class="tiny">برای دریافت راهنمایی، رفع مشکلات و پیشنهاد همکاری، از طریق آیدی @nardebane1danesh در تلگرام، شاد یا روبیکا با پشتیبان وبسایت در ارتباط باشید.</p><a href="https://nardebanedanesh.ir" class="no-link-style">© نردبان دانش</a></footer> </main> </body> </html>
