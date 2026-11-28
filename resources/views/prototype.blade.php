<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
@include('partials.favicon')
    <title>Prototype — Tanoh Nanggroe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green: #4a8528;
            --green-dark: #27552c;
            --green-deep: #173c26;
            --lime: #c6e03a;
            --ink: #1d2730;
            --muted: #8c9395;
            --paper: #f7f6fb;
            --line: #eeedf1;
            --pink: #fff0ef;
            --shadow: 0 16px 42px rgba(8, 15, 20, .24);
        }
        * { box-sizing: border-box; }
        html { background: #10151b; }
        body {
            margin: 0;
            color: #f5f6f7;
            background:
                radial-gradient(ellipse at 48% -15%, rgba(86, 116, 71, .21), transparent 35%),
                radial-gradient(ellipse at 92% 70%, rgba(38, 63, 53, .16), transparent 35%),
                #10151b;
            font-family: "DM Sans", Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            min-height: 100vh;
        }
        button, input { font: inherit; }
        button { cursor: pointer; }
        .presentation { min-height: 100vh; padding: 34px 0 54px; }
        .presentation-head {
            display: flex; align-items: flex-end; justify-content: space-between;
            max-width: 1540px; margin: 0 auto 28px; padding: 0 36px;
        }
        .eyebrow { color: #a4c484; font-size: 10px; font-weight: 800; letter-spacing: .22em; text-transform: uppercase; }
        .presentation-head h1 { font-size: 24px; letter-spacing: -.04em; margin: 7px 0 0; font-weight: 600; }
        .presentation-head h1 span { color: #a8c987; font-family: "Playfair Display", Georgia, serif; font-weight: 600; }
        .board-note { color: #7d858a; font-size: 11px; display: flex; gap: 8px; align-items: center; }
        .board-note svg { width: 15px; height: 15px; }
        .board {
            display: flex; align-items: flex-start; gap: 28px;
            width: 100%; overflow-x: auto; overflow-y: hidden;
            padding: 0 max(36px, calc((100vw - 1540px) / 2 + 36px)) 35px;
            scroll-snap-type: x proximity; scrollbar-color: #39434a #171d23; scrollbar-width: thin;
        }
        .screen-column { flex: 0 0 auto; scroll-snap-align: start; width: 413px; }
        .screen-caption { display: flex; align-items: center; justify-content: space-between; margin: 0 6px 12px; }
        .screen-caption span { color: #9da6a8; font-size: 10px; text-transform: uppercase; letter-spacing: .15em; font-weight: 700; }
        .screen-caption b { color: #617069; font-size: 10px; font-weight: 600; }
        .phone {
            width: 413px; height: 874px; padding: 10px; position: relative; overflow: hidden;
            border-radius: 54px; background: linear-gradient(145deg, #555a5d, #171a1c 26%, #292d30 71%, #707274);
            box-shadow: var(--shadow), inset 0 1px 1px rgba(255,255,255,.5);
        }
        .phone:before { content: ""; position: absolute; width: 3px; height: 72px; left: -1px; top: 150px; border-radius: 3px; background: #52585a; }
        .phone:after { content: ""; position: absolute; width: 3px; height: 42px; right: -1px; top: 174px; border-radius: 3px; background: #52585a; }
        .phone-screen {
            width: 393px; height: 852px; overflow: hidden; position: relative; border-radius: 44px;
            background: var(--paper); color: var(--ink);
            background-image: url("data:image/svg+xml,%3Csvg width='140' height='90' viewBox='0 0 140 90' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M-10 23C22 1 43 2 72 22s50 21 78-1M-10 55c32-22 53-21 82-1s50 21 78-1' fill='none' stroke='%23e4e0ed' stroke-opacity='.25' stroke-width='1'/%3E%3C/svg%3E");
        }
        .statusbar {
            height: 45px; padding: 12px 27px 0; position: relative; z-index: 4; display: flex;
            align-items: flex-start; justify-content: space-between; color: #1d2730; font-size: 12px; font-weight: 800;
        }
        .statusbar.light { color: white; }
        .island { position: absolute; left: 50%; top: 8px; transform: translateX(-50%); height: 25px; width: 112px; border-radius: 18px; background: #111; }
        .status-icons { display: flex; align-items: center; gap: 5px; }
        .status-icons svg { width: 14px; height: 14px; }
        .page {
            height: 742px; overflow: auto; scrollbar-width: none; padding: 0 22px 24px;
        }
        .page::-webkit-scrollbar { display: none; }
        .bottom-safe { height: 65px; position: absolute; bottom: 0; left: 0; right: 0; background: rgba(255,255,255,.97); z-index: 5; }
        .home-indicator { position: absolute; bottom: 8px; left: 50%; transform: translateX(-50%); width: 118px; height: 4px; background: #17191c; border-radius: 5px; z-index: 7; }
        .bottom-nav {
            display: flex; justify-content: space-around; align-items: center; height: 56px; padding: 4px 12px 0;
            position: absolute; z-index: 6; left: 0; right: 0; bottom: 12px; background: rgba(255,255,255,.97);
        }
        .nav-item { background: none; border: 0; color: #9ba1a2; display: flex; flex-direction: column; align-items: center; gap: 4px; font-size: 9px; font-weight: 600; min-width: 58px; }
        .nav-item svg { width: 20px; height: 20px; stroke-width: 1.8; }
        .nav-item.active { color: var(--green); }
        .icon { width: 20px; height: 20px; display: block; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .icon-sm { width: 16px; height: 16px; }
        .round-button { border: 0; width: 39px; height: 39px; border-radius: 50%; background: #fff; color: var(--ink); display: grid; place-items: center; box-shadow: 0 4px 15px rgba(19,31,29,.1); }
        .round-button svg { width: 18px; height: 18px; }
        .section-head { display: flex; justify-content: space-between; align-items: center; margin: 24px 0 13px; }
        .section-head h3 { margin: 0; font-size: 16px; letter-spacing: -.035em; }
        .section-head button, .text-link { border: 0; background: none; color: var(--green); font-size: 11px; font-weight: 700; padding: 0; }
        .muted { color: var(--muted); }
        .pill { border-radius: 99px; display: inline-flex; align-items: center; gap: 5px; padding: 6px 10px; font-size: 9px; font-weight: 800; }
        .pill-green { background: #e8f4e3; color: #4c812e; }
        .pill-red { background: #fff0ee; color: #dc6960; }
        .pill-orange { background: #fff0dd; color: #d58a32; }
        .primary-btn {
            border: 0; border-radius: 14px; background: linear-gradient(135deg, #5d9b35, #3f7825); color: white;
            min-height: 49px; width: 100%; font-size: 13px; font-weight: 700; box-shadow: 0 9px 18px rgba(73,132,39,.2);
            display: inline-flex; justify-content: center; align-items: center; gap: 8px;
        }
        .secondary-btn { border: 1px solid #dfe4dc; border-radius: 13px; min-height: 42px; color: var(--green); background: white; font-size: 11px; font-weight: 700; }
        .logo-mark { display: grid; place-items: center; position: relative; border-radius: 50%; background: #faffea; color: #55822c; box-shadow: 0 11px 26px rgba(50,77,22,.12); }
        .logo-mark strong { font-family: "Playfair Display", Georgia, serif; font-size: 24px; font-weight: 700; letter-spacing: -.07em; }
        .logo-mark:after { content: "AVORA MART"; position: absolute; font-size: 6px; font-weight: 800; letter-spacing: .16em; bottom: 12px; }
        .splash-screen {
            height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative; overflow: hidden;
            background: linear-gradient(155deg, #c6e03a 0%, #b4d938 43%, #98cd32 100%);
        }
        .splash-screen:before, .splash-screen:after { content: ""; position: absolute; inset: -10%; background: url("data:image/svg+xml,%3Csvg width='280' height='150' viewBox='0 0 280 150' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M-20 38C36 4 75 4 128 38s92 34 146 0 96-34 146 0M-20 96c56-34 95-34 148 0s92 34 146 0 96-34 146 0' fill='none' stroke='%23ffffff' stroke-opacity='.17' stroke-width='2'/%3E%3C/svg%3E"); background-size: 280px 150px; transform: rotate(-13deg); }
        .splash-screen:after { transform: rotate(12deg) translateY(120px); opacity: .7; }
        .splash-logo { width: 146px; height: 146px; z-index: 1; background: rgba(255,255,245,.92); box-shadow: 0 20px 50px rgba(63,100,21,.2); }
        .splash-leaf { color: #fff; width: 30px; height: 30px; margin-bottom: 20px; }
        .splash-title { color: #fff; margin-top: 21px; font-size: 11px; font-weight: 800; letter-spacing: .26em; }
        .splash-copy { color: rgba(255,255,255,.84); font-size: 10px; letter-spacing: .09em; margin-top: 7px; }
        .splash-continue { position: absolute; z-index: 2; bottom: 82px; width: 54px; height: 54px; border: 1px solid rgba(255,255,255,.7); background: rgba(255,255,255,.19); border-radius: 50%; color: white; display: grid; place-items: center; }
        .splash-continue svg { width: 21px; height: 21px; }
        .login-scene {
            height: 355px; margin: -45px -22px 0; position: relative; background:
            linear-gradient(180deg, rgba(15,35,16,.02), rgba(15,35,16,.04) 60%, rgba(247,246,251,.95)),
            url("https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=900&q=85") center 48% / cover;
        }
        .login-card {
            position: relative; margin: -112px -6px 0; padding: 21px 19px 16px; z-index: 1; border-radius: 24px;
            background: rgba(255,255,255,.83); backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,.86);
            box-shadow: 0 15px 40px rgba(34,54,33,.12);
        }
        .login-card h2 { font-family: "Playfair Display", Georgia, serif; font-size: 22px; line-height: 1.18; letter-spacing: -.04em; margin: 0 0 7px; }
        .login-card > p { font-size: 10px; color: #8b9291; margin: 0 0 15px; }
        .field { height: 45px; border: 1px solid #e8e8e8; border-radius: 12px; display: flex; align-items: center; gap: 9px; padding: 0 12px; margin: 9px 0; background: rgba(255,255,255,.8); color: #99a09e; }
        .field svg { width: 17px; height: 17px; flex: 0 0 auto; }
        .field input { outline: none; border: 0; background: transparent; width: 100%; color: var(--ink); font-size: 10px; }
        .login-options { display: flex; justify-content: flex-end; margin: 3px 1px 12px; }
        .login-card .primary-btn { min-height: 44px; }
        .or-row { display: flex; align-items: center; gap: 10px; color: #a5a9a8; font-size: 9px; margin: 13px 0 10px; }
        .or-row:before, .or-row:after { content: ""; height: 1px; background: #e9e9e9; flex: 1; }
        .social-row { display: flex; gap: 9px; }
        .social-row button { flex: 1; height: 38px; border-radius: 11px; border: 1px solid #e6e8e6; background: white; color: #333; font-size: 10px; font-weight: 700; display: flex; gap: 7px; align-items: center; justify-content: center; }
        .login-footer { text-align: center; margin: 14px 0 0; font-size: 9px; color: #8c9290; }
        .login-footer button { color: var(--green); border: 0; background: none; font-weight: 800; padding: 0; }
        .welcome-top { padding-top: 6px; display: flex; align-items: center; justify-content: space-between; }
        .user-intro { display: flex; align-items: center; gap: 9px; }
        .leaf-avatar { width: 43px; height: 43px; border-radius: 15px; display: grid; place-items: center; background: #e9f4e1; color: var(--green); }
        .leaf-avatar svg { width: 21px; height: 21px; }
        .greeting { color: #929898; font-size: 10px; }
        .user-name { font-size: 15px; font-weight: 800; margin-top: 1px; }
        .user-location { display: flex; gap: 3px; align-items: center; margin-top: 3px; font-size: 9px; color: #858c8a; }
        .user-location svg { width: 12px; height: 12px; color: var(--green); }
        .top-actions { display: flex; gap: 8px; }
        .action-circle { width: 37px; height: 37px; border-radius: 50%; border: 1px solid #eeedf1; background: white; color: #55605c; display: grid; place-items: center; position: relative; }
        .action-circle svg { width: 17px; height: 17px; }
        .action-circle .dot { position: absolute; right: 8px; top: 8px; width: 5px; height: 5px; background: #ed796b; border: 1px solid white; border-radius: 50%; }
        .search-box { height: 45px; background: white; border: 1px solid #eeedf0; border-radius: 14px; display: flex; align-items: center; margin: 18px 0 15px; padding: 0 6px 0 12px; gap: 8px; color: #9ba19e; box-shadow: 0 4px 14px rgba(31,35,39,.025); }
        .search-box > svg { width: 17px; height: 17px; }
        .search-box input { flex: 1; border: 0; outline: 0; font-size: 9px; background: transparent; color: var(--ink); }
        .filter-button { border: 0; color: white; width: 34px; height: 34px; border-radius: 10px; background: var(--green); display: grid; place-items: center; }
        .filter-button svg { width: 16px; height: 16px; }
        .hero {
            height: 163px; position: relative; border-radius: 19px; padding: 17px 17px; overflow: hidden; color: white;
            background: linear-gradient(110deg, #18462c 0%, #2c6937 60%, #668d3c 100%);
        }
        .hero:before { content: ""; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='170' height='100' viewBox='0 0 170 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M-10 24c30-22 52-22 80 0s49 22 78 0 50-22 78 0M-10 68c30-22 52-22 80 0s49 22 78 0 50-22 78 0' fill='none' stroke='%23ffffff' stroke-opacity='.08' stroke-width='1.5'/%3E%3C/svg%3E"); }
        .hero-copy { position: relative; z-index: 2; width: 59%; }
        .hero-tag { background: rgba(255,255,255,.18); padding: 5px 8px; display: inline-block; border-radius: 50px; font-size: 8px; font-weight: 700; }
        .hero h2 { font-family: "Playfair Display", Georgia, serif; font-size: 23px; line-height: 1.05; letter-spacing: -.05em; margin: 9px 0 12px; }
        .hero button { background: #c2dc43; color: #294b21; border: 0; border-radius: 8px; font-size: 9px; font-weight: 800; padding: 8px 11px; }
        .hero-img { position: absolute; right: -20px; bottom: -8px; width: 181px; height: 158px; object-fit: cover; object-position: center; border-radius: 50% 0 0 0; mix-blend-mode: screen; mask-image: linear-gradient(90deg, transparent 0%, black 25%); }
        .category-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
        .category-item { border: 0; padding: 0; background: transparent; color: var(--ink); text-align: center; font-size: 9px; font-weight: 600; }
        .category-icon { margin: 0 auto 7px; height: 54px; width: 54px; border-radius: 50%; display: grid; place-items: center; font-size: 23px; background: #eef4e8; box-shadow: inset 0 0 0 1px rgba(95,135,58,.05); }
        .category-item:nth-child(2) .category-icon { background: #edf2e8; }
        .category-item:nth-child(3) .category-icon { background: #e8f2e7; }
        .category-item:nth-child(4) .category-icon { background: #f1eee8; }
        .deal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
        .product-card { min-width: 0; height: 179px; border: 1px solid #efedf0; background: white; border-radius: 15px; padding: 8px; position: relative; box-shadow: 0 5px 15px rgba(28,38,33,.035); cursor: pointer; }
        .product-photo { width: 100%; height: 101px; border-radius: 11px; object-fit: cover; background: #f3f5ed; }
        .product-card .pill { position: absolute; top: 14px; left: 14px; padding: 5px 7px; font-size: 8px; }
        .heart-mini { position: absolute; right: 14px; top: 13px; width: 24px; height: 24px; display: grid; place-items: center; border: 0; border-radius: 50%; color: #89918c; background: rgba(255,255,255,.86); }
        .heart-mini svg { width: 13px; height: 13px; }
        .product-card h4 { margin: 7px 1px 2px; font-size: 10px; }
        .product-meta { display: flex; justify-content: space-between; align-items: center; color: #8d9590; font-size: 8px; }
        .product-meta b { color: var(--green); font-size: 10px; }
        .detail-photo {
            height: 317px; margin: -45px -22px 0; position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden;
            background: radial-gradient(circle at 50% 50%, #fff8df 0, #f8efdc 42%, #eee8dd 100%);
        }
        .detail-photo.broccoli-bg { background: radial-gradient(circle at 50% 50%, #f0f7e9 0, #e6f0df 52%, #dce8d4 100%); }
        .detail-photo > img { width: 85%; height: 88%; object-fit: cover; border-radius: 26px; mix-blend-mode: multiply; }
        .detail-floating { position: absolute; left: 18px; right: 18px; top: 54px; display: flex; justify-content: space-between; }
        .detail-floating .round-button { width: 36px; height: 36px; }
        .detail-floating .right-tools { display: flex; gap: 8px; }
        .detail-content { padding-top: 19px; }
        .detail-title-row { display: flex; align-items: center; justify-content: space-between; }
        .detail-title-row h2 { margin: 0; font-size: 21px; letter-spacing: -.05em; }
        .rating { font-size: 9px; color: #8d9491; margin-top: 5px; }
        .rating b { color: #e6a543; }
        .detail-facts { display: flex; gap: 9px; margin: 16px 0; }
        .fact { border: 1px solid #eceee9; border-radius: 11px; background: white; flex: 1; min-height: 48px; display: flex; align-items: center; gap: 7px; padding: 7px; font-size: 8px; color: #8c938f; }
        .fact svg { width: 17px; height: 17px; color: var(--green); flex: 0 0 auto; }
        .fact b { display: block; color: #36413a; font-size: 9px; margin-bottom: 2px; }
        .price-row { display: flex; align-items: baseline; gap: 8px; }
        .price-row strong { font-size: 20px; letter-spacing: -.04em; }
        .price-row del { color: #a2a7a4; font-size: 10px; }
        .description-heading { font-size: 13px; font-weight: 800; margin: 18px 0 6px; }
        .description-copy { color: #888f8c; font-size: 9px; line-height: 1.65; margin: 0; }
        .detail-bottom { position: absolute; z-index: 4; left: 0; right: 0; bottom: 0; height: 75px; background: rgba(255,255,255,.97); border-top: 1px solid #eeedf0; padding: 11px 22px 20px; display: flex; align-items: center; gap: 15px; }
        .total-label { font-size: 8px; color: #9a9f9e; margin-bottom: 3px; }
        .total-price { font-size: 16px; font-weight: 800; white-space: nowrap; }
        .detail-bottom .primary-btn { flex: 1; min-height: 44px; border-radius: 12px; font-size: 11px; }
        .page-title { font-size: 22px; letter-spacing: -.05em; margin: 9px 0 5px; }
        .page-subtitle { color: #909795; font-size: 9px; line-height: 1.6; margin: 0; }
        .tabs { display: flex; gap: 6px; border-bottom: 1px solid #e9e8ed; margin: 20px -4px 15px; }
        .tab { flex: 1; border: 0; background: transparent; padding: 0 0 11px; color: #9a9f9d; font-size: 10px; font-weight: 600; position: relative; }
        .tab.active { color: var(--green); }
        .tab.active:after { content: ""; position: absolute; height: 2px; width: 32px; border-radius: 5px; background: var(--green); bottom: -1px; left: 50%; transform: translateX(-50%); }
        .order-card { background: white; border: 1px solid #efedf0; border-radius: 16px; padding: 12px; margin-bottom: 11px; box-shadow: 0 5px 15px rgba(26,35,30,.035); }
        .order-top { display: flex; gap: 10px; align-items: center; }
        .order-thumb { width: 59px; height: 58px; border-radius: 12px; object-fit: cover; background: #f3f5ed; }
        .order-name { flex: 1; min-width: 0; }
        .order-name strong { font-size: 11px; display: block; margin-bottom: 4px; }
        .order-name span { font-size: 8px; color: #9a9f9d; }
        .order-price { display: flex; align-items: flex-end; justify-content: space-between; margin: 13px 0 10px; border-top: 1px solid #f1f0f2; padding-top: 10px; }
        .order-price span { color: #929895; font-size: 9px; }
        .order-price strong { font-size: 13px; }
        .order-actions { display: flex; gap: 8px; }
        .order-actions button { min-height: 34px; flex: 1; border-radius: 10px; font-size: 9px; }
        .order-actions .primary-btn { min-height: 34px; }
        .profile-head { text-align: center; padding: 14px 0 20px; }
        .profile-brand { font-size: 16px; letter-spacing: -.04em; font-weight: 800; margin-bottom: 22px; }
        .profile-avatar-wrap { position: relative; display: inline-block; }
        .profile-avatar { width: 83px; height: 83px; object-fit: cover; border-radius: 50%; border: 4px solid white; box-shadow: 0 6px 19px rgba(31,42,37,.1); }
        .edit-badge { position: absolute; right: 0; bottom: 1px; width: 25px; height: 25px; border-radius: 50%; background: var(--green); border: 2px solid white; display: grid; place-items: center; color: white; }
        .edit-badge svg { width: 12px; height: 12px; }
        .profile-head h2 { margin: 9px 0 3px; font-size: 17px; }
        .profile-head p { color: #989e9b; font-size: 9px; margin: 0; }
        .list-label { color: #a0a5a2; font-size: 8px; letter-spacing: .14em; font-weight: 800; margin: 16px 2px 8px; }
        .settings-list { background: white; border: 1px solid #efedf0; border-radius: 15px; padding: 0 12px; }
        .setting-row { display: flex; align-items: center; gap: 11px; min-height: 51px; border-bottom: 1px solid #f1f0f2; color: #4b5550; cursor: pointer; }
        .setting-row:last-child { border-bottom: 0; }
        .setting-icon { width: 30px; height: 30px; border-radius: 10px; background: #f1f6ed; display: grid; place-items: center; color: var(--green); }
        .setting-icon svg { width: 15px; height: 15px; }
        .setting-row strong { flex: 1; font-size: 10px; font-weight: 600; }
        .setting-row > svg { width: 15px; height: 15px; color: #b7bcba; }
        .address-card { padding: 14px; background: white; border-radius: 16px; border: 1px solid #efedf0; margin: 14px 0 10px; box-shadow: 0 5px 15px rgba(26,35,30,.035); }
        .address-top { display: flex; align-items: center; gap: 9px; }
        .address-icon { width: 35px; height: 35px; background: #eef5e9; color: var(--green); border-radius: 11px; display: grid; place-items: center; }
        .address-icon svg { width: 17px; height: 17px; }
        .address-top strong { font-size: 11px; flex: 1; }
        .address-copy { margin: 10px 0 12px 44px; color: #818985; font-size: 9px; line-height: 1.6; }
        .address-actions { display: flex; justify-content: flex-end; gap: 17px; border-top: 1px solid #f1f0f2; padding-top: 10px; }
        .address-actions button { border: 0; background: none; color: var(--green); font-size: 9px; font-weight: 700; padding: 0; }
        .address-actions .delete { color: #de7770; }
        .map-preview { height: 149px; border-radius: 16px; overflow: hidden; position: relative; margin: 15px 0 13px; background:
            linear-gradient(31deg, transparent 0 43%, rgba(245,245,232,.84) 43.5% 47%, transparent 47.5%),
            linear-gradient(112deg, transparent 0 24%, rgba(235,236,215,.88) 24.5% 32%, transparent 32.5%),
            linear-gradient(78deg, transparent 0 60%, rgba(246,239,222,.95) 60.5% 64%, transparent 64.5%),
            url("https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=850&q=75") center 56% / cover,
            #98a58d;
        }
        .map-preview:after { content: ""; position: absolute; inset: 0; background: rgba(51,80,54,.22); }
        .map-label { position: absolute; z-index: 1; top: 10px; left: 10px; background: rgba(255,255,255,.9); color: #4f5b52; border-radius: 8px; padding: 6px 8px; font-size: 8px; font-weight: 700; }
        .map-pin { position: absolute; z-index: 2; top: 53%; left: 53%; transform: translate(-50%,-50%); color: #518631; filter: drop-shadow(0 3px 3px rgba(0,0,0,.25)); }
        .map-pin svg { width: 29px; height: 29px; fill: #518631; stroke: white; stroke-width: 1.3; }
        .add-address { width: 100%; height: 43px; border: 1px dashed #85a976; background: rgba(255,255,255,.68); border-radius: 13px; color: var(--green); font-size: 10px; font-weight: 700; }
        .back-title { display: flex; align-items: center; gap: 12px; margin: 7px 0 18px; }
        .back-title h2 { font-size: 18px; margin: 0; letter-spacing: -.04em; }
        .back-button { width: 34px; height: 34px; background: white; color: #344039; border: 1px solid #eeedf0; border-radius: 11px; display: grid; place-items: center; }
        .back-button svg { width: 17px; height: 17px; }
        .subheading { font-size: 12px; margin: 6px 0 11px; }
        .bank-card { height: 172px; border-radius: 18px; margin: 12px 0; padding: 17px; position: relative; color: white; overflow: hidden; box-shadow: 0 10px 23px rgba(32,55,40,.16); }
        .bank-card:after { content: ""; width: 180px; height: 180px; border-radius: 50%; position: absolute; right: -35px; top: -72px; border: 1px solid rgba(255,255,255,.16); box-shadow: 0 0 0 24px rgba(255,255,255,.035), 0 0 0 50px rgba(255,255,255,.025); }
        .bank-card.green-card { background: linear-gradient(130deg, #396f3d 0%, #70a84a 55%, #9ab75c 100%); }
        .bank-card.navy-card { background: linear-gradient(135deg, #172b3b, #283c52 65%, #405269); }
        .card-brand { font-size: 10px; letter-spacing: .14em; font-weight: 800; display: flex; justify-content: space-between; position: relative; z-index: 1; }
        .contactless { font-size: 19px; font-weight: 400; line-height: .8; transform: rotate(90deg); }
        .chip { width: 30px; height: 23px; border-radius: 5px; background: linear-gradient(135deg,#d9d4a0,#f1e8bd); margin-top: 17px; opacity: .94; position: relative; z-index: 1; }
        .card-number { position: relative; z-index: 1; margin-top: 15px; font-size: 15px; letter-spacing: .1em; font-weight: 600; }
        .card-bottom { position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: flex-end; margin-top: 15px; }
        .card-bottom small { font-size: 6px; color: rgba(255,255,255,.68); letter-spacing: .12em; display: block; margin-bottom: 3px; }
        .card-bottom strong { font-size: 9px; letter-spacing: .08em; }
        .mastercard { display: flex; }
        .mastercard i { width: 20px; height: 20px; border-radius: 50%; background: #ed5a42; display: block; }
        .mastercard i + i { margin-left: -8px; background: rgba(241,183,65,.92); }
        .method-row { display: flex; align-items: center; gap: 11px; min-height: 54px; padding: 0 12px; background: white; border: 1px solid #efedf0; border-radius: 13px; margin: 8px 0; }
        .method-logo { width: 31px; height: 31px; display: grid; place-items: center; border-radius: 9px; background: #f3f4f4; font-size: 18px; font-weight: 800; }
        .method-row strong { font-size: 10px; flex: 1; }
        .method-row .radio { width: 15px; height: 15px; border: 1.5px solid #d5dad6; border-radius: 50%; }
        .toast { position: fixed; z-index: 20; bottom: 28px; left: 50%; transform: translate(-50%, 20px); opacity: 0; pointer-events: none; background: #243b2b; color: white; padding: 11px 16px; border-radius: 12px; font-size: 12px; box-shadow: 0 8px 25px rgba(0,0,0,.24); transition: .25s ease; white-space: nowrap; }
        .toast.show { transform: translate(-50%,0); opacity: 1; }
        .screen-column[data-screen="splash"] .phone-screen { background: #add638; }
        @media (max-width: 700px) {
            .presentation { padding-top: 20px; }
            .presentation-head { padding: 0 20px; align-items: flex-start; flex-direction: column; gap: 9px; margin-bottom: 19px; }
            .board { padding-left: 20px; padding-right: 20px; gap: 18px; }
        }
    </style>
</head>
<body>
<svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden">
    <symbol id="i-leaf" viewBox="0 0 24 24"><path d="M20 4c-9 0-15 4-15 11a5 5 0 0 0 5 5c7 0 11-6 10-16Z"/><path d="M4 21c3-6 7-9 12-12"/></symbol>
    <symbol id="i-heart" viewBox="0 0 24 24"><path d="M20.8 8.7c0 5.2-8.8 10.3-8.8 10.3S3.2 13.9 3.2 8.7A4.7 4.7 0 0 1 12 6.4a4.7 4.7 0 0 1 8.8 2.3Z"/></symbol>
    <symbol id="i-bag" viewBox="0 0 24 24"><path d="M5 8h14l1 13H4L5 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4 4"/></symbol>
    <symbol id="i-filter" viewBox="0 0 24 24"><path d="M4 6h16M7 12h10m-7 6h4"/><circle cx="8" cy="6" r="1.5"/><circle cx="15" cy="12" r="1.5"/></symbol>
    <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></symbol>
    <symbol id="i-home" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></symbol>
    <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></symbol>
    <symbol id="i-receipt" viewBox="0 0 24 24"><path d="M5 3h14v18l-3-2-4 2-4-2-3 2V3Z"/><path d="M8 8h8M8 12h8M8 16h4"/></symbol>
    <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></symbol>
    <symbol id="i-back" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6M9 12h11"/></symbol>
    <symbol id="i-share" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.7 10.7 6.6-4.4m-6.6 7 6.6 4.4"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="i-scale" viewBox="0 0 24 24"><path d="M7 4h10l3 16H4L7 4Z"/><path d="M9 8a3 3 0 0 1 6 0"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/></symbol>
    <symbol id="i-chevron" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="m14 5 5 5M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"/></symbol>
    <symbol id="i-card" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3 10h18m-14 5h4"/></symbol>
    <symbol id="i-support" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 4.2 1.8c-1.1.9-1.7 1.2-1.7 2.7m0 3h.01"/></symbol>
    <symbol id="i-logout" viewBox="0 0 24 24"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></symbol>
    <symbol id="i-cart" viewBox="0 0 24 24"><path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></symbol>
    <symbol id="i-signal" viewBox="0 0 20 20"><path d="M3 14v3h3v-3H3Zm5-4v7h3v-7H8Zm5-4v11h3V6h-3Z" fill="currentColor" stroke="none"/></symbol>
    <symbol id="i-battery" viewBox="0 0 22 14"><rect x="1" y="2" width="17" height="10" rx="2"/><path d="M20 5v4"/><path d="M4 5h10v4H4z" fill="currentColor" stroke="none"/></symbol>
</svg>

<main class="presentation">
    <header class="presentation-head">
        <div>
            <div class="eyebrow">Avora Mart · Mobile experience</div>
            <h1>Freshness, from <span>farm to door.</span></h1>
        </div>
        <div class="board-note"><svg class="icon"><use href="#i-grid"/></svg> Interactive prototype <span>·</span> Swipe or scroll to explore</div>
    </header>

    <section class="board" aria-label="Avora Mart app prototype screens">
        <article class="screen-column" data-screen="splash">
            <div class="screen-caption"><span>01 · Splash</span><b>Welcome</b></div>
            <div class="phone"><div class="phone-screen">
                <div class="statusbar light"><span>9:41</span><i class="island"></i><span class="status-icons"><svg class="icon"><use href="#i-signal"/></svg><svg class="icon"><use href="#i-battery"/></svg></span></div>
                <div class="splash-screen">
                    <svg class="icon splash-leaf"><use href="#i-leaf"/></svg>
                    <div class="logo-mark splash-logo"><strong>AM</strong></div>
                    <div class="splash-title">FRESHNESS, EVERY DAY</div>
                    <div class="splash-copy">Naturally good. Delivered with care.</div>
                    <button class="splash-continue" aria-label="Continue to login" onclick="goTo('login')"><svg class="icon"><use href="#i-chevron"/></svg></button>
                </div>
                <div class="home-indicator" style="background:white"></div>
            </div></div>
        </article>

        <article class="screen-column" data-screen="login">
            <div class="screen-caption"><span>02 · Onboarding</span><b>Login</b></div>
            <div class="phone"><div class="phone-screen">
                <div class="statusbar"><span>9:41</span><i class="island"></i><span class="status-icons"><svg class="icon"><use href="#i-signal"/></svg><svg class="icon"><use href="#i-battery"/></svg></span></div>
                <div class="page" style="padding-top:0">
                    <div class="login-scene"></div>
                    <section class="login-card">
                        <h2>Everything you need<br>right to your door</h2>
                        <p>Order fresh fruit and vegetables anytime</p>
                        <label class="field"><svg class="icon"><use href="#i-mail"/></svg><input aria-label="Email" placeholder="Email address" value="james.avora@email.com"></label>
                        <label class="field"><svg class="icon"><use href="#i-lock"/></svg><input aria-label="Password" placeholder="Password" type="password" value="freshmart"><span style="font-size:13px">◉</span></label>
                        <div class="login-options"><button class="text-link" onclick="toast('Password reset link sent')">Forgot password?</button></div>
                        <button class="primary-btn" onclick="goTo('home')">Login <svg class="icon icon-sm"><use href="#i-chevron"/></svg></button>
                        <div class="or-row">Or continue with</div>
                        <div class="social-row"><button onclick="toast('Google sign-in selected')"><span style="font-weight:800;color:#4285f4">G</span> Google</button><button onclick="toast('Apple sign-in selected')"><span style="font-size:15px">●</span> Apple</button></div>
                        <p class="login-footer">Don't have an account? <button onclick="toast('Create account')">Create account</button></p>
                    </section>
                </div>
                <div class="home-indicator"></div>
            </div></div>
        </article>

        <article class="screen-column" data-screen="home">
            <div class="screen-caption"><span>03 · Discovery</span><b>Home</b></div>
            <div class="phone"><div class="phone-screen">
                <div class="statusbar"><span>9:41</span><i class="island"></i><span class="status-icons"><svg class="icon"><use href="#i-signal"/></svg><svg class="icon"><use href="#i-battery"/></svg></span></div>
                <div class="page">
                    <div class="welcome-top">
                        <div class="user-intro"><div class="leaf-avatar"><svg class="icon"><use href="#i-leaf"/></svg></div><div><div class="greeting">Good morning,</div><div class="user-name">Hi, James</div><div class="user-location"><svg class="icon"><use href="#i-pin"/></svg> Central Park, NY <span style="font-size:8px">⌄</span></div></div></div>
                        <div class="top-actions"><button class="action-circle" aria-label="Favorites" onclick="toast('Your favorites')"><svg class="icon"><use href="#i-heart"/></svg></button><button class="action-circle" aria-label="Cart" onclick="toast('Your cart is ready')"><svg class="icon"><use href="#i-bag"/></svg><i class="dot"></i></button></div>
                    </div>
                    <label class="search-box"><svg class="icon"><use href="#i-search"/></svg><input aria-label="Search products" placeholder="Search fruits and vegetables"><button class="filter-button" aria-label="Filter" onclick="toast('Filters opened')"><svg class="icon"><use href="#i-filter"/></svg></button></label>
                    <div class="hero">
                        <div class="hero-copy"><span class="hero-tag">✦ &nbsp;Limited</span><h2>50% OFF<br>Fresh Fruits</h2><button onclick="document.getElementById('flash-title').scrollIntoView({behavior:'smooth'})">Shop Now &nbsp;→</button></div>
                        <img class="hero-img" src="https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&w=600&q=85" alt="Fresh apples and oranges">
                    </div>
                    <div class="section-head"><h3>Categories</h3><button onclick="toast('All categories')">See all</button></div>
                    <div class="category-row">
                        <button class="category-item" onclick="toast('Showing fruits')"><span class="category-icon">🍊</span>Fruits</button>
                        <button class="category-item" onclick="toast('Showing vegetables')"><span class="category-icon">🥦</span>Veggie</button>
                        <button class="category-item" onclick="toast('Showing organic')"><span class="category-icon">🌿</span>Organic</button>
                        <button class="category-item" onclick="toast('Showing more')"><span class="category-icon">🧺</span>Other</button>
                    </div>
                    <div class="section-head"><h3 id="flash-title">Flash Deal</h3><button onclick="toast('All deals')">Show all</button></div>
                    <div class="deal-grid">
                        <div class="product-card" onclick="setProduct('orange');goTo('detail')">
                            <img class="product-photo" src="https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=480&q=85" alt="Nevel oranges">
                            <span class="pill pill-red">-20%</span><button class="heart-mini" aria-label="Favorite" onclick="event.stopPropagation();toast('Added to favorites')"><svg class="icon"><use href="#i-heart"/></svg></button>
                            <h4>Nevel Orange</h4><div class="product-meta"><span>per kg</span><b>$4.50</b></div>
                        </div>
                        <div class="product-card" onclick="setProduct('broccoli');goTo('detail')">
                            <img class="product-photo" src="https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?auto=format&fit=crop&w=480&q=85" alt="Organic broccoli">
                            <span class="pill pill-red">-20%</span><button class="heart-mini" aria-label="Favorite" onclick="event.stopPropagation();toast('Added to favorites')"><svg class="icon"><use href="#i-heart"/></svg></button>
                            <h4>Organic Broccoli</h4><div class="product-meta"><span>per kg</span><b>$2.80</b></div>
                        </div>
                    </div>
                </div>
                <nav class="bottom-nav" aria-label="Main navigation">
                    <button class="nav-item active" onclick="goTo('home')"><svg class="icon"><use href="#i-home"/></svg>Home</button>
                    <button class="nav-item" onclick="toast('Explore fresh picks')"><svg class="icon"><use href="#i-grid"/></svg>Explore</button>
                    <button class="nav-item" onclick="goTo('orders')"><svg class="icon"><use href="#i-receipt"/></svg>Orders</button>
                    <button class="nav-item" onclick="goTo('profile')"><svg class="icon"><use href="#i-user"/></svg>Profile</button>
                </nav>
                <div class="bottom-safe"></div><div class="home-indicator"></div>
            </div></div>
        </article>

        <article class="screen-column" data-screen="detail">
            <div class="screen-caption"><span>04 · Product</span><b>Detail · Tap products on Home to switch</b></div>
            <div class="phone"><div class="phone-screen">
                <div class="statusbar"><span>9:41</span><i class="island"></i><span class="status-icons"><svg class="icon"><use href="#i-signal"/></svg><svg class="icon"><use href="#i-battery"/></svg></span></div>
                <div class="page" style="padding-top:0;padding-bottom:22px">
                    <div class="detail-photo" id="detail-photo">
                        <img id="detail-image" src="https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=850&q=85" alt="Nevel oranges">
                        <div class="detail-floating"><button class="round-button" aria-label="Back to home" onclick="goTo('home')"><svg class="icon"><use href="#i-back"/></svg></button><div class="right-tools"><button class="round-button" aria-label="Share" onclick="toast('Share product')"><svg class="icon"><use href="#i-share"/></svg></button><button class="round-button" aria-label="Favorite" onclick="toast('Added to favorites')" style="color:#4b852c"><svg class="icon"><use href="#i-heart"/></svg></button></div></div>
                    </div>
                    <div class="detail-content">
                        <div class="detail-title-row"><h2 id="detail-name">Nevel Orange</h2><span class="pill pill-green">✦ &nbsp;Fresh</span></div>
                        <div class="rating"><b>★ 4.8</b> &nbsp; <span class="muted">(128 reviews)</span></div>
                        <div class="detail-facts">
                            <div class="fact"><svg class="icon"><use href="#i-clock"/></svg><span><b>20–30 min</b>Delivery time</span></div>
                            <div class="fact"><svg class="icon"><use href="#i-scale"/></svg><span><b>1 kg</b>Weight</span></div>
                        </div>
                        <div class="price-row"><strong id="detail-price">$4.50/kg</strong><del id="detail-old">$5.60</del><span class="pill pill-red">-20% OFF</span></div>
                        <h3 class="description-heading">Description</h3>
                        <p class="description-copy" id="detail-description">Picked at peak ripeness from sun-kissed groves. These sweet, juicy oranges bring a burst of natural freshness to your table.</p>
                    </div>
                </div>
                <div class="detail-bottom"><div><div class="total-label">Total Price</div><div class="total-price" id="detail-total">$4.50</div></div><button class="primary-btn" onclick="toast('Added to cart')"><svg class="icon icon-sm"><use href="#i-cart"/></svg> Add To Cart</button></div>
                <div class="home-indicator"></div>
            </div></div>
        </article>

        <article class="screen-column" data-screen="orders">
            <div class="screen-caption"><span>05 · Purchase</span><b>My Orders</b></div>
            <div class="phone"><div class="phone-screen">
                <div class="statusbar"><span>9:41</span><i class="island"></i><span class="status-icons"><svg class="icon"><use href="#i-signal"/></svg><svg class="icon"><use href="#i-battery"/></svg></span></div>
                <div class="page">
                    <h2 class="page-title">My Orders</h2>
                    <p class="page-subtitle">Review your recent purchase history<br>and track active deliveries</p>
                    <div class="tabs" id="order-tabs">
                        <button class="tab active" onclick="filterOrders('All',this)">All</button>
                        <button class="tab" onclick="filterOrders('Processing',this)">Processing</button>
                        <button class="tab" onclick="filterOrders('Delivered',this)">Delivered</button>
                    </div>
                    <div class="order-list">
                        <section class="order-card" data-status="Delivered">
                            <div class="order-top"><img class="order-thumb" src="https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?auto=format&fit=crop&w=260&q=80" alt="Fresh avocado"><div class="order-name"><strong>Fresh Avocado</strong><span>Ordered on Oct 9, 2023</span></div><span class="pill pill-green">Delivered</span></div>
                            <div class="order-price"><span>Total Amount</span><strong>$45.90</strong></div><div class="order-actions"><button class="secondary-btn" onclick="toast('Fresh Avocado added to cart')">Reorder</button><button class="primary-btn" onclick="toast('Order AM-SEED1 details')">Details</button></div>
                        </section>
                        <section class="order-card" data-status="Processing">
                            <div class="order-top"><img class="order-thumb" src="https://images.unsplash.com/photo-1628088062854-d1870b4553da?auto=format&fit=crop&w=260&q=80" alt="Fresh dairy"><div class="order-name"><strong>Weekly Dairy</strong><span>Ordered on Oct 9, 2023</span></div><span class="pill pill-orange">Processing</span></div>
                            <div class="order-price"><span>Total Amount</span><strong>$28.40</strong></div><div class="order-actions"><button class="secondary-btn" onclick="toast('Weekly Dairy added to cart')">Reorder</button><button class="primary-btn" onclick="toast('Your order is being prepared')">Track Order</button></div>
                        </section>
                        <section class="order-card" data-status="Delivered">
                            <div class="order-top"><img class="order-thumb" src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?auto=format&fit=crop&w=260&q=80" alt="Smoothie kit"><div class="order-name"><strong>Smoothie Kit</strong><span>Ordered on Oct 2, 2023</span></div><span class="pill pill-green">Delivered</span></div>
                            <div class="order-price"><span>Total Amount</span><strong>$19.90</strong></div><div class="order-actions"><button class="secondary-btn" onclick="toast('Smoothie Kit added to cart')">Reorder</button><button class="primary-btn" onclick="toast('Order details')">Details</button></div>
                        </section>
                    </div>
                </div>
                <nav class="bottom-nav" aria-label="Main navigation">
                    <button class="nav-item" onclick="goTo('home')"><svg class="icon"><use href="#i-home"/></svg>Home</button>
                    <button class="nav-item" onclick="toast('Explore fresh picks')"><svg class="icon"><use href="#i-grid"/></svg>Explore</button>
                    <button class="nav-item active" onclick="goTo('orders')"><svg class="icon"><use href="#i-receipt"/></svg>Orders</button>
                    <button class="nav-item" onclick="goTo('profile')"><svg class="icon"><use href="#i-user"/></svg>Profile</button>
                </nav><div class="bottom-safe"></div><div class="home-indicator"></div>
            </div></div>
        </article>

        <article class="screen-column" data-screen="profile">
            <div class="screen-caption"><span>06 · Account</span><b>Profile</b></div>
            <div class="phone"><div class="phone-screen">
                <div class="statusbar"><span>9:41</span><i class="island"></i><span class="status-icons"><svg class="icon"><use href="#i-signal"/></svg><svg class="icon"><use href="#i-battery"/></svg></span></div>
                <div class="page">
                    <div class="profile-head">
                        <div class="profile-brand">Avora Mart</div>
                        <div class="profile-avatar-wrap"><img class="profile-avatar" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=85" alt="James profile"><button class="edit-badge" aria-label="Edit profile" onclick="toast('Edit profile')"><svg class="icon"><use href="#i-edit"/></svg></button></div>
                        <h2>James</h2><p>james.avora@email.com</p>
                    </div>
                    <div class="list-label">ACCOUNT SETTINGS</div>
                    <div class="settings-list">
                        <div class="setting-row" onclick="toast('Edit profile')"><span class="setting-icon"><svg class="icon"><use href="#i-user"/></svg></span><strong>Edit Profile</strong><svg class="icon"><use href="#i-chevron"/></svg></div>
                        <div class="setting-row" onclick="goTo('address')"><span class="setting-icon"><svg class="icon"><use href="#i-pin"/></svg></span><strong>Delivery Address</strong><svg class="icon"><use href="#i-chevron"/></svg></div>
                        <div class="setting-row" onclick="goTo('address')"><span class="setting-icon"><svg class="icon"><use href="#i-home"/></svg></span><strong>Saved Address</strong><svg class="icon"><use href="#i-chevron"/></svg></div>
                        <div class="setting-row" onclick="goTo('payment')"><span class="setting-icon"><svg class="icon"><use href="#i-card"/></svg></span><strong>Payment Method</strong><svg class="icon"><use href="#i-chevron"/></svg></div>
                    </div>
                    <div class="list-label">ACCOUNT / SUPPORT</div>
                    <div class="settings-list">
                        <div class="setting-row" onclick="toast('Help center')"><span class="setting-icon"><svg class="icon"><use href="#i-support"/></svg></span><strong>Help &amp; Support</strong><svg class="icon"><use href="#i-chevron"/></svg></div>
                        <div class="setting-row" onclick="toast('You are signed in')"><span class="setting-icon"><svg class="icon"><use href="#i-logout"/></svg></span><strong>Log Out</strong><svg class="icon"><use href="#i-chevron"/></svg></div>
                    </div>
                </div>
                <nav class="bottom-nav" aria-label="Main navigation">
                    <button class="nav-item" onclick="goTo('home')"><svg class="icon"><use href="#i-home"/></svg>Home</button>
                    <button class="nav-item" onclick="toast('Explore fresh picks')"><svg class="icon"><use href="#i-grid"/></svg>Explore</button>
                    <button class="nav-item" onclick="goTo('orders')"><svg class="icon"><use href="#i-receipt"/></svg>Orders</button>
                    <button class="nav-item active" onclick="goTo('profile')"><svg class="icon"><use href="#i-user"/></svg>Profile</button>
                </nav><div class="bottom-safe"></div><div class="home-indicator"></div>
            </div></div>
        </article>

        <article class="screen-column" data-screen="address">
            <div class="screen-caption"><span>07 · Delivery</span><b>Delivery Address</b></div>
            <div class="phone"><div class="phone-screen">
                <div class="statusbar"><span>9:41</span><i class="island"></i><span class="status-icons"><svg class="icon"><use href="#i-signal"/></svg><svg class="icon"><use href="#i-battery"/></svg></span></div>
                <div class="page">
                    <div class="back-title"><button class="back-button" onclick="goTo('profile')" aria-label="Back"><svg class="icon"><use href="#i-back"/></svg></button><h2>Delivery Address</h2></div>
                    <section class="address-card">
                        <div class="address-top"><span class="address-icon"><svg class="icon"><use href="#i-home"/></svg></span><strong>Home</strong><span class="pill pill-green">Default</span></div>
                        <div class="address-copy">1045 5th Ave<br>New York, NY 10028<br>United States</div>
                        <div class="address-actions"><button onclick="toast('Edit Home address')">Edit</button><button class="delete" onclick="toast('Home address cannot be removed while default')">Delete</button></div>
                    </section>
                    <section class="address-card">
                        <div class="address-top"><span class="address-icon"><svg class="icon"><use href="#i-pin"/></svg></span><strong>Office</strong></div>
                        <div class="address-copy">212 W 42nd St<br>New York, NY 10036<br>United States</div>
                        <div class="address-actions"><button onclick="toast('Edit Office address')">Edit</button><button class="delete" onclick="toast('Office address removed')">Delete</button></div>
                    </section>
                    <div class="map-preview"><span class="map-label">Central Park · New York</span><span class="map-pin"><svg class="icon"><use href="#i-pin"/></svg></span></div>
                    <button class="add-address" onclick="toast('Add a new delivery address')">＋ &nbsp; Add New Address</button>
                </div>
                <div class="home-indicator"></div>
            </div></div>
        </article>

        <article class="screen-column" data-screen="payment">
            <div class="screen-caption"><span>08 · Checkout</span><b>Payment Method</b></div>
            <div class="phone"><div class="phone-screen">
                <div class="statusbar"><span>9:41</span><i class="island"></i><span class="status-icons"><svg class="icon"><use href="#i-signal"/></svg><svg class="icon"><use href="#i-battery"/></svg></span></div>
                <div class="page">
                    <div class="back-title"><button class="back-button" onclick="goTo('profile')" aria-label="Back"><svg class="icon"><use href="#i-back"/></svg></button><h2>Payment Method</h2></div>
                    <h3 class="subheading">Saved Cards</h3>
                    <div class="bank-card green-card">
                        <div class="card-brand"><span>AVORA</span><span class="contactless">)))</span></div>
                        <div class="chip"></div>
                        <div class="card-number">•••• &nbsp;•••• &nbsp;•••• &nbsp;1234</div>
                        <div class="card-bottom"><span><small>CARDHOLDER</small><strong>ALEX JAMES</strong></span><strong style="font-size:17px;font-style:italic">VISA</strong></div>
                    </div>
                    <div class="bank-card navy-card">
                        <div class="card-brand"><span>AVORA</span><span class="mastercard"><i></i><i></i></span></div>
                        <div class="chip"></div>
                        <div class="card-number">•••• &nbsp;•••• &nbsp;•••• &nbsp;8892</div>
                        <div class="card-bottom"><span><small>CARDHOLDER</small><strong>JAMES ALEXANDER</strong></span><span><small>EXPIRES</small><strong>08/28</strong></span></div>
                    </div>
                    <div class="section-head" style="margin-top:22px"><h3 style="font-size:13px">Other Methods</h3><button onclick="toast('Add payment method')">＋ Add</button></div>
                    <div class="method-row" onclick="toast('Apple Pay selected')"><span class="method-logo">●</span><strong>Apple Pay</strong><span class="radio"></span></div>
                    <div class="method-row" onclick="toast('Google Pay selected')"><span class="method-logo" style="color:#4285f4">G</span><strong>Google Pay</strong><span class="radio"></span></div>
                </div>
                <div class="home-indicator"></div>
            </div></div>
        </article>
    </section>
</main>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script>
    const products = {
        orange: {
            name: 'Nevel Orange',
            price: '$4.50/kg',
            total: '$4.50',
            old: '$5.60',
            image: 'https://images.unsplash.com/photo-1547514701-42782101795e?auto=format&fit=crop&w=850&q=85',
            description: 'Picked at peak ripeness from sun-kissed groves. These sweet, juicy oranges bring a burst of natural freshness to your table.',
            alt: 'Nevel oranges'
        },
        broccoli: {
            name: 'Organic Broccoli',
            price: '$2.80/kg',
            total: '$2.80',
            old: '$3.50',
            image: 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?auto=format&fit=crop&w=850&q=85',
            description: 'Crisp, tender florets grown with care on certified organic farms. A wholesome green packed with goodness in every bite.',
            alt: 'Organic broccoli'
        }
    };
    function goTo(name) {
        const target = document.querySelector('[data-screen="' + name + '"]');
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'start' });
    }
    function setProduct(key) {
        const product = products[key] || products.orange;
        document.getElementById('detail-name').textContent = product.name;
        document.getElementById('detail-price').textContent = product.price;
        document.getElementById('detail-total').textContent = product.total;
        document.getElementById('detail-old').textContent = product.old;
        document.getElementById('detail-description').textContent = product.description;
        document.getElementById('detail-image').src = product.image;
        document.getElementById('detail-image').alt = product.alt;
        document.getElementById('detail-photo').classList.toggle('broccoli-bg', key === 'broccoli');
    }
    function filterOrders(status, button) {
        document.querySelectorAll('#order-tabs .tab').forEach(tab => tab.classList.remove('active'));
        button.classList.add('active');
        document.querySelectorAll('.order-card').forEach(card => {
            card.hidden = status !== 'All' && card.dataset.status !== status;
        });
    }
    let toastTimer;
    function toast(message) {
        const el = document.getElementById('toast');
        el.textContent = message;
        el.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove('show'), 2200);
    }
</script>
</body>
</html>
