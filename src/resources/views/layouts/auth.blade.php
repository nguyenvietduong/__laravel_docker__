<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <title>@yield('title', 'Đăng nhập') — {{ config('app.name') }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --g1: #1a4d2e; --g2: #2d7a45; --g3: #3fa85e; --g4: #5ec47a;
      --white: #ffffff; --bg: #edf7f1;
    }
    body {
      font-family: 'DM Sans', sans-serif;
      background: radial-gradient(ellipse at 30% 50%, #d8f0e2 0%, #edf7f1 60%);
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      overflow: hidden;
    }

    /* CARD */
    .card {
      position: relative;
      width: 940px; min-height: 590px;
      background: var(--white);
      border-radius: 30px;
      box-shadow: 0 40px 100px rgba(30,80,50,0.15), 0 8px 24px rgba(0,0,0,0.06);
      overflow: hidden;
      display: flex;
      animation: cardIn .9s cubic-bezier(.22,1,.36,1) both;
    }
    @keyframes cardIn {
      from { opacity:0; transform:translateY(22px) scale(.97); }
      to   { opacity:1; transform:none; }
    }

    /* LEAF LAYER */
    .leaf-layer {
      position: absolute; inset: 0;
      pointer-events: none; z-index: 2;
      overflow: visible;
    }

    #leafGroup {
      transform-origin: 155px 72px;
      transform: rotate(-32deg) translate(-55px, -38px);
      animation: windSway 7s ease-in-out infinite;
    }
    @keyframes windSway {
      0%,100% { transform: rotate(-32deg)   translate(-55px,-38px); }
      25%      { transform: rotate(-30.6deg) translate(-53px,-36px) skewX(.35deg); }
      50%      { transform: rotate(-33.2deg) translate(-57px,-41px) skewX(-.25deg); }
      75%      { transform: rotate(-31.2deg) translate(-54px,-37px) skewX(.18deg); }
    }

    #leafSheen { animation: sheenMove 5.5s ease-in-out infinite; }
    @keyframes sheenMove {
      0%,100% { opacity:0; transform:translateX(-140px); }
      28%     { opacity:1; transform:translateX(20px); }
      55%     { opacity:.5; transform:translateX(160px); }
      75%     { opacity:0; transform:translateX(280px); }
    }

    .vm  { stroke-dasharray:650; stroke-dashoffset:650; animation:dv 2s ease forwards; }
    .vp  { stroke-dasharray:220; stroke-dashoffset:220; animation:dv 1.3s ease forwards; }
    .vs  { stroke-dasharray:130; stroke-dashoffset:130; animation:dv 1s ease forwards; }
    .vt  { stroke-dasharray:80;  stroke-dashoffset:80;  animation:dv .8s ease forwards; }
    @keyframes dv { to { stroke-dashoffset:0; } }
    .d0{animation-delay:.3s}.d1{animation-delay:.5s}.d2{animation-delay:.65s}
    .d3{animation-delay:.75s}.d4{animation-delay:.85s}.d5{animation-delay:.95s}
    .d6{animation-delay:1.05s}.d7{animation-delay:1.12s}.d8{animation-delay:1.18s}
    .d9{animation-delay:1.24s}.d10{animation-delay:1.30s}.d11{animation-delay:1.36s}
    .d12{animation-delay:1.42s}.d13{animation-delay:1.48s}.d14{animation-delay:1.54s}

    .leaf-text-group {
      opacity: 0;
      animation: textFadeIn 1s ease forwards;
      animation-delay: 1.2s;
    }
    @keyframes textFadeIn {
      from { opacity:0; transform: translateY(6px); }
      to   { opacity:1; transform: translateY(0); }
    }

    /* FORM PANEL */
    .form-panel {
      position: relative; z-index: 10;
      margin-left: auto;
      width: 400px;
      padding: 46px 48px 44px 36px;
      display: flex; flex-direction: column; justify-content: center;
    }

    /* Brand corner */
    .brand-corner {
      position: absolute; top: 28px; right: 38px;
      display: flex; align-items: center; gap: 8px; z-index: 20;
    }
    .brand-icon {
      width: 30px; height: 30px;
      background: linear-gradient(135deg,var(--g2),var(--g4));
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
    }
    .brand-corner-name {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.05rem; font-weight: 700;
      color: var(--g1); letter-spacing:.02em;
    }

    .form-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.95rem; font-weight: 700;
      color: var(--g1); margin-bottom: 4px; line-height:1.1;
    }
    .form-sub { font-size:.8rem; color:#7a9e87; margin-bottom:20px; font-weight:300; }

    /* Flash messages */
    .flash {
      padding: 9px 13px; border-radius: 9px;
      font-size: .78rem; margin-bottom: 14px; line-height: 1.4;
    }
    .flash-success { background: rgba(63,168,94,.12); color: var(--g1); }
    .flash-warning { background: rgba(220,160,0,.12); color: #7a5800; }
    .flash-error   { background: rgba(200,50,50,.1);  color: #8a2020; }

    /* Fields */
    .field-group { margin-bottom:14px; }
    .field-label {
      display:block; font-size:.7rem; font-weight:500;
      color:var(--g2); letter-spacing:.08em; text-transform:uppercase; margin-bottom:5px;
    }
    .input-wrap { position:relative; }
    .input-wrap .ico {
      position:absolute; left:13px; top:50%; transform:translateY(-50%);
      width:15px; height:15px; color:#b0cebb;
      pointer-events:none; transition:color .2s;
    }
    input[type="email"],
    input[type="password"],
    input[type="text"] {
      width:100%; padding:10px 12px 10px 40px;
      border:1.5px solid #d8eede; border-radius:10px;
      font-family:'DM Sans',sans-serif; font-size:.88rem; color:#1a3d28;
      background:rgba(240,250,244,.7); outline:none; backdrop-filter:blur(2px);
      transition:border-color .2s, box-shadow .2s, background .2s;
    }
    input:focus { border-color:var(--g3); background:#fff; box-shadow:0 0 0 3px rgba(63,168,94,.13); }
    input.is-error { border-color:#d85c5c !important; }
    input.is-error:focus { box-shadow:0 0 0 3px rgba(216,92,92,.12); }
    .input-wrap:focus-within .ico { color:var(--g3); }
    .field-error { font-size:.7rem; color:#d85c5c; margin-top:4px; }

    .row-extra {
      display:flex; justify-content:space-between; align-items:center;
      margin:-1px 0 16px;
    }
    .remember { display:flex; align-items:center; gap:6px; font-size:.78rem; color:#5a8068; cursor:pointer; user-select:none; }
    .remember input { width:14px;height:14px;accent-color:var(--g2);padding:0;border:none;background:none;box-shadow:none; }
    .forgot { font-size:.78rem;color:var(--g3);text-decoration:none;font-weight:500;transition:color .2s; }
    .forgot:hover { color:var(--g1); }

    .btn-submit {
      width:100%; padding:12px;
      background:linear-gradient(135deg,var(--g1) 0%,var(--g3) 100%);
      color:#fff; border:none; border-radius:10px;
      font-family:'DM Sans',sans-serif; font-size:.92rem; font-weight:500;
      letter-spacing:.05em; cursor:pointer; position:relative; overflow:hidden;
      box-shadow:0 6px 22px rgba(30,80,50,.28);
      transition:transform .15s, box-shadow .2s, opacity .2s;
    }
    .btn-submit:hover { transform:translateY(-2px); box-shadow:0 10px 30px rgba(30,80,50,.36); }
    .btn-submit:active { transform:translateY(0); }
    .btn-submit:disabled { opacity:.7; cursor:not-allowed; transform:none; }
    .btn-submit::after { content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.18) 0%,transparent 60%);pointer-events:none; }

    .divider { display:flex;align-items:center;gap:10px;margin:14px 0; }
    .divider hr { flex:1;border:none;border-top:1px solid #e0ede6; }
    .divider span { font-size:.72rem;color:#a8c4b0;white-space:nowrap; }

    .form-footer { text-align:center;font-size:.8rem;color:#7a9e87; margin-top:2px; }
    .form-footer a { color:var(--g2);font-weight:500;text-decoration:none;transition:color .2s; }
    .form-footer a:hover { color:var(--g1); }
  </style>
</head>
<body>
<div class="card">

  <!-- LEAF SVG -->
  <svg class="leaf-layer" viewBox="0 0 940 590" xmlns="http://www.w3.org/2000/svg" overflow="visible">
    <defs>
      <linearGradient id="lbg" x1="0%" y1="100%" x2="100%" y2="0%">
        <stop offset="0%"   stop-color="#12381f"/>
        <stop offset="30%"  stop-color="#2d7a45"/>
        <stop offset="65%"  stop-color="#3fa85e"/>
        <stop offset="100%" stop-color="#60cc7c"/>
      </linearGradient>
      <linearGradient id="lhl" x1="0%" y1="0%" x2="80%" y2="100%">
        <stop offset="0%"   stop-color="#80e89c" stop-opacity=".22"/>
        <stop offset="100%" stop-color="#1a4d2e" stop-opacity="0"/>
      </linearGradient>
      <linearGradient id="sheen" x1="0%" y1="0%" x2="100%" y2="0%">
        <stop offset="0%"   stop-color="white" stop-opacity="0"/>
        <stop offset="42%"  stop-color="white" stop-opacity=".2"/>
        <stop offset="58%"  stop-color="white" stop-opacity=".24"/>
        <stop offset="100%" stop-color="white" stop-opacity="0"/>
      </linearGradient>
      <filter id="leafShadow" x="-15%" y="-10%" width="140%" height="130%">
        <feDropShadow dx="8" dy="14" stdDeviation="20" flood-color="#0f3020" flood-opacity=".22"/>
      </filter>
      <clipPath id="lclip">
        <path d="M210 8 C295 55,415 185,420 330 C425 470,355 625,272 705 C248 728,228 742,210 746 C192 742,172 728,148 705 C65 625,-5 470,0 330 C5 185,125 55,210 8 Z"/>
      </clipPath>
    </defs>

    <g id="leafGroup" filter="url(#leafShadow)">
      <g clip-path="url(#lclip)">
        <rect x="-25" y="0" width="480" height="760" fill="url(#lbg)"/>
        <rect x="-25" y="0" width="480" height="760" fill="url(#lhl)"/>
        <g fill="none" stroke-linecap="round">
          <path class="vm d0" d="M210 16 C210 220,210 520,210 742" stroke="rgba(255,255,255,.48)" stroke-width="2.8"/>
          <path class="vp d1" d="M210 118 C174 138,132 157,62 182"  stroke="rgba(255,255,255,.30)" stroke-width="1.7"/>
          <path class="vp d2" d="M210 188 C168 212,122 234,46 265"  stroke="rgba(255,255,255,.28)" stroke-width="1.6"/>
          <path class="vp d3" d="M210 262 C166 288,118 310,38 345"  stroke="rgba(255,255,255,.26)" stroke-width="1.5"/>
          <path class="vp d4" d="M210 336 C168 362,126 380,50 412"  stroke="rgba(255,255,255,.24)" stroke-width="1.4"/>
          <path class="vp d5" d="M210 405 C176 426,142 443,82 468"  stroke="rgba(255,255,255,.22)" stroke-width="1.3"/>
          <path class="vp d6" d="M210 468 C186 482,160 496,116 514" stroke="rgba(255,255,255,.19)" stroke-width="1.1"/>
          <path class="vp d7" d="M210 524 C194 534,174 544,144 555" stroke="rgba(255,255,255,.15)" stroke-width=".9"/>
          <path class="vp d1" d="M210 118 C246 138,288 157,358 182"  stroke="rgba(255,255,255,.30)" stroke-width="1.7"/>
          <path class="vp d2" d="M210 188 C252 212,298 234,374 265"  stroke="rgba(255,255,255,.28)" stroke-width="1.6"/>
          <path class="vp d3" d="M210 262 C254 288,302 310,382 345"  stroke="rgba(255,255,255,.26)" stroke-width="1.5"/>
          <path class="vp d4" d="M210 336 C252 362,294 380,370 412"  stroke="rgba(255,255,255,.24)" stroke-width="1.4"/>
          <path class="vp d5" d="M210 405 C244 426,278 443,338 468"  stroke="rgba(255,255,255,.22)" stroke-width="1.3"/>
          <path class="vp d6" d="M210 468 C234 482,260 496,304 514" stroke="rgba(255,255,255,.19)" stroke-width="1.1"/>
          <path class="vp d7" d="M210 524 C226 534,246 544,276 555" stroke="rgba(255,255,255,.15)" stroke-width=".9"/>
          <path class="vs d8"  d="M174 140 C154 152,132 163,104 175" stroke="rgba(255,255,255,.19)" stroke-width=".85"/>
          <path class="vs d8"  d="M148 162 C128 175,104 187,74  200" stroke="rgba(255,255,255,.16)" stroke-width=".75"/>
          <path class="vs d9"  d="M168 216 C145 231,118 246,84  263" stroke="rgba(255,255,255,.19)" stroke-width=".85"/>
          <path class="vs d9"  d="M140 238 C118 254,92  268,58  284" stroke="rgba(255,255,255,.16)" stroke-width=".75"/>
          <path class="vs d10" d="M165 293 C140 310,112 325,72  345" stroke="rgba(255,255,255,.18)" stroke-width=".8"/>
          <path class="vs d10" d="M140 315 C116 333,88  348,52  365" stroke="rgba(255,255,255,.15)" stroke-width=".7"/>
          <path class="vs d11" d="M164 366 C140 384,114 398,78  415" stroke="rgba(255,255,255,.17)" stroke-width=".78"/>
          <path class="vs d11" d="M142 387 C120 404,96  418,64  432" stroke="rgba(255,255,255,.14)" stroke-width=".68"/>
          <path class="vs d12" d="M166 432 C146 448,124 460,94  473" stroke="rgba(255,255,255,.16)" stroke-width=".72"/>
          <path class="vs d12" d="M148 450 C130 464,110 475,84  486" stroke="rgba(255,255,255,.13)" stroke-width=".62"/>
          <path class="vs d8"  d="M246 140 C266 152,288 163,316 175" stroke="rgba(255,255,255,.19)" stroke-width=".85"/>
          <path class="vs d8"  d="M272 162 C292 175,316 187,346 200" stroke="rgba(255,255,255,.16)" stroke-width=".75"/>
          <path class="vs d9"  d="M252 216 C275 231,302 246,336 263" stroke="rgba(255,255,255,.19)" stroke-width=".85"/>
          <path class="vs d9"  d="M280 238 C302 254,328 268,362 284" stroke="rgba(255,255,255,.16)" stroke-width=".75"/>
          <path class="vs d10" d="M255 293 C280 310,308 325,348 345" stroke="rgba(255,255,255,.18)" stroke-width=".8"/>
          <path class="vs d10" d="M280 315 C304 333,332 348,368 365" stroke="rgba(255,255,255,.15)" stroke-width=".7"/>
          <path class="vs d11" d="M256 366 C280 384,306 398,342 415" stroke="rgba(255,255,255,.17)" stroke-width=".78"/>
          <path class="vs d11" d="M278 387 C300 404,324 418,356 432" stroke="rgba(255,255,255,.14)" stroke-width=".68"/>
          <path class="vs d12" d="M254 432 C274 448,296 460,326 473" stroke="rgba(255,255,255,.16)" stroke-width=".72"/>
          <path class="vs d12" d="M272 450 C290 464,310 475,336 486" stroke="rgba(255,255,255,.13)" stroke-width=".62"/>
          <path class="vt d13" d="M108 178 C96 187,82 196,66 205"   stroke="rgba(255,255,255,.13)" stroke-width=".55"/>
          <path class="vt d13" d="M88  266 C74 277,58 287,42 296"   stroke="rgba(255,255,255,.12)" stroke-width=".5"/>
          <path class="vt d14" d="M74  348 C60 360,46 370,30 380"   stroke="rgba(255,255,255,.11)" stroke-width=".5"/>
          <path class="vt d14" d="M80  418 C66 430,52 440,36 450"   stroke="rgba(255,255,255,.1)"  stroke-width=".45"/>
          <path class="vt d13" d="M312 178 C324 187,338 196,354 205" stroke="rgba(255,255,255,.13)" stroke-width=".55"/>
          <path class="vt d13" d="M332 266 C346 277,362 287,378 296" stroke="rgba(255,255,255,.12)" stroke-width=".5"/>
          <path class="vt d14" d="M346 348 C360 360,374 370,390 380" stroke="rgba(255,255,255,.11)" stroke-width=".5"/>
          <path class="vt d14" d="M340 418 C354 430,368 440,384 450" stroke="rgba(255,255,255,.1)"  stroke-width=".45"/>
        </g>
        <rect id="leafSheen" x="-80" y="0" width="300" height="760" fill="url(#sheen)"/>
        <path d="M210 8 C295 55,415 185,420 330 C425 470,355 625,272 705 C248 728,228 742,210 746 C192 742,172 728,148 705 C65 625,-5 470,0 330 C5 185,125 55,210 8 Z"
              fill="none" stroke="rgba(255,255,255,.1)" stroke-width="10"/>
      </g>
      <path d="M210 744 C206 768,204 790,210 806"
            stroke="#12381f" stroke-width="4.5" fill="none" stroke-linecap="round" opacity=".55"/>
      <g class="leaf-text-group" transform="translate(210, 370)">
        <line x1="-55" y1="-130" x2="55" y2="-130" stroke="rgba(255,255,255,.35)" stroke-width="1" stroke-linecap="round"/>
        <g transform="translate(0,-108)">
          <circle cx="0" cy="0" r="20" fill="rgba(255,255,255,.12)" stroke="rgba(255,255,255,.3)" stroke-width="1.2"/>
          <path d="M-9 -6 L-5 8 L0 -2 L5 8 L9 -6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        </g>
        <text x="0" y="-60" font-family="Cormorant Garamond, serif" font-size="28" font-weight="700"
              fill="white" text-anchor="middle" letter-spacing="3" style="text-shadow:0 2px 12px rgba(0,0,0,.3)">
          WON MEDIA
        </text>
        <text x="0" y="-32" font-family="Cormorant Garamond, serif" font-size="12" font-style="italic"
              fill="rgba(255,255,255,.78)" text-anchor="middle" letter-spacing="1.5">
          Stories that grow from the ground up
        </text>
        <g fill="rgba(255,255,255,.4)">
          <circle cx="-38" cy="-14" r="1.8"/>
          <circle cx="0"   cy="-14" r="1.8"/>
          <circle cx="38"  cy="-14" r="1.8"/>
        </g>
        <text x="0" y="14" font-family="Cormorant Garamond, serif" font-size="13.5" font-weight="600"
              fill="rgba(255,255,255,.92)" text-anchor="middle" letter-spacing=".5">
          Từ những hạt mầm nhỏ bé,
        </text>
        <text x="0" y="34" font-family="Cormorant Garamond, serif" font-size="13.5" font-weight="600"
              fill="rgba(255,255,255,.92)" text-anchor="middle" letter-spacing=".5">
          những câu chuyện lớn nảy sinh.
        </text>
        <line x1="-40" y1="52" x2="40" y2="52" stroke="rgba(255,255,255,.3)" stroke-width="1" stroke-linecap="round"/>
        <text x="0" y="70" font-family="DM Sans, sans-serif" font-size="9" font-weight="300"
              fill="rgba(255,255,255,.45)" text-anchor="middle" letter-spacing="2">
          WONMEDIA.COM
        </text>
      </g>
    </g>
  </svg>

  <!-- BRAND CORNER -->
  <div class="brand-corner">
    <div class="brand-icon">
      <svg width="17" height="14" viewBox="0 0 34 28" fill="none">
        <path d="M2 3L8 25L17 10L26 25L32 3" stroke="white" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>
    <span class="brand-corner-name">Won Media</span>
  </div>

  <!-- FORM PANEL -->
  <div class="form-panel">
    <div class="form-title">@yield('form-title', 'Đăng nhập')</div>
    <div class="form-sub">@yield('form-sub', '')</div>

    @if (session('success'))
      <div class="flash flash-success">{{ session('success') }}</div>
    @endif

    @if (session('warning'))
      <div class="flash flash-warning">{{ session('warning') }}</div>
    @endif

    @if (session('error'))
      <div class="flash flash-error">{{ session('error') }}</div>
    @endif

    @yield('content')
  </div>

</div>
<script>
  document.querySelectorAll('input[type="email"],input[type="password"],input[type="text"]').forEach(el => {
    el.addEventListener('focus', () => {
      const ico = el.closest('.input-wrap')?.querySelector('.ico');
      if (ico) ico.style.color = '#3fa85e';
    });
    el.addEventListener('blur', () => {
      const ico = el.closest('.input-wrap')?.querySelector('.ico');
      if (ico) ico.style.color = '#b0cebb';
    });
  });

  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('.btn-submit');
      if (btn) {
        btn.disabled = true;
        btn.textContent = 'Đang xử lý…';
      }
    });
  });
</script>
</body>
</html>
