<!DOCTYPE html>


<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহ — কোরআন ও সুন্নাহর আলোকে সমাজ আলোকিত করার একটি প্রতিষ্ঠান।">
    <title>মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহ</title>


<style>
:root {
--green: #14532d;
--green-dark: #0b3520;
--orange: #ed7027;
--text: #26332b;
--muted: #64748b;
--light: #f3f7f3;
--border: #e2e8e2;
}

* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
margin: 0;
color: var(--text);
background: #fff;
font-family: "Noto Sans Bengali", "Hind Siliguri", "SolaimanLipi",
"Vrinda", sans-serif;
line-height: 1.9;
}
a { color: inherit; text-decoration: none; }
.container { width: min(1120px, calc(100% - 36px)); margin: auto; }

.topbar {
padding: 7px 0;
color: #eaf3ec;
background: var(--green-dark);
font-size: 13px;
}
.topbar-inner {
display: flex;
justify-content: space-between;
gap: 12px;
flex-wrap: wrap;
}

header {
position: sticky;
top: 0;
z-index: 10;
background: rgba(255,255,255,.97);
border-bottom: 1px solid var(--border);
}
.nav {
min-height: 84px;
display: flex;
align-items: center;
justify-content: space-between;
gap: 24px;
}
.brand { display: flex; align-items: center; gap: 12px; }
.brand img { width: 58px; height: 58px; object-fit: contain; }
.brand-name {
color: var(--green);
font-size: 18px;
font-weight: 800;
line-height: 1.5;
}
.brand-sub { color: var(--muted); font-size: 11px; }
nav { display: flex; align-items: center; gap: 20px; font-size: 14px; font-weight: 700; }
nav a:hover { color: var(--orange); }
.nav-contact {
padding: 8px 16px;
color: white;
background: var(--green);
border-radius: 8px;
}

.hero {
padding: 70px 0;
background: linear-gradient(120deg, #f0f7f1, #fff 60%, #fff5ed);
}
.hero-grid {
display: grid;
grid-template-columns: 1fr 1fr;
align-items: center;
gap: 45px;
}
.tag {
display: inline-block;
padding: 5px 13px;
color: var(--green);
background: #e4f0e6;
border-radius: 30px;
font-size: 13px;
font-weight: 800;
}
h1 {
margin: 18px 0 12px;
color: var(--green-dark);
font-size: clamp(30px, 4vw, 46px);
line-height: 1.5;
}
.main-aim {
margin: 0 0 15px;
color: var(--orange);
font-size: clamp(19px, 2.2vw, 25px);
font-weight: 800;
line-height: 1.7;
}
.hero-copy { color: #536256; }
.actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 25px; }
.button {
display: inline-block;
padding: 10px 20px;
border: 1px solid var(--green);
border-radius: 8px;
font-weight: 700;
}
.button-primary { color: white; background: var(--green); }
.button-light { color: var(--green); background: white; }
.banner {
padding: 18px;
background: white;
border: 1px solid var(--border);
border-radius: 18px;
box-shadow: 0 15px 40px rgba(20,83,45,.08);
}
.banner img { display: block; width: 100%; height: auto; }

.facts { margin-top: -22px; position: relative; }
.facts-grid {
display: grid;
grid-template-columns: repeat(3, 1fr);
background: white;
border: 1px solid var(--border);
border-radius: 12px;
box-shadow: 0 10px 30px rgba(20,83,45,.07);
}
.fact { padding: 17px; text-align: center; }
.fact + .fact { border-left: 1px solid var(--border); }
.fact strong { display: block; color: var(--green); font-size: 20px; }
.fact span { color: var(--muted); font-size: 13px; }

section { padding: 75px 0; scroll-margin-top: 95px; }
.section-heading { max-width: 720px; margin: 0 auto 34px; text-align: center; }
.kicker { color: var(--orange); font-size: 13px; font-weight: 800; }
h2 {
margin: 5px 0 10px;
color: var(--green-dark);
font-size: clamp(25px, 3vw, 34px);
line-height: 1.5;
}
.section-heading p { margin: 0; color: var(--muted); }

.about {
display: grid;
grid-template-columns: .7fr 1.3fr;
align-items: center;
gap: 34px;
padding: 30px;
border: 1px solid var(--border);
border-radius: 16px;
}
.logo-panel {
display: grid;
place-items: center;
min-height: 240px;
padding: 20px;
background: var(--light);
border-radius: 12px;
}
.logo-panel img { width: min(100%, 250px); height: auto; }
.about h3 { margin: 0 0 10px; color: var(--green); font-size: 22px; }
.about p { margin: 0 0 12px; color: #536256; }

.aim-section { background: var(--light); }
.aim-copy {
padding: 30px;
background: white;
border: 1px solid var(--border);
border-radius: 16px;
}
.aim-copy h3 { margin-top: 0; color: var(--green); font-size: 22px; }
.aim-copy p:last-child { margin-bottom: 0; }

.principles {
display: grid;
grid-template-columns: repeat(3, 1fr);
gap: 18px;
}
.principle {
padding: 24px;
border: 1px solid var(--border);
border-radius: 13px;
background: white;
}
.principle-number {
display: grid;
place-items: center;
width: 40px;
height: 40px;
margin-bottom: 12px;
color: var(--green);
background: #e4f0e6;
border-radius: 10px;
font-weight: 800;
}
.principle h3 { margin: 0 0 7px; color: var(--green-dark); font-size: 18px; }
.principle p { margin: 0; color: var(--muted); font-size: 14px; }

.vision-mission {
display: grid;
grid-template-columns: 1fr 1fr;
gap: 18px;
}
.vm-card { padding: 25px; color: white; background: var(--green); border-radius: 14px; }
.vm-card.orange { background: #a94b1c; }
.vm-card h3 { margin: 0 0 8px; }
.vm-card p { margin: 0; }

.contact { color: white; background: var(--green-dark); }
.contact h2 { color: white; }
.contact .section-heading p { color: #d3e2d7; }
.contact-grid {
display: grid;
grid-template-columns: 1fr 1fr;
gap: 24px;
}
.contact-card {
padding: 25px;
border: 1px solid rgba(255,255,255,.17);
border-radius: 14px;
background: rgba(255,255,255,.05);
}
.contact-card h3 { margin: 0 0 10px; }
.contact-card p { margin: 0; color: #d3e2d7; }
.map-link {
display: inline-block;
margin-top: 20px;
color: #ffd2b8;
text-decoration: underline;
font-weight: 700;
}
footer {
padding: 22px 0;
color: #d6e4da;
background: #072817;
text-align: center;
font-size: 13px;
}
footer p { margin: 3px 0; }

@media (max-width: 850px) {
.nav { align-items: flex-start; flex-direction: column; padding: 12px 0; gap: 8px; }
nav { width: 100%; gap: 16px; overflow-x: auto; padding: 5px 0 8px; white-space: nowrap; }
.hero-grid, .about { grid-template-columns: 1fr; }
.banner { max-width: 600px; margin: auto; }
.principles { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 560px) {
.container { width: calc(100% - 28px); }
.topbar-inner { justify-content: center; text-align: center; }
.brand img { width: 48px; height: 48px; }
.brand-name { font-size: 15px; }
.brand-sub { font-size: 10px; }
.hero { padding: 45px 0 60px; }
.facts-grid, .principles, .vision-mission, .contact-grid { grid-template-columns: 1fr; }
.fact + .fact { border-left: 0; border-top: 1px solid var(--border); }
section { padding: 55px 0; }
.about, .aim-copy { padding: 20px; }
}
</style>

</head>
<body>


<div class="topbar">
<div class="container topbar-inner">
<span>বিসমিল্লাহির রাহমানির রাহিম</span>
<span>প্রতিষ্ঠিত: ২০১৭ খ্রিষ্টাব্দ</span>
</div>
</div>

<header>
<div class="container nav">
<a class="brand" href="#home">
<img src="{{ asset('images/madrasah-logo.png') }}" alt="মাদরাসার লোগো">
<span>
<span class="brand-name">মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহ</span><br>
<span class="brand-sub">কোরআন ও সুন্নাহর আলোকে সমাজ আলোকিত করার একটি প্রতিষ্ঠান</span>
</span>
</a>

<nav aria-label="প্রধান নেভিগেশন">
<a href="#home">হোম</a>
<a href="#about">আমাদের সম্পর্কে</a>
<a href="#aim">লক্ষ্য ও উদ্দেশ্য</a>
<a href="#principles">আমাদের অঙ্গীকার</a>
<a class="nav-contact" href="#contact">যোগাযোগ</a>
</nav>
</div>
</header>

<main>
<section class="hero" id="home">
<div class="container hero-grid">
<div>
<span class="tag">প্রতিষ্ঠিত — ২০১৭</span>
<h1>মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহ</h1>
<p class="main-aim">কোরআন ও সুন্নাহর আলোকে সমাজ আলোকিত করার একটি প্রতিষ্ঠান।</p>
<p class="hero-copy">
মুফতি আবরারুজ্জামান পাহাড়পুরী দা.বা. এর তত্তাবধানে পরিচালিত - বিশুদ্ধ ইসলামী জ্ঞান, উত্তম চরিত্র ও প্রয়োজনীয় শিক্ষার সমন্বয়ে
আলোকিত, সচেতন ও কল্যাণমুখী প্রজন্ম গড়ে তোলার প্রত্যয়ে আমাদের পথচলা।
</p>
<div class="actions">
<a class="button button-primary" href="#about">আমাদের সম্পর্কে জানুন</a>
<a class="button button-light" href="#contact">যোগাযোগ করুন</a>
</div>
</div>

<div class="banner">
<img src="{{ asset('images/madrasah-banner.png') }}"
                         alt="মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহর নাম ও মূল লক্ষ্য">
</div>
</div>
</section>

<div class="container facts">
<div class="facts-grid">
<div class="fact"><strong>২০১৭</strong><span>প্রতিষ্ঠাকাল</span></div>
<div class="fact"><strong>কোরআন ও সুন্নাহ</strong><span>আমাদের মূল আদর্শ</span></div>
<div class="fact"><strong>মুন্সীগঞ্জ</strong><span>প্রতিষ্ঠানের অবস্থান</span></div>
</div>
</div>

<section id="about">
<div class="container">
<div class="section-heading">
<span class="kicker">প্রতিষ্ঠানের পরিচিতি</span>
<h2>আমাদের সম্পর্কে</h2>
<p>জ্ঞান, আমল ও সুন্দর চরিত্র গঠনের প্রত্যয়ে আমাদের শিক্ষা কার্যক্রম।</p>
</div>

<div class="about">
<div class="logo-panel">
<img src="{{ asset('images/madrasah-logo.png') }}" alt="মাদরাসার মূল লোগো">
</div>
<div>
<h3>মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহ</h3>
<p>
মুফতি আবরারুজ্জামান পাহাড়পুরী দা.বা. এর তত্তাবধানে পরিচালিত - মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহ একটি আদর্শভিত্তিক শিক্ষাপ্রতিষ্ঠান।
পবিত্র আল-কোরআন ও রাসূলুল্লাহ (সা.)-এর সহিহ সুন্নাহর আলোকে
শিক্ষার্থীদের জ্ঞান, নৈতিকতা ও উত্তম চরিত্র গঠনে কাজ করাই আমাদের প্রত্যয়।
</p>
<p>
আমরা মনে করি, শিক্ষা কেবল তথ্য বা পাঠ্যজ্ঞান অর্জনের বিষয় নয়;
শিক্ষা মানুষের চিন্তা, আচরণ ও জীবনকে সুন্দর করার মাধ্যম।
তাই জ্ঞানার্জনের পাশাপাশি সততা, শৃঙ্খলা, দায়িত্ববোধ, পারস্পরিক
শ্রদ্ধা ও মানবকল্যাণের চেতনা বিকাশে গুরুত্ব দেওয়া হয়।
</p>
</div>
</div>
</div>
</section>

<section class="aim-section" id="aim">
<div class="container">
<div class="section-heading">
<span class="kicker">আমাদের অঙ্গীকার</span>
<h2>আমাদের লক্ষ্য ও উদ্দেশ্য</h2>
<p>কোরআন ও সুন্নাহর আলোকে ব্যক্তি, পরিবার ও সমাজকে আলোকিত করার প্রত্যয়।</p>
</div>

<div class="aim-copy">
<h3>কোরআন ও সুন্নাহর আলোকে সমাজ আলোকিত করা</h3>
<p>
মুফতি আবরারুজ্জামান পাহাড়পুরী দা.বা. এর তত্তাবধানে পরিচালিত - মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহর মূল লক্ষ্য হলো পবিত্র আল-কোরআন
ও রাসূলুল্লাহ (সা.)-এর সহিহ সুন্নাহর আলোকে ব্যক্তি, পরিবার ও সমাজকে
আলোকিত করা। বিশুদ্ধ ইসলামী জ্ঞান ও নৈতিক শিক্ষার সমন্বয়ে এমন একটি
আদর্শ প্রজন্ম গড়ে তোলা, যারা আল্লাহর প্রতি অনুগত, রাসূলুল্লাহ (সা.)-এর
আদর্শে অনুপ্রাণিত এবং উত্তম চরিত্র ও মানবিক মূল্যবোধে সমৃদ্ধ হবে।
</p>
<p>
আমরা বিশ্বাস করি, শিক্ষা শুধু জ্ঞান অর্জনের মাধ্যম নয়; বরং মানুষের
চিন্তা, চরিত্র ও জীবন গঠনের অন্যতম ভিত্তি। তাই শিক্ষার্থীদের মধ্যে
ইসলামী আদর্শ, সততা, শৃঙ্খলা, দায়িত্ববোধ, পারস্পরিক শ্রদ্ধাবোধ ও
মানবকল্যাণের চেতনা জাগ্রত করার প্রতি আমরা গুরুত্ব দিই।
</p>
<p>
আমাদের প্রত্যাশা, এই প্রতিষ্ঠান থেকে শিক্ষালাভকারী শিক্ষার্থীরা
নিজেদের জীবনে কোরআন ও সুন্নাহর শিক্ষা বাস্তবায়ন করবে এবং পরিবার,
সমাজ ও দেশের কল্যাণে ইতিবাচক ভূমিকা রাখবে। বিশুদ্ধ জ্ঞান, সুন্দর
চরিত্র ও আদর্শ জীবন গঠনের মাধ্যমে একটি নৈতিক, সচেতন ও আলোকিত
সমাজ প্রতিষ্ঠায় অবদান রাখাই আমাদের অঙ্গীকার।
</p>
</div>
</div>
</section>

<section id="principles">
<div class="container">
<div class="section-heading">
<span class="kicker">আমাদের পথচলা</span>
<h2>আমাদের স্বপ্ন ও অঙ্গীকার</h2>
<p>শিক্ষার্থীদের জ্ঞান, চরিত্র ও দায়িত্ববোধের সমন্বয়ে গড়ে তোলা।</p>
</div>

<div class="vision-mission">
<article class="vm-card">
<h3>আমাদের স্বপ্ন</h3>
<p>কোরআন ও সুন্নাহর আলোকে একটি আদর্শ, নৈতিক ও জ্ঞানসমৃদ্ধ সমাজ প্রতিষ্ঠায় অবদান রাখা।</p>
</article>
<article class="vm-card orange">
<h3>আমাদের অঙ্গীকার</h3>
<p>বিশুদ্ধ ইসলামী শিক্ষা, উত্তম আখলাক, নৈতিক চরিত্র ও মানবকল্যাণের চেতনায় শিক্ষার্থীদের গড়ে তুলতে সচেষ্ট থাকা।</p>
</article>
</div>

<div class="principles" style="margin-top:20px">
<article class="principle">
<div class="principle-number">১</div>
<h3>বিশুদ্ধ ইসলামী শিক্ষা</h3>
<p>আল-কোরআন ও সহিহ সুন্নাহভিত্তিক জ্ঞানচর্চায় গুরুত্ব দেওয়া।</p>
</article>
<article class="principle">
<div class="principle-number">২</div>
<h3>উত্তম চরিত্র গঠন</h3>
<p>সততা, শৃঙ্খলা, দায়িত্ববোধ ও সুন্দর আচরণের অনুশীলন।</p>
</article>
<article class="principle">
<div class="principle-number">৩</div>
<h3>সমাজের কল্যাণ</h3>
<p>পরিবার, সমাজ ও দেশের কল্যাণে দায়িত্বশীল ভূমিকা রাখতে উৎসাহিত করা।</p>
</article>
</div>
</div>
</section>

<section class="contact" id="contact">
<div class="container">
<div class="section-heading">
<span class="kicker">আমাদের অবস্থান</span>
<h2>যোগাযোগ ও ঠিকানা</h2>
<p>প্রতিষ্ঠান সম্পর্কে জানতে সরাসরি যোগাযোগ করুন।</p>
</div>

<div class="contact-grid">
<div class="contact-card">
<h3>মাদরাসার ঠিকানা</h3>
<p>
গ্রাম: বাঘাইকান্দি<br>
পোস্ট অফিস: ভিটিহোগলা<br>
থানা: মুন্সীগঞ্জ সদর<br>
জেলা: মুন্সীগঞ্জ, বাংলাদেশ
</p>
</div>
<div class="contact-card">
<h3>প্রতিষ্ঠাকাল</h3>
<p>২০১৭ খ্রিষ্টাব্দ</p>
<p>কোরআন ও সুন্নাহর আলোকে সমাজ আলোকিত করার প্রত্যয়ে প্রতিষ্ঠিত।</p>
<h3>প্রতিষ্ঠাতা</h3>
<p>আলহাজ্ব সিরাজুল হক</p>
</div>
</div>

<p>
<a class="map-link"
                       href="https://maps.app.goo.gl/n6iydsDZgwTGngWGA"
                       target="_blank" rel="noopener noreferrer">
গুগল ম্যাপে মাদরাসার অবস্থান দেখুন ↗
</a>
</p>
</div>
</section>
</main>

<footer>
<div class="container">
<p><strong>মাদরাসা নূরুল কুরআন ওয়াসসুন্নাহ</strong></p>
<p>কোরআন ও সুন্নাহর আলোকে সমাজ আলোকিত করার একটি প্রতিষ্ঠান।</p>
<p>© {{ date('Y') }} সর্বস্বত্ব সংরক্ষিত।</p>
</div>
</footer>

</body>
</html>