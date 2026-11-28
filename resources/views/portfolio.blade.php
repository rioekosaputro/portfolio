<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

@php
  $siteUrl = rtrim(config('app.url'), '/').'/';
  $photoUrl = $profile->photoUrl();
  $brand = mb_strtoupper(str_replace(' ', '_', $profile->fullName())).';';
@endphp
<!-- ============ SEO ============ -->
<title>{{ $profile->seo_title ?: $profile->fullName() }}</title>
<meta name="description" content="{{ $profile->seo_description }}">
<meta name="keywords" content="{{ $profile->seo_keywords }}">
<meta name="author" content="{{ $profile->fullName() }}">
<meta name="robots" content="index, follow">
<link rel="canonical" href="{{ $siteUrl }}">
<meta name="theme-color" content="#E5322A">

<!-- ============ FAVICON ============ -->
<link rel="icon" type="image/png" href="/favicon.png">
<link rel="shortcut icon" type="image/png" href="/favicon.png">
<link rel="apple-touch-icon" href="/favicon.png">

<!-- Open Graph (preview saat dibagikan di WhatsApp / LinkedIn / Facebook) -->
<meta property="og:type" content="website">
<meta property="og:url" content="{{ $siteUrl }}">
<meta property="og:title" content="{{ $profile->seo_title ?: $profile->fullName() }}">
<meta property="og:description" content="{{ $profile->seo_description }}">
@if ($photoUrl)
<meta property="og:image" content="{{ url($photoUrl) }}">
<meta property="og:image:alt" content="Foto {{ $profile->fullName() }}">
@endif
<meta property="og:locale" content="id_ID">

<!-- Twitter / X card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $profile->seo_title ?: $profile->fullName() }}">
<meta name="twitter:description" content="{{ $profile->seo_description }}">
@if ($photoUrl)
<meta name="twitter:image" content="{{ url($photoUrl) }}">
@endif

<!-- Data terstruktur (Schema.org) — bantu Google paham ini halaman seorang Person -->
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;800;900&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

<style>
  :root{
    --paper:#F6F5F1;
    --ink:#16140F;
    --red:#E5322A;
    --maroon:#7A140D;
    --grey:#5C5A54;
    --line:#D8D6CE;
    --card:#FBFAF7;
    --text-soft:#2a2823;
    --nav-bg:rgba(246,245,241,.82);
    --invert:#16140F;        /* warna blok gelap (btn primary, contact) */
    --invert-text:#F6F5F1;   /* teks di atas blok gelap */
    --display:'Archivo', sans-serif;
    --body:'Inter', sans-serif;
    --mono:'JetBrains Mono', monospace;
  }

  /* ---------- DARK MODE ---------- */
  [data-theme="dark"]{
    --paper:#121110;
    --ink:#F2F0EA;
    --red:#FF4B42;
    --maroon:#C5362E;
    --grey:#9A968C;
    --line:#2E2C28;
    --card:#1C1B19;
    --text-soft:#C9C6BE;
    --nav-bg:rgba(18,17,16,.82);
    --invert:#1C1B19;
    --invert-text:#F2F0EA;
  }

  html{transition:background-color .35s ease}
  body,nav,.panel,.proj-card,.soft-list li,.photo-slot,.timeline-line .tl-card{
    transition:background-color .35s ease,color .35s ease,border-color .35s ease;
  }

  *{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{
    background:var(--paper);
    color:var(--ink);
    font-family:var(--body);
    line-height:1.6;
    overflow-x:hidden;
    -webkit-font-smoothing:antialiased;
  }

  /* ambient grid background */
  .bg-grid{
    position:fixed;inset:0;z-index:0;pointer-events:none;
    background-image:
      linear-gradient(var(--line) 1px,transparent 1px),
      linear-gradient(90deg,var(--line) 1px,transparent 1px);
    background-size:64px 64px;
    opacity:.35;
    mask-image:radial-gradient(ellipse 90% 70% at 50% 0%,#000 30%,transparent 75%);
    -webkit-mask-image:radial-gradient(ellipse 90% 70% at 50% 0%,#000 30%,transparent 75%);
  }

  .wrap{position:relative;z-index:1;max-width:1120px;margin:0 auto;padding:0 28px}

  /* ---------- status bar ---------- */
  .statusbar{
    position:fixed;top:0;left:0;right:0;z-index:60;
    background:var(--ink);color:var(--paper);
    font-family:var(--mono);font-size:11px;letter-spacing:.04em;
    display:flex;justify-content:space-between;align-items:center;
    padding:7px 28px;
  }
  .statusbar .dot{width:7px;height:7px;border-radius:50%;background:var(--red);display:inline-block;margin-right:7px;animation:blink 1.6s infinite}
  @keyframes blink{0%,100%{opacity:1}50%{opacity:.25}}
  .statusbar .right{opacity:.7}

  /* ---------- nav ---------- */
  nav{
    position:fixed;top:31px;left:0;right:0;z-index:55;
    backdrop-filter:saturate(160%) blur(8px);
    background:var(--nav-bg);
    border-bottom:1px solid var(--line);
    transition:padding .3s ease;
  }
  .nav-inner{max-width:1120px;margin:0 auto;padding:14px 28px;display:flex;justify-content:space-between;align-items:center}
  .brand{font-family:var(--mono);font-weight:700;font-size:14px;letter-spacing:.02em;white-space:nowrap}
  .brand b{color:var(--red)}
  .brand .caret{
    display:inline-block;width:8px;height:1.05em;margin-left:2px;
    background:var(--red);vertical-align:-2px;animation:caret-blink 1s steps(1) infinite;
  }
  @keyframes caret-blink{0%,49%{opacity:1}50%,100%{opacity:0}}
  .nav-links{display:flex;gap:26px;list-style:none}
  .nav-links a{
    text-decoration:none;color:var(--grey);font-family:var(--mono);
    font-size:12px;letter-spacing:.05em;text-transform:uppercase;
    position:relative;padding:4px 0;transition:color .2s;
  }
  .nav-links a::after{content:"";position:absolute;left:0;bottom:0;height:2px;width:0;background:var(--red);transition:width .25s ease}
  .nav-links a:hover,.nav-links a.active{color:var(--ink)}
  .nav-links a:hover::after,.nav-links a.active::after{width:100%}
  .nav-toggle{display:none;background:none;border:1px solid var(--line);border-radius:6px;padding:7px 10px;font-family:var(--mono);font-size:12px;cursor:pointer;color:var(--ink)}

  /* theme toggle button */
  .theme-toggle{
    margin-left:auto;margin-right:18px;
    width:38px;height:38px;display:grid;place-items:center;
    background:var(--card);border:1px solid var(--line);border-radius:50%;
    color:var(--ink);cursor:pointer;
    transition:transform .25s ease,border-color .25s ease,background .25s ease;
  }
  .theme-toggle:hover{transform:rotate(18deg) scale(1.08);border-color:var(--red);color:var(--red)}
  .theme-toggle svg{width:18px;height:18px}
  .theme-toggle .ic-moon{display:none}
  [data-theme="dark"] .theme-toggle .ic-sun{display:none}
  [data-theme="dark"] .theme-toggle .ic-moon{display:block}

  /* ---------- shared section ---------- */
  section{padding:96px 0;position:relative}
  .eyebrow{
    font-family:var(--mono);font-size:12px;letter-spacing:.12em;
    text-transform:uppercase;color:var(--red);margin-bottom:18px;
    display:flex;align-items:center;gap:12px;
  }
  .eyebrow::before{content:"";width:34px;height:1px;background:var(--red)}
  .sec-title{font-family:var(--display);font-weight:900;font-size:clamp(30px,5vw,52px);line-height:1.02;letter-spacing:-.02em;margin-bottom:14px}

  /* reveal animation */
  .reveal{opacity:0;transform:translateY(28px);transition:opacity .7s cubic-bezier(.2,.7,.2,1),transform .7s cubic-bezier(.2,.7,.2,1)}
  .reveal.in{opacity:1;transform:none}

  /* ---------- hero ---------- */
  .hero{padding-top:170px;padding-bottom:70px;min-height:100vh;display:flex;flex-direction:column;justify-content:center}
  .hero-tag{font-family:var(--mono);font-size:13px;letter-spacing:.08em;color:var(--grey);margin-bottom:22px}
  .hero-tag .ping{color:var(--red)}
  .hero-name{
    font-family:var(--display);font-weight:900;
    font-size:clamp(48px,12vw,150px);line-height:.86;
    letter-spacing:-.035em;text-transform:uppercase;
  }
  .hero-name .line2{color:var(--red)}
  .hero-role{
    font-family:var(--display);font-weight:600;
    font-size:clamp(16px,2.6vw,26px);margin-top:26px;letter-spacing:-.01em;
    max-width:760px;
  }
  .hero-sub{margin-top:18px;color:var(--grey);max-width:600px;font-size:16px}
  .hero-cta{display:flex;flex-wrap:wrap;gap:14px;margin-top:38px}
  .btn{
    font-family:var(--mono);font-size:13px;letter-spacing:.04em;
    text-decoration:none;padding:14px 22px;border-radius:8px;
    display:inline-flex;align-items:center;gap:9px;transition:transform .2s,background .2s,color .2s,border-color .2s;
  }
  .btn-primary{background:var(--invert);color:var(--invert-text)}
  .btn-primary:hover{background:var(--red);transform:translateY(-2px)}
  .btn-ghost{background:transparent;color:var(--ink);border:1px solid var(--ink)}
  .btn-ghost:hover{border-color:var(--red);color:var(--red);transform:translateY(-2px)}
  .scroll-hint{margin-top:64px;font-family:var(--mono);font-size:11px;letter-spacing:.1em;color:var(--grey);display:flex;align-items:center;gap:10px}
  .scroll-hint .bar{width:1px;height:34px;background:var(--line);position:relative;overflow:hidden}
  .scroll-hint .bar::after{content:"";position:absolute;top:-34px;left:0;width:100%;height:34px;background:var(--red);animation:slide 1.8s infinite}
  @keyframes slide{to{top:34px}}

  /* ---------- about ---------- */
  .about-grid{display:grid;grid-template-columns:300px 1fr;gap:54px;align-items:start}
  .photo-slot{
    aspect-ratio:3/4;border-radius:14px;
    overflow:hidden;position:relative;background:var(--card);
    box-shadow:0 18px 40px -12px rgba(0,0,0,.32), 0 4px 12px -4px rgba(0,0,0,.18);
    transition:transform .4s ease, box-shadow .4s ease;
  }
  .photo-slot:hover{
    transform:translateY(-5px);
    box-shadow:0 28px 56px -14px rgba(229,50,42,.32), 0 8px 18px -6px rgba(0,0,0,.22);
  }
  .photo-slot img{width:100%;height:100%;object-fit:cover;display:block}
  .ph-fill{
    position:absolute;inset:0;display:flex;flex-direction:column;
    align-items:center;justify-content:center;gap:10px;text-align:center;
    color:var(--grey);font-family:var(--mono);font-size:12px;padding:18px;
    background:
      repeating-linear-gradient(45deg,transparent,transparent 11px,rgba(229,50,42,.05) 11px,rgba(229,50,42,.05) 22px);
  }
  .ph-fill svg{width:34px;height:34px;stroke:var(--red);opacity:.7}
  .about-body p{font-size:17px;margin-bottom:18px;color:var(--text-soft);text-align:justify;text-justify:inter-word;hyphens:auto}
  .about-body strong{color:var(--ink)}
  .stat-row{display:flex;flex-wrap:wrap;gap:32px;margin-top:34px;padding-top:28px;border-top:1px solid var(--line)}
  .stat .num{font-family:var(--display);font-weight:900;font-size:38px;color:var(--red);line-height:1}
  .stat .lbl{font-family:var(--mono);font-size:11px;letter-spacing:.06em;color:var(--grey);text-transform:uppercase;margin-top:6px}

  /* ---------- experience timeline ---------- */
  .timeline{position:relative;margin-top:18px}
  .timeline::before{content:"";position:absolute;left:7px;top:6px;bottom:6px;width:2px;background:var(--line)}
  .tl-item{position:relative;padding-left:44px;padding-bottom:46px}
  .tl-item:last-child{padding-bottom:0}
  .tl-item::before{
    content:"";position:absolute;left:0;top:5px;width:16px;height:16px;border-radius:50%;
    background:var(--paper);border:3px solid var(--red);transition:transform .3s,box-shadow .3s;
  }
  .tl-item:hover::before{transform:scale(1.25);box-shadow:0 0 0 5px rgba(229,50,42,.15)}
  .tl-when{font-family:var(--mono);font-size:12px;letter-spacing:.04em;color:var(--red)}
  .tl-role{font-family:var(--display);font-weight:800;font-size:21px;margin-top:5px}
  .tl-org{color:var(--grey);font-size:14px;margin-bottom:12px;font-family:var(--mono)}
  .tl-list{list-style:none}
  .tl-list li{position:relative;padding-left:18px;margin-bottom:8px;font-size:15px;color:var(--text-soft)}
  .tl-list li::before{content:"▸";position:absolute;left:0;color:var(--red);font-size:12px;top:2px}

  /* ---------- projects ---------- */
  .proj-grid{display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-top:14px}
  .proj-card{
    border:1px solid var(--line);border-radius:16px;overflow:hidden;
    background:var(--card);transition:transform .35s ease,box-shadow .35s ease,border-color .35s;
  }
  .proj-card:hover{transform:translateY(-6px);box-shadow:0 22px 50px -28px rgba(22,20,15,.4);border-color:var(--red)}
  .proj-img{aspect-ratio:16/10;position:relative;overflow:hidden;border-bottom:1px solid var(--line)}
  .proj-img img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .6s ease}
  .proj-card:hover .proj-img img{transform:scale(1.05)}
  .proj-body{padding:22px}
  .proj-year{font-family:var(--mono);font-size:11px;color:var(--red);letter-spacing:.08em}
  .proj-name{font-family:var(--display);font-weight:800;font-size:22px;margin:6px 0 9px}
  .proj-desc{font-size:15px;color:var(--text-soft)}
  .proj-tags{display:flex;flex-wrap:wrap;gap:7px;margin-top:14px}
  .tag{font-family:var(--mono);font-size:11px;padding:4px 9px;border:1px solid var(--line);border-radius:5px;color:var(--grey)}
  .badge{display:inline-block;background:var(--maroon);color:#fff;font-family:var(--mono);font-size:10px;padding:3px 8px;border-radius:5px;letter-spacing:.04em;margin-top:12px}

  /* ---------- skills ---------- */
  .skills-grid{display:grid;grid-template-columns:1.3fr 1fr;gap:54px;margin-top:14px}
  .skill{margin-bottom:20px}
  .skill-top{display:flex;justify-content:space-between;font-family:var(--mono);font-size:13px;margin-bottom:7px}
  .skill-top .lvl{color:var(--grey)}
  .skill-track{height:7px;background:var(--line);border-radius:99px;overflow:hidden}
  .skill-fill{height:100%;width:0;background:var(--red);border-radius:99px;transition:width 1.1s cubic-bezier(.2,.7,.2,1)}
  .soft-list{list-style:none;display:flex;flex-direction:column;gap:11px}
  .soft-list li{font-family:var(--mono);font-size:14px;padding:11px 15px;background:var(--card);border:1px solid var(--line);border-radius:9px;display:flex;align-items:center;gap:11px;transition:border-color .25s,transform .25s}
  .soft-list li:hover{border-color:var(--red);transform:translateX(5px)}
  .soft-list li b{color:var(--red);font-family:var(--mono)}

  /* ---------- education + certs ---------- */
  .edu-grid{display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-top:14px}
  .panel{border:1px solid var(--line);border-radius:16px;padding:26px;background:var(--card)}
  .panel h3{font-family:var(--display);font-weight:800;font-size:20px;margin-bottom:5px}
  .panel .meta{font-family:var(--mono);font-size:12px;color:var(--red);margin-bottom:16px}
  .panel p{font-size:15px;color:var(--text-soft);margin-bottom:10px}
  .gpa{font-family:var(--display);font-weight:900;font-size:46px;color:var(--red);line-height:1}
  .gpa small{font-size:16px;color:var(--grey);font-weight:600}
  .cert-list{list-style:none;margin-top:8px}
  .cert-list li{padding:13px 0;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;gap:14px;font-size:15px}
  .cert-list li:last-child{border-bottom:none}
  .cert-list .k{font-family:var(--mono);font-size:11px;color:var(--grey);white-space:nowrap}

  /* ---------- konten dari editor admin ---------- */
  .rich ul,.rich ol{padding-left:20px;margin-bottom:18px}
  .rich a{color:var(--red)}
  .proj-link{display:inline-block;margin-top:14px;font-family:var(--mono);font-size:12px;color:var(--red);text-decoration:none}
  .proj-link:hover{text-decoration:underline}
  /* proyek yang punya link: seluruh kartu bisa diklik, bukan hanya tulisannya */
  .proj-card{position:relative}
  .proj-link::after{content:"";position:absolute;inset:0}
  .proj-card:focus-within{border-color:var(--red)}

  /* ---------- contact ---------- */
  .contact{background:var(--invert);color:var(--invert-text);border-radius:22px;padding:64px 40px;text-align:center;margin-top:30px}
  .contact .sec-title{color:var(--invert-text)}
  .contact .eyebrow{justify-content:center}
  .contact p{color:rgba(246,245,241,.7);max-width:520px;margin:0 auto 30px;font-size:16px}
  .contact-links{display:flex;flex-wrap:wrap;gap:14px;justify-content:center}
  .contact .btn-primary{background:var(--red);color:#fff}
  .contact .btn-primary:hover{background:#fff;color:#16140F}
  .contact .btn-ghost{color:var(--invert-text);border-color:rgba(246,245,241,.4)}
  .contact .btn-ghost:hover{border-color:#fff;color:#fff}

  footer{padding:40px 0 70px;text-align:center;font-family:var(--mono);font-size:12px;color:var(--grey)}
  footer b{color:var(--red)}

  /* ---------- responsive ---------- */
  @media(max-width:860px){
    .nav-links{display:none}
    .nav-toggle{display:block}
    .nav-links.open{display:flex;position:absolute;top:100%;left:0;right:0;flex-direction:column;background:var(--paper);border-bottom:1px solid var(--line);padding:18px 28px;gap:16px}
    .about-grid,.proj-grid,.skills-grid,.edu-grid{grid-template-columns:1fr;gap:34px}
    .photo-slot{max-width:280px}
    section{padding:70px 0}
    .statusbar .right{display:none}
  }

  @media(prefers-reduced-motion:reduce){
    *{animation:none!important;transition:none!important;scroll-behavior:auto!important}
    .reveal{opacity:1;transform:none}
  }
  :focus-visible{outline:3px solid var(--red);outline-offset:3px;border-radius:4px}
</style>

<script>
  /* terapkan tema sebelum render — cegah kedip layar */
  (function(){
    try{
      var saved = localStorage.getItem('theme');
      var dark = saved ? saved === 'dark'
                       : window.matchMedia('(prefers-color-scheme: dark)').matches;
      if(dark) document.documentElement.setAttribute('data-theme','dark');
    }catch(e){}
  })();
</script>
</head>

<body>

<div class="bg-grid"></div>

<div class="statusbar">
  <span><span class="dot"></span>{{ $profile->status_text }}</span>
  <span class="right" id="clock" data-location="{{ $profile->location }}">{{ $profile->location }}</span>
</div>

<nav>
  <div class="nav-inner">
    <div class="brand" id="brandType" aria-label="{{ $brand }}" data-brand="{{ $brand }}" data-pause="{{ mb_strlen($profile->first_name) }}"><span id="brandText"></span><span class="caret"></span></div>
    <button class="theme-toggle" id="themeToggle" aria-label="Ganti mode gelap/terang" title="Ganti mode gelap/terang">
      <svg class="ic-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4.5"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M19.4 4.6l-1.8 1.8M6.4 17.6l-1.8 1.8"/></svg>
      <svg class="ic-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
    </button>
    <button class="nav-toggle" id="navToggle">MENU</button>
    <ul class="nav-links" id="navLinks">
      <li><a href="#about">Tentang</a></li>
      <li><a href="#experience">Pengalaman</a></li>
      <li><a href="#projects">Proyek</a></li>
      <li><a href="#skills">Keahlian</a></li>
      <li><a href="#education">Pendidikan</a></li>
      <li><a href="#contact">Kontak</a></li>
    </ul>
  </div>
</nav>

<main class="wrap">

  <!-- HERO -->
  <section class="hero" id="top">
    @if ($profile->hero_tag)
      <div class="hero-tag"><span class="ping">●</span> {{ $profile->hero_tag }}</div>
    @endif
    <h1 class="hero-name">
      <span class="scramble" data-text="{{ mb_strtoupper($profile->first_name) }}">{{ mb_strtoupper($profile->first_name) }}</span>
      @if ($profile->last_name)
        <br><span class="scramble line2" data-text="{{ mb_strtoupper($profile->last_name) }}">{{ mb_strtoupper($profile->last_name) }}</span>
      @endif
    </h1>
    <p class="hero-role">{{ $profile->hero_role }}</p>
    <p class="hero-sub">{{ $profile->hero_sub }}</p>
    <div class="hero-cta">
      <a class="btn btn-primary" href="#projects">Lihat Proyek →</a>
      <a class="btn btn-ghost" href="#contact">Hubungi Saya</a>
    </div>
    <div class="scroll-hint"><span class="bar"></span> GULIR UNTUK MENJELAJAH</div>
  </section>

  <!-- ABOUT -->
  <section id="about">
    <div class="eyebrow">SEC.01 — Tentang Saya</div>
    <h2 class="sec-title reveal">{!! nl2br(e($profile->about_title)) !!}</h2>
    <div class="about-grid reveal">
      <div class="photo-slot">
        @if ($photoUrl)
          <img src="{{ $photoUrl }}" alt="{{ $profile->fullName() }}">
        @else
          <div class="ph-fill">FOTO PROFIL</div>
        @endif
      </div>
      <div class="about-body">
        <div class="rich">{!! str($profile->about_body)->sanitizeHtml() !!}</div>
        @if ($profile->stats)
          <div class="stat-row">
            @foreach ($profile->stats as $stat)
              <div class="stat"><div class="num">{{ $stat['number'] ?? '' }}</div><div class="lbl">{{ $stat['label'] ?? '' }}</div></div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </section>

  <!-- EXPERIENCE -->
  <section id="experience">
    <div class="eyebrow">SEC.02 — Pengalaman</div>
    <h2 class="sec-title reveal">{{ $profile->experience_title }}</h2>
    <div class="timeline reveal">
      @foreach ($experiences as $experience)
        <div class="tl-item">
          <div class="tl-when">{{ $experience->period }}</div>
          <div class="tl-role">{{ $experience->role }}</div>
          <div class="tl-org">{{ $experience->organization }}</div>
          <ul class="tl-list">
            @foreach ($experience->highlights ?? [] as $highlight)
              <li>{{ $highlight }}</li>
            @endforeach
          </ul>
        </div>
      @endforeach
    </div>
  </section>

  <!-- PROJECTS -->
  <section id="projects">
    <div class="eyebrow">SEC.03 — Proyek Unggulan</div>
    <h2 class="sec-title reveal">{{ $profile->projects_title }}</h2>
    <div class="proj-grid reveal">
      @foreach ($projects as $project)
        <article class="proj-card">
          <div class="proj-img">
            @if ($project->imageUrl())
              <img src="{{ $project->imageUrl() }}" alt="{{ $project->name }}" loading="lazy">
            @else
              <div class="ph-fill">{{ $project->name }}</div>
            @endif
          </div>
          <div class="proj-body">
            <div class="proj-year">{{ $project->label }}</div>
            <h3 class="proj-name">{{ $project->name }}</h3>
            <p class="proj-desc">{{ $project->description }}</p>
            @if ($project->tags)
              <div class="proj-tags">
                @foreach ($project->tags as $tag)
                  <span class="tag">{{ $tag }}</span>
                @endforeach
              </div>
            @endif
            @if ($project->badge)
              <span class="badge">{{ $project->badge }}</span>
            @endif
            @if ($project->url)
              <div><a class="proj-link" href="{{ $project->url }}" target="_blank" rel="noopener">Lihat proyek →</a></div>
            @endif
          </div>
        </article>
      @endforeach
    </div>
  </section>

  <!-- SKILLS -->
  <section id="skills">
    <div class="eyebrow">SEC.04 — Keahlian</div>
    <h2 class="sec-title reveal">{{ $profile->skills_title }}</h2>
    <div class="skills-grid reveal">
      <div>
        @foreach ($skills as $skill)
          <div class="skill"><div class="skill-top"><span>{{ $skill->name }}</span><span class="lvl">{{ $skill->level }}</span></div><div class="skill-track"><div class="skill-fill" data-w="{{ $skill->percentage }}"></div></div></div>
        @endforeach
      </div>
      <div>
        <ul class="soft-list">
          @foreach ($profile->soft_skills ?? [] as $softSkill)
            <li><b>›</b> {{ $softSkill }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  <!-- EDUCATION + CERTS -->
  <section id="education">
    <div class="eyebrow">SEC.05 — Pendidikan &amp; Sertifikasi</div>
    <h2 class="sec-title reveal">{{ $profile->education_title }}</h2>
    <div class="edu-grid reveal">
      @foreach ($educations as $education)
        <div class="panel">
          <h3>{{ $education->institution }}</h3>
          <div class="meta">{{ $education->period }}</div>
          @if ($education->gpa)
            <div class="gpa">{{ $education->gpa }}<small> / {{ $education->gpa_scale }}</small></div>
          @endif
          <div class="rich" style="margin-top:14px">{!! str($education->description)->sanitizeHtml() !!}</div>
        </div>
      @endforeach
      @if ($certificates->isNotEmpty())
        <div class="panel">
          <h3 style="margin-bottom:16px">Sertifikasi &amp; Pencapaian</h3>
          <ul class="cert-list">
            @foreach ($certificates as $certificate)
              <li><span>{{ $certificate->title }}</span><span class="k">{{ $certificate->category }}</span></li>
            @endforeach
          </ul>
        </div>
      @endif
    </div>
  </section>

  <!-- CONTACT -->
  <section id="contact">
    <div class="contact reveal">
      <div class="eyebrow">SEC.06 — Kontak</div>
      <h2 class="sec-title">{{ $profile->contact_title }}</h2>
      <p>{{ $profile->contact_text }}</p>
      <div class="contact-links">
        @if ($profile->email)
          <a class="btn btn-primary" href="mailto:{{ $profile->email }}">✉ {{ $profile->email }}</a>
        @endif
        @if ($profile->linkedin_url)
          <a class="btn btn-ghost" href="{{ $profile->linkedin_url }}" target="_blank" rel="noopener">in LinkedIn</a>
        @endif
        @if ($profile->github_url)
          <a class="btn btn-ghost" href="{{ $profile->github_url }}" target="_blank" rel="noopener">GitHub</a>
        @endif
      </div>
    </div>
  </section>

</main>

<footer>
  {{ $profile->footer_text }}
</footer>

<script>
(function(){
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* brand typing effect: RIO_EKO -> RIO_EKO_SAPUTRO (loop) */
  (function(){
    var el = document.getElementById('brandText');
    if(!el) return;
    var full = el.parentNode.getAttribute('data-brand');
    var pauseAt = Number(el.parentNode.getAttribute('data-pause'));   // jeda setelah nama depan
    function render(len){
      el.textContent = '';
      // warnai underscore & titik-koma merah seperti aksen brand/sintaks kode
      full.slice(0, len).split(/([_;])/).forEach(function(part){
        var node = (part === '_' || part === ';') ? document.createElement('b') : document.createElement('span');
        node.textContent = part;
        el.appendChild(node);
      });
    }
    if(reduce){ render(full.length); return; }
    var i = 0, dir = 1;
    function tick(){
      render(i);
      var delay = 110;
      if(dir === 1){
        if(i === pauseAt) delay = 650;        // jeda di "RIO_EKO"
        if(i >= full.length){ dir = -1; i = full.length; delay = 1600; } // tahan penuh lalu hapus
        else i++;
      } else {
        if(i <= 0){ dir = 1; i = 0; delay = 500; } // mulai ulang
        else i--;
      }
      setTimeout(tick, delay);
    }
    tick();
  })();

  /* mobile nav */
  var toggle = document.getElementById('navToggle');
  var links = document.getElementById('navLinks');
  toggle.addEventListener('click', function(){ links.classList.toggle('open'); });
  links.addEventListener('click', function(e){ if(e.target.tagName==='A') links.classList.remove('open'); });

  /* dark / light theme */
  var themeBtn = document.getElementById('themeToggle');
  function applyTheme(t){
    if(t === 'dark'){ document.documentElement.setAttribute('data-theme','dark'); }
    else{ document.documentElement.removeAttribute('data-theme'); }
  }
  themeBtn.addEventListener('click', function(){
    var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    applyTheme(next);
    try{ localStorage.setItem('theme', next); }catch(e){}
  });

  /* scramble decode on hero */
  if(!reduce){
    var chars = '!<>-_\\/[]{}=+*^?#01';
    document.querySelectorAll('.scramble').forEach(function(el, idx){
      var target = el.getAttribute('data-text');
      var frame = 0, start = 6 * idx;
      function tick(){
        var out = '';
        for(var i=0;i<target.length;i++){
          if(target[i]===' '){ out+=' '; continue; }
          var revealAt = start + i*2;
          if(frame >= revealAt + 6){ out += target[i]; }
          else if(frame >= revealAt){ out += chars[Math.floor(Math.random()*chars.length)]; }
          else { out += ''; }
        }
        el.textContent = out;
        if(frame < start + target.length*2 + 8){ frame++; requestAnimationFrame(tick); }
        else { el.textContent = target; }
      }
      el.textContent='';
      tick();
    });
  }

  /* reveal on scroll */
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(en){
      if(en.isIntersecting){
        en.target.classList.add('in');
        // skill bars
        en.target.querySelectorAll('.skill-fill').forEach(function(b){
          b.style.width = b.getAttribute('data-w') + '%';
        });
        io.unobserve(en.target);
      }
    });
  }, {threshold:0.15});
  document.querySelectorAll('.reveal').forEach(function(el){ io.observe(el); });

  /* active nav link */
  var secs = document.querySelectorAll('section[id]');
  var navA = document.querySelectorAll('.nav-links a');
  var spy = new IntersectionObserver(function(entries){
    entries.forEach(function(en){
      if(en.isIntersecting){
        navA.forEach(function(a){
          a.classList.toggle('active', a.getAttribute('href') === '#'+en.target.id);
        });
      }
    });
  }, {rootMargin:'-45% 0px -50% 0px'});
  secs.forEach(function(s){ spy.observe(s); });

  /* live clock */
  function clk(){
    var d = new Date();
    var t = d.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',hour12:false,timeZone:'Asia/Jakarta'});
    var clock = document.getElementById('clock');
    clock.textContent = clock.getAttribute('data-location') + ' — ' + t + ' WIB';
  }
  clk(); setInterval(clk, 30000);
})();
</script>

</body>
</html>
