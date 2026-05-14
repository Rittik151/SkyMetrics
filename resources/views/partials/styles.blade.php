<style>
    :root {
        --bg: #07111f;
        --bg-soft: #0e1a2e;
        --panel: rgba(10, 22, 41, 0.72);
        --panel-strong: rgba(11, 27, 49, 0.94);
        --line: rgba(180, 213, 255, 0.14);
        --text: #e7f0ff;
        --muted: #93a8c6;
        --accent: #f97316;
        --accent-2: #22d3ee;
        --good: #34d399;
        --warn: #fbbf24;
        --bad: #fb7185;
        --shadow: 0 30px 80px rgba(2, 8, 23, 0.45);
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        color: var(--text);
        background:
            radial-gradient(circle at top left, rgba(34, 211, 238, 0.18), transparent 28%),
            radial-gradient(circle at top right, rgba(249, 115, 22, 0.18), transparent 26%),
            linear-gradient(160deg, #05101c 0%, #091726 40%, #0b1522 100%);
        min-height: 100vh;
        overflow-x: hidden;
    }

    .wrap { width: min(1240px, calc(100% - 32px)); margin: 0 auto; padding: 28px 0 40px; position: relative; z-index: 1; }
    .topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 22px; }
    .brand { display: flex; align-items: center; gap: 14px; }
    .brand-mark { width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(145deg, rgba(249,115,22,0.95), rgba(34,211,238,0.95)); box-shadow: 0 12px 30px rgba(34,211,238,0.22); display: grid; place-items: center; font-family: 'Space Grotesk', sans-serif; font-size: 1.3rem; font-weight: 700; color: white; }
    .brand-link { text-decoration: none; color: inherit; display: inline-block; }
    .brand-mark { width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(145deg, rgba(249,115,22,0.95), rgba(34,211,238,0.95)); box-shadow: 0 12px 30px rgba(34,211,238,0.22); display: grid; place-items: center; font-family: 'Space Grotesk', sans-serif; font-size: 1.3rem; font-weight: 700; color: white; cursor: pointer; }
    .brand-mark { width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(145deg, rgba(249,115,22,0.95), rgba(34,211,238,0.95)); box-shadow: 0 12px 30px rgba(34,211,238,0.22); display: grid; place-items: center; font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 800; color: white; cursor: pointer; text-transform: uppercase; }
    .brand h1 { margin: 0; font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; letter-spacing: 0.08em; text-transform: uppercase; }
    .brand p { margin: 4px 0 0; color: var(--muted); font-size: 0.92rem; }
    .nav { display: flex; gap: 12px; flex-wrap: wrap; justify-content: flex-end; }

    .chip, .button { border: 1px solid var(--line); background: rgba(255,255,255,0.03); color: var(--text); border-radius: 999px; padding: 11px 16px; text-decoration: none; font-weight: 600; font-size: 0.92rem; transition: transform .2s ease, background .2s ease, border-color .2s ease; backdrop-filter: blur(14px); }
    .button.primary { background: linear-gradient(135deg, rgba(249,115,22,0.98), rgba(245,158,11,0.98)); border-color: transparent; color: white; box-shadow: 0 16px 30px rgba(249,115,22,0.28); }
    .chip:hover, .button:hover { transform: translateY(-1px); border-color: rgba(255,255,255,0.2); }
    .button.primary:hover { background: linear-gradient(135deg, rgba(251,146,60,0.98), rgba(249,115,22,0.98)); }

    .center-card { max-width: 920px; margin: 40px auto 0; padding: 36px; border-radius: 18px; background: var(--panel); border: 1px solid var(--line); box-shadow: var(--shadow); }
    .center-card { max-width: 980px; margin: 48px auto; padding: 42px 46px; border-radius: 18px; background: linear-gradient(180deg, rgba(12,22,36,0.8), rgba(6,12,20,0.6)); border: 1px solid rgba(255,255,255,0.03); box-shadow: 0 30px 80px rgba(2,8,23,0.55); backdrop-filter: blur(8px); }
    .center-card h2 { margin: 0 0 12px; font-family: 'Space Grotesk', sans-serif; font-size: 2.25rem; letter-spacing: -0.02em; }
    .center-card p { color: var(--muted); font-size: 1.05rem; line-height: 1.6; margin: 0 0 18px; }
    .hero-cta { display:flex; gap:12px; align-items:center; }
    .cta { padding: 12px 18px; border-radius: 12px; font-weight:700; text-decoration:none; color:white; box-shadow: 0 10px 30px rgba(0,0,0,0.45); }
    .cta.primary { background: linear-gradient(90deg, var(--accent), #fb923c); }
    .cta.ghost { background: transparent; border: 1px solid rgba(255,255,255,0.06); color: var(--text); }

    .hero-blobs { position:absolute; left: 12px; top: 110px; width: 420px; height: 420px; pointer-events:none; opacity:0.55; filter: blur(38px); z-index:0; }
    .module-teasers { margin-top: 26px; display:grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .teaser { padding: 14px; border-radius: 14px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.03); }
    .teaser h4 { margin: 0 0 6px; font-size: 1rem; }
    .teaser p { margin:0; color:var(--muted); font-size:0.92rem; }

    .nav .chip { transition: box-shadow .18s ease, transform .12s ease; }
    .nav .chip:hover { box-shadow: 0 8px 28px rgba(2,8,23,0.45); transform: translateY(-3px); }

    @media (max-width: 900px) { .module-teasers { grid-template-columns: 1fr; } .center-card { padding: 28px; } }

    /* small helpers reused by subpages */
    .card { background: var(--panel); border: 1px solid var(--line); border-radius: 16px; padding: 20px; box-shadow: var(--shadow); }
    .section { margin-top: 22px; display: grid; grid-template-columns: 1fr; gap: 22px; }
    .module-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .module { padding: 18px; border-radius: 20px; background: rgba(255,255,255,0.04); border: 1px solid var(--line); }

    @media (max-width: 1024px) { .module-grid { grid-template-columns: 1fr; } }
</style>