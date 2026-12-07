<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Narasa Badminton - Booking Lapangan Lebih Mudah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    /* ══════════════════════════════════════
       ROOT — LIGHT THEME
    ══════════════════════════════════════ */
    :root {
        --green:        #16a34a;
        --green-mid:    #22c55e;
        --green-light:  #4ade80;
        --green-xlight: #dcfce7;
        --green-glow:   rgba(22,163,74,.20);
        --green-soft:   rgba(22,163,74,.08);
        --green-border: rgba(22,163,74,.22);
        --white:        #ffffff;
        --bg:           #f7fdf9;
        --bg2:          #edfaf2;
        --bg3:          #ffffff;
        --card-bg:      rgba(255,255,255,.85);
        --border:       rgba(0,0,0,.07);
        --border-g:     rgba(22,163,74,.18);
        --ink:          #0a1f14;
        --ink2:         #1a3326;
        --sub:          rgba(10,31,20,.55);
        --muted:        rgba(10,31,20,.35);
        --shadow:       0 8px 32px rgba(0,0,0,.07);
        --shadow-g:     0 12px 40px rgba(22,163,74,.18);
        --trans:        all .38s cubic-bezier(.4,0,.2,1);
        --r:            22px;
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    html{scroll-behavior:smooth}
    body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--ink);overflow-x:hidden;cursor:none;}

    /* ══ CURSOR ══ */
    #cur{width:11px;height:11px;background:var(--green);border-radius:50%;position:fixed;z-index:99999;pointer-events:none;transform:translate(-50%,-50%);transition:width .25s,height .25s,background .25s;}
    #cur-ring{width:38px;height:38px;border:2px solid rgba(22,163,74,.4);border-radius:50%;position:fixed;z-index:99998;pointer-events:none;transform:translate(-50%,-50%);}
    body:has(a:hover) #cur,body:has(button:hover) #cur{width:22px;height:22px;background:var(--green-mid);}

    /* ══ NAVBAR ══ */
    .site-nav{position:fixed;top:0;left:0;right:0;z-index:900;padding:18px 0;transition:var(--trans);}
    .site-nav.stuck{background:rgba(255,255,255,.94);backdrop-filter:blur(20px);padding:12px 0;border-bottom:1px solid var(--border);box-shadow:0 4px 24px rgba(0,0,0,.06);}
    .nav-inner{display:flex;align-items:center;justify-content:space-between;max-width:1280px;margin:0 auto;padding:0 32px;}
    .nav-logo{display:flex;align-items:center;gap:12px;text-decoration:none;}
    .logo-icon{width:44px;height:44px;border-radius:14px;background:var(--green);color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;box-shadow:0 0 20px var(--green-glow);transition:transform .3s,box-shadow .3s;}
    .nav-logo:hover .logo-icon{transform:rotate(-8deg) scale(1.1);box-shadow:0 0 36px var(--green-glow);}
    .logo-text{font-family:'Bebas Neue',sans-serif;font-size:26px;letter-spacing:1px;color:var(--ink);}
    .logo-text em{color:var(--green);font-style:normal;}
    .nav-links{display:flex;gap:4px;}
    .nav-links a{color:var(--sub);text-decoration:none;font-size:14px;font-weight:500;padding:8px 16px;border-radius:50px;transition:var(--trans);}
    .nav-links a:hover{color:var(--ink);background:var(--green-soft);}
    .nav-cta{display:flex;align-items:center;gap:12px;}
    .btn-outline-nav{color:var(--green);text-decoration:none;font-size:14px;font-weight:600;padding:9px 22px;border-radius:50px;border:1.5px solid var(--green-border);transition:var(--trans);}
    .btn-outline-nav:hover{background:var(--green-soft);color:var(--green);}
    .btn-green-nav{background:var(--green);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:10px 24px;border-radius:50px;transition:var(--trans);box-shadow:0 0 18px var(--green-glow);}
    .btn-green-nav:hover{background:#15803d;color:#fff;transform:translateY(-2px);box-shadow:var(--shadow-g);}
    .nav-toggle{display:none;background:none;border:none;color:var(--ink);font-size:26px;cursor:pointer;}

    /* ══ HERO CAROUSEL ══ */
    .hero-wrap{position:relative;width:100%;height:100vh;min-height:700px;overflow:hidden;}
    .hc-slides{position:relative;width:100%;height:100%;}
    .hc-slide{position:absolute;inset:0;opacity:0;transition:opacity 1.2s cubic-bezier(.4,0,.2,1);}
    .hc-slide.active{opacity:1;z-index:2;}
    .hc-slide.prev{opacity:0;z-index:1;}
    .hc-img{position:absolute;inset:0;background-size:cover;background-position:center;transform:scale(1.08);transition:transform 8s ease-out;}
    .hc-slide.active .hc-img{transform:scale(1);}
    /* LIGHT overlay — still shows photo clearly */
    .hc-ov{
        position:absolute;inset:0;
        background:linear-gradient(105deg,rgba(255,255,255,.88) 0%,rgba(255,255,255,.55) 45%,rgba(255,255,255,.10) 100%);
    }
    .hc-ov::after{
        content:'';position:absolute;bottom:0;left:0;right:0;height:260px;
        background:linear-gradient(to top,var(--bg) 0%,transparent 100%);
    }
    .hc-content{
        position:absolute;inset:0;display:flex;flex-direction:column;
        justify-content:center;padding:0 80px;max-width:860px;z-index:5;
    }
    /* Animate in */
    .hc-tag{display:inline-flex;align-items:center;gap:8px;background:var(--green-soft);border:1px solid var(--green-border);color:var(--green);padding:7px 18px;border-radius:50px;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:26px;width:fit-content;opacity:0;transform:translateY(20px);transition:opacity .7s .3s ease,transform .7s .3s ease;}
    .hc-slide.active .hc-tag{opacity:1;transform:none;}
    .hc-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(60px,8.5vw,124px);line-height:.93;letter-spacing:-1px;color:var(--ink);margin-bottom:22px;opacity:0;transform:translateY(30px);transition:opacity .8s .45s ease,transform .8s .45s ease;}
    .hc-slide.active .hc-title{opacity:1;transform:none;}
    .hc-title .accent{color:var(--green);}
    .hc-desc{font-size:17px;line-height:1.8;color:var(--sub);max-width:500px;margin-bottom:42px;opacity:0;transform:translateY(20px);transition:opacity .7s .6s ease,transform .7s .6s ease;}
    .hc-slide.active .hc-desc{opacity:1;transform:none;}
    .hc-btns{display:flex;gap:14px;flex-wrap:wrap;opacity:0;transform:translateY(20px);transition:opacity .7s .75s ease,transform .7s .75s ease;}
    .hc-slide.active .hc-btns{opacity:1;transform:none;}
    .btn-hero{background:var(--green);color:#fff;text-decoration:none;font-size:15px;font-weight:700;padding:16px 36px;border-radius:50px;display:inline-flex;align-items:center;gap:10px;transition:var(--trans);box-shadow:0 0 28px var(--green-glow);}
    .btn-hero:hover{background:#15803d;color:#fff;transform:translateY(-3px);box-shadow:0 12px 40px rgba(22,163,74,.35);}
    .btn-hero-out{border:2px solid rgba(10,31,20,.18);background:rgba(255,255,255,.65);backdrop-filter:blur(10px);color:var(--ink);text-decoration:none;font-size:15px;font-weight:600;padding:14px 34px;border-radius:50px;display:inline-flex;align-items:center;gap:10px;transition:var(--trans);}
    .btn-hero-out:hover{background:var(--green-soft);border-color:var(--green-border);color:var(--green);transform:translateY(-2px);}

    /* Dots + counter */
    .hc-ui{position:absolute;bottom:52px;left:80px;display:flex;align-items:center;gap:24px;z-index:10;}
    .hc-dots{display:flex;gap:8px;}
    .hc-dot{width:7px;height:7px;border-radius:50%;background:rgba(10,31,20,.18);cursor:pointer;transition:var(--trans);border:none;}
    .hc-dot.on{background:var(--green);width:32px;border-radius:4px;box-shadow:0 0 10px var(--green-glow);}
    .hc-ctr{font-family:'Bebas Neue',sans-serif;font-size:18px;color:rgba(10,31,20,.3);letter-spacing:2px;}
    .hc-ctr span{color:var(--green);}
    /* Arrows */
    .hc-arrow{position:absolute;top:50%;transform:translateY(-50%);width:52px;height:52px;border-radius:50%;background:rgba(255,255,255,.8);border:1px solid rgba(10,31,20,.1);backdrop-filter:blur(10px);color:var(--ink);font-size:18px;display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:10;transition:var(--trans);outline:none;box-shadow:var(--shadow);}
    .hc-arrow:hover{background:var(--green);color:#fff;border-color:var(--green);transform:translateY(-50%) scale(1.08);box-shadow:var(--shadow-g);}
    .hc-al{left:40px;}.hc-ar{right:40px;}
    /* Progress */
    .hc-prog{position:absolute;bottom:0;left:0;height:3px;background:var(--green);z-index:10;animation:hcprog 5s linear infinite;border-radius:0 4px 4px 0;}
    @keyframes hcprog{from{width:0}to{width:100%}}
    /* Scroll hint */
    .sc-hint{position:absolute;bottom:56px;right:80px;display:flex;flex-direction:column;align-items:center;gap:8px;z-index:10;}
    .sc-line{width:1px;height:56px;background:linear-gradient(to bottom,transparent,var(--green));animation:scln 2s ease-in-out infinite;}
    .sc-hint span{font-size:10px;font-weight:700;letter-spacing:3px;color:var(--muted);text-transform:uppercase;writing-mode:vertical-rl;}
    @keyframes scln{0%,100%{opacity:.4}50%{opacity:1}}

    /* ══ MARQUEE ══ */
    .marquee-wrap{overflow:hidden;border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:20px 0;background:#fff;}
    .mq-track{display:flex;align-items:center;gap:56px;animation:mq 22s linear infinite;width:max-content;}
    @keyframes mq{from{transform:translateX(0)}to{transform:translateX(-50%)}}
    .mq-item{font-family:'Bebas Neue',sans-serif;font-size:17px;letter-spacing:3px;color:rgba(10,31,20,.22);white-space:nowrap;flex-shrink:0;display:flex;align-items:center;gap:20px;}
    .mq-dot{width:6px;height:6px;border-radius:50%;background:var(--green);opacity:.5;}

    /* ══ STATS RIBBON ══ */
    .stats-ribbon{background:#fff;border-bottom:1px solid var(--border);}
    .ribbon-track{display:flex;align-items:stretch;}
    .ribbon-item{flex:1;padding:36px 24px;text-align:center;border-right:1px solid var(--border);position:relative;overflow:hidden;transition:var(--trans);}
    .ribbon-item:last-child{border-right:none;}
    .ribbon-item::after{content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%);width:0;height:3px;background:var(--green);border-radius:4px;transition:width .4s;}
    .ribbon-item:hover{background:var(--green-soft);}
    .ribbon-item:hover::after{width:50%;}
    .ribbon-num{font-family:'Bebas Neue',sans-serif;font-size:50px;color:var(--green);line-height:1;}
    .ribbon-label{font-size:12px;color:var(--muted);font-weight:600;margin-top:5px;text-transform:uppercase;letter-spacing:1.2px;}

    /* ══ SECTION COMMONS ══ */
    .sec{padding:110px 0;}
    .eyebrow{display:inline-flex;align-items:center;gap:10px;font-size:11px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--green);margin-bottom:18px;}
    .eyebrow::before{content:'';width:22px;height:2px;background:var(--green);flex-shrink:0;}
    .sec-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(40px,5vw,70px);line-height:.95;letter-spacing:-.5px;color:var(--ink);}
    .sec-title .accent{color:var(--green);}
    .sec-sub{font-size:17px;color:var(--sub);line-height:1.85;}
    .sec-bg2{background:var(--bg2);}
    .sec-bgw{background:#fff;}

    /* ══ FEATURES GRID ══ */
    .feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:2px;background:var(--border);border:1px solid var(--border);border-radius:var(--r);overflow:hidden;}
    .feat-cell{background:#fff;padding:46px 40px;position:relative;overflow:hidden;transition:var(--trans);}
    .feat-cell::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--green-soft) 0%,transparent 60%);opacity:0;transition:opacity .4s;}
    .feat-cell:hover{background:var(--bg2);}
    .feat-cell:hover::before{opacity:1;}
    .feat-num{font-family:'Bebas Neue',sans-serif;font-size:11px;letter-spacing:3px;color:rgba(22,163,74,.35);margin-bottom:28px;}
    .feat-icon{width:56px;height:56px;border-radius:18px;background:var(--green-soft);border:1px solid var(--green-border);display:flex;align-items:center;justify-content:center;font-size:24px;color:var(--green);margin-bottom:22px;transition:var(--trans);}
    .feat-cell:hover .feat-icon{background:var(--green);color:#fff;transform:rotate(-6deg) scale(1.1);box-shadow:0 0 20px var(--green-glow);}
    .feat-title{font-size:19px;font-weight:700;margin-bottom:11px;color:var(--ink);}
    .feat-desc{font-size:14px;color:var(--sub);line-height:1.75;}

    /* Feature highlight */
    .feat-hl{background:#fff;border:1px solid var(--border);border-radius:var(--r);overflow:hidden;display:grid;grid-template-columns:1fr 1fr;box-shadow:var(--shadow);}
    .feat-hl-content{padding:68px 56px;display:flex;flex-direction:column;justify-content:center;}
    .feat-hl-media{position:relative;overflow:hidden;min-height:420px;}
    .feat-hl-media img{width:100%;height:100%;object-fit:cover;transition:transform 6s ease;}
    .feat-hl:hover .feat-hl-media img{transform:scale(1.06);}
    .feat-hl-media::before{content:'';position:absolute;inset:0;background:linear-gradient(90deg,#fff 0%,transparent 25%);z-index:1;}

    /* ══ HOW IT WORKS ══ */
    .timeline{display:grid;grid-template-columns:repeat(4,1fr);position:relative;}
    .timeline::before{content:'';position:absolute;top:50px;left:12.5%;right:12.5%;height:1px;background:var(--border);}
    .tl-step{padding:0 20px 60px;text-align:center;}
    .tl-circle{width:52px;height:52px;border-radius:50%;background:#fff;border:2px solid var(--border);display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--muted);margin:0 auto 28px;position:relative;z-index:2;transition:var(--trans);box-shadow:var(--shadow);}
    .tl-step:hover .tl-circle{background:var(--green);color:#fff;border-color:var(--green);box-shadow:var(--shadow-g);transform:scale(1.15);}
    .tl-num{font-family:'Bebas Neue',sans-serif;font-size:11px;letter-spacing:3px;color:rgba(22,163,74,.45);margin-bottom:8px;}
    .tl-title{font-size:17px;font-weight:700;margin-bottom:8px;color:var(--ink);}
    .tl-desc{font-size:14px;color:var(--sub);line-height:1.7;}

    /* ══ TESTIMONIALS ══ */
    .testi-masonry{columns:3;column-gap:20px;}
    .testi-brick{break-inside:avoid;background:#fff;border:1px solid var(--border);border-radius:20px;padding:30px;margin-bottom:20px;transition:var(--trans);position:relative;box-shadow:var(--shadow);}
    .testi-brick::before{content:'"';position:absolute;top:16px;right:24px;font-family:'Bebas Neue',sans-serif;font-size:80px;color:rgba(22,163,74,.07);line-height:1;}
    .testi-brick:hover{border-color:var(--green-border);transform:translateY(-4px);box-shadow:var(--shadow-g);}
    .testi-stars{color:#fbbf24;font-size:14px;letter-spacing:2px;margin-bottom:14px;}
    .testi-text{font-size:15px;color:var(--sub);line-height:1.75;margin-bottom:22px;}
    .testi-person{display:flex;align-items:center;gap:12px;}
    .testi-person img{width:44px;height:44px;border-radius:50%;border:2px solid var(--green-border);object-fit:cover;}
    .testi-name{font-size:14px;font-weight:700;color:var(--ink);}
    .testi-role{font-size:12px;color:var(--muted);margin-top:2px;}

    /* Auto strip */
    .testi-strip{overflow:hidden;}
    .strip-inner{display:flex;gap:20px;animation:strip 28s linear infinite;width:max-content;}
    .strip-inner:hover{animation-play-state:paused;}
    @keyframes strip{from{transform:translateX(0)}to{transform:translateX(-50%)}}
    .strip-card{min-width:340px;background:#fff;border:1px solid var(--border);border-radius:18px;padding:28px 30px;flex-shrink:0;transition:var(--trans);box-shadow:var(--shadow);}
    .strip-card:hover{border-color:var(--green-border);transform:translateY(-3px);}

    /* ══ CTA ══ */
    .cta-box{position:relative;overflow:hidden;border-radius:36px;background:linear-gradient(135deg,var(--green) 0%,#15803d 60%,#14532d 100%);box-shadow:0 32px 80px rgba(22,163,74,.35);}
    .cta-box::before{content:'';position:absolute;inset:0;background:repeating-linear-gradient(-45deg,transparent,transparent 12px,rgba(255,255,255,.025) 12px,rgba(255,255,255,.025) 24px);}
    .cta-blob{position:absolute;border-radius:50%;background:rgba(255,255,255,.12);filter:blur(60px);}
    .cb1{width:400px;height:400px;top:-150px;right:-80px;}
    .cb2{width:250px;height:250px;bottom:-80px;left:60px;}
    .cta-inner{position:relative;z-index:2;padding:88px 76px;}
    .cta-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);color:#fff;padding:7px 18px;border-radius:50px;font-size:12px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:26px;}
    .cta-title{font-family:'Bebas Neue',sans-serif;font-size:clamp(48px,7vw,96px);line-height:.9;color:#fff;letter-spacing:-1px;margin-bottom:24px;}
    .cta-sub{font-size:17px;color:rgba(255,255,255,.78);line-height:1.75;max-width:500px;margin-bottom:42px;}
    .btn-cta{background:#fff;color:var(--green);text-decoration:none;font-size:15px;font-weight:800;padding:18px 44px;border-radius:50px;display:inline-flex;align-items:center;gap:12px;transition:var(--trans);box-shadow:0 8px 28px rgba(0,0,0,.18);}
    .btn-cta:hover{background:var(--bg2);color:var(--green);transform:translateY(-3px);box-shadow:0 20px 50px rgba(0,0,0,.25);}
    .cta-chk{display:flex;align-items:center;gap:8px;font-size:14px;color:rgba(255,255,255,.72);margin-bottom:10px;}
    .cta-chk i{color:rgba(255,255,255,.9);font-size:16px;}

    /* ══ FOOTER ══ */
    footer{background:var(--ink);border-top:1px solid rgba(255,255,255,.06);}
    .footer-top{padding:80px 0 60px;}
    .f-logo{display:flex;align-items:center;gap:12px;text-decoration:none;margin-bottom:18px;}
    .f-logo-icon{width:38px;height:38px;border-radius:12px;background:var(--green);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0;}
    .f-logo-name{font-family:'Bebas Neue',sans-serif;font-size:22px;color:#fff;letter-spacing:1px;}
    .f-logo-name em{color:var(--green-light);font-style:normal;}
    .f-tagline{font-size:14px;color:rgba(255,255,255,.42);line-height:1.75;max-width:280px;}
    .f-socials{display:flex;gap:10px;margin-top:26px;}
    .f-soc{width:40px;height:40px;border-radius:12px;border:1px solid rgba(255,255,255,.08);background:rgba(255,255,255,.04);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.45);font-size:15px;text-decoration:none;transition:var(--trans);}
    .f-soc:hover{background:var(--green);color:#fff;border-color:var(--green);transform:translateY(-3px);}
    .f-col-title{font-size:11px;font-weight:700;color:rgba(255,255,255,.28);letter-spacing:2.5px;text-transform:uppercase;margin-bottom:20px;}
    .f-link{display:block;color:rgba(255,255,255,.45);text-decoration:none;font-size:14px;margin-bottom:11px;transition:var(--trans);}
    .f-link:hover{color:var(--green-light);transform:translateX(5px);}
    .f-nl p{font-size:14px;color:rgba(255,255,255,.42);line-height:1.7;margin-bottom:16px;}
    .f-nl-wrap{display:flex;}
    .f-nl-inp{flex:1;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.09);border-right:none;border-radius:12px 0 0 12px;padding:12px 18px;color:#fff;font-size:14px;font-family:'Plus Jakarta Sans',sans-serif;outline:none;transition:border-color .3s;}
    .f-nl-inp:focus{border-color:rgba(22,163,74,.4);}
    .f-nl-inp::placeholder{color:rgba(255,255,255,.22);}
    .f-nl-btn{background:var(--green);color:#fff;border:none;border-radius:0 12px 12px 0;padding:12px 20px;font-weight:700;cursor:pointer;font-size:14px;transition:var(--trans);}
    .f-nl-btn:hover{background:#15803d;}
    hr.f-div{border-color:rgba(255,255,255,.06);margin:0;}
    .f-bottom{padding:22px 0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;}
    .f-copy{font-size:13px;color:rgba(255,255,255,.22);}
    .f-legal{display:flex;gap:22px;}
    .f-legal a{font-size:13px;color:rgba(255,255,255,.22);text-decoration:none;transition:color .3s;}
    .f-legal a:hover{color:var(--green-light);}
    .f-status{display:inline-flex;align-items:center;gap:7px;font-size:12px;color:rgba(255,255,255,.3);}
    .f-dot{width:8px;height:8px;border-radius:50%;background:var(--green-light);animation:fblink 2s infinite;}
    @keyframes fblink{0%,100%{opacity:1}50%{opacity:.3}}

    /* ══ SCROLL REVEAL ══ */
    .sr{opacity:0;transform:translateY(36px);transition:opacity .8s ease,transform .8s ease;}
    .sr.in{opacity:1;transform:none;}
    .sr-l{opacity:0;transform:translateX(-36px);transition:opacity .8s ease,transform .8s ease;}
    .sr-l.in{opacity:1;transform:none;}
    .sr-r{opacity:0;transform:translateX(36px);transition:opacity .8s ease,transform .8s ease;}
    .sr-r.in{opacity:1;transform:none;}
    .d1{transition-delay:.1s}.d2{transition-delay:.2s}.d3{transition-delay:.3s}.d4{transition-delay:.4s}

    /* ══ GREEN CTA BTN (reused) ══ */
    .btn-g{background:var(--green);color:#fff;text-decoration:none;font-size:14px;font-weight:700;padding:13px 30px;border-radius:50px;display:inline-flex;align-items:center;gap:8px;transition:var(--trans);box-shadow:0 0 18px var(--green-glow);}
    .btn-g:hover{background:#15803d;color:#fff;transform:translateY(-2px);box-shadow:var(--shadow-g);}

    /* ══ DIGITAL CLOCK SECTION ══ */
    .clock-section{background:linear-gradient(135deg,#0a1f14 0%,#122a1a 50%,#0a1f14 100%);padding:56px 0;position:relative;overflow:hidden;}
    .clock-section::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 0%,rgba(22,163,74,.15) 0%,transparent 70%);}
    .clock-section::after{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--green),transparent);}
    .clock-inner{position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;gap:12px;}
    .clock-label{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:rgba(74,222,128,.7);}
    .clock-label i{font-size:8px;animation:clkpulse 2s infinite;}
    @keyframes clkpulse{0%,100%{opacity:1}50%{opacity:.3}}
    .clock-display{display:flex;align-items:center;gap:6px;}
    .clock-digit-group{display:flex;gap:4px;}
    .clock-digit{font-family:'Bebas Neue',sans-serif;font-size:clamp(52px,8vw,88px);line-height:1;color:#fff;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:8px 14px;min-width:clamp(48px,7vw,72px);text-align:center;position:relative;overflow:hidden;}
    .clock-digit::after{content:'';position:absolute;top:50%;left:0;right:0;height:1px;background:rgba(255,255,255,.04);}
    .clock-sep{font-family:'Bebas Neue',sans-serif;font-size:clamp(44px,7vw,76px);color:var(--green);line-height:1;animation:sepblink 1s step-end infinite;padding:0 2px;}
    @keyframes sepblink{0%,100%{opacity:1}50%{opacity:.2}}
    .clock-date{font-size:15px;font-weight:500;color:rgba(255,255,255,.5);letter-spacing:.5px;margin-top:4px;}
    .clock-tz{display:inline-flex;align-items:center;gap:6px;background:rgba(22,163,74,.15);border:1px solid rgba(22,163,74,.25);color:var(--green-light);padding:5px 14px;border-radius:50px;font-size:11px;font-weight:700;letter-spacing:1px;margin-top:4px;}

    /* ══ AVAILABILITY SECTION ══ */
    .avail-section{padding:80px 0 90px;background:var(--bg2);}
    .avail-header{display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:20px;margin-bottom:44px;}
    .avail-header-left{max-width:560px;}
    .avail-live{display:inline-flex;align-items:center;gap:8px;background:rgba(22,163,74,.08);border:1px solid rgba(22,163,74,.18);border-radius:50px;padding:8px 18px;font-size:12px;font-weight:700;color:var(--green);}
    .avail-live-dot{width:8px;height:8px;border-radius:50%;background:var(--green);animation:clkpulse 2s infinite;}
    .avail-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:22px;}

    /* Card */
    .court-card{background:var(--card-bg);backdrop-filter:blur(12px);border:1px solid var(--border);border-radius:20px;overflow:hidden;transition:var(--trans);box-shadow:var(--shadow);}
    .court-card:hover{transform:translateY(-6px);box-shadow:var(--shadow-g);border-color:var(--green-border);}
    .court-img-wrap{position:relative;height:190px;overflow:hidden;background:#e8f5e9;}
    .court-img-wrap img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease;}
    .court-card:hover .court-img-wrap img{transform:scale(1.08);}
    .court-img-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--green-xlight),var(--bg2));color:var(--green);font-size:48px;}
    .court-badge{position:absolute;top:14px;right:14px;padding:6px 14px;border-radius:50px;font-size:11px;font-weight:800;letter-spacing:.5px;display:flex;align-items:center;gap:6px;backdrop-filter:blur(8px);}
    .badge-tersedia{background:rgba(22,163,74,.9);color:#fff;box-shadow:0 2px 12px rgba(22,163,74,.4);}
    .badge-digunakan{background:rgba(220,38,38,.9);color:#fff;box-shadow:0 2px 12px rgba(220,38,38,.4);}
    .badge-dibooking{background:rgba(234,179,8,.9);color:#000;box-shadow:0 2px 12px rgba(234,179,8,.4);}
    .court-body{padding:24px;}
    .court-name{font-family:'Bebas Neue',sans-serif;font-size:24px;color:var(--ink);letter-spacing:.3px;margin-bottom:4px;}
    .court-meta{display:flex;align-items:center;gap:14px;font-size:13px;color:var(--sub);margin-bottom:16px;flex-wrap:wrap;}
    .court-meta span{display:flex;align-items:center;gap:5px;}
    .court-price{font-family:'Bebas Neue',sans-serif;font-size:22px;color:var(--green);}
    .court-price small{font-size:12px;font-weight:400;color:var(--muted);font-family:'Plus Jakarta Sans',sans-serif;}
    .court-schedule{margin-top:16px;border-top:1px solid var(--border);padding-top:16px;}
    .court-schedule-title{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:var(--muted);margin-bottom:10px;display:flex;align-items:center;gap:6px;}
    .schedule-list{display:flex;flex-direction:column;gap:6px;max-height:140px;overflow-y:auto;}
    .schedule-list::-webkit-scrollbar{width:4px;}
    .schedule-list::-webkit-scrollbar-thumb{background:var(--green-border);border-radius:4px;}
    .schedule-item{display:flex;align-items:center;justify-content:space-between;padding:8px 12px;border-radius:10px;font-size:13px;transition:var(--trans);}
    .schedule-item.aktif{background:rgba(220,38,38,.06);border:1px solid rgba(220,38,38,.12);}
    .schedule-item.pending{background:rgba(234,179,8,.06);border:1px solid rgba(234,179,8,.12);}
    .schedule-item .sch-time{font-weight:700;color:var(--ink);display:flex;align-items:center;gap:6px;}
    .schedule-item .sch-status{font-size:11px;font-weight:700;padding:3px 10px;border-radius:50px;}
    .sch-status.aktif-s{background:rgba(220,38,38,.1);color:#dc2626;}
    .sch-status.pending-s{background:rgba(234,179,8,.1);color:#b45309;}
    .court-empty-schedule{padding:16px;text-align:center;color:var(--muted);font-size:13px;}
    .court-empty-schedule i{font-size:24px;display:block;margin-bottom:6px;color:var(--green);}
    .court-action{margin-top:18px;}
    .btn-book{width:100%;background:var(--green);color:#fff;border:none;border-radius:14px;padding:14px;font-size:14px;font-weight:700;font-family:inherit;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:var(--trans);box-shadow:0 4px 16px var(--green-glow);}
    .btn-book:hover{background:#15803d;transform:translateY(-2px);box-shadow:var(--shadow-g);}

    /* Loading skeleton */
    .skel-card{background:var(--card-bg);border:1px solid var(--border);border-radius:20px;overflow:hidden;}
    .skel-img{height:190px;background:linear-gradient(90deg,#eee 25%,#f5f5f5 50%,#eee 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;}
    .skel-body{padding:24px;}
    .skel-line{height:14px;border-radius:8px;background:linear-gradient(90deg,#eee 25%,#f5f5f5 50%,#eee 75%);background-size:200% 100%;animation:shimmer 1.5s infinite;margin-bottom:10px;}
    .skel-line.w60{width:60%}.skel-line.w80{width:80%}.skel-line.w40{width:40%}
    @keyframes shimmer{from{background-position:200% 0}to{background-position:-200% 0}}

    /* Empty state */
    .avail-empty{text-align:center;padding:80px 20px;}
    .avail-empty i{font-size:64px;color:var(--green);opacity:.3;margin-bottom:16px;}
    .avail-empty h4{font-family:'Bebas Neue',sans-serif;font-size:28px;color:var(--ink);margin-bottom:8px;}
    .avail-empty p{color:var(--sub);font-size:15px;}

    /* Responsive adjustments */
    @media(max-width:767px){
        .avail-grid{grid-template-columns:1fr;}
        .clock-digit{padding:6px 10px;min-width:40px;border-radius:10px;}
        .avail-header{flex-direction:column;align-items:flex-start;}
    }

    /* ══ RESPONSIVE ══ */
    @media(max-width:991px){
        .hc-content{padding:0 40px;}
        .hc-ui{left:40px;}.hc-al{left:16px;}.hc-ar{right:16px;}
        .feat-grid{grid-template-columns:1fr;}
        .feat-hl{grid-template-columns:1fr;}
        .feat-hl-media{min-height:260px;}
        .timeline{grid-template-columns:1fr 1fr;}
        .timeline::before{display:none;}
        .testi-masonry{columns:2;}
        .cta-inner{padding:60px 40px;}
        .nav-links,.nav-cta{display:none;}
        .nav-toggle{display:block;}
        .sc-hint{display:none;}
        .ribbon-track{flex-wrap:wrap;}
        .ribbon-item{flex:1 1 50%;}
    }
    @media(max-width:767px){
        .hc-content{padding:0 22px;}
        .hc-title{font-size:54px;}
        .hc-ui{left:22px;bottom:30px;}
        .testi-masonry{columns:1;}
        .cta-inner{padding:48px 28px;}
        .footer-top .row>[class*=col-]{margin-bottom:38px;}
    }
    </style>
</head>
<body>
<div id="cur"></div>
<div id="cur-ring"></div>

<!-- ══════ NAVBAR ══════ -->
<nav class="site-nav" id="siteNav">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-logo">
            <div class="logo-icon"><i class="bi bi-lightning-charge-fill"></i></div>
            <span class="logo-text">Narasa<em>Badminton</em></span>
        </a>
        <nav class="nav-links">
            <a href="#features">Fitur</a>
            <a href="#availability">Ketersediaan</a>
            <a href="#how">Cara Kerja</a>
            <a href="#testi">Testimoni</a>
            <a href="#contact">Kontak</a>
        </nav>
        <div class="nav-cta">
            <a href="{{ route('login') }}" class="btn-outline-nav">Masuk</a>
            <a href="{{ route('register') }}" class="btn-green-nav">Daftar Sekarang</a>
        </div>
        <button class="nav-toggle" id="navToggle"><i class="bi bi-list"></i></button>
    </div>
</nav>

<!-- ══════ HERO CAROUSEL ══════ -->
<div class="hero-wrap" id="heroCarousel">
    <div class="hc-slides">

        <!-- Slide 1 -->
        <div class="hc-slide active">
            <div class="hc-img" style="background-image:url('https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?q=80&w=1600&auto=format&fit=crop')"></div>
            <div class="hc-ov"></div>
            <div class="hc-content">
                <div class="hc-tag"><i class="bi bi-star-fill" style="font-size:10px;"></i> #1 Platform Booking Indonesia</div>
                <h1 class="hc-title">MAIN<br><span class="accent">BADMINTON</span><br>TANPA RIBET</h1>
                <p class="hc-desc">Tinggalkan cara lama. Temukan lapangan terbaik di sekitarmu, cek jadwal real-time, dan booking dalam hitungan detik.</p>
                <div class="hc-btns">
                    <a href="{{ route('register') }}" class="btn-hero">Mulai Booking <i class="bi bi-arrow-right"></i></a>
                    <a href="#features" class="btn-hero-out"><i class="bi bi-play-circle-fill"></i> Pelajari Fitur</a>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="hc-slide">
            <div class="hc-img" style="background-image:url('{{ asset('images/slide2.jpg') }}')"></div>
            <div class="hc-ov"></div>
            <div class="hc-content">
                <div class="hc-tag"><i class="bi bi-lightning-fill" style="font-size:10px;"></i> Jadwal Real-Time</div>
                <h1 class="hc-title">LAPANGAN<br><span class="accent">TERBAIK</span><br>DI KOTAMU</h1>
                <p class="hc-desc">250+ lapangan badminton premium tersebar di seluruh Indonesia. Semua bisa dipesan langsung dari smartphone kamu.</p>
                <div class="hc-btns">
                    <a href="{{ route('register') }}" class="btn-hero">Cari Lapangan <i class="bi bi-search"></i></a>
                    <a href="#how" class="btn-hero-out">Cara Kerja</a>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="hc-slide">
            <div class="hc-img" style="background-image:url('{{ asset('images/slide3.jpg') }}')"></div>
            <div class="hc-ov"></div>
            <div class="hc-content">
                <div class="hc-tag"><i class="bi bi-shield-check" style="font-size:10px;"></i> Transaksi 100% Aman</div>
                <h1 class="hc-title">BAYAR<br><span class="accent">AMAN</span><br>MAIN PUAS</h1>
                <p class="hc-desc">Sistem pembayaran aman dengan verifikasi cepat. Upload bukti transfer, konfirmasi dari admin, lapangan langsung siap!</p>
                <div class="hc-btns">
                    <a href="{{ route('register') }}" class="btn-hero">Daftar Gratis <i class="bi bi-person-plus"></i></a>
                    <a href="#testi" class="btn-hero-out">Lihat Testimoni</a>
                </div>
            </div>
        </div>

        <!-- Slide 4 -->
        <div class="hc-slide">
            <div class="hc-img" style="background-image:url('{{ asset('images/slide4.jpg') }}')"></div>
            <div class="hc-ov"></div>
            <div class="hc-content">
                <div class="hc-tag"><i class="bi bi-people-fill" style="font-size:10px;"></i> Komunitas 10.000+ Pemain</div>
                <h1 class="hc-title">BERGABUNG<br><span class="accent">KOMUNITAS</span><br>TERBESAR</h1>
                <p class="hc-desc">Temukan teman bermain baru, ikuti turnamen seru, dan tingkatkan kemampuan badminton bersama ribuan pemain lainnya.</p>
                <div class="hc-btns">
                    <a href="{{ route('register') }}" class="btn-hero">Gabung Sekarang <i class="bi bi-people"></i></a>
                    <a href="#features" class="btn-hero-out">Semua Fitur</a>
                </div>
            </div>
        </div>

    </div>

    <!-- Controls -->
    <div class="hc-ui">
        <div class="hc-dots" id="hcDots">
            <button class="hc-dot on"></button>
            <button class="hc-dot"></button>
            <button class="hc-dot"></button>
            <button class="hc-dot"></button>
        </div>
        <div class="hc-ctr"><span id="slideNum">01</span> / 04</div>
    </div>
    <button class="hc-arrow hc-al" id="hcPrev"><i class="bi bi-chevron-left"></i></button>
    <button class="hc-arrow hc-ar" id="hcNext"><i class="bi bi-chevron-right"></i></button>
    <div class="hc-prog" id="hcProg"></div>
    <div class="sc-hint"><div class="sc-line"></div><span>Scroll</span></div>
</div>

<!-- ══════ MARQUEE ══════ -->
<div class="marquee-wrap">
    <div class="mq-track">
        <div class="mq-item">GOR SENAYAN<div class="mq-dot"></div></div>
        <div class="mq-item">ARENA PRO BADMINTON<div class="mq-dot"></div></div>
        <div class="mq-item">METRO SPORT CENTER<div class="mq-dot"></div></div>
        <div class="mq-item">ELITE COURT JAKARTA<div class="mq-dot"></div></div>
        <div class="mq-item">CHAMPION HALL BANDUNG<div class="mq-dot"></div></div>
        <div class="mq-item">VICTORY SPORTS SURABAYA<div class="mq-dot"></div></div>
        <div class="mq-item">GOR SENAYAN<div class="mq-dot"></div></div>
        <div class="mq-item">ARENA PRO BADMINTON<div class="mq-dot"></div></div>
        <div class="mq-item">METRO SPORT CENTER<div class="mq-dot"></div></div>
        <div class="mq-item">ELITE COURT JAKARTA<div class="mq-dot"></div></div>
        <div class="mq-item">CHAMPION HALL BANDUNG<div class="mq-dot"></div></div>
        <div class="mq-item">VICTORY SPORTS SURABAYA<div class="mq-dot"></div></div>
    </div>
</div>

<!-- ══════ DIGITAL CLOCK ══════ -->
<section class="clock-section" id="liveClock">
    <div class="container">
        <div class="clock-inner">
            <div class="clock-label"><i class="bi bi-circle-fill"></i> WAKTU SAAT INI</div>
            <div class="clock-display">
                <div class="clock-digit-group">
                    <div class="clock-digit" id="clkH1">0</div>
                    <div class="clock-digit" id="clkH2">0</div>
                </div>
                <div class="clock-sep">:</div>
                <div class="clock-digit-group">
                    <div class="clock-digit" id="clkM1">0</div>
                    <div class="clock-digit" id="clkM2">0</div>
                </div>
                <div class="clock-sep">:</div>
                <div class="clock-digit-group">
                    <div class="clock-digit" id="clkS1">0</div>
                    <div class="clock-digit" id="clkS2">0</div>
                </div>
            </div>
            <div class="clock-date" id="clkDate">Memuat...</div>
            <div class="clock-tz"><i class="bi bi-globe-asia-australia"></i> WIB — Asia/Jakarta</div>
        </div>
    </div>
</section>

<!-- ══════ CEK KETERSEDIAAN LAPANGAN ══════ -->
<section class="avail-section" id="availability">
    <div class="container">
        <div class="avail-header sr">
            <div class="avail-header-left">
                <div class="eyebrow">Ketersediaan Lapangan</div>
                <h2 class="sec-title">CEK LAPANGAN <span class="accent">KOSONG</span></h2>
                <p class="sec-sub mt-2">Lihat status semua lapangan secara real-time. Data diperbarui otomatis setiap 30 detik.</p>
            </div>
            <div class="avail-live"><div class="avail-live-dot"></div> LIVE UPDATE</div>
        </div>

        <!-- Loading skeleton -->
        <div class="avail-grid" id="availSkeleton">
            <div class="skel-card"><div class="skel-img"></div><div class="skel-body"><div class="skel-line w80"></div><div class="skel-line w60"></div><div class="skel-line w40"></div></div></div>
            <div class="skel-card"><div class="skel-img"></div><div class="skel-body"><div class="skel-line w80"></div><div class="skel-line w60"></div><div class="skel-line w40"></div></div></div>
            <div class="skel-card"><div class="skel-img"></div><div class="skel-body"><div class="skel-line w80"></div><div class="skel-line w60"></div><div class="skel-line w40"></div></div></div>
        </div>

        <!-- Cards render here -->
        <div class="avail-grid" id="availGrid" style="display:none;"></div>

        <!-- Empty state -->
        <div id="availEmpty" style="display:none;" class="avail-empty">
            <i class="bi bi-calendar-x"></i>
            <h4>Belum Ada Lapangan</h4>
            <p>Saat ini belum ada lapangan yang tersedia. Silakan cek kembali nanti.</p>
        </div>
    </div>
</section>

<!-- ══════ STATS RIBBON ══════ -->
<div class="stats-ribbon">
    <div class="ribbon-track">
        <div class="ribbon-item sr d1"><div class="ribbon-num" data-count="10000">0</div><div class="ribbon-label">Pemain Aktif</div></div>
        <div class="ribbon-item sr d2"><div class="ribbon-num" data-count="250">0</div><div class="ribbon-label">Lapangan Tersedia</div></div>
        <div class="ribbon-item sr d3"><div class="ribbon-num" data-count="50000">0</div><div class="ribbon-label">Booking Berhasil</div></div>
        <div class="ribbon-item sr d4"><div class="ribbon-num">4.9 <span style="font-size:28px;">★</span></div><div class="ribbon-label">Rating App</div></div>
    </div>
</div>

<!-- ══════ FEATURES ══════ -->
<section class="sec sec-bg2" id="features">
    <div class="container">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-6 sr sr-l">
                <div class="eyebrow">Fitur Unggulan</div>
                <h2 class="sec-title">SEMUA YANG<br>KAMU <span class="accent">BUTUHKAN</span></h2>
            </div>
            <div class="col-lg-5 offset-lg-1 sr sr-r d2">
                <p class="sec-sub">Dari booking satu klik hingga jadwal real-time — semua fitur dirancang untuk membuat pengalaman bermain badminton kamu jadi jauh lebih mudah.</p>
            </div>
        </div>

        <div class="feat-grid sr">
            <div class="feat-cell"><div class="feat-num">01 — BOOKING</div><div class="feat-icon"><i class="bi bi-phone"></i></div><div class="feat-title">Booking Sekali Klik</div><p class="feat-desc">Pesan lapangan favoritmu langsung dari smartphone tanpa harus repot menelepon atau datang ke lokasi.</p></div>
            <div class="feat-cell"><div class="feat-num">02 — JADWAL</div><div class="feat-icon"><i class="bi bi-calendar2-week"></i></div><div class="feat-title">Jadwal Real-time</div><p class="feat-desc">Lihat ketersediaan lapangan secara transparan dan up-to-date. Hindari bentrok jadwal dengan pemain lain.</p></div>
            <div class="feat-cell"><div class="feat-num">03 — KEAMANAN</div><div class="feat-icon"><i class="bi bi-shield-check"></i></div><div class="feat-title">Transaksi Aman</div><p class="feat-desc">Upload bukti pembayaran dengan mudah dan dapatkan verifikasi cepat dari admin. Data dijamin aman.</p></div>
            <div class="feat-cell"><div class="feat-num">04 — NOTIFIKASI</div><div class="feat-icon"><i class="bi bi-bell"></i></div><div class="feat-title">Notifikasi Instan</div><p class="feat-desc">Dapatkan pengingat otomatis sebelum jadwal mainmu. Tidak akan pernah lagi lupa waktu bermain.</p></div>
            <div class="feat-cell"><div class="feat-num">05 — KOMUNITAS</div><div class="feat-icon"><i class="bi bi-people"></i></div><div class="feat-title">Komunitas Pemain</div><p class="feat-desc">Temukan teman bermain baru di sekitarmu. Bergabung dengan komunitas badminton yang aktif dan seru.</p></div>
            <div class="feat-cell"><div class="feat-num">06 — STATISTIK</div><div class="feat-icon"><i class="bi bi-graph-up-arrow"></i></div><div class="feat-title">Riwayat & Statistik</div><p class="feat-desc">Pantau semua riwayat booking dan statistik permainanmu dalam satu dashboard yang mudah dipahami.</p></div>
        </div>

        <div class="feat-hl mt-4 sr">
            <div class="feat-hl-content">
                <div class="eyebrow">Andalan Kami</div>
                <h3 class="sec-title" style="font-size:clamp(34px,4vw,58px);">BOOKING<br>SEMUDAH<br><span class="accent">SEKEJAP</span></h3>
                <p class="sec-sub mt-4" style="font-size:15px;">Tidak perlu antre, tidak perlu telepon, tidak perlu datang langsung. Pilih lapangan, pilih jam, bayar, selesai.</p>
                <a href="{{ route('register') }}" class="btn-g mt-5">Coba Sekarang <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="feat-hl-media">
                <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?q=80&w=900&auto=format&fit=crop" alt="Booking mudah">
            </div>
        </div>
    </div>
</section>

<!-- ══════ HOW IT WORKS ══════ -->
<section class="sec sec-bgw" id="how">
    <div class="container">
        <div class="text-center mb-5 pb-3 sr">
            <div class="eyebrow" style="display:inline-flex;">Cara Kerja</div>
            <h2 class="sec-title">BOOKING DALAM <span class="accent">4 LANGKAH</span></h2>
            <p class="sec-sub mt-3 mx-auto" style="max-width:520px;">Prosesnya sesederhana yang kamu bayangkan. Dari daftar hingga di lapangan, butuh kurang dari 5 menit.</p>
        </div>
        <div class="timeline">
            <div class="tl-step sr d1"><div class="tl-circle"><i class="bi bi-person-plus"></i></div><div class="tl-num">LANGKAH 01</div><div class="tl-title">Daftar Akun</div><div class="tl-desc">Buat akun gratis dalam 30 detik. Hanya butuh email dan password.</div></div>
            <div class="tl-step sr d2"><div class="tl-circle"><i class="bi bi-search"></i></div><div class="tl-num">LANGKAH 02</div><div class="tl-title">Cari Lapangan</div><div class="tl-desc">Temukan lapangan terbaik di sekitarmu dengan filter lokasi dan harga.</div></div>
            <div class="tl-step sr d3"><div class="tl-circle"><i class="bi bi-calendar-check"></i></div><div class="tl-num">LANGKAH 03</div><div class="tl-title">Pilih Jadwal</div><div class="tl-desc">Lihat slot waktu yang tersedia dan pilih yang paling pas buat kamu.</div></div>
            <div class="tl-step sr d4"><div class="tl-circle"><i class="bi bi-check2-all"></i></div><div class="tl-num">LANGKAH 04</div><div class="tl-title">Bayar & Main!</div><div class="tl-desc">Upload bukti bayar, tunggu konfirmasi admin, dan meluncur ke lapangan!</div></div>
        </div>
    </div>
</section>

<!-- ══════ TESTIMONIALS ══════ -->
<section class="sec sec-bg2" id="testi">
    <div class="container">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-5 sr sr-l">
                <div class="eyebrow">Testimoni</div>
                <h2 class="sec-title">DIPERCAYA<br><span class="accent">RIBUAN</span><br>PEMAIN</h2>
            </div>
            <div class="col-lg-5 offset-lg-2 sr sr-r d2">
                <p class="sec-sub">Jangan hanya percaya kata kami. Dengarkan langsung dari mereka yang sudah merasakan kemudahannya.</p>
                <div class="d-flex align-items-center gap-3 mt-4">
                    <div style="font-family:'Bebas Neue',sans-serif;font-size:52px;color:var(--green);line-height:1;">4.9</div>
                    <div>
                        <div style="color:#fbbf24;font-size:18px;letter-spacing:2px;">★★★★★</div>
                        <div style="font-size:13px;color:var(--muted);margin-top:4px;">dari 2.400+ ulasan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="testi-masonry sr">
            <div class="testi-brick"><div class="testi-stars">★★★★★</div><p class="testi-text">"Sangat revolusioner! Dulu saya harus nunggu balasan WA berjam-jam cuma buat nanya lapangan kosong. Sekarang tinggal klik, beres. Tidak ada aplikasi lain yang se-smooth ini."</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=11" alt=""><div><div class="testi-name">Ahmad Rizki</div><div class="testi-role">Member Aktif · Jakarta</div></div></div></div>
            <div class="testi-brick"><div class="testi-stars">★★★★★</div><p class="testi-text">"Desain aplikasinya sangat memanjakan mata, mudah dimengerti bahkan untuk yang gaptek sekalipun."</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=5" alt=""><div><div class="testi-name">Sarah Putri</div><div class="testi-role">Pemain Reguler · Bandung</div></div></div></div>
            <div class="testi-brick"><div class="testi-stars">★★★★★</div><p class="testi-text">"Sebagai pengurus klub, aplikasi ini menyelamatkan hidup saya. Manajemen jadwal turnamen intern kami jadi sangat rapi dan terpusat. Recommended banget!"</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=8" alt=""><div><div class="testi-name">Budi Santoso</div><div class="testi-role">Klub Manager · Surabaya</div></div></div></div>
            <div class="testi-brick"><div class="testi-stars">★★★★★</div><p class="testi-text">"Interface-nya clean banget! Booking jadi super cepet, notifikasi pengingat mainnya juga helpful banget."</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=15" alt=""><div><div class="testi-name">Reza Pratama</div><div class="testi-role">Atlet Junior · Yogyakarta</div></div></div></div>
            <div class="testi-brick"><div class="testi-stars">★★★★★</div><p class="testi-text">"Wajib banget pake Narasa Badminton. Lapangannya banyak pilihannya, harganya transparan, dan proses booking-nya kilat!"</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=20" alt=""><div><div class="testi-name">Dewi Anggraeni</div><div class="testi-role">Pemain Casual · Medan</div></div></div></div>
            <div class="testi-brick"><div class="testi-stars">★★★★★</div><p class="testi-text">"Bayar langsung dikonfirmasi dalam hitungan menit. Tidak ada drama, tidak ada ribet. Ini yang saya cari dari dulu!"</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=33" alt=""><div><div class="testi-name">Fajar Nugraha</div><div class="testi-role">Pemain Kompetitif · Semarang</div></div></div></div>
        </div>
    </div>

    <!-- Auto strip -->
    <div class="testi-strip mt-5">
        <div class="strip-inner">
            <div class="strip-card"><div class="testi-stars">★★★★★</div><p class="testi-text" style="font-size:14px;">"Lapangan yang terdaftar semuanya berkualitas. Tidak pernah kecewa setiap kali booking."</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=40" alt=""><div><div class="testi-name" style="font-size:13px;">Indra Wijaya</div><div class="testi-role">Makassar</div></div></div></div>
            <div class="strip-card"><div class="testi-stars">★★★★★</div><p class="testi-text" style="font-size:14px;">"Fitur notifikasi pengingatnya top banget. Tidak pernah lagi ketinggalan jadwal main."</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=44" alt=""><div><div class="testi-name" style="font-size:13px;">Maya Sari</div><div class="testi-role">Palembang</div></div></div></div>
            <div class="strip-card"><div class="testi-stars">★★★★★</div><p class="testi-text" style="font-size:14px;">"Dulu ribet banget kalau mau ngajak teman-teman main. Sekarang semua gampang!"</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=48" alt=""><div><div class="testi-name" style="font-size:13px;">Rizal Hakim</div><div class="testi-role">Balikpapan</div></div></div></div>
            <div class="strip-card"><div class="testi-stars">★★★★★</div><p class="testi-text" style="font-size:14px;">"Sangat membantu untuk menemukan lapangan baru. Suka fitur rating dan review lapangannya!"</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=55" alt=""><div><div class="testi-name" style="font-size:13px;">Sinta Dewi</div><div class="testi-role">Denpasar</div></div></div></div>
            <!-- duplicate -->
            <div class="strip-card"><div class="testi-stars">★★★★★</div><p class="testi-text" style="font-size:14px;">"Lapangan yang terdaftar semuanya berkualitas. Tidak pernah kecewa setiap kali booking."</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=40" alt=""><div><div class="testi-name" style="font-size:13px;">Indra Wijaya</div><div class="testi-role">Makassar</div></div></div></div>
            <div class="strip-card"><div class="testi-stars">★★★★★</div><p class="testi-text" style="font-size:14px;">"Fitur notifikasi pengingatnya top banget. Tidak pernah lagi ketinggalan jadwal main."</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=44" alt=""><div><div class="testi-name" style="font-size:13px;">Maya Sari</div><div class="testi-role">Palembang</div></div></div></div>
            <div class="strip-card"><div class="testi-stars">★★★★★</div><p class="testi-text" style="font-size:14px;">"Dulu ribet banget kalau mau ngajak teman-teman main. Sekarang semua gampang!"</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=48" alt=""><div><div class="testi-name" style="font-size:13px;">Rizal Hakim</div><div class="testi-role">Balikpapan</div></div></div></div>
            <div class="strip-card"><div class="testi-stars">★★★★★</div><p class="testi-text" style="font-size:14px;">"Sangat membantu untuk menemukan lapangan baru. Suka fitur rating dan review lapangannya!"</p><div class="testi-person"><img src="https://i.pravatar.cc/150?img=55" alt=""><div><div class="testi-name" style="font-size:13px;">Sinta Dewi</div><div class="testi-role">Denpasar</div></div></div></div>
        </div>
    </div>
</section>

<!-- ══════ KONTAK & LOKASI ══════ -->
<section class="sec sec-bgw" id="contact">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-6 sr sr-l">
                <div class="eyebrow">Hubungi Kami</div>
                <h2 class="sec-title">LOKASI & <span class="accent">MASUKAN</span></h2>
            </div>
            <div class="col-lg-5 offset-lg-1 sr sr-r d2">
                <p class="sec-sub">Kami selalu berusaha memberikan pelayanan terbaik. Jangan ragu untuk memberikan kritik, saran, atau sekadar menyapa kami secara langsung!</p>
            </div>
        </div>

        <div class="row g-5 mt-2 align-items-stretch">
            <!-- Kolom Lokasi -->
            <div class="col-lg-6 sr sr-l d1">
                <div class="loc-card h-100 d-flex flex-column" style="background:#fff; border:1px solid var(--border); border-radius:24px; overflow:hidden; box-shadow:var(--shadow); transition:var(--trans);">
                    <div class="map-wrap" style="position:relative; width:100%; height:320px; flex-shrink:0;">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.24050519965!2d106.7587483!3d-6.2297465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <div style="position:absolute; inset:0; pointer-events:none; border:1px solid rgba(0,0,0,.05); border-radius:24px 24px 0 0;"></div>
                    </div>
                    <div style="padding:36px; display:flex; flex-direction:column; justify-content:center; flex-grow:1;">
                        <h4 style="font-family:'Bebas Neue',sans-serif; font-size:28px; color:var(--ink); margin-bottom:24px; letter-spacing:0.5px;">Kantor Pusat Narasa Badminton</h4>
                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div style="width:44px; height:44px; border-radius:14px; background:var(--green-soft); color:var(--green); display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; transition:var(--trans);" onmouseover="this.style.background='var(--green)'; this.style.color='#fff'; this.style.transform='scale(1.1)';" onmouseout="this.style.background='var(--green-soft)'; this.style.color='var(--green)'; this.style.transform='scale(1)';"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <strong style="font-size:15px; color:var(--ink); display:block; margin-bottom:4px;">Alamat</strong>
                                <span style="font-size:14.5px; color:var(--sub); line-height:1.6;">Jl. Sudirman No. 45, Senayan,<br>Kebayoran Baru, Jakarta Selatan 12190</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div style="width:44px; height:44px; border-radius:14px; background:var(--green-soft); color:var(--green); display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; transition:var(--trans);" onmouseover="this.style.background='var(--green)'; this.style.color='#fff'; this.style.transform='scale(1.1)';" onmouseout="this.style.background='var(--green-soft)'; this.style.color='var(--green)'; this.style.transform='scale(1)';"><i class="bi bi-envelope-paper-fill"></i></div>
                            <div>
                                <strong style="font-size:15px; color:var(--ink); display:block; margin-bottom:4px;">Kontak Kami</strong>
                                <span style="font-size:14.5px; color:var(--sub); line-height:1.6;">+62 812 3456 7890<br>halo@narasabadminton.id</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Form -->
            <div class="col-lg-6 sr sr-r d2">
                <div class="h-100" style="background:#fff; border:1px solid var(--border); border-radius:24px; padding:48px 40px; box-shadow:var(--shadow); position:relative; overflow:hidden; display:flex; flex-direction:column; justify-content:center;">
                    <!-- Dekorasi -->
                    <div style="position:absolute; top:-60px; right:-60px; width:160px; height:160px; border-radius:50%; background:var(--green-soft); filter:blur(50px); pointer-events:none;"></div>
                    <div style="position:absolute; bottom:-60px; left:-60px; width:160px; height:160px; border-radius:50%; background:var(--green-xlight); filter:blur(50px); pointer-events:none;"></div>
                    
                    <div style="position:relative; z-index:2;">
                        <h4 style="font-family:'Bebas Neue',sans-serif; font-size:36px; color:var(--ink); margin-bottom:12px; letter-spacing:0.5px;">Kirim Kritik & Saran</h4>
                        <p style="font-size:15px; color:var(--sub); margin-bottom:32px; line-height:1.6;">Punya ide cemerlang atau masukan untuk kami? Tulis pesanmu di bawah ini, kami sangat menghargai setiap masukan!</p>
                        
                        <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih atas masukan Anda!'); this.reset();">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--ink); margin-bottom:8px; display:block;">Nama Lengkap</label>
                                    <input type="text" placeholder="Cth: Budi Santoso" style="width:100%; background:var(--bg); border:1px solid var(--border); border-radius:14px; padding:14px 18px; font-size:14.5px; color:var(--ink); font-family:inherit; outline:none; transition:var(--trans);" onfocus="this.style.borderColor='var(--green)'; this.style.boxShadow='0 0 0 4px var(--green-soft)'; this.style.background='#fff';" onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none'; this.style.background='var(--bg)';" required>
                                </div>
                                <div class="col-md-6">
                                    <label style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--ink); margin-bottom:8px; display:block;">Email</label>
                                    <input type="email" placeholder="Cth: budi@email.com" style="width:100%; background:var(--bg); border:1px solid var(--border); border-radius:14px; padding:14px 18px; font-size:14.5px; color:var(--ink); font-family:inherit; outline:none; transition:var(--trans);" onfocus="this.style.borderColor='var(--green)'; this.style.boxShadow='0 0 0 4px var(--green-soft)'; this.style.background='#fff';" onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none'; this.style.background='var(--bg)';" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:var(--ink); margin-bottom:8px; display:block;">Pesan / Masukan</label>
                                <textarea rows="4" placeholder="Tulis pengalaman bermainmu, kritik, atau saran di sini..." style="width:100%; background:var(--bg); border:1px solid var(--border); border-radius:14px; padding:16px 18px; font-size:14.5px; color:var(--ink); font-family:inherit; outline:none; transition:var(--trans); resize:none;" onfocus="this.style.borderColor='var(--green)'; this.style.boxShadow='0 0 0 4px var(--green-soft)'; this.style.background='#fff';" onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none'; this.style.background='var(--bg)';" required></textarea>
                            </div>
                            <button type="submit" class="btn-g" style="width:100%; justify-content:center; padding:16px; font-size:15px; border:none; cursor:pointer;"><i class="bi bi-send-fill me-2"></i> Kirim Pesan Sekarang</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════ CTA ══════ -->
<section class="sec" id="cta">
    <div class="container">
        <div class="cta-box sr">
            <div class="cta-blob cb1"></div>
            <div class="cta-blob cb2"></div>
            <div class="cta-inner">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7">
                        <div class="cta-tag"><i class="bi bi-lightning-charge-fill"></i> Gratis & Instan</div>
                        <h2 class="cta-title">SIAP<br>BERKERINGAT<br>HARI INI?</h2>
                        <p class="cta-sub">Bergabunglah dengan ribuan pemain lainnya. Daftar sekarang secara gratis dan nikmati kemudahan menemukan lapangan terbaik di kotamu.</p>
                        <a href="{{ route('register') }}" class="btn-cta">Daftar Gratis Sekarang <i class="bi bi-arrow-right-circle-fill"></i></a>
                    </div>
                    <div class="col-lg-5">
                        <div class="cta-chk"><i class="bi bi-check-circle-fill"></i> Daftar 100% gratis, tidak ada biaya</div>
                        <div class="cta-chk"><i class="bi bi-check-circle-fill"></i> Langsung aktif tanpa verifikasi rumit</div>
                        <div class="cta-chk"><i class="bi bi-check-circle-fill"></i> 250+ lapangan siap dipesan</div>
                        <div class="cta-chk"><i class="bi bi-check-circle-fill"></i> Support 24 jam siap membantu</div>
                        <div class="cta-chk"><i class="bi bi-check-circle-fill"></i> Tersedia di seluruh Indonesia</div>
                        <div class="mt-4 d-flex align-items-center">
                            <img src="https://i.pravatar.cc/100?img=1" style="width:36px;height:36px;border-radius:50%;border:2px solid rgba(255,255,255,.3);margin-right:-10px;">
                            <img src="https://i.pravatar.cc/100?img=2" style="width:36px;height:36px;border-radius:50%;border:2px solid rgba(255,255,255,.3);margin-right:-10px;">
                            <img src="https://i.pravatar.cc/100?img=3" style="width:36px;height:36px;border-radius:50%;border:2px solid rgba(255,255,255,.3);margin-right:-10px;">
                            <img src="https://i.pravatar.cc/100?img=4" style="width:36px;height:36px;border-radius:50%;border:2px solid rgba(255,255,255,.3);">
                            <div style="margin-left:14px;font-size:13px;color:rgba(255,255,255,.7);"><strong style="color:#fff;">10.000+</strong> pemain bergabung bulan ini</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════ FOOTER ══════ -->
<footer>
    <div class="footer-top">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 sr">
                    <a href="{{ route('home') }}" class="f-logo">
                        <div class="f-logo-icon"><i class="bi bi-lightning-charge-fill"></i></div>
                        <span class="f-logo-name">Narasa<em>Badminton</em></span>
                    </a>
                    <p class="f-tagline">Platform booking lapangan badminton #1 di Indonesia. Main lebih mudah, lebih cepat, lebih menyenangkan.</p>
                    <div class="f-socials">
                        <a href="#" class="f-soc"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="f-soc"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="f-soc"><i class="bi bi-tiktok"></i></a>
                        <a href="#" class="f-soc"><i class="bi bi-youtube"></i></a>
                        <a href="#" class="f-soc"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2 offset-lg-1 sr d1">
                    <div class="f-col-title">Platform</div>
                    <a href="#features" class="f-link">Fitur</a>
                    <a href="#how" class="f-link">Cara Kerja</a>
                    <a href="#testi" class="f-link">Testimoni</a>
                    <a href="{{ route('register') }}" class="f-link">Daftar Gratis</a>
                    <a href="{{ route('login') }}" class="f-link">Masuk</a>
                </div>
                <div class="col-6 col-lg-2 sr d2">
                    <div class="f-col-title">Perusahaan</div>
                    <a href="#" class="f-link">Tentang Kami</a>
                    <a href="#" class="f-link">Blog</a>
                    <a href="#" class="f-link">Karir</a>
                    <a href="#" class="f-link">Press Kit</a>
                    <a href="#" class="f-link">Hubungi Kami</a>
                </div>
                <div class="col-lg-3 f-nl sr d3">
                    <div class="f-col-title">Newsletter</div>
                    <p>Dapatkan update lapangan baru dan promo spesial langsung ke emailmu.</p>
                    <div class="f-nl-wrap">
                        <input type="email" class="f-nl-inp" placeholder="Email kamu...">
                        <button class="f-nl-btn"><i class="bi bi-send-fill"></i></button>
                    </div>
                    <div style="margin-top:12px;font-size:12px;color:rgba(255,255,255,.22);"><i class="bi bi-lock me-1"></i>Tidak ada spam.</div>
                </div>
            </div>
        </div>
    </div>
    <hr class="f-div">
    <div class="container">
        <div class="f-bottom">
            <div class="f-copy">© 2026 Narasa Badminton. Dibuat dengan ❤️ untuk pecinta bulutangkis Indonesia.</div>
            <div class="f-legal"><a href="#">Privasi</a><a href="#">Syarat</a><a href="#">Cookie</a></div>
            <div class="f-status"><div class="f-dot"></div>Semua sistem normal</div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* CURSOR */
const cur=document.getElementById('cur'),ring=document.getElementById('cur-ring');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cur.style.left=mx+'px';cur.style.top=my+'px';});
(function t(){rx+=(mx-rx)*.11;ry+=(my-ry)*.11;ring.style.left=rx+'px';ring.style.top=ry+'px';requestAnimationFrame(t);})();

/* NAVBAR */
const nav=document.getElementById('siteNav');
window.addEventListener('scroll',()=>nav.classList.toggle('stuck',scrollY>60));

/* CAROUSEL */
const slides=document.querySelectorAll('.hc-slide');
const dots=document.querySelectorAll('.hc-dot');
const numEl=document.getElementById('slideNum');
const prog=document.getElementById('hcProg');
let cur2=0,timer,anim=false;

function goTo(n,restart=true){
    if(anim)return;anim=true;
    slides[cur2].classList.remove('active');slides[cur2].classList.add('prev');dots[cur2].classList.remove('on');
    cur2=(n+slides.length)%slides.length;
    slides[cur2].classList.add('active');slides[cur2].classList.remove('prev');dots[cur2].classList.add('on');
    numEl.textContent=String(cur2+1).padStart(2,'0');
    setTimeout(()=>{slides.forEach(s=>s.classList.remove('prev'));anim=false;},1200);
    if(restart)resetTimer();
}
function resetTimer(){
    clearInterval(timer);
    prog.style.animation='none';prog.offsetHeight;prog.style.animation='hcprog 5s linear infinite';
    timer=setInterval(()=>goTo(cur2+1),5000);
}
document.getElementById('hcNext').addEventListener('click',()=>goTo(cur2+1));
document.getElementById('hcPrev').addEventListener('click',()=>goTo(cur2-1));
dots.forEach((d,i)=>d.addEventListener('click',()=>goTo(i)));
resetTimer();

/* Swipe */
let tx=0;const hc=document.getElementById('heroCarousel');
hc.addEventListener('touchstart',e=>tx=e.touches[0].clientX,{passive:true});
hc.addEventListener('touchend',e=>{const dx=e.changedTouches[0].clientX-tx;if(Math.abs(dx)>50)goTo(dx<0?cur2+1:cur2-1);});

/* SCROLL REVEAL */
const obs=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');obs.unobserve(e.target);}}),{threshold:.12});
document.querySelectorAll('.sr,.sr-l,.sr-r').forEach(el=>obs.observe(el));

/* COUNTER */
const cobs=new IntersectionObserver(es=>es.forEach(entry=>{
    if(!entry.isIntersecting)return;
    const el=entry.target,tgt=+el.dataset.count;
    const s=performance.now();
    (function tick(now){
        const p=Math.min((now-s)/2200,1),ease=1-Math.pow(1-p,4),v=Math.round(ease*tgt);
        el.textContent=v>=1000?(v/1000).toFixed(v>=10000?0:1)+'k+':v+'+';
        if(p<1)requestAnimationFrame(tick);
    })(s);
    cobs.unobserve(el);
}),{threshold:.5});
document.querySelectorAll('[data-count]').forEach(el=>cobs.observe(el));

/* ══════ DIGITAL CLOCK ══════ */
const hariNama = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const bulanNama = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

function updateClock() {
    // Gunakan timezone Asia/Jakarta
    const now = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
    const h = String(now.getHours()).padStart(2, '0');
    const m = String(now.getMinutes()).padStart(2, '0');
    const s = String(now.getSeconds()).padStart(2, '0');

    document.getElementById('clkH1').textContent = h[0];
    document.getElementById('clkH2').textContent = h[1];
    document.getElementById('clkM1').textContent = m[0];
    document.getElementById('clkM2').textContent = m[1];
    document.getElementById('clkS1').textContent = s[0];
    document.getElementById('clkS2').textContent = s[1];

    const hari = hariNama[now.getDay()];
    const tgl = now.getDate();
    const bln = bulanNama[now.getMonth()];
    const thn = now.getFullYear();
    document.getElementById('clkDate').textContent = `${hari}, ${tgl} ${bln} ${thn}`;
}
updateClock();
setInterval(updateClock, 1000);

/* ══════ LAPANGAN AVAILABILITY ══════ */
const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
const availGrid = document.getElementById('availGrid');
const availSkeleton = document.getElementById('availSkeleton');
const availEmpty = document.getElementById('availEmpty');

function renderBadge(status) {
    if (status === 'Sedang Digunakan') return '<div class="court-badge badge-digunakan"><i class="bi bi-circle-fill" style="font-size:7px;"></i> Sedang Digunakan</div>';
    if (status === 'Ada Booking') return '<div class="court-badge badge-dibooking"><i class="bi bi-circle-fill" style="font-size:7px;"></i> Ada Booking</div>';
    return '<div class="court-badge badge-tersedia"><i class="bi bi-circle-fill" style="font-size:7px;"></i> Tersedia</div>';
}

function renderSchedule(bookings) {
    if (!bookings || bookings.length === 0) {
        return `<div class="court-empty-schedule"><i class="bi bi-check-circle"></i>Tidak ada booking hari ini — Lapangan kosong</div>`;
    }
    let html = '<div class="schedule-list">';
    bookings.forEach(b => {
        const isAktif = b.sedang_digunakan;
        const cls = isAktif ? 'aktif' : 'pending';
        const statusCls = isAktif ? 'aktif-s' : 'pending-s';
        const statusText = isAktif ? 'Berlangsung' : b.status;
        const icon = isAktif ? 'bi-play-circle-fill' : 'bi-clock';
        html += `<div class="schedule-item ${cls}">
            <span class="sch-time"><i class="bi ${icon}" style="font-size:12px;"></i> ${b.jam_mulai} - ${b.jam_selesai}</span>
            <span class="sch-status ${statusCls}">${statusText}</span>
        </div>`;
    });
    html += '</div>';
    return html;
}

function renderCard(lap) {
    const imgHtml = lap.gambar
        ? `<img src="${lap.gambar}" alt="${lap.nama_lapangan}" loading="lazy">`
        : `<div class="court-img-placeholder"><i class="bi bi-dribbble"></i></div>`;

    const fasilitas = lap.fasilitas ? lap.fasilitas : '-';
    const tipe = lap.tipe ? lap.tipe : 'Standard';
    const harga = new Intl.NumberFormat('id-ID').format(lap.harga_per_jam);

    // URL booking — jika belum login, redirect ke login dulu
    const bookUrl = isLoggedIn
        ? `/user/booking/${lap.id}`
        : `/login`;

    return `<div class="court-card sr">
        <div class="court-img-wrap">
            ${imgHtml}
            ${renderBadge(lap.status_realtime)}
        </div>
        <div class="court-body">
            <div class="court-name">${lap.nama_lapangan}</div>
            <div class="court-meta">
                <span><i class="bi bi-tag"></i> ${tipe}</span>
                <span><i class="bi bi-people"></i> ${lap.kapasitas || '-'} orang</span>
                <span><i class="bi bi-tools"></i> ${fasilitas}</span>
            </div>
            <div class="court-price">Rp ${harga} <small>/ jam</small></div>
            <div class="court-schedule">
                <div class="court-schedule-title"><i class="bi bi-calendar-event"></i> Jadwal Hari Ini</div>
                ${renderSchedule(lap.bookings_today)}
            </div>
            <div class="court-action">
                <a href="${bookUrl}" class="btn-book"><i class="bi bi-calendar-plus"></i> Booking Sekarang</a>
            </div>
        </div>
    </div>`;
}

function fetchAvailability() {
    fetch('/api/lapangan-availability')
        .then(res => res.json())
        .then(data => {
            availSkeleton.style.display = 'none';
            if (!data.lapangans || data.lapangans.length === 0) {
                availGrid.style.display = 'none';
                availEmpty.style.display = 'block';
                return;
            }
            availEmpty.style.display = 'none';
            availGrid.style.display = 'grid';
            availGrid.innerHTML = data.lapangans.map(renderCard).join('');

            // Re-observe scroll reveal for new cards
            availGrid.querySelectorAll('.sr').forEach(el => {
                el.classList.remove('in');
                obs.observe(el);
            });
        })
        .catch(err => {
            console.error('Gagal memuat data lapangan:', err);
            availSkeleton.style.display = 'none';
            availGrid.style.display = 'none';
            availEmpty.style.display = 'block';
        });
}

// Initial fetch + polling setiap 30 detik
fetchAvailability();
setInterval(fetchAvailability, 30000);
</script>
</body>
</html>
