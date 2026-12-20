<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Arsenio Jaya Abadi — Sistem Manajemen Inventaris & Transaksi</title>
  <meta name="description" content="PT. Arsenio Jaya Abadi — pemasok komoditas bahan baku F&B dengan sistem manajemen stok, invoice supplier, dan nota penjualan terintegrasi.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --navy:      #072448;
      --navy-dark: #06182E;
      --navy-mid:  #0F294A;
      --blue:      #1D70B8;
      --blue-lt:   #4A9BE0;
      --accent:    #EF9F27;
      --bg:        #F4F6F9;
      --surface:   #FFFFFF;
      --text-dark: #0F294A;
      --muted:     #64748B;
      --border:    #E2E8F0;
    }
    html { scroll-behavior: smooth; scroll-padding-top: 84px; }
    body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text-dark); overflow-x: hidden; -webkit-font-smoothing: antialiased; }
    a { color: inherit; }
    svg.ico { width: 1em; height: 1em; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }

    /* ================= NAVBAR ================= */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 48px; height: 70px;
      background: rgba(244,246,249,0.82);
      backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid transparent;
      transition: border-color .25s, box-shadow .25s, background .25s;
    }
    nav.scrolled { border-bottom-color: var(--border); box-shadow: 0 4px 20px rgba(10,39,68,0.05); background: rgba(255,255,255,0.9); }
    .nav-brand { font-family: 'Inter', sans-serif; font-size: 17px; font-weight: 700; color: var(--navy); text-decoration: none; letter-spacing: -0.2px; }
    .nav-links { display: flex; align-items: center; gap: 34px; }
    .nav-links a.link { font-size: 13.5px; color: var(--muted); text-decoration: none; font-weight: 600; transition: color .2s; position: relative; }
    .nav-links a.link:hover { color: var(--blue); }
    .nav-right { display: flex; align-items: center; gap: 14px; }
    .lang-switch { display: inline-flex; background: #E3E9F0; border-radius: 8px; padding: 3px; }
    .lang-switch button { border: none; background: transparent; font-family: inherit; font-size: 11.5px; font-weight: 700; color: var(--muted); padding: 5px 10px; border-radius: 6px; cursor: pointer; transition: all .2s; }
    .lang-switch button.active { background: #fff; color: var(--navy); box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
    .btn-nav { background: var(--blue); color: #fff; padding: 10px 20px; border-radius: 9px; font-size: 13.5px; font-weight: 600; text-decoration: none; transition: all .2s; display: inline-flex; align-items: center; gap: 6px; }
    .btn-nav:hover { background: var(--navy); box-shadow: 0 4px 14px rgba(29,112,184,0.28); }
    .menu-toggle { display: none; background: none; border: 1px solid var(--border); border-radius: 8px; width: 38px; height: 38px; font-size: 18px; color: var(--navy); cursor: pointer; align-items: center; justify-content: center; }

    /* ================= HERO ================= */
    .hero { min-height: 78vh; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 150px 24px 70px; position: relative; overflow: hidden; }
    .hero-bg { position: absolute; inset: 0; z-index: 0; background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(29,112,184,0.13) 0%, transparent 70%), radial-gradient(circle 420px at 90% 80%, rgba(239,159,39,0.09) 0%, transparent 60%); }
    .hero-grid { position: absolute; inset: 0; z-index: 0; background-image: linear-gradient(rgba(10,39,68,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(10,39,68,0.05) 1px, transparent 1px); background-size: 56px 56px; mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black 20%, transparent 80%); -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, black 20%, transparent 80%); }
    .hero-badge { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 8px; background: var(--surface); border: 1px solid var(--border); border-radius: 999px; padding: 8px 16px; font-size: 12.5px; font-weight: 600; color: var(--blue); margin-bottom: 28px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
    .badge-dot { width: 8px; height: 8px; border-radius: 50%; background: #10B981; animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: .4; transform: scale(1.4); } }
    .hero h1 { position: relative; z-index: 1; font-family: 'Inter', sans-serif; font-size: clamp(36px, 5.4vw, 60px); font-weight: 700; line-height: 1.15; letter-spacing: -1.5px; color: var(--navy); max-width: 860px; margin-bottom: 24px; }
    .hero h1 .highlight { color: var(--blue); }
    .hero p { position: relative; z-index: 1; font-size: 17.5px; color: var(--muted); line-height: 1.7; max-width: 640px; margin-bottom: 38px; }
    .hero-actions { position: relative; z-index: 1; display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; }
    .btn-primary { background: var(--navy); color: #fff; padding: 15px 30px; border-radius: 10px; font-size: 14.5px; font-weight: 600; font-family: 'Inter', sans-serif; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all .2s; box-shadow: 0 6px 20px rgba(7,36,72,0.25); }
    .btn-primary:hover { background: var(--blue); transform: translateY(-2px); box-shadow: 0 10px 26px rgba(29,112,184,0.3); }
    .btn-secondary { background: var(--surface); color: var(--navy); padding: 15px 26px; border-radius: 10px; font-size: 14.5px; font-weight: 600; text-decoration: none; border: 1px solid var(--border); display: inline-flex; align-items: center; gap: 6px; transition: all .2s; }
    .btn-secondary:hover { border-color: var(--blue); transform: translateY(-1px); }

    /* ================= STATS STRIP ================= */
    .stats-wrap { max-width: 1040px; margin: -36px auto 0; padding: 0 24px; position: relative; z-index: 2; }
    .stats { background: var(--surface); border: 1px solid var(--border); border-radius: 18px; box-shadow: 0 16px 40px rgba(10,39,68,0.07); display: grid; grid-template-columns: repeat(4, 1fr); }
    .stat { padding: 26px 20px; text-align: center; border-right: 1px solid var(--border); }
    .stat:last-child { border-right: none; }
    .stat-num { font-family: 'Inter', sans-serif; font-size: 28px; font-weight: 700; color: var(--navy); line-height: 1.1; }
    .stat-lbl { font-size: 12.5px; color: var(--muted); margin-top: 6px; font-weight: 500; }

    /* ================= SECTIONS ================= */
    .section { padding: 100px 24px 20px; max-width: 1140px; margin: 0 auto; }
    .section-label { font-size: 12px; font-weight: 700; color: var(--blue); text-transform: uppercase; letter-spacing: .12em; margin-bottom: 12px; text-align: center; }
    .section-title { font-family: 'Inter', sans-serif; font-size: clamp(26px, 4vw, 38px); font-weight: 700; color: var(--navy); letter-spacing: -0.6px; line-height: 1.25; margin-bottom: 14px; text-align: center; }
    .section-desc { font-size: 15.5px; color: var(--muted); line-height: 1.7; max-width: 620px; margin: 0 auto 44px; text-align: center; }

    /* ================= KATALOG ================= */
    .filters { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin-bottom: 32px; }
    .filter-btn { border: 1px solid var(--border); background: var(--surface); color: var(--muted); font-family: inherit; font-size: 13px; font-weight: 600; padding: 9px 18px; border-radius: 999px; cursor: pointer; transition: all .2s; }
    .filter-btn:hover { border-color: var(--blue-lt); color: var(--blue); }
    .filter-btn.active { background: var(--navy); border-color: var(--navy); color: #fff; }
    .catalog-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(255px, 1fr)); gap: 20px; }
    .cat-card { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 24px; transition: all .25s; display: flex; flex-direction: column; }
    .cat-card:hover { transform: translateY(-5px); border-color: var(--blue-lt); box-shadow: 0 16px 34px rgba(10,39,68,0.07); }
    .cat-card.hide { display: none; }
    .cat-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 18px; }
    .cat-tag { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--muted); margin-bottom: 6px; }
    .cat-card h3 { font-family: 'Inter', sans-serif; font-size: 16.5px; font-weight: 600; color: var(--navy); margin-bottom: 8px; }
    .cat-card p { font-size: 13.5px; color: var(--muted); line-height: 1.6; }
    .catalog-note { text-align: center; font-size: 12.5px; color: var(--muted); margin-top: 26px; }
    .ic-blue   { background: #E6F1FB; color: #1D70B8; }
    .ic-amber  { background: #FAEEDA; color: #D98A12; }
    .ic-green  { background: #E3F4EA; color: #0F9D6B; }
    .ic-purple { background: #EEEDFE; color: #5B5BD6; }
    .ic-teal   { background: #E1F5EE; color: #0D9488; }
    .ic-coral  { background: #FCEBEE; color: #E11D48; }

    /* ================= FITUR ================= */
    .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 22px; }
    .feature-card { background: var(--surface); border: 1px solid var(--border); border-radius: 18px; padding: 30px; transition: all .25s; }
    .feature-card:hover { transform: translateY(-5px); border-color: var(--blue-lt); box-shadow: 0 16px 36px rgba(10,39,68,0.06); }
    .feature-icon { width: 50px; height: 50px; border-radius: 13px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 18px; }
    .feature-card h3 { font-family: 'Inter', sans-serif; font-size: 17px; font-weight: 600; color: var(--navy); margin-bottom: 10px; }
    .feature-card p { font-size: 14px; color: var(--muted); line-height: 1.65; }

    /* ================= ALUR KERJA ================= */
    .flow { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; position: relative; }
    .flow-step { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 26px 22px; position: relative; }
    .flow-num { width: 36px; height: 36px; border-radius: 10px; background: var(--navy); color: #fff; font-family: 'Inter', sans-serif; font-weight: 700; font-size: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
    .flow-step h3 { font-family: 'Inter', sans-serif; font-size: 15.5px; font-weight: 600; color: var(--navy); margin-bottom: 8px; }
    .flow-step p { font-size: 13.5px; color: var(--muted); line-height: 1.6; }

    /* ================= TENTANG ================= */
    .about-container { display: grid; grid-template-columns: 1.2fr 1fr; gap: 40px; align-items: start; }
    .about-info h2 { font-family: 'Inter', sans-serif; color: var(--navy); font-size: 24px; margin-bottom: 16px; letter-spacing: -0.3px; }
    .about-info p { color: var(--muted); font-size: 15px; line-height: 1.75; margin-bottom: 18px; }
    .legal-card { background: var(--surface); border: 1px solid var(--border); border-radius: 18px; padding: 28px; box-shadow: 0 10px 25px rgba(0,0,0,0.02); }
    .legal-card h3 { font-family: 'Inter', sans-serif; color: var(--navy); font-size: 15.5px; margin-bottom: 18px; border-bottom: 2px solid var(--bg); padding-bottom: 12px; }
    .legal-group { display: flex; flex-direction: column; gap: 14px; }
    .legal-item { display: flex; justify-content: space-between; gap: 16px; border-bottom: 1px dashed var(--border); padding-bottom: 10px; font-size: 13.5px; }
    .legal-item:last-child { border-bottom: none; padding-bottom: 0; }
    .legal-label { color: var(--muted); font-weight: 500; }
    .legal-value { color: var(--navy); font-weight: 600; text-align: right; max-width: 60%; }
    .status-badge { background: #E1F5EE; color: #0D9488; padding: 2px 9px; border-radius: 6px; font-size: 11.5px; font-weight: 700; }

    /* ================= CTA ================= */
    .cta-section { padding: 100px 24px 100px; max-width: 1140px; margin: 0 auto; }
    .cta-box { background: linear-gradient(135deg, var(--navy-dark), var(--navy) 50%, var(--navy-mid)); border-radius: 26px; padding: 60px; display: flex; align-items: center; justify-content: space-between; gap: 40px; flex-wrap: wrap; position: relative; overflow: hidden; box-shadow: 0 20px 44px rgba(10,39,68,0.18); }
    .cta-box::before { content: ''; position: absolute; width: 350px; height: 350px; border-radius: 50%; border: 70px solid rgba(255,255,255,0.03); right: -100px; top: -100px; }
    .cta-box::after { content: ''; position: absolute; width: 200px; height: 200px; border-radius: 50%; border: 40px solid rgba(239,159,39,0.08); right: 140px; bottom: -70px; }
    .cta-text { position: relative; z-index: 1; }
    .cta-text h2 { font-family: 'Inter', sans-serif; font-size: 30px; font-weight: 700; color: #fff; margin-bottom: 10px; letter-spacing: -0.5px; }
    .cta-text p { font-size: 15.5px; color: rgba(255,255,255,0.65); max-width: 520px; line-height: 1.6; }
    .btn-cta { position: relative; z-index: 1; background: var(--accent); color: var(--navy); padding: 15px 34px; border-radius: 10px; font-size: 14.5px; font-weight: 700; font-family: 'Inter', sans-serif; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all .2s; white-space: nowrap; box-shadow: 0 6px 20px rgba(239,159,39,0.25); }
    .btn-cta:hover { transform: translateY(-2px); background: #fcae3b; box-shadow: 0 10px 28px rgba(239,159,39,0.35); }

    /* ================= FOOTER ================= */
    footer { background: var(--navy-dark); color: rgba(255,255,255,0.6); }
    .footer-main { max-width: 1140px; margin: 0 auto; padding: 56px 24px 40px; display: grid; grid-template-columns: 1.6fr 1fr 1.2fr; gap: 40px; }
    .footer-brand { font-family: 'Inter', sans-serif; font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 12px; }
    .footer-about { font-size: 13.5px; line-height: 1.7; max-width: 340px; }
    .footer-col h4 { font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600; color: #fff; text-transform: uppercase; letter-spacing: .08em; margin-bottom: 16px; }
    .footer-col a { display: block; font-size: 13.5px; color: rgba(255,255,255,0.6); text-decoration: none; margin-bottom: 10px; transition: color .2s; }
    .footer-col a:hover { color: #fff; }
    .footer-addr { font-size: 13.5px; line-height: 1.7; display: flex; gap: 10px; }
    .footer-addr .ico { margin-top: 4px; color: var(--accent); }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); }
    .footer-bottom-inner { max-width: 1140px; margin: 0 auto; padding: 20px 24px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; font-size: 12.5px; }
    .footer-bottom strong { color: #fff; font-weight: 600; }

    /* ================= ANIMASI ================= */
    .fade-up { opacity: 0; transform: translateY(26px); transition: opacity .6s cubic-bezier(.16,1,.3,1), transform .6s cubic-bezier(.16,1,.3,1); }
    .fade-up.visible { opacity: 1; transform: translateY(0); }
    @media (prefers-reduced-motion: reduce) { .fade-up { opacity: 1; transform: none; transition: none; } .badge-dot { animation: none; } html { scroll-behavior: auto; } }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 960px) {
      .flow { grid-template-columns: repeat(2, 1fr); }
      .stats { grid-template-columns: repeat(2, 1fr); }
      .stat:nth-child(2) { border-right: none; }
      .stat:nth-child(-n+2) { border-bottom: 1px solid var(--border); }
    }
    @media (max-width: 820px) {
      nav { padding: 0 20px; }
      .menu-toggle { display: inline-flex; }
      .nav-links { position: absolute; top: 70px; left: 0; right: 0; background: #fff; border-bottom: 1px solid var(--border); flex-direction: column; align-items: flex-start; gap: 0; padding: 8px 20px 16px; display: none; box-shadow: 0 12px 24px rgba(10,39,68,0.08); }
      .nav-links.open { display: flex; }
      .nav-links a.link { padding: 14px 0; width: 100%; border-bottom: 1px solid var(--border); }
      .about-container { grid-template-columns: 1fr; }
      .cta-box { padding: 44px 30px; text-align: center; justify-content: center; }
      .footer-main { grid-template-columns: 1fr; gap: 30px; }
      .footer-bottom-inner { flex-direction: column; text-align: center; }
    }
    @media (max-width: 560px) {
      .flow { grid-template-columns: 1fr; }
      .btn-nav { padding: 9px 14px; }
      .hero { padding-top: 130px; }
    }
  </style>
</head>
<body>

<!-- Ikon SVG (sprite) -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="i-receipt" viewBox="0 0 24 24"><path d="M4 2v20l3-2 2 2 3-2 3 2 2-2 3 2V2l-3 2-2-2-3 2-3-2-2 2-3-2z"/><line x1="8" y1="9" x2="16" y2="9"/><line x1="8" y1="13" x2="14" y2="13"/></symbol>
    <symbol id="i-box" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></symbol>
    <symbol id="i-tag" viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="i-truck" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></symbol>
    <symbol id="i-drop" viewBox="0 0 24 24"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></symbol>
    <symbol id="i-coffee" viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></symbol>
    <symbol id="i-layers" viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></symbol>
    <symbol id="i-leaf" viewBox="0 0 24 24"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></symbol>
    <symbol id="i-cup" viewBox="0 0 24 24"><path d="M5 3h14l-1.5 16a2 2 0 0 1-2 1.8h-7a2 2 0 0 1-2-1.8z"/><line x1="6" y1="8" x2="18" y2="8"/></symbol>
    <symbol id="i-sparkle" viewBox="0 0 24 24"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/></symbol>
  </defs>
</svg>

<!-- ================= NAVBAR ================= -->
<nav id="navbar">
  <a href="#" class="nav-brand">Arsenio Jaya Abadi</a>

  <div class="nav-links" id="navLinks">
    <a href="#katalog" class="link" data-i18n="nav_catalog">Katalog Komoditas</a>
    <a href="#fitur" class="link" data-i18n="nav_features">Fitur Utama</a>
    <a href="#tentang" class="link" data-i18n="nav_about">Tentang Perusahaan</a>
  </div>

  <div class="nav-right">
    <div class="lang-switch" role="group" aria-label="Bahasa / Language">
      <button type="button" data-lang="id" class="active">ID</button>
      <button type="button" data-lang="en">EN</button>
    </div>
    <a href="{{ route('login') }}" class="btn-nav"><span data-i18n="nav_login">Masuk</span> &rarr;</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Menu" type="button">&#9776;</button>
  </div>
</nav>

<!-- ================= HERO ================= -->
<header class="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>

  <div class="hero-badge"><span class="badge-dot"></span><span data-i18n="hero_badge">Enterprise Inventory System</span></div>

  <h1 data-i18n-html="hero_title">Kelola stok &amp; transaksi lebih <span class="highlight">presisi</span></h1>
  <p data-i18n="hero_desc">PT. Arsenio Jaya Abadi menyediakan kendali penuh atas manajemen produk, invoice supplier, nota penjualan customer, dan perhitungan otomatis dalam satu dashboard terintegrasi.</p>

  <div class="hero-actions">
    <a href="{{ route('login') }}" class="btn-primary"><span data-i18n="hero_cta1">Masuk Petugas</span> &rarr;</a>
    <a href="#katalog" class="btn-secondary"><span data-i18n="hero_cta2">Eksplorasi Katalog</span> &darr;</a>
  </div>
</header>

<!-- ================= STATISTIK RINGKAS ================= -->
<div class="stats-wrap fade-up">
  <div class="stats">
    <div class="stat"><div class="stat-num">6</div><div class="stat-lbl" data-i18n="stat1">Modul Terintegrasi</div></div>
    <div class="stat"><div class="stat-num">1</div><div class="stat-lbl" data-i18n="stat2">Dashboard Terpusat</div></div>
    <div class="stat"><div class="stat-num" data-i18n="stat3_num">Otomatis</div><div class="stat-lbl" data-i18n="stat3">Perhitungan Subtotal &amp; Total</div></div>
    <div class="stat"><div class="stat-num">Real-time</div><div class="stat-lbl" data-i18n="stat4">Pembaruan Data</div></div>
  </div>
</div>

<!-- ================= KATALOG ================= -->
<section class="section" id="katalog">
  <div class="section-label" data-i18n="cat_label">Katalog Pasokan</div>
  <div class="section-title" data-i18n="cat_title">Komoditas Bahan Baku F&amp;B</div>
  <p class="section-desc" data-i18n="cat_desc">Pasokan bahan baku makanan dan minuman untuk kebutuhan produksi, kafe, restoran, dan usaha kuliner.</p>

  <div class="filters" id="filters">
    <button class="filter-btn active" data-filter="all" data-i18n="f_all">Semua</button>
    <button class="filter-btn" data-filter="pokok" data-i18n="f_pokok">Bahan Pokok</button>
    <button class="filter-btn" data-filter="minyak" data-i18n="f_minyak">Minyak &amp; Lemak</button>
    <button class="filter-btn" data-filter="minuman" data-i18n="f_minuman">Susu &amp; Minuman</button>
    <button class="filter-btn" data-filter="bumbu" data-i18n="f_bumbu">Bumbu &amp; Perisa</button>
  </div>

  <div class="catalog-grid" id="catalogGrid">
    <div class="cat-card fade-up" data-cat="pokok">
      <div class="cat-icon ic-amber"><svg class="ico"><use href="#i-sparkle"/></svg></div>
      <div class="cat-tag" data-i18n="f_pokok">Bahan Pokok</div>
      <h3 data-i18n="c1_t">Gula Pasir</h3>
      <p data-i18n="c1_d">Gula pasir kristal untuk kebutuhan produksi minuman, kue, dan olahan makanan.</p>
    </div>
    <div class="cat-card fade-up" data-cat="pokok">
      <div class="cat-icon ic-blue"><svg class="ico"><use href="#i-layers"/></svg></div>
      <div class="cat-tag" data-i18n="f_pokok">Bahan Pokok</div>
      <h3 data-i18n="c2_t">Tepung Terigu</h3>
      <p data-i18n="c2_d">Berbagai jenis tepung untuk roti, kue, mi, dan gorengan dengan kualitas yang konsisten.</p>
    </div>
    <div class="cat-card fade-up" data-cat="minyak">
      <div class="cat-icon ic-amber"><svg class="ico"><use href="#i-drop"/></svg></div>
      <div class="cat-tag" data-i18n="f_minyak">Minyak &amp; Lemak</div>
      <h3 data-i18n="c3_t">Minyak Goreng</h3>
      <p data-i18n="c3_d">Minyak goreng kemasan untuk dapur usaha, tersedia dalam beragam ukuran kemasan.</p>
    </div>
    <div class="cat-card fade-up" data-cat="minyak">
      <div class="cat-icon ic-coral"><svg class="ico"><use href="#i-box"/></svg></div>
      <div class="cat-tag" data-i18n="f_minyak">Minyak &amp; Lemak</div>
      <h3 data-i18n="c4_t">Margarin &amp; Mentega</h3>
      <p data-i18n="c4_d">Lemak olahan untuk bakery dan pastry yang menghasilkan tekstur dan rasa optimal.</p>
    </div>
    <div class="cat-card fade-up" data-cat="minuman">
      <div class="cat-icon ic-teal"><svg class="ico"><use href="#i-cup"/></svg></div>
      <div class="cat-tag" data-i18n="f_minuman">Susu &amp; Minuman</div>
      <h3 data-i18n="c5_t">Susu &amp; Creamer</h3>
      <p data-i18n="c5_d">Susu bubuk, susu cair, dan creamer untuk produksi minuman serta dessert.</p>
    </div>
    <div class="cat-card fade-up" data-cat="minuman">
      <div class="cat-icon ic-purple"><svg class="ico"><use href="#i-coffee"/></svg></div>
      <div class="cat-tag" data-i18n="f_minuman">Susu &amp; Minuman</div>
      <h3 data-i18n="c6_t">Kopi, Teh &amp; Kakao</h3>
      <p data-i18n="c6_d">Bahan dasar minuman populer untuk kafe, gerai minuman, dan usaha katering.</p>
    </div>
    <div class="cat-card fade-up" data-cat="bumbu">
      <div class="cat-icon ic-green"><svg class="ico"><use href="#i-leaf"/></svg></div>
      <div class="cat-tag" data-i18n="f_bumbu">Bumbu &amp; Perisa</div>
      <h3 data-i18n="c7_t">Garam &amp; Bumbu Dapur</h3>
      <p data-i18n="c7_d">Garam, rempah, dan bumbu dasar untuk menjaga cita rasa masakan tetap konsisten.</p>
    </div>
    <div class="cat-card fade-up" data-cat="bumbu">
      <div class="cat-icon ic-coral"><svg class="ico"><use href="#i-tag"/></svg></div>
      <div class="cat-tag" data-i18n="f_bumbu">Bumbu &amp; Perisa</div>
      <h3 data-i18n="c8_t">Sirup &amp; Perisa</h3>
      <p data-i18n="c8_d">Sirup dan perisa makanan untuk pengembangan menu minuman dan dessert.</p>
    </div>
  </div>
  <p class="catalog-note" data-i18n="cat_note">Daftar komoditas bersifat ilustratif. Hubungi tim kami untuk ketersediaan dan informasi pasokan terbaru.</p>
</section>

<!-- ================= FITUR ================= -->
<section class="section" id="fitur">
  <div class="section-label" data-i18n="feat_label">Arsitektur Sistem</div>
  <div class="section-title" data-i18n="feat_title">Modul Manajemen Terintegrasi</div>
  <p class="section-desc" data-i18n="feat_desc">Seluruh proses operasional, dari pengadaan hingga penjualan, tercatat rapi dalam satu sistem.</p>

  <div class="features-grid">
    <div class="feature-card fade-up">
      <div class="feature-icon ic-blue"><svg class="ico"><use href="#i-receipt"/></svg></div>
      <h3 data-i18n="m1_t">Nota Penjualan</h3>
      <p data-i18n="m1_d">Pencatatan transaksi penjualan customer dengan perhitungan subtotal otomatis dan relasi data yang terhubung.</p>
    </div>
    <div class="feature-card fade-up">
      <div class="feature-icon ic-amber"><svg class="ico"><use href="#i-box"/></svg></div>
      <h3 data-i18n="m2_t">Invoice Pembelian</h3>
      <p data-i18n="m2_d">Kelola invoice dari supplier lengkap dengan jatuh tempo, metode pembayaran, dan teks terbilang otomatis.</p>
    </div>
    <div class="feature-card fade-up">
      <div class="feature-icon ic-green"><svg class="ico"><use href="#i-tag"/></svg></div>
      <h3 data-i18n="m3_t">Data Barang</h3>
      <p data-i18n="m3_d">Inventarisasi produk terpusat untuk melacak satuan, harga beli, dan harga jual setiap barang.</p>
    </div>
    <div class="feature-card fade-up">
      <div class="feature-icon ic-teal"><svg class="ico"><use href="#i-users"/></svg></div>
      <h3 data-i18n="m4_t">Manajemen Customer</h3>
      <p data-i18n="m4_d">Master data customer untuk memetakan distribusi barang dan memantau riwayat transaksi.</p>
    </div>
    <div class="feature-card fade-up">
      <div class="feature-icon ic-coral"><svg class="ico"><use href="#i-truck"/></svg></div>
      <h3 data-i18n="m5_t">Manajemen Supplier</h3>
      <p data-i18n="m5_d">Direktori vendor yang mempercepat pengadaan stok dan memudahkan pemantauan rantai pasok.</p>
    </div>
    <div class="feature-card fade-up">
      <div class="feature-icon ic-purple"><svg class="ico"><use href="#i-shield"/></svg></div>
      <h3 data-i18n="m6_t">Statistik &amp; Akses Petugas</h3>
      <p data-i18n="m6_d">Dashboard ringkasan keuangan dengan akses berbasis akun petugas untuk menjaga validitas data.</p>
    </div>
  </div>
</section>

<!-- ================= ALUR KERJA ================= -->
<section class="section" id="alur">
  <div class="section-label" data-i18n="flow_label">Alur Kerja</div>
  <div class="section-title" data-i18n="flow_title">Dari Pengadaan hingga Laporan</div>
  <p class="section-desc" data-i18n="flow_desc">Empat langkah sederhana untuk menjaga data operasional tetap akurat.</p>

  <div class="flow">
    <div class="flow-step fade-up">
      <div class="flow-num">1</div>
      <h3 data-i18n="s1_t">Catat Barang</h3>
      <p data-i18n="s1_d">Daftarkan produk beserta satuan dan harga ke dalam master data barang.</p>
    </div>
    <div class="flow-step fade-up">
      <div class="flow-num">2</div>
      <h3 data-i18n="s2_t">Proses Pengadaan</h3>
      <p data-i18n="s2_d">Input invoice dari supplier dan pantau jatuh tempo pembayarannya.</p>
    </div>
    <div class="flow-step fade-up">
      <div class="flow-num">3</div>
      <h3 data-i18n="s3_t">Catat Penjualan</h3>
      <p data-i18n="s3_d">Buat nota penjualan untuk customer dengan total yang terhitung otomatis.</p>
    </div>
    <div class="flow-step fade-up">
      <div class="flow-num">4</div>
      <h3 data-i18n="s4_t">Pantau Dashboard</h3>
      <p data-i18n="s4_d">Lihat penjualan, pembelian, dan laba kotor dalam satu tampilan ringkas.</p>
    </div>
  </div>
</section>

<!-- ================= TENTANG ================= -->
<section class="section" id="tentang">
  <div class="section-label" data-i18n="about_label">Profil Perusahaan</div>
  <div class="section-title" data-i18n="about_title">Mengenal PT. Arsenio Jaya Abadi</div>

  <div class="about-container fade-up">
    <div class="about-info">
      <h2 data-i18n="about_h2">Badan Usaha Resmi &amp; Terpercaya</h2>
      <p data-i18n="about_p1">PT. Arsenio Jaya Abadi adalah perseroan terbatas yang bergerak di bidang perdagangan umum dan penyediaan komoditas bahan baku F&amp;B di Indonesia.</p>
      <p data-i18n="about_p2">Didukung sistem manajemen internal berbasis web, kami berkomitmen menghadirkan rantai pasok yang transparan, akurat, dan real-time untuk memenuhi kebutuhan operasional mitra bisnis kami.</p>
      <p data-i18n="about_p3">Sistem inventaris ini dirancang untuk mengawal standardisasi data transaksi internal perusahaan dari hulu hingga hilir secara akuntabel.</p>
    </div>

    <div class="legal-card">
      <h3 data-i18n="legal_title">Informasi Legalitas Hukum</h3>
      <div class="legal-group">
        <div class="legal-item"><span class="legal-label" data-i18n="l_name">Nama Terdaftar</span><span class="legal-value">PT. Arsenio Jaya Abadi</span></div>
        <div class="legal-item"><span class="legal-label" data-i18n="l_form">Bentuk Hukum</span><span class="legal-value" data-i18n="l_form_v">Perseroan Terbatas (PT)</span></div>
        <div class="legal-item"><span class="legal-label" data-i18n="l_reg">Nomor Registrasi Bisnis</span><span class="legal-value">1029342</span></div>
        <div class="legal-item"><span class="legal-label" data-i18n="l_status">Status Korporasi</span><span class="legal-value"><span class="status-badge" data-i18n="l_status_v">AKTIF</span></span></div>
        <div class="legal-item"><span class="legal-label" data-i18n="l_addr">Alamat Kantor</span><span class="legal-value">Cluster Kaisar Bintaro 2 No. 6, Jl. Puskesmas Raya, Pondok Aren</span></div>
        <div class="legal-item"><span class="legal-label" data-i18n="l_city">Kota</span><span class="legal-value">Tangerang Selatan, Banten</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ================= CTA ================= -->
<section class="cta-section">
  <div class="cta-box fade-up">
    <div class="cta-text">
      <h2 data-i18n="cta_title">Mulai Otomatisasi Inventaris</h2>
      <p data-i18n="cta_desc">Gunakan akun petugas aktif Anda untuk mengelola seluruh ekosistem transaksi data.</p>
    </div>
    <a href="{{ route('login') }}" class="btn-cta"><span data-i18n="cta_btn">Masuk ke Sistem</span> &rarr;</a>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
  <div class="footer-main">
    <div>
      <div class="footer-brand">Arsenio Jaya Abadi</div>
      <p class="footer-about" data-i18n="foot_about">Pemasok komoditas bahan baku F&amp;B dengan sistem manajemen inventaris dan transaksi yang terintegrasi.</p>
    </div>
    <div class="footer-col">
      <h4 data-i18n="foot_nav">Navigasi</h4>
      <a href="#katalog" data-i18n="nav_catalog">Katalog Komoditas</a>
      <a href="#fitur" data-i18n="nav_features">Fitur Utama</a>
      <a href="#tentang" data-i18n="nav_about">Tentang Perusahaan</a>
      <a href="{{ route('login') }}" data-i18n="foot_login">Masuk Petugas</a>
    </div>
    <div class="footer-col">
      <h4 data-i18n="foot_office">Kantor</h4>
      <div class="footer-addr">
        <svg class="ico"><use href="#i-pin"/></svg>
        <span>Cluster Kaisar Bintaro 2 No. 6, Jl. Puskesmas Raya, Pondok Aren, Tangerang Selatan, Banten</span>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="footer-bottom-inner">
      <span>&copy; {{ now()->year }} <strong>PT. Arsenio Jaya Abadi</strong>. <span data-i18n="foot_rights">Hak Cipta Dilindungi.</span></span>
      <span data-i18n="foot_sys">Sistem Manajemen Toko</span>
    </div>
  </div>
</footer>

<script>
// ================= TERJEMAHAN ID / EN =================
const I18N = {
  id: {
    nav_catalog:'Katalog Komoditas', nav_features:'Fitur Utama', nav_about:'Tentang Perusahaan', nav_login:'Masuk',
    hero_badge:'Enterprise Inventory System',
    hero_title:'Kelola stok &amp; transaksi lebih <span class="highlight">presisi</span>',
    hero_desc:'PT. Arsenio Jaya Abadi menyediakan kendali penuh atas manajemen produk, invoice supplier, nota penjualan customer, dan perhitungan otomatis dalam satu dashboard terintegrasi.',
    hero_cta1:'Masuk Petugas', hero_cta2:'Eksplorasi Katalog',
    stat1:'Modul Terintegrasi', stat2:'Dashboard Terpusat', stat3_num:'Otomatis', stat3:'Perhitungan Subtotal & Total', stat4:'Pembaruan Data',
    cat_label:'Katalog Pasokan', cat_title:'Komoditas Bahan Baku F&B',
    cat_desc:'Pasokan bahan baku makanan dan minuman untuk kebutuhan produksi, kafe, restoran, dan usaha kuliner.',
    f_all:'Semua', f_pokok:'Bahan Pokok', f_minyak:'Minyak & Lemak', f_minuman:'Susu & Minuman', f_bumbu:'Bumbu & Perisa',
    c1_t:'Gula Pasir', c1_d:'Gula pasir kristal untuk kebutuhan produksi minuman, kue, dan olahan makanan.',
    c2_t:'Tepung Terigu', c2_d:'Berbagai jenis tepung untuk roti, kue, mi, dan gorengan dengan kualitas yang konsisten.',
    c3_t:'Minyak Goreng', c3_d:'Minyak goreng kemasan untuk dapur usaha, tersedia dalam beragam ukuran kemasan.',
    c4_t:'Margarin & Mentega', c4_d:'Lemak olahan untuk bakery dan pastry yang menghasilkan tekstur dan rasa optimal.',
    c5_t:'Susu & Creamer', c5_d:'Susu bubuk, susu cair, dan creamer untuk produksi minuman serta dessert.',
    c6_t:'Kopi, Teh & Kakao', c6_d:'Bahan dasar minuman populer untuk kafe, gerai minuman, dan usaha katering.',
    c7_t:'Garam & Bumbu Dapur', c7_d:'Garam, rempah, dan bumbu dasar untuk menjaga cita rasa masakan tetap konsisten.',
    c8_t:'Sirup & Perisa', c8_d:'Sirup dan perisa makanan untuk pengembangan menu minuman dan dessert.',
    cat_note:'Daftar komoditas bersifat ilustratif. Hubungi tim kami untuk ketersediaan dan informasi pasokan terbaru.',
    feat_label:'Arsitektur Sistem', feat_title:'Modul Manajemen Terintegrasi',
    feat_desc:'Seluruh proses operasional, dari pengadaan hingga penjualan, tercatat rapi dalam satu sistem.',
    m1_t:'Nota Penjualan', m1_d:'Pencatatan transaksi penjualan customer dengan perhitungan subtotal otomatis dan relasi data yang terhubung.',
    m2_t:'Invoice Pembelian', m2_d:'Kelola invoice dari supplier lengkap dengan jatuh tempo, metode pembayaran, dan teks terbilang otomatis.',
    m3_t:'Data Barang', m3_d:'Inventarisasi produk terpusat untuk melacak satuan, harga beli, dan harga jual setiap barang.',
    m4_t:'Manajemen Customer', m4_d:'Master data customer untuk memetakan distribusi barang dan memantau riwayat transaksi.',
    m5_t:'Manajemen Supplier', m5_d:'Direktori vendor yang mempercepat pengadaan stok dan memudahkan pemantauan rantai pasok.',
    m6_t:'Statistik & Akses Petugas', m6_d:'Dashboard ringkasan keuangan dengan akses berbasis akun petugas untuk menjaga validitas data.',
    flow_label:'Alur Kerja', flow_title:'Dari Pengadaan hingga Laporan', flow_desc:'Empat langkah sederhana untuk menjaga data operasional tetap akurat.',
    s1_t:'Catat Barang', s1_d:'Daftarkan produk beserta satuan dan harga ke dalam master data barang.',
    s2_t:'Proses Pengadaan', s2_d:'Input invoice dari supplier dan pantau jatuh tempo pembayarannya.',
    s3_t:'Catat Penjualan', s3_d:'Buat nota penjualan untuk customer dengan total yang terhitung otomatis.',
    s4_t:'Pantau Dashboard', s4_d:'Lihat penjualan, pembelian, dan laba kotor dalam satu tampilan ringkas.',
    about_label:'Profil Perusahaan', about_title:'Mengenal PT. Arsenio Jaya Abadi', about_h2:'Badan Usaha Resmi & Terpercaya',
    about_p1:'PT. Arsenio Jaya Abadi adalah perseroan terbatas yang bergerak di bidang perdagangan umum dan penyediaan komoditas bahan baku F&B di Indonesia.',
    about_p2:'Didukung sistem manajemen internal berbasis web, kami berkomitmen menghadirkan rantai pasok yang transparan, akurat, dan real-time untuk memenuhi kebutuhan operasional mitra bisnis kami.',
    about_p3:'Sistem inventaris ini dirancang untuk mengawal standardisasi data transaksi internal perusahaan dari hulu hingga hilir secara akuntabel.',
    legal_title:'Informasi Legalitas Hukum', l_name:'Nama Terdaftar', l_form:'Bentuk Hukum', l_form_v:'Perseroan Terbatas (PT)',
    l_reg:'Nomor Registrasi Bisnis', l_status:'Status Korporasi', l_status_v:'AKTIF', l_addr:'Alamat Kantor', l_city:'Kota',
    cta_title:'Mulai Otomatisasi Inventaris', cta_desc:'Gunakan akun petugas aktif Anda untuk mengelola seluruh ekosistem transaksi data.', cta_btn:'Masuk ke Sistem',
    foot_about:'Pemasok komoditas bahan baku F&B dengan sistem manajemen inventaris dan transaksi yang terintegrasi.',
    foot_nav:'Navigasi', foot_login:'Masuk Petugas', foot_office:'Kantor', foot_rights:'Hak Cipta Dilindungi.', foot_sys:'Sistem Manajemen Toko'
  },
  en: {
    nav_catalog:'Commodity Catalog', nav_features:'Key Features', nav_about:'About Us', nav_login:'Sign In',
    hero_badge:'Enterprise Inventory System',
    hero_title:'Manage stock &amp; transactions with more <span class="highlight">precision</span>',
    hero_desc:'PT. Arsenio Jaya Abadi gives you full control over product management, supplier invoices, customer sales notes, and automatic calculations in a single integrated dashboard.',
    hero_cta1:'Staff Sign In', hero_cta2:'Explore Catalog',
    stat1:'Integrated Modules', stat2:'Central Dashboard', stat3_num:'Automatic', stat3:'Subtotal & Total Calculation', stat4:'Data Updates',
    cat_label:'Supply Catalog', cat_title:'F&B Raw Material Commodities',
    cat_desc:'Food and beverage raw materials for production, cafés, restaurants, and culinary businesses.',
    f_all:'All', f_pokok:'Staple Goods', f_minyak:'Oils & Fats', f_minuman:'Dairy & Beverages', f_bumbu:'Seasonings & Flavors',
    c1_t:'Granulated Sugar', c1_d:'Crystal granulated sugar for beverage, bakery, and food processing needs.',
    c2_t:'Wheat Flour', c2_d:'Various types of flour for bread, cakes, noodles, and fried foods with consistent quality.',
    c3_t:'Cooking Oil', c3_d:'Packaged cooking oil for commercial kitchens, available in various package sizes.',
    c4_t:'Margarine & Butter', c4_d:'Processed fats for bakery and pastry that deliver optimal texture and flavor.',
    c5_t:'Milk & Creamer', c5_d:'Powdered milk, liquid milk, and creamer for beverage and dessert production.',
    c6_t:'Coffee, Tea & Cocoa', c6_d:'Base ingredients for popular drinks for cafés, beverage outlets, and catering.',
    c7_t:'Salt & Kitchen Spices', c7_d:'Salt, spices, and basic seasonings to keep the flavor of dishes consistent.',
    c8_t:'Syrups & Flavorings', c8_d:'Syrups and food flavorings for developing beverage and dessert menus.',
    cat_note:'The commodity list is illustrative. Contact our team for availability and the latest supply information.',
    feat_label:'System Architecture', feat_title:'Integrated Management Modules',
    feat_desc:'Every operational process, from procurement to sales, is recorded neatly in a single system.',
    m1_t:'Sales Notes', m1_d:'Record customer sales transactions with automatic subtotal calculation and connected data relations.',
    m2_t:'Purchase Invoices', m2_d:'Manage supplier invoices complete with due dates, payment methods, and automatic amount-in-words.',
    m3_t:'Product Data', m3_d:'Centralized product inventory to track units, purchase prices, and selling prices for every item.',
    m4_t:'Customer Management', m4_d:'Customer master data to map goods distribution and monitor transaction history.',
    m5_t:'Supplier Management', m5_d:'A vendor directory that speeds up stock procurement and simplifies supply chain monitoring.',
    m6_t:'Statistics & Staff Access', m6_d:'A financial summary dashboard with staff account-based access to keep data valid.',
    flow_label:'Workflow', flow_title:'From Procurement to Reporting', flow_desc:'Four simple steps to keep operational data accurate.',
    s1_t:'Record Products', s1_d:'Register products along with their units and prices in the product master data.',
    s2_t:'Process Procurement', s2_d:'Enter supplier invoices and track their payment due dates.',
    s3_t:'Record Sales', s3_d:'Create sales notes for customers with automatically calculated totals.',
    s4_t:'Monitor Dashboard', s4_d:'View sales, purchases, and gross profit in one concise overview.',
    about_label:'Company Profile', about_title:'About PT. Arsenio Jaya Abadi', about_h2:'A Registered & Trusted Business Entity',
    about_p1:'PT. Arsenio Jaya Abadi is a limited liability company engaged in general trading and the supply of F&B raw material commodities in Indonesia.',
    about_p2:'Backed by a web-based internal management system, we are committed to delivering a transparent, accurate, and real-time supply chain to meet the operational needs of our business partners.',
    about_p3:'This inventory system is designed to safeguard the standardization of the company’s internal transaction data from upstream to downstream, accountably.',
    legal_title:'Legal Information', l_name:'Registered Name', l_form:'Legal Form', l_form_v:'Limited Liability Company (PT)',
    l_reg:'Business Registration No.', l_status:'Corporate Status', l_status_v:'ACTIVE', l_addr:'Office Address', l_city:'City',
    cta_title:'Start Automating Your Inventory', cta_desc:'Use your active staff account to manage the entire data transaction ecosystem.', cta_btn:'Sign In to System',
    foot_about:'Supplier of F&B raw material commodities with an integrated inventory and transaction management system.',
    foot_nav:'Navigation', foot_login:'Staff Sign In', foot_office:'Office', foot_rights:'All Rights Reserved.', foot_sys:'Store Management System'
  }
};

function setLang(lang) {
  const dict = I18N[lang] || I18N.id;
  document.documentElement.lang = lang;
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const v = dict[el.dataset.i18n];
    if (v !== undefined) el.textContent = v;
  });
  document.querySelectorAll('[data-i18n-html]').forEach(el => {
    const v = dict[el.dataset.i18nHtml];
    if (v !== undefined) el.innerHTML = v;
  });
  document.querySelectorAll('.lang-switch button').forEach(b => b.classList.toggle('active', b.dataset.lang === lang));
  try { localStorage.setItem('aja_lang', lang); } catch (e) {}
}
document.querySelectorAll('.lang-switch button').forEach(b => b.addEventListener('click', () => setLang(b.dataset.lang)));

let savedLang = 'id';
try { savedLang = localStorage.getItem('aja_lang') || 'id'; } catch (e) {}
if (savedLang !== 'id') setLang(savedLang);

// ================= FILTER KATALOG =================
document.querySelectorAll('.filter-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const f = btn.dataset.filter;
    document.querySelectorAll('#catalogGrid .cat-card').forEach(card => {
      card.classList.toggle('hide', f !== 'all' && card.dataset.cat !== f);
    });
  });
});

// ================= NAVBAR =================
const navbar = document.getElementById('navbar');
const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 10);
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();

const navLinks = document.getElementById('navLinks');
document.getElementById('menuToggle').addEventListener('click', () => navLinks.classList.toggle('open'));
navLinks.querySelectorAll('a').forEach(a => a.addEventListener('click', () => navLinks.classList.remove('open')));

// ================= ANIMASI SCROLL =================
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.08 });
document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
</script>
</body>
</html>