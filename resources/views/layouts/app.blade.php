<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | TB. Nusantara Ilmu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ===== Tema: Aesthetic Bookshop (hijau pinus, krem hangat, emas lembut) ===== */
        :root {
            --pp-forest:#1f3a2c; --pp-forest-2:#2d4d3b; --pp-forest-3:#16291f;
            --pp-cream:#faf6ee; --pp-paper:#fffdf8; --pp-sand:#f1e8d8; --pp-line:#e8dfcd;
            --pp-gold:#b8935a; --pp-gold-d:#9c7a45; --pp-terra:#b4532f;
            --pp-ink:#2a2620; --pp-muted:#7a7266;
            --pp-serif:'Playfair Display', Georgia, 'Times New Roman', serif;

            --bs-body-font-family:'DM Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            --bs-body-bg:var(--pp-cream); --bs-body-color:var(--pp-ink);
            --bs-body-bg-rgb:250,246,238; --bs-body-color-rgb:42,38,32;
            --bs-secondary-color:var(--pp-muted); --bs-border-color:var(--pp-line);
            --bs-link-color:var(--pp-forest); --bs-link-color-rgb:31,58,44;
            --bs-link-hover-color:var(--pp-gold-d); --bs-link-hover-color-rgb:156,122,69;
            --bs-primary:#1f3a2c; --bs-primary-rgb:31,58,44;
            --bs-success:#3f6b4f; --bs-success-rgb:63,107,79;
            --bs-warning:#c9a15d; --bs-warning-rgb:201,161,93;
            --bs-danger:#b4532f; --bs-danger-rgb:180,83,47;
            --bs-info:#4f7a8a; --bs-info-rgb:79,122,138;
            --bs-border-radius:.75rem; --bs-border-radius-sm:.5rem; --bs-border-radius-lg:1rem;
        }
        body { background:var(--pp-cream); color:var(--pp-ink); -webkit-font-smoothing:antialiased; }
        h1,h2,h3,h4,h5,.pp-serif { font-family:var(--pp-serif); font-weight:600; letter-spacing:-.01em; color:var(--pp-forest); }
        h6 { font-weight:700; color:var(--pp-forest); }
        a { text-underline-offset:3px; }
        .text-muted { color:var(--pp-muted) !important; }
        .text-primary { color:var(--pp-forest) !important; }
        .bg-primary { background-color:var(--pp-forest) !important; }
        main.container { padding-top:1.75rem; }

        /* ----- Top bar & navbar ----- */
        .pp-topbar { background:var(--pp-forest-3); color:#e9e0cc; font-size:.78rem; letter-spacing:.03em; }
        .pp-topbar .container { display:flex; justify-content:space-between; gap:1rem; padding-top:.45rem; padding-bottom:.45rem; }
        .pp-topbar i { color:var(--pp-gold); margin-right:.35rem; }
        .pp-nav { background:rgba(255,253,248,.92); backdrop-filter:blur(8px); border-bottom:1px solid var(--pp-line); padding:.7rem 0; position:sticky; top:0; z-index:1030; }
        .pp-brand { display:flex; align-items:center; gap:.65rem; text-decoration:none !important; }
        .pp-brand-mark { width:38px; height:38px; border-radius:10px; background:var(--pp-forest); color:var(--pp-gold); display:grid; place-items:center; font-size:1.2rem; }
        .pp-brand-name { font-family:var(--pp-serif); font-weight:700; font-size:1.2rem; color:var(--pp-forest); line-height:1.05; display:block; }
        .pp-brand-sub { font-size:.6rem; letter-spacing:.22em; color:var(--pp-gold-d); text-transform:uppercase; display:block; margin-top:2px; }
        .pp-nav .nav-link { font-size:.82rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; color:var(--pp-ink); padding:.5rem .85rem !important; position:relative; }
        .pp-nav .nav-link::after { content:''; position:absolute; left:.85rem; right:.85rem; bottom:.15rem; height:2px; background:var(--pp-gold); transform:scaleX(0); transform-origin:left; transition:transform .25s; }
        .pp-nav .nav-link:hover, .pp-nav .nav-link:focus { color:var(--pp-forest); }
        .pp-nav .nav-link:hover::after { transform:scaleX(1); }
        .pp-nav .dropdown-toggle::after { display:none; }
        .pp-nav .navbar-toggler { border:1px solid var(--pp-line); padding:.35rem .6rem; }
        .pp-nav .navbar-toggler:focus { box-shadow:0 0 0 .2rem rgba(31,58,44,.15); }
        .pp-nav .badge.bg-warning { background:var(--pp-forest) !important; color:#fff !important; border-radius:999px; font-size:.68rem; }
        .pp-nav .badge.bg-light { background:var(--pp-sand) !important; color:var(--pp-forest) !important; border-radius:999px; font-weight:600; }
        .pp-nav .btn-warning { background:var(--pp-forest); border-color:var(--pp-forest); color:#fff; border-radius:999px; padding:.4rem 1.1rem; font-weight:600; letter-spacing:.03em; }
        .pp-nav .btn-warning:hover { background:var(--pp-forest-2); border-color:var(--pp-forest-2); }
        .dropdown-menu { border:1px solid var(--pp-line); border-radius:.9rem; box-shadow:0 12px 30px rgba(42,38,32,.12); padding:.4rem; }
        .dropdown-item { border-radius:.55rem; font-size:.9rem; }
        .dropdown-item:hover { background:var(--pp-sand); }
        @media (max-width:991.98px) { .pp-topbar .d-none-sm-only { display:none; } .pp-nav .nav-link::after { display:none; } }

        /* ----- Cards, tables, forms ----- */
        .card { border:1px solid var(--pp-line); border-radius:1rem; background:var(--pp-paper); box-shadow:0 2px 10px rgba(42,38,32,.04); }
        .card.bg-primary { background:linear-gradient(135deg,var(--pp-forest),var(--pp-forest-2)) !important; border-color:transparent; }
        .card.bg-primary .btn-warning { background:var(--pp-gold); border-color:var(--pp-gold); color:#fff; border-radius:999px; }
        .bg-white { background:var(--pp-paper) !important; }
        .rounded.shadow-sm.bg-white { border:1px solid var(--pp-line); }
        .book-cover { aspect-ratio:3/4; object-fit:cover; width:100%; }
        .stat-icon { font-size:1.9rem; opacity:.85; }
        .table { --bs-table-bg:transparent; --bs-table-hover-bg:rgba(184,147,90,.07); --bs-table-border-color:var(--pp-line); }
        .table thead th { background:var(--pp-sand); color:var(--pp-forest); font-size:.72rem; text-transform:uppercase; letter-spacing:.08em; font-weight:700; border-bottom:0; padding-top:.8rem; padding-bottom:.8rem; white-space:nowrap; }
        .card > .table-responsive > .table thead th:first-child, .card > .table-responsive { border-top-left-radius:1rem; border-top-right-radius:1rem; }
        .card > .table-responsive { overflow-x:auto; }
        .table tfoot th { border-top:2px solid var(--pp-line); }
        .form-control, .form-select { border-radius:.7rem; border-color:var(--pp-line); background-color:#fff; padding-top:.55rem; padding-bottom:.55rem; }
        .form-control-sm, .form-select-sm { padding-top:.3rem; padding-bottom:.3rem; border-radius:.55rem; }
        .form-control:focus, .form-select:focus { border-color:var(--pp-gold); box-shadow:0 0 0 .22rem rgba(184,147,90,.2); }
        .form-label { font-weight:600; font-size:.85rem; color:var(--pp-forest); }
        .form-check-input:checked { background-color:var(--pp-forest); border-color:var(--pp-forest); }
        .form-check-input:focus { border-color:var(--pp-gold); box-shadow:0 0 0 .22rem rgba(184,147,90,.2); }
        .list-group-item { background:transparent; border-color:var(--pp-line); }

        /* ----- Buttons ----- */
        .btn { border-radius:.7rem; font-weight:600; letter-spacing:.01em; transition:all .2s; }
        .btn-primary { --bs-btn-bg:var(--pp-forest); --bs-btn-border-color:var(--pp-forest); --bs-btn-hover-bg:var(--pp-forest-2); --bs-btn-hover-border-color:var(--pp-forest-2); --bs-btn-active-bg:var(--pp-forest-3); --bs-btn-active-border-color:var(--pp-forest-3); --bs-btn-disabled-bg:var(--pp-forest); --bs-btn-disabled-border-color:var(--pp-forest); --bs-btn-focus-shadow-rgb:31,58,44; }
        .btn-outline-primary { --bs-btn-color:var(--pp-forest); --bs-btn-border-color:var(--pp-forest); --bs-btn-hover-bg:var(--pp-forest); --bs-btn-hover-border-color:var(--pp-forest); --bs-btn-active-bg:var(--pp-forest); --bs-btn-active-border-color:var(--pp-forest); --bs-btn-focus-shadow-rgb:31,58,44; }
        .btn-success { --bs-btn-bg:var(--pp-gold-d); --bs-btn-border-color:var(--pp-gold-d); --bs-btn-hover-bg:#876838; --bs-btn-hover-border-color:#876838; --bs-btn-active-bg:#7a5d32; --bs-btn-active-border-color:#7a5d32; --bs-btn-focus-shadow-rgb:156,122,69; }
        .btn-warning { --bs-btn-bg:var(--pp-gold); --bs-btn-border-color:var(--pp-gold); --bs-btn-color:#fff; --bs-btn-hover-bg:var(--pp-gold-d); --bs-btn-hover-border-color:var(--pp-gold-d); --bs-btn-hover-color:#fff; --bs-btn-active-bg:var(--pp-gold-d); --bs-btn-active-border-color:var(--pp-gold-d); --bs-btn-active-color:#fff; }
        .btn-danger { --bs-btn-bg:var(--pp-terra); --bs-btn-border-color:var(--pp-terra); --bs-btn-hover-bg:#9a4426; --bs-btn-hover-border-color:#9a4426; --bs-btn-active-bg:#8a3c21; --bs-btn-active-border-color:#8a3c21; }
        .btn-outline-danger { --bs-btn-color:var(--pp-terra); --bs-btn-border-color:var(--pp-terra); --bs-btn-hover-bg:var(--pp-terra); --bs-btn-hover-border-color:var(--pp-terra); --bs-btn-active-bg:var(--pp-terra); --bs-btn-active-border-color:var(--pp-terra); }
        .btn-light { --bs-btn-bg:var(--pp-sand); --bs-btn-border-color:var(--pp-sand); --bs-btn-hover-bg:#e8dcc5; --bs-btn-hover-border-color:#e8dcc5; --bs-btn-color:var(--pp-forest); }
        .btn-outline-secondary { --bs-btn-color:var(--pp-ink); --bs-btn-border-color:#cfc4ae; --bs-btn-hover-bg:var(--pp-sand); --bs-btn-hover-border-color:#cfc4ae; --bs-btn-hover-color:var(--pp-forest); --bs-btn-active-bg:var(--pp-sand); --bs-btn-active-color:var(--pp-forest); --bs-btn-active-border-color:#cfc4ae; }
        .btn-check:checked + .btn-outline-primary { color:#fff; }
        .btn-pp-pill { border-radius:999px; padding:.7rem 1.6rem; }

        /* ----- Badges & alerts ----- */
        .badge { font-weight:600; letter-spacing:.03em; border-radius:999px; padding:.4em .75em; }
        .badge.bg-light { background:var(--pp-sand) !important; color:var(--pp-forest) !important; }
        .alert { border:0; border-radius:.9rem; border-left:4px solid; }
        .alert-success { background:#e8f1ea; color:#2c4d38; border-color:#3f6b4f; }
        .alert-danger { background:#f8e7df; color:#7a3419; border-color:var(--pp-terra); }
        .alert-info { background:#e6eff2; color:#2f5663; border-color:#4f7a8a; }
        .alert-warning { background:#f7eedb; color:#7a5d27; border-color:var(--pp-gold); }
        .page-link { color:var(--pp-forest); border-color:var(--pp-line); }
        .page-item.active .page-link { background:var(--pp-forest); border-color:var(--pp-forest); color:#fff; }
        .page-link:hover { background:var(--pp-sand); color:var(--pp-forest); }
        .pagination { gap:.25rem; flex-wrap:wrap; } .page-item .page-link { border-radius:.6rem !important; }

        /* ----- Elemen katalog ----- */
        .pp-eyebrow { font-size:.72rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--pp-gold-d); }
        .pp-section-title { font-size:1.75rem; margin:.15rem 0 0; }
        .pp-hero { position:relative; overflow:hidden; border-radius:1.5rem; padding:3.5rem 3rem 5.2rem;
            background:radial-gradient(900px 400px at 85% 20%, rgba(184,147,90,.28), transparent 60%), linear-gradient(120deg,#fbf3e3 0%, #f3e6cc 55%, #ead9b7 100%);
            border:1px solid var(--pp-line); }
        .pp-hero h1 { font-size:clamp(2.1rem,4.6vw,3.5rem); line-height:1.08; margin:.7rem 0 1rem; }
        .pp-hero p.lead { font-size:1.05rem; color:#5d5548; max-width:30rem; }
        .pp-hero .btn-pp-dark { background:var(--pp-forest); color:#fff; border:1px solid var(--pp-forest); }
        .pp-hero .btn-pp-dark:hover { background:var(--pp-forest-2); }
        .pp-hero .btn-pp-ghost { background:rgba(255,253,248,.7); color:var(--pp-forest); border:1px solid var(--pp-forest); }
        .pp-hero .btn-pp-ghost:hover { background:var(--pp-forest); color:#fff; }
        .pp-hero-stack { position:relative; height:340px; }
        .pp-hero-stack img { position:absolute; width:46%; aspect-ratio:3/4; object-fit:cover; border-radius:.45rem; box-shadow:0 22px 40px -12px rgba(31,58,44,.45), 0 4px 10px rgba(0,0,0,.12); background:#fff; }
        .pp-hero-stack img:nth-child(1) { left:2%; top:14%; transform:rotate(-7deg); }
        .pp-hero-stack img:nth-child(2) { left:27%; top:0; transform:rotate(1deg); z-index:2; width:50%; }
        .pp-hero-stack img:nth-child(3) { right:0; top:20%; transform:rotate(8deg); }
        .pp-hero-seal { position:absolute; right:3%; bottom:-4%; z-index:3; width:104px; height:104px; border-radius:50%; background:var(--pp-forest); color:#f3e6cc; display:grid; place-items:center; text-align:center; font-family:var(--pp-serif); font-size:.95rem; line-height:1.15; padding:.5rem; box-shadow:0 10px 24px rgba(31,58,44,.35); }
        .pp-hero-seal small { display:block; font-family:var(--bs-body-font-family); letter-spacing:.12em; font-size:.55rem; text-transform:uppercase; color:var(--pp-gold); margin-top:.15rem; }
        .pp-hero-deco { position:absolute; inset:auto auto -60px -60px; width:220px; height:220px; border-radius:50%; border:1px solid rgba(184,147,90,.35); }
        .pp-features { margin-top:-1.6rem; position:relative; z-index:5; background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1.1rem; box-shadow:0 14px 34px -14px rgba(42,38,32,.18); padding:1.1rem 1.4rem; }
        .pp-feature { display:flex; align-items:center; gap:.8rem; }
        .pp-feature i { font-size:1.5rem; color:var(--pp-gold-d); }
        .pp-feature strong { display:block; font-size:.78rem; text-transform:uppercase; letter-spacing:.07em; color:var(--pp-forest); }
        .pp-feature span { font-size:.78rem; color:var(--pp-muted); }
        .pp-cats { display:grid; grid-template-columns:repeat(auto-fit,minmax(125px,1fr)); gap:.9rem; }
        .pp-cat { display:flex; flex-direction:column; align-items:center; gap:.55rem; text-align:center; padding:1.15rem .6rem; border-radius:1.1rem; background:var(--pp-paper); border:1px solid var(--pp-line); text-decoration:none !important; color:var(--pp-forest); font-weight:600; font-size:.9rem; transition:all .25s; }
        .pp-cat i { width:52px; height:52px; border-radius:50%; display:grid; place-items:center; background:var(--pp-sand); color:var(--pp-gold-d); font-size:1.3rem; transition:all .25s; }
        .pp-cat:hover, .pp-cat.active { background:var(--pp-forest); color:#fff; border-color:var(--pp-forest); transform:translateY(-3px); box-shadow:0 14px 24px -14px rgba(31,58,44,.6); }
        .pp-cat:hover i, .pp-cat.active i { background:rgba(255,255,255,.12); color:#e8c98f; }
        .pp-search { background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1.1rem; padding:.9rem; box-shadow:0 2px 10px rgba(42,38,32,.04); }
        .pp-search .form-control, .pp-search .form-select { background-color:var(--pp-cream); }
        .pp-book { position:relative; height:100%; display:flex; flex-direction:column; background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1.1rem; padding:.8rem; transition:transform .25s, box-shadow .25s; }
        .pp-book:hover { transform:translateY(-5px); box-shadow:0 22px 34px -20px rgba(31,58,44,.4); }
        .pp-book-cover { position:relative; display:block; border-radius:.7rem; overflow:hidden; background:var(--pp-sand); box-shadow:0 10px 18px -10px rgba(42,38,32,.45); }
        .pp-book-cover img { transition:transform .5s; display:block; }
        .pp-book:hover .pp-book-cover img { transform:scale(1.04); }
        .pp-book-flag { position:absolute; top:.55rem; left:.55rem; background:var(--pp-terra); color:#fff; font-size:.65rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; padding:.25rem .6rem; border-radius:999px; }
        .pp-book-cat { font-size:.66rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; color:var(--pp-gold-d); margin-top:.85rem; }
        .pp-book-title { font-family:var(--pp-serif); font-weight:600; font-size:1.02rem; line-height:1.3; color:var(--pp-forest); text-decoration:none; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; margin:.2rem 0 .1rem; }
        .pp-book-title:hover { color:var(--pp-gold-d); }
        .pp-book-author { font-size:.82rem; color:var(--pp-muted); }
        .pp-book-foot { margin-top:auto; padding-top:.7rem; display:flex; justify-content:space-between; align-items:flex-end; gap:.5rem; border-top:1px dashed var(--pp-line); }
        .pp-book-price { font-family:var(--pp-serif); font-weight:700; font-size:1.08rem; color:var(--pp-forest); }
        .pp-stock { font-size:.72rem; font-weight:600; }
        .pp-stock::before { content:''; display:inline-block; width:7px; height:7px; border-radius:50%; background:currentColor; margin-right:.35rem; }
        .pp-detail-cover { border-radius:.9rem; box-shadow:0 26px 40px -18px rgba(31,58,44,.5); }
        .pp-detail-title { font-size:2.1rem; line-height:1.15; }
        .pp-detail-price { font-family:var(--pp-serif); font-size:2rem; font-weight:700; color:var(--pp-forest); }
        .pp-meta td:first-child { padding-right:1.75rem; }
        .pp-meta td { padding:.4rem 0; border-color:var(--pp-line); font-size:.92rem; }
        .pp-auth .card { border-radius:1.4rem; box-shadow:0 24px 50px -28px rgba(31,58,44,.45); }
        .pp-auth h4 { font-size:1.6rem; }

        /* ----- Footer ----- */
        .pp-footer { background:var(--pp-forest); color:#d8d2c0; margin-top:3rem; padding:3rem 0 0; }
        .pp-footer h6 { color:#fff; text-transform:uppercase; letter-spacing:.14em; font-size:.74rem; margin-bottom:1rem; }
        .pp-footer a { color:#d8d2c0; text-decoration:none; font-size:.9rem; }
        .pp-footer a:hover { color:var(--pp-gold); }
        .pp-footer ul { list-style:none; padding:0; margin:0; } .pp-footer li { margin-bottom:.5rem; }
        .pp-footer .pp-brand-name { color:#fff; } .pp-footer .pp-brand-mark { background:rgba(255,255,255,.08); }
        .pp-footer-bottom { border-top:1px solid rgba(255,255,255,.12); margin-top:2.2rem; padding:1.1rem 0; font-size:.8rem; color:#a9b3a6; }

        @media (max-width:767.98px) {
            .pp-hero { padding:2.2rem 1.4rem 3.2rem; border-radius:1.2rem; }
            .pp-hero-stack { height:260px; margin-top:1.8rem; }
            .pp-hero-seal { width:84px; height:84px; font-size:.8rem; }
            .pp-features { margin-top:-1rem; }
        }

        /* ---- Banner promosi ---- */
        .pp-banner { border-radius:1.1rem; overflow:hidden; border:1px solid var(--pp-line); background:var(--pp-sand); }
        .pp-banner img { width:100%; aspect-ratio:3/1; object-fit:cover; display:block; }
        .pp-banner-empty { aspect-ratio:3/1; min-height:150px; display:grid; place-items:center; text-align:center; color:#e9e0cc; padding:1rem;
            background:linear-gradient(135deg,var(--pp-forest),var(--pp-forest-2)); position:relative; }
        .pp-banner-empty::before { content:''; position:absolute; inset:12px; border:1.5px dashed rgba(184,147,90,.7); border-radius:.8rem; }
        .pp-banner-empty strong { font-family:var(--pp-serif); font-size:1.5rem; color:#fff; display:block; }
        .pp-banner-empty small { color:var(--pp-gold); letter-spacing:.08em; }
        /* ---- Terlaris ---- */
        .pp-rank { position:absolute; top:.5rem; left:.5rem; background:var(--pp-gold-d); color:#fff; font-weight:700; font-size:.75rem; border-radius:999px; padding:.15rem .6rem; z-index:2; }
        /* ---- Live chat / Hubungi kami ---- */
        .pp-chat { position:fixed; right:1.1rem; bottom:1.1rem; z-index:1040; display:flex; flex-direction:column; align-items:flex-end; gap:.7rem; }
        .pp-chat-fab { border:0; background:var(--pp-forest); color:#fff; border-radius:999px; padding:.75rem 1.2rem; font-weight:600; box-shadow:0 10px 24px -8px rgba(31,58,44,.6); display:flex; align-items:center; gap:.5rem; }
        .pp-chat-fab:hover { background:var(--pp-forest-2); }
        .pp-chat-fab i { color:var(--pp-gold); font-size:1.15rem; }
        .pp-chat-panel { width:min(340px, calc(100vw - 2.2rem)); background:var(--pp-paper); border:1px solid var(--pp-line); border-radius:1rem; overflow:hidden; box-shadow:0 18px 40px -12px rgba(42,38,32,.35); }
        .pp-chat-panel[hidden] { display:none; }
        .pp-chat-head { background:var(--pp-forest); color:#fff; padding:.9rem 1rem; display:flex; justify-content:space-between; align-items:flex-start; }
        .pp-chat-head strong { font-family:var(--pp-serif); font-size:1.1rem; display:block; }
        .pp-chat-head small { color:#cfd8cb; }
        .pp-dot { display:inline-block; width:8px; height:8px; border-radius:50%; background:#c0b9a8; margin-right:.4rem; }
        .pp-dot.on { background:#4ade80; }
        .pp-chat-body { padding:1rem; }
        .pp-bubble { background:var(--pp-sand); border-radius:.2rem 1rem 1rem 1rem; padding:.7rem .9rem; font-size:.9rem; margin-bottom:.9rem; }
        .pp-chat-hours { border:1px solid var(--pp-line); border-radius:.7rem; padding:.7rem .85rem; font-size:.82rem; margin-bottom:.8rem; }
        .pp-chat-title { font-weight:700; color:var(--pp-forest); margin-bottom:.3rem; }
        .pp-chat-btn { background:#25d366; color:#fff; font-weight:700; border-radius:999px; padding:.6rem 1rem; }
        .pp-chat-btn:hover { background:#1eb757; color:#fff; }
        @media (max-width:575px) { .pp-chat-fab span { display:none; } .pp-chat-fab { padding:.85rem; } }
    </style>
</head>
<body>
@php($u = auth()->user())
<div class="pp-topbar d-print-none">
    <div class="container">
        <span><i class="bi bi-bag-check"></i>Pesan online, ambil langsung di toko</span>
        <span class="d-none d-md-inline"><i class="bi bi-shield-check"></i>Pembayaran aman melalui payment gateway</span>
    </div>
</div>
<nav class="navbar navbar-expand-lg navbar-light pp-nav">
    <div class="container">
        <a class="navbar-brand pp-brand m-0" href="{{ route('catalog.index') }}">
            <span class="pp-brand-mark"><i class="bi bi-book-half"></i></span>
            <span><span class="pp-brand-name">TB. Nusantara Ilmu</span><span class="pp-brand-sub">Toko Buku</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav mx-lg-auto mt-3 mt-lg-0">
                @if($u?->isAdmin())
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.books.index') }}">Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.users.index') }}">User</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.reports.index') }}">Laporan</a></li>
                @endif
                @if($u?->isStaff())
                    <li class="nav-item"><a class="nav-link" href="{{ route('kasir.pos') }}">Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kasir.history') }}">Riwayat</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('kasir.orders') }}">Pesanan Online</a></li>
                    @if($u->isKasir())
                        <li class="nav-item"><a class="nav-link" href="{{ route('kasir.dashboard') }}">Dashboard</a></li>
                    @endif
                @endif
                @if($u?->isPembeli())
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalog.index') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pembeli.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('orders.history') }}">Riwayat Pembelian</a></li>
                @endif
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('catalog.index') }}">Katalog</a></li>
                @endguest
                @if(! $u?->isStaff())
                    <li class="nav-item"><a class="nav-link" href="#" data-chat-toggle>Hubungi Kami</a></li>
                @endif
            </ul>
            <ul class="navbar-nav align-items-lg-center mb-2 mb-lg-0">
                @if($u?->isPembeli())
                    <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3"></i> Keranjang
                        <span class="badge bg-warning text-dark">{{ (new \App\Services\CartService('pembeli'))->count() }}</span></a></li>
                @endif
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> {{ $u->name }}
                            <span class="badge bg-light text-primary">{{ ucfirst($u->role) }}</span></a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-warning btn-sm ms-lg-2 mt-2 mt-lg-0" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="pp-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="pp-brand mb-3" href="{{ route('catalog.index') }}">
                    <span class="pp-brand-mark"><i class="bi bi-book-half"></i></span>
                    <span><span class="pp-brand-name">TB. Nusantara Ilmu</span><span class="pp-brand-sub">Toko Buku</span></span>
                </a>
                <p class="small mt-3 mb-0" style="max-width:24rem;color:#b9c2b6">Kami percaya buku punya kekuatan untuk mengubah hidup. Temukan bacaan favoritmu, dari cerita yang menghangatkan sampai ilmu yang membuka wawasan.</p>
            </div>
            <div class="col-6 col-lg-3 offset-lg-1">
                <h6>Jelajahi</h6>
                <ul>
                    <li><a href="{{ route('catalog.index') }}">Katalog Buku</a></li>
                    @guest
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Daftar</a></li>
                        <li><a href="#" data-chat-toggle>Hubungi Kami</a></li>
                    @else
                        <li><a href="{{ $u->isPembeli() ? route('pembeli.dashboard') : route('dashboard') }}">Dashboard</a></li>
                        @if(! $u->isStaff())<li><a href="#" data-chat-toggle>Hubungi Kami</a></li>@endif
                        <li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
                    @endguest
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Layanan</h6>
                <ul>
                    <li><span class="small"><i class="bi bi-shop me-2" style="color:var(--pp-gold)"></i>Ambil pesanan di toko</span></li>
                    <li><span class="small"><i class="bi bi-credit-card me-2" style="color:var(--pp-gold)"></i>Pembayaran aman</span></li>
                    <li><span class="small"><i class="bi bi-book me-2" style="color:var(--pp-gold)"></i>Koleksi buku lengkap</span></li>
                </ul>
            </div>
        </div>
        <div class="pp-footer-bottom d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} TB. Nusantara Ilmu &middot; Projek UAS PWL</span>
            <span>Dibuat dengan <i class="bi bi-heart-fill" style="color:var(--pp-gold)"></i> untuk para pecinta buku</span>
        </div>
    </div>
</footer>

@if(! $u?->isStaff())@include('partials.contact')@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
