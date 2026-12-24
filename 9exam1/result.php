<?php
require __DIR__.'/bootstrap.php';

$order = current_order($pdo);

if (
    !$order ||
    $order['payment_status'] !== 'paid' ||
    $order['score'] === null
) {
    redirect('index.php');
}

$questions = require __DIR__.'/questions.php';

$answers = json_decode(
    $order['answers_data'] ?? '{}',
    true
);

if (!is_array($answers)) {
    $answers = [];
}

$total = count($questions);
$score = (int)$order['score'];
$percent = $total > 0 ? (int)round(($score / $total) * 100) : 0;

$unanswered = 0;

foreach ($questions as $i => $q) {
    if (!isset($answers[$i])) {
        $unanswered++;
    }
}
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
/* طراحی اختصاصی بخش نمره؛ مستقل از استایل سایر قسمت‌های سایت */
.result-score {
    --score-progress: <?=$percent?>%;
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: 28px;
    max-width: 680px;
    margin: 30px auto 34px;
    padding: 28px 32px;
    overflow: hidden;
    border: 1px solid rgba(59, 23, 176, .12);
    border-radius: 24px;
    background: linear-gradient(135deg, #f8f7ff 0%, #fff 58%, #f0edff 100%);
    box-shadow: 0 14px 36px rgba(30, 20, 90, .08);
    text-align: right;
}
.result-score::before {
    content: "";
    position: absolute;
    width: 190px;
    height: 190px;
    left: -75px;
    top: -105px;
    border-radius: 50%;
    background: rgba(91, 62, 190, .07);
}
.result-score-info { position: relative; z-index: 1; min-width: 0; }
.result-score-label {
    display: block;
    margin-bottom: 8px;
    color: #625b7d;
    font-size: .95rem;
    font-weight: 700;
}
.result-score-number {
    display: flex;
    align-items: baseline;
    flex-wrap: wrap;
    gap: 9px;
    color: #21105f;
    line-height: 1.15;
}
.result-score-number strong {
    font-size: clamp(3.2rem, 9vw, 5rem);
    font-weight: 900;
    letter-spacing: -3px;
    font-variant-numeric: tabular-nums;
}
.result-score-number span {
    color: #77718d;
    font-size: 1.05rem;
    font-weight: 600;
}
.result-score-progress {
    height: 10px;
    margin-top: 20px;
    overflow: hidden;
    border-radius: 20px;
    background: #e6e2f2;
}
.result-score-progress span {
    display: block;
    width: var(--score-progress);
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, #3b17b0, #7558e8);
    transition: width .5s ease;
}
.result-score-caption {
    display: block;
    margin-top: 9px;
    color: #77718d;
    font-size: .82rem;
}
.result-score-percent {
    position: relative;
    z-index: 1;
    display: grid;
    place-items: center;
    flex: 0 0 116px;
    width: 116px;
    height: 116px;
    border: 0;
    border-radius: 50%;
    background: conic-gradient(#5632c4 var(--score-progress), rgba(91, 62, 190, .13) 0);
    isolation: isolate;
    color: #35169a;
    box-shadow: 0 8px 22px rgba(59, 23, 176, .10);
}
.result-score-percent::before {
    content: "";
    position: absolute;
    inset: 7px;
    z-index: -1;
    border-radius: 50%;
    background: #fff;
}
.result-score-percent strong {
    font-size: 1.85rem;
    font-weight: 900;
    line-height: 1;
    font-variant-numeric: tabular-nums;
}
.result-score-percent small {
    margin-top: -20px;
    color: #77718d;
    font-size: .75rem;
    font-weight: 700;
}
@media (max-width: 520px) {
    .result-score {
        gap: 14px;
        margin: 22px auto 28px;
        padding: 22px 18px;
        border-radius: 20px;
    }
    .result-score-percent {
        flex-basis: 88px;
        width: 88px;
        height: 88px;
        border-width: 6px;
    }
    .result-score-percent strong { font-size: 1.45rem; }
    .result-score-percent small { margin-top: -15px; font-size: .68rem; }
    .result-score-number strong { font-size: clamp(2.7rem, 13vw, 4rem); }
}
@media (max-width: 350px) {
    .result-score { grid-template-columns: 1fr; text-align: center; }
    .result-score-percent { margin: 0 auto; }
}
</style>
</head>

<body>
<main class="wrap wide">

<header class="brand">
    <div class="logo">ن</div>
    <div>
        <strong>
            <a href="https://nardebanedanesh.ir" class="no-link-style">
                نردبان دانش
            </a>
        </strong>
        <small>کارنامه آزمون</small>
    </div>
</header>

<section class="panel result">

    <span class="eyebrow">کارنامه نهایی</span>

    <h1><?=h($order['full_name'])?></h1>

    <p class="muted">
        شماره دانش‌آموزی:
        <?=h($order['student_number'])?>
    </p>

    <div class="result-score" role="group" aria-label="نمره نهایی آزمون">
        <div class="result-score-info">
            <span class="result-score-label">نمره نهایی شما</span>
            <div class="result-score-number">
                <strong><?=$score?></strong>
                <span>از <?=$total?> سؤال</span>
            </div>
            <div class="result-score-progress"
                 role="progressbar"
                 aria-label="درصد پاسخ‌های صحیح"
                 aria-valuemin="0"
                 aria-valuemax="100"
                 aria-valuenow="<?=$percent?>">
                <span></span>
            </div>
            <small class="result-score-caption">تعداد پاسخ‌های صحیح از کل سؤال‌ها</small>
        </div>
        <div class="result-score-percent" aria-label="درصد پاسخ صحیح: <?=$percent?> درصد">
            <strong><?=$percent?>٪</strong>
            <small>درصد پاسخ صحیح</small>
        </div>
    </div>

    <h2>آزمون به پایان رسید</h2>

    <div class="result-grid">

        <div>
            <small>تعداد سؤال</small>
            <strong><?=$total?></strong>
        </div>

        <div>
            <small>پاسخ صحیح</small>
            <strong><?=$score?></strong>
        </div>

        <div>
            <small>بی‌پاسخ</small>
            <strong><?=$unanswered?></strong>
        </div>

    </div>

    <p class="muted review-guide">
        پاسخ صحیح با رنگ سبز و پاسخ اشتباه انتخاب‌شده با رنگ قرمز مشخص شده است.
    </p>

</section>

<section class="panel review-panel">

    <h2>بررسی پاسخ‌ها</h2>

    <?php foreach ($questions as $i => $q):

        $correct = (int)$q['answer'];

        $selected = $answers[$i] ?? null;

        $isUnanswered = $selected === null;

        $isCorrect = !$isUnanswered && (int)$selected === $correct;

    ?>

    <article class="question review-question">

        <div class="review-heading">

            <h2>
                <span><?=($i+1)?></span>
                <?=h($q['text'])?>
            </h2>

            <?php if ($isUnanswered): ?>
                <span class="answer-status unanswered">
                    بی‌پاسخ
                </span>

            <?php elseif ($isCorrect): ?>
                <span class="answer-status correct-status">
                    پاسخ صحیح
                </span>

            <?php else: ?>
                <span class="answer-status wrong-status">
                    پاسخ نادرست
                </span>
            <?php endif; ?>

        </div>

        <?php if (!empty($q['image'])): ?>
            <div class="question-image">
                <img src="<?=h($q['image'])?>"
                     alt="تصویر سؤال <?=($i+1)?>">
            </div>
        <?php endif; ?>

        <?php if (isset($q['math'])): ?>
            <div class="fraction">
                <span><?=h($q['math'][0])?></span>
                <i></i>
                <span><?=h($q['math'][1] ?? '')?></span>
            </div>
        <?php endif; ?>

        <div class="choices">

        <?php foreach ($q['choices'] as $j => $choice):

            $class = '';

            if ($j === $correct) {
                $class = 'review-correct';
            } elseif (
                !$isUnanswered &&
                $j === (int)$selected
            ) {
                $class = 'review-wrong';
            }

        ?>

            <div class="choice review-choice <?=$class?>">

                <span class="choice-number">
                    <?=($j+1)?>
                </span>

                <?php if (
                    is_array($choice) &&
                    isset($choice['fraction'])
                ): ?>

                    <span class="choice-math" dir="ltr">

                        <span class="fraction choice-fraction">
                            <span><?=h($choice['fraction'][0])?></span>
                            <i></i>
                            <span><?=h($choice['fraction'][1])?></span>
                        </span>

                        <?php if (
                            isset($choice['operator']) &&
                            isset($choice['second_fraction'])
                        ): ?>

                            <span><?=h($choice['operator'])?></span>

                            <span class="fraction choice-fraction">
                                <span><?=h($choice['second_fraction'][0])?></span>
                                <i></i>
                                <span><?=h($choice['second_fraction'][1])?></span>
                            </span>

                        <?php endif; ?>

                    </span>

                <?php else: ?>

                    <span><?=h((string)$choice)?></span>

                <?php endif; ?>

                <?php if ($j === $correct): ?>
                    <span class="review-symbol">✓</span>

                <?php elseif (
                    !$isUnanswered &&
                    $j === (int)$selected
                ): ?>
                    <span class="review-symbol">✕</span>
                <?php endif; ?>

            </div>

        <?php endforeach; ?>

        </div>

    </article>

    <?php endforeach; ?>

</section>

<footer>
<p class="tiny" align="center">برای دریافت راهنمایی یا همکاری، از طریق آیدی @nardebane1danesh در تلگرام، روبیکا یا شاد با پشتیبانی نردبان دانش در ارتباط باشید.</p> <footer><a href="https://nardebanedanesh.ir" class="no-link-style"> <a href="https://nardebanedanesh.ir" class="no-link-style"> © نردبان دانش </a>
</footer>

</main>
</body>
</html>