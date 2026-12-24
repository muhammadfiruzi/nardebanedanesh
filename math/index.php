<?php
// برای افزودن آزمون جدید، یک مورد به ابتدای این آرایه اضافه کنید.
$exams = [
 ['title'=>'آزمون ریاضی نهم','grade'=>'پایه نهم','description'=>'آماده‌ای دانسته‌های ریاضی خودت را بسنجی؟','url'=>'/9exam1','number'=>'۰۹','theme'=>'purple'],
 ['title'=>'آزمون ریاضی هشتم','grade'=>'پایه هشتم','description'=>'آموخته‌های ریاضی خودت را در این آزمون بسنج.','url'=>'/8exam1','number'=>'۰۸','theme'=>'blue'],
 ['title'=>'آزمون ریاضی هفتم','grade'=>'پایه هفتم','description'=>'با آمادگی وارد آزمون ریاضی پایه هفتم شو.','url'=>'/7exam1','number'=>'۰۷','theme'=>'teal'],
];
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#09092f"><meta name="description" content="انتخاب و شرکت در آزمون‌های آنلاین نردبان دانش">
<title>آزمون‌های آنلاین | نردبان دانش</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
:root{--navy:#09092f;--purple:#4425b8;--ink:#20213a;--muted:#777991;--line:#e9e8f2;--bg:#f7f6fc}
*{box-sizing:border-box}body{margin:0;min-height:100vh;color:var(--ink);background:radial-gradient(ellipse at 85% 0%,#694edc19,transparent 34rem),radial-gradient(ellipse at 5% 45%,#3e9dca12,transparent 28rem),var(--bg);font-family:Vazirmatn,Tahoma,sans-serif;line-height:1.9}
a{color:inherit}.page{width:min(100% - 36px,1040px);margin:auto;padding:30px 0 24px}
.brand{display:flex;align-items:center;gap:12px;color:var(--navy);text-decoration:none;width:fit-content}.brand-mark{width:48px;height:48px;display:grid;place-items:center;color:#fff;font-size:25px;font-weight:900;border-radius:16px;background:linear-gradient(145deg,#6748df,#35158e);box-shadow:0 8px 20px #4425b82b}.brand-name{display:block;font-size:19px;font-weight:800;line-height:1.5}.brand-caption{display:block;color:var(--muted);font-size:11px}
.hero{text-align:center;padding:58px 0 34px}.eyebrow{display:inline-flex;align-items:center;gap:8px;padding:5px 13px;border:1px solid #e6e0ff;border-radius:30px;background:#f1edff;color:var(--purple);font-size:12px;font-weight:700}.eyebrow-dot{width:7px;height:7px;border-radius:50%;background:#6d50df}h1{margin:14px 0 8px;color:var(--navy);font-size:clamp(27px,5vw,39px);line-height:1.5;font-weight:900}.hero p{margin:0;color:var(--muted);font-size:14px}
.exam-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.exam-card{--accent:#6245d6;--soft:#f1edff;position:relative;display:flex;flex-direction:column;min-height:290px;padding:23px;overflow:hidden;background:#fff;border:1px solid var(--line);border-radius:22px;box-shadow:0 12px 35px #2019520b;transition:transform .22s,box-shadow .22s,border-color .22s}.exam-card:hover{transform:translateY(-5px);border-color:var(--accent);box-shadow:0 18px 42px #20195219}.exam-card.blue{--accent:#3475ce;--soft:#edf5ff}.exam-card.teal{--accent:#168c87;--soft:#eaf8f6}.card-top{display:flex;justify-content:space-between;align-items:center}.grade-tag{padding:4px 11px;border-radius:30px;background:var(--soft);color:var(--accent);font-size:11px;font-weight:800}.number{color:#e8e6f1;font-size:28px;font-weight:900;line-height:1}.math-icon{width:66px;height:66px;display:grid;place-items:center;margin:24px 0 13px;border-radius:20px;background:var(--soft);color:var(--accent)}.math-icon svg{width:34px;height:34px}.exam-card h2{margin:0 0 5px;color:var(--navy);font-size:19px;font-weight:800}.exam-card p{margin:0 0 22px;color:var(--muted);font-size:12px}.enter{display:flex;justify-content:center;align-items:center;gap:9px;width:100%;margin-top:auto;padding:11px 15px;color:#fff;background:var(--accent);border-radius:12px;text-decoration:none;font-size:13px;font-weight:800;transition:filter .2s,gap .2s}.enter:hover{filter:brightness(.92);gap:14px}.enter svg{width:17px;height:17px}
.bottom-note{display:flex;align-items:center;justify-content:center;gap:9px;margin:30px auto 0;color:#85869b;font-size:11px;text-align:center}.bottom-note svg{width:16px;height:16px;color:#6c55c9;flex:0 0 auto}footer{margin-top:42px;padding-top:17px;border-top:1px solid #eae8f2;text-align:center;color:#a0a0b0;font-size:11px}footer a{text-decoration:none}
@media(max-width:760px){.page{width:min(100% - 28px,560px);padding-top:20px}.hero{padding:43px 0 27px}.exam-grid{grid-template-columns:1fr;gap:13px}.exam-card{min-height:0;padding:19px;display:grid;grid-template-columns:58px 1fr;column-gap:15px}.card-top{grid-column:1/-1}.math-icon{grid-column:1;grid-row:2/span 2;width:58px;height:58px;margin:18px 0 0;border-radius:17px}.math-icon svg{width:29px;height:29px}.exam-card h2{grid-column:2;align-self:end;margin-top:15px;font-size:17px}.exam-card p{grid-column:2;margin:0 0 14px}.enter{grid-column:1/-1;margin-top:5px}.bottom-note{align-items:flex-start}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{transition-duration:.01ms!important}}
</style>
</head>
<body><div class="page">
<a class="brand" href="https://nardebanedanesh.ir" aria-label="صفحه اصلی نردبان دانش"><span class="brand-mark">ن</span><span><span class="brand-name">نردبان دانش</span><span class="brand-caption">بستری برای برگزاری امن آزمون‌ها</span></span></a>
<header class="hero"><span class="eyebrow"><span class="eyebrow-dot"></span> آزمون آنلاین</span><h1>آزمون مورد نظرت رو انتخاب کن</h1><p>پایه تحصیلی خودت رو انتخاب کن و با آمادگی وارد آزمون شو.</p></header>
<main class="exam-grid">
<?php foreach($exams as $exam): ?>
<article class="exam-card <?=h($exam['theme'])?>"><div class="card-top"><span class="grade-tag"><?=h($exam['grade'])?></span><span class="number"><?=h($exam['number'])?></span></div>
<div class="math-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 5h14M5 19h14M8 9l3 3-3 3M16 9l-3 3 3 3"/></svg></div>
<h2><?=h($exam['title'])?></h2><p><?=h($exam['description'])?></p><a class="enter" href="<?=h($exam['url'])?>"><span>ورود به آزمون</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg></a></article>
<?php endforeach; ?>
</main>
<div class="bottom-note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg><span>برای دریافت راهنمایی یا همکاری، از طریق آیدی @nardebane1danesh در تلگرام، روبیکا یا شاد با پشتیبانی نردبان دانش در ارتباط باشید.</span></div>
<footer><a href="https://nardebanedanesh.ir">© نردبان دانش</a></footer>
</div></body></html>
