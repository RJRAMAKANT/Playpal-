<?php require_once __DIR__ . '/helpers.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="theme-color" content="#2342f0" />
<title>Dashboard — PlayPal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* PlayPal — "Night Court" theme. Drop-in replacement for the <style> block in dashboard.php.
   Same class names + same CSS variable names, so your JS and markup keep working untouched. */
:root {
  --court: #8b6cff;            /* electric violet (primary) */
  --court-deep: #6a48f0;
  --court-pale: rgba(139,108,255,.16);
  --ball: #d6f23b;             /* tennis-ball lime: distance, success moments */
  --ball-deep: #aac71a;
  --turf: #2ee6a6;
  --chalk: #0b0d26;            /* page */
  --paper: #14173f;            /* surfaces */
  --raise: #1c2054;
  --ink: #f1f2ff;
  --muted: #9b9fcb;
  --line: rgba(255,255,255,.09);
  --danger: #ff5a7a;
  --ok: #2ee6a6;
  --warning: #ffb02e;
  --gold: #ffb02e;
  --r-sm: 12px; --r-md: 18px; --r-lg: 26px;
  --shadow: 0 1px 0 rgba(255,255,255,.05) inset, 0 18px 40px -22px rgba(0,0,0,.8);
  --shadow-lg: 0 40px 80px -24px rgba(0,0,0,.85);
  --font-display: "Bricolage Grotesque", system-ui, sans-serif;
  --font-body: "Manrope", system-ui, sans-serif;
  color-scheme: dark;
}
*, *::before, *::after { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  margin: 0; font: 400 16px/1.55 var(--font-body); color: var(--ink);
  background: var(--chalk); -webkit-font-smoothing: antialiased; min-height: 100vh;
}
/* floodlights + painted court lines behind everything */
body::before {
  content: ""; position: fixed; inset: 0; z-index: -1; pointer-events: none;
  background:
    radial-gradient(60vw 40vw at 85% -10%, rgba(139,108,255,.38), transparent 60%),
    radial-gradient(50vw 40vw at -10% 10%, rgba(214,242,59,.12), transparent 60%),
    radial-gradient(circle at 50% 118%, transparent 0 22vw, rgba(255,255,255,.05) 22vw calc(22vw + 2px), transparent calc(22vw + 2px)),
    linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px) 0 0 / 100% 120px;
}
h1, h2, h3, h4 { font-family: var(--font-display); line-height: 1.1; margin: 0; letter-spacing: -.02em; }
p { margin: 0; }
.hidden { display: none !important; }
:focus-visible { outline: 2px solid var(--ball); outline-offset: 2px; }

/* buttons */
.btn {
  font: 700 .92rem var(--font-body); display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
  padding: .7rem 1.2rem; border-radius: 999px; border: 1px solid var(--line);
  background: rgba(255,255,255,.05); color: var(--ink); cursor: pointer; text-decoration: none;
  transition: transform .15s ease, box-shadow .2s ease, background .2s ease, border-color .2s ease;
}
.btn:hover { transform: translateY(-2px); border-color: rgba(255,255,255,.25); background: rgba(255,255,255,.1); }
.btn:active { transform: scale(.97); }
.btn.primary, .btn.map-btn {
  background: linear-gradient(135deg, #9b7dff, #6a48f0); border-color: transparent; color: #fff;
  box-shadow: 0 10px 24px -10px rgba(139,108,255,.9);
}
.btn.primary:hover, .btn.map-btn:hover { background: linear-gradient(135deg, #ad93ff, #7a5bff); box-shadow: 0 14px 30px -10px rgba(139,108,255,1); }
.btn.ghost { background: transparent; }
.btn.small { padding: .45rem .95rem; font-size: .82rem; }
.btn.lg { padding: .95rem 1.7rem; }
.btn:disabled { opacity: .5; cursor: not-allowed; transform: none; }
.btn.danger { background: rgba(255,90,122,.14); border-color: rgba(255,90,122,.4); color: #ff8da5; }
.btn.danger:hover { background: var(--danger); color: #fff; }
.btn.success { background: var(--ball); border-color: var(--ball); color: #12143a; }
.btn.success:hover { background: #e4ff4d; }
.btn.gold { background: linear-gradient(135deg, #ffc24d, #f08a00); border-color: transparent; color: #2a1800; }
.btn.wa-btn { background: #25D366; border-color: #25D366; color: #06240f; }

/* inputs */
input, select, textarea {
  width: 100%; font: 500 .94rem var(--font-body); color: var(--ink);
  background: rgba(255,255,255,.05); border: 1px solid var(--line); border-radius: var(--r-sm);
  padding: .78rem .95rem; transition: border-color .15s, box-shadow .15s, background .15s;
}
select option { background: #14173f; color: var(--ink); }
textarea { resize: vertical; min-height: 84px; }
input::placeholder, textarea::placeholder { color: #6f74a6; }
input:focus, select:focus, textarea:focus {
  outline: none; background: rgba(255,255,255,.08); border-color: var(--court);
  box-shadow: 0 0 0 4px rgba(139,108,255,.22);
}
.logo { font-family: var(--font-display); font-weight: 800; font-size: 1.45rem; letter-spacing: -.03em; }

/* nav */
.app-nav {
  position: sticky; top: 0; z-index: 40; display: flex; align-items: center; justify-content: space-between;
  padding: .75rem clamp(1rem, 4vw, 2.5rem);
  background: rgba(11,13,38,.72); backdrop-filter: blur(18px) saturate(1.4);
  border-bottom: 1px solid var(--line);
}
.app-nav .logo { color: var(--ink); }
.nav-actions { position: relative; display: flex; gap: .6rem; align-items: center; }
.bell-wrap { position: relative; }
.bell-btn {
  position: relative; width: 42px; height: 42px; border-radius: 50%; border: 1px solid var(--line);
  background: rgba(255,255,255,.05); cursor: pointer; display: grid; place-items: center; font-size: 1.05rem; transition: all .2s;
}
.bell-btn:hover { background: var(--court-pale); border-color: var(--court); }
.bell-btn .badge {
  position: absolute; top: -4px; right: -4px; min-width: 20px; height: 20px; padding: 0 .3rem;
  background: var(--danger); color: #fff; border-radius: 999px; font-size: .7rem; font-weight: 800;
  display: grid; place-items: center; border: 2px solid var(--chalk); animation: pulse-bell 2s infinite;
}
@keyframes pulse-bell { 0%,100% { transform: scale(1); } 50% { transform: scale(1.12); } }

.notif-panel {
  position: absolute; top: calc(100% + .6rem); right: 0; width: 360px; max-width: 90vw; max-height: 480px; overflow-y: auto;
  background: var(--paper); border: 1px solid var(--line); border-radius: var(--r-md); box-shadow: var(--shadow-lg);
  z-index: 50; animation: menuIn .25s cubic-bezier(.2,1.2,.4,1);
}
.notif-panel .notif-head {
  padding: 1rem 1.2rem .7rem; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center;
  position: sticky; top: 0; background: var(--paper); z-index: 2;
}
.notif-panel .notif-head h3 { font-size: 1rem; }
.notif-panel .mark-read { font-size: .78rem; font-weight: 700; color: var(--ball); background: transparent; border: none; cursor: pointer; }
.notif-panel .mark-read:hover { text-decoration: underline; }
.notif-item { padding: .85rem 1.2rem; border-bottom: 1px solid var(--line); display: flex; gap: .7rem; transition: background .2s; cursor: pointer; }
.notif-item:hover { background: rgba(255,255,255,.04); }
.notif-item.unread { background: rgba(139,108,255,.14); box-shadow: inset 3px 0 0 var(--court); }
.notif-item .notif-icon { font-size: 1.2rem; flex-shrink: 0; }
.notif-item .notif-text { font-size: .88rem; line-height: 1.4; }
.notif-item .notif-time { font-size: .72rem; color: var(--muted); margin-top: .25rem; }
.notif-empty { padding: 2rem 1rem; text-align: center; color: var(--muted); font-size: .9rem; }

.user-chip {
  display: inline-flex; align-items: center; gap: .55rem; padding: .35rem .9rem .35rem .4rem;
  background: rgba(255,255,255,.05); border: 1px solid var(--line); border-radius: 999px; cursor: pointer;
  font: 700 .88rem var(--font-body); color: var(--ink); transition: all .2s;
}
.user-chip:hover { border-color: var(--court); background: var(--court-pale); }
.user-chip .avatar {
  width: 30px; height: 30px; border-radius: 50%; display: grid; place-items: center;
  background: linear-gradient(135deg, var(--ball), #7ee08a); color: #12143a; font-size: .85rem; font-weight: 800;
}
.user-chip .chev { font-size: .7rem; color: var(--muted); }
.user-menu {
  position: absolute; top: calc(100% + .6rem); right: 0; min-width: 240px; padding: .5rem; z-index: 50;
  background: var(--paper); border: 1px solid var(--line); border-radius: var(--r-md); box-shadow: var(--shadow-lg);
  animation: menuIn .25s cubic-bezier(.2,1.2,.4,1);
}
@keyframes menuIn { from { opacity: 0; transform: translateY(-8px) scale(.95); } to { opacity: 1; transform: none; } }
.menu-header { padding: .75rem .9rem; border-bottom: 1px solid var(--line); margin-bottom: .35rem; }
.menu-header .name { font-weight: 800; font-size: .95rem; }
.menu-header .email { font-size: .78rem; color: var(--muted); }
.menu-item {
  display: flex; align-items: center; gap: .8rem; width: 100%; padding: .65rem .9rem; text-align: left;
  border: none; background: transparent; border-radius: 10px; font: 600 .9rem var(--font-body); color: var(--ink);
  cursor: pointer; transition: all .15s; text-decoration: none;
}
.menu-item:hover { background: var(--court-pale); color: #fff; }
.menu-divider { height: 1px; background: var(--line); margin: .35rem 0; }

/* hero (optional markup: <header class="hero">…</header>) */
.hero { max-width: 1200px; margin: 0 auto; padding: 2.2rem clamp(1rem, 4vw, 2.5rem) 0; }
.hero h1 { font-size: clamp(2rem, 5.5vw, 3.6rem); font-weight: 800; letter-spacing: -.035em; }
.hero p { color: var(--muted); margin-top: .6rem; max-width: 46ch; }

/* tabs: segmented control */
.tab-bar {
  max-width: 1200px; margin: 1.4rem auto 0; padding: 0 clamp(1rem, 4vw, 2.5rem);
  display: flex; gap: .4rem; overflow-x: auto; scrollbar-width: none;
}
.tab-bar::-webkit-scrollbar { display: none; }
.tab-btn {
  font: 700 .9rem var(--font-body); padding: .65rem 1.15rem; border-radius: 999px; white-space: nowrap;
  background: rgba(255,255,255,.04); border: 1px solid var(--line); color: var(--muted); cursor: pointer;
  display: inline-flex; align-items: center; gap: .45rem; transition: all .2s;
}
.tab-btn:hover { color: #fff; border-color: rgba(255,255,255,.25); }
.tab-btn.active {
  color: #12143a; background: var(--ball); border-color: var(--ball);
  box-shadow: 0 0 0 4px rgba(214,242,59,.14), 0 12px 30px -10px rgba(214,242,59,.7);
}
.tab-btn .tab-count { background: rgba(255,255,255,.1); color: var(--ink); font-size: .72rem; padding: .08rem .5rem; border-radius: 999px; font-weight: 800; }
.tab-btn.active .tab-count { background: #12143a; color: var(--ball); }

.container { max-width: 1200px; margin: 0 auto; padding: 1.25rem clamp(1rem, 4vw, 2.5rem) 4rem; display: grid; gap: 1.25rem; }
.tab-panel { display: none; }
.tab-panel.active { display: grid; gap: 1.25rem; grid-template-columns: 1fr; }
@media (min-width: 1000px) {
  .tab-panel.active.panel-split { grid-template-columns: minmax(340px, 400px) 1fr; grid-template-areas: "create find"; align-items: start; }
  .tab-panel.active.panel-split > .card:nth-child(1) { grid-area: create; position: sticky; top: 5rem; }
  .tab-panel.active.panel-split > .card:nth-child(2) { grid-area: find; }
}

/* cards */
.card {
  background: linear-gradient(180deg, rgba(255,255,255,.055), rgba(255,255,255,.02));
  border: 1px solid var(--line); border-radius: var(--r-lg); padding: clamp(1.1rem, 2.5vw, 1.8rem);
  box-shadow: var(--shadow); backdrop-filter: blur(10px);
}
.card h2 { font-size: 1.45rem; margin-bottom: 1.1rem; display: flex; align-items: center; gap: .6rem; flex-wrap: wrap; }
.card h2 .refresh-btn {
  margin-left: auto; padding: .4rem .9rem; background: rgba(255,255,255,.05); border: 1px solid var(--line);
  border-radius: 999px; cursor: pointer; font: 700 .78rem var(--font-body); color: var(--muted);
  display: inline-flex; align-items: center; gap: .35rem; transition: all .2s;
}
.card h2 .refresh-btn:hover { background: var(--court-pale); color: #fff; border-color: var(--court); }
.card h2 .refresh-btn.spin .icon { animation: spin 1s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

.grid { display: grid; grid-template-columns: 1fr 1fr; gap: .7rem; }
.grid .full { grid-column: 1 / -1; }
.grid .btn { margin-top: .3rem; padding: .95rem; grid-column: 1 / -1; font-size: 1rem; }
.grid label { color: var(--muted) !important; }
.msg { min-height: 1.3rem; margin-top: .8rem; font-size: .9rem; font-weight: 600; }
.msg.error { color: var(--danger); } .msg.success { color: var(--ok); }

.filters { display: grid; gap: .6rem; margin-bottom: 1.2rem; grid-template-columns: 1fr; }
@media (min-width: 640px) { .filters { grid-template-columns: 1fr 1fr 1fr auto; } }
.nearby-badge {
  font: 700 .74rem var(--font-body); padding: .3rem .75rem; border-radius: 999px;
  background: rgba(46,230,166,.12); color: var(--turf); border: 1px solid rgba(46,230,166,.35);
}
.nearby-badge:empty { display: none; }

/* match tickets */
.match-list { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); }
.match-list > article {
  position: relative; display: flex; flex-direction: column; gap: .5rem; overflow: hidden;
  padding: 1.2rem 1.2rem 1.2rem 1.6rem; border-radius: var(--r-md);
  background: linear-gradient(160deg, var(--raise), var(--paper) 70%);
  border: 1px solid var(--line);
  transition: transform .2s ease, border-color .2s ease, box-shadow .25s ease;
}
.match-list > article::before {
  content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 6px;
  background: linear-gradient(180deg, var(--court), var(--ball));
}
.match-list > article::after {  /* soft glow in the corner */
  content: ""; position: absolute; right: -60px; top: -60px; width: 160px; height: 160px; border-radius: 50%;
  background: radial-gradient(closest-side, rgba(139,108,255,.28), transparent); pointer-events: none;
}
.match-list > article:hover { transform: translateY(-4px); border-color: rgba(139,108,255,.6); box-shadow: 0 24px 50px -24px rgba(139,108,255,.65); }
.match-list h4 { font-size: 1.3rem; display: flex; align-items: center; gap: .5rem; }
.match-list p { color: var(--muted); font-size: .9rem; }
.match-list p strong { color: var(--ink); }

.chips { display: flex; flex-wrap: wrap; gap: .35rem; margin-bottom: .35rem; }
.chip {
  display: inline-flex; align-items: center; gap: .3rem; font: 700 .72rem var(--font-body);
  padding: .28rem .65rem; border-radius: 999px; border: 1px solid transparent;
}
.chip.time { background: rgba(139,108,255,.18); color: #c4b5ff; border-color: rgba(139,108,255,.4); }
.chip.date { background: rgba(255,90,170,.14); color: #ff9bd0; border-color: rgba(255,90,170,.35); }
.chip.city { background: rgba(60,200,255,.12); color: #7fdcff; border-color: rgba(60,200,255,.3); }
.chip.full { background: rgba(255,90,122,.16); color: #ff8da5; border-color: rgba(255,90,122,.4); }
.chip.dist { background: var(--ball); color: #12143a; border-color: var(--ball); box-shadow: 0 0 18px -2px rgba(214,242,59,.55); }
.chip.status-pending { background: rgba(255,176,46,.14); color: #ffc766; border-color: rgba(255,176,46,.4); }
.chip.status-accepted { background: rgba(46,230,166,.14); color: var(--turf); border-color: rgba(46,230,166,.4); }
.chip.status-rejected { background: rgba(255,90,122,.14); color: #ff8da5; border-color: rgba(255,90,122,.4); }
.chip.gold { background: rgba(255,176,46,.16); color: var(--gold); border-color: rgba(255,176,46,.4); }
.chip.silver { background: rgba(255,255,255,.08); color: #cbd5e1; border-color: rgba(255,255,255,.2); }

.player-progress { margin: .35rem 0 .5rem; }
.player-progress .bar { height: 8px; background: rgba(255,255,255,.08); border-radius: 999px; overflow: hidden; }
.player-progress .fill {
  height: 100%; border-radius: 999px; background: linear-gradient(90deg, var(--court), var(--ball));
  box-shadow: 0 0 14px rgba(214,242,59,.5); transition: width .7s cubic-bezier(.4,0,.2,1);
}
.player-progress .label { display: flex; justify-content: space-between; font-size: .78rem; font-weight: 700; color: var(--muted); margin-bottom: .35rem; }
.player-progress .label .count { color: var(--ink); }

.map-actions { display: flex; gap: .5rem; margin-top: .4rem; flex-wrap: wrap; }
.map-actions .btn { flex: 1; min-width: 130px; }
.request-item { background: rgba(255,176,46,.09); border-left: 3px solid var(--warning); padding: .75rem; border-radius: 10px; margin-top: .5rem; font-size: .85rem; }
.request-item .actions { margin-top: .5rem; display: flex; gap: .4rem; flex-wrap: wrap; }
.match-actions { display: flex; gap: .5rem; margin-top: .6rem; flex-wrap: wrap; align-items: center; }

.empty-state {
  grid-column: 1 / -1; text-align: center; padding: 3rem 1.5rem; color: var(--muted);
  border: 1.5px dashed rgba(255,255,255,.16); border-radius: var(--r-lg); background: rgba(255,255,255,.02);
}
.empty-state .icon { font-size: 3rem; margin-bottom: .5rem; }
.empty-state h3 { color: var(--ink); margin-bottom: .35rem; }

.skeleton-card { height: 280px; background: var(--paper); border: 1px solid var(--line); border-radius: var(--r-md); overflow: hidden; position: relative; }
.skeleton-card::before { content: ''; position: absolute; inset: 0; background: linear-gradient(90deg, transparent, rgba(255,255,255,.07), transparent); animation: shimmer 1.5s infinite; }
.skeleton-card::after {
  content: ''; position: absolute; inset: 0;
  background:
    linear-gradient(rgba(255,255,255,.08) 0 0) 1.4rem 1rem / 60% 14px no-repeat,
    linear-gradient(rgba(255,255,255,.08) 0 0) 1.4rem 2.5rem / 40% 12px no-repeat,
    linear-gradient(rgba(255,255,255,.08) 0 0) 1.4rem 4.5rem / 80% 12px no-repeat,
    linear-gradient(rgba(255,255,255,.08) 0 0) 1.4rem 6rem / 50% 12px no-repeat;
}
@keyframes shimmer { from { transform: translateX(-100%); } to { transform: translateX(100%); } }

/* modals */
.modal {
  position: fixed; inset: 0; z-index: 100; display: grid; place-items: center; padding: 1rem; overflow-y: auto;
  background: rgba(5,6,24,.72); backdrop-filter: blur(8px); animation: fade .2s ease both;
}
.modal.hidden { display: none !important; }
.modal-content {
  position: relative; width: 100%; max-width: 440px; margin: auto; padding: 1.8rem;
  background: linear-gradient(180deg, #1b1f55, #12153a); border: 1px solid rgba(255,255,255,.12);
  border-radius: var(--r-lg); box-shadow: 0 50px 100px -30px rgba(0,0,0,.9), 0 0 80px -30px rgba(139,108,255,.6);
  animation: pop .35s cubic-bezier(.2,1.2,.4,1) both;
}
.modal-content.wide { max-width: 720px; }
.modal-content h3 { font-size: 1.5rem; margin-bottom: 1rem; padding-right: 2rem; }
.modal-content > input, .modal-content > textarea { margin-bottom: .7rem; }
.modal-close {
  position: absolute; top: .9rem; right: .9rem; width: 36px; height: 36px; border-radius: 50%;
  border: 1px solid var(--line); background: rgba(255,255,255,.06); color: var(--ink); font-size: 1.4rem; line-height: 1; cursor: pointer;
  transition: transform .2s, background .2s;
}
.modal-close:hover { background: var(--court-pale); transform: rotate(90deg); }
.modal-actions { display: flex; justify-content: flex-end; gap: .6rem; margin-top: .5rem; flex-wrap: wrap; }
@keyframes fade { from { opacity: 0; } to { opacity: 1; } }
@keyframes pop { from { opacity: 0; transform: translateY(18px) scale(.96); } to { opacity: 1; transform: none; } }

/* profile */
.profile-head { display: flex; align-items: center; gap: 1rem; padding-bottom: 1.2rem; border-bottom: 1px solid var(--line); margin-bottom: 1.2rem; }
.profile-avatar {
  width: 68px; height: 68px; border-radius: 50%; display: grid; place-items: center; flex-shrink: 0;
  background: linear-gradient(135deg, var(--ball), #7ee08a); color: #12143a; font: 800 1.7rem var(--font-display);
}
.profile-name { font: 800 1.2rem var(--font-display); }
.profile-email { font-size: .85rem; color: var(--muted); margin-top: .15rem; }
.profile-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: .6rem; margin-bottom: 1.2rem; }
.profile-stat { background: rgba(255,255,255,.05); border: 1px solid var(--line); border-radius: var(--r-md); padding: 1rem .75rem; text-align: center; }
.profile-stat strong { display: block; font: 800 1.5rem var(--font-display); color: var(--ball); }
.profile-stat strong[style*="475569"] { color: #cbd5e1 !important; }
.profile-stat span { font-size: .72rem; color: var(--muted); font-weight: 700; }
.profile-row { display: flex; justify-content: space-between; align-items: center; padding: .7rem 0; border-bottom: 1px solid var(--line); font-size: .9rem; }
.profile-row:last-child { border-bottom: none; }
.profile-row .label { color: var(--muted); }
.profile-row .value { font-weight: 700; text-align: right; max-width: 60%; }
.badge-verified { display: inline-flex; align-items: center; gap: .3rem; background: rgba(46,230,166,.14); color: var(--turf); padding: .2rem .6rem; border-radius: 999px; font-size: .72rem; font-weight: 800; }

/* tournaments */
.tournament-card { position: relative; background: var(--paper); border: 1px solid var(--line); border-radius: var(--r-md); overflow: hidden; transition: transform .2s, border-color .2s, box-shadow .25s; }
.tournament-card:hover { transform: translateY(-4px); border-color: rgba(255,176,46,.6); box-shadow: 0 24px 50px -24px rgba(255,176,46,.5); }
.tournament-hero {
  position: relative; overflow: hidden; padding: 1.3rem 1.25rem 1rem; color: #fff;
  background: linear-gradient(135deg, #ff8a00 0%, #ff3d77 55%, #8b6cff 100%);
}
.tournament-hero::before { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(45deg, transparent 0 20px, rgba(255,255,255,.06) 20px 21px); pointer-events: none; }
.tournament-hero::after { content: '🏆'; position: absolute; right: -16px; top: -18px; font-size: 8rem; opacity: .16; transform: rotate(15deg); pointer-events: none; }
.tournament-title { position: relative; z-index: 2; font: 800 1.25rem var(--font-display); margin-bottom: .5rem; }
.tournament-hero .chips { position: relative; z-index: 2; margin-bottom: 0; }
.tournament-hero .chip { background: rgba(10,11,36,.35); color: #fff; border-color: rgba(255,255,255,.3); backdrop-filter: blur(4px); }
.tournament-hero .chip.dist { background: var(--ball); color: #12143a; border-color: var(--ball); }
.tournament-body { padding: 1.1rem 1.25rem 1.25rem; display: flex; flex-direction: column; gap: .55rem; }
.tournament-body p { color: var(--muted); font-size: .9rem; }
.tournament-body p strong { color: var(--ink); }
.prizes-row { display: grid; grid-template-columns: 1fr 1fr; gap: .6rem; margin: .35rem 0; }
.prize-box { background: rgba(255,176,46,.1); border: 1px solid rgba(255,176,46,.35); border-radius: 12px; padding: .6rem .75rem; text-align: center; }
.prize-box.silver { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.2); }
.prize-box .p-label { font-size: .7rem; font-weight: 700; color: var(--muted); margin-bottom: .2rem; }
.prize-box .p-value { font: 800 1.2rem var(--font-display); color: var(--gold); }
.prize-box .p-value[style*="--court"] { color: var(--court) !important; }
.prize-box.silver .p-value { color: #e2e8f0; }
.team-slots { display: flex; justify-content: space-between; align-items: center; font-size: .8rem; font-weight: 700; color: var(--muted); margin-bottom: .35rem; }
.team-slots .slots-count { color: var(--ink); font: 800 1rem var(--font-display); }
.accepted-teams { margin-top: .5rem; display: flex; flex-wrap: wrap; gap: .35rem; }
.team-pill { background: var(--court-pale); color: #c4b5ff; padding: .25rem .65rem; border-radius: 999px; font-size: .72rem; font-weight: 700; display: inline-flex; align-items: center; gap: .3rem; }
.team-pill.gold { background: rgba(255,176,46,.16); color: var(--gold); }
.rules-box { background: rgba(255,255,255,.04); border-left: 3px solid var(--court); border-radius: 12px; padding: .8rem 1rem; margin-top: .35rem; font-size: .85rem; color: var(--muted); line-height: 1.55; white-space: pre-wrap; }
.rules-box strong { color: var(--ink); display: block; margin-bottom: .35rem; font-size: .8rem; }
#tournDetailsBody [style*="--court-pale"] { background: var(--court-pale) !important; }

@media (max-width: 520px) {
  .grid { grid-template-columns: 1fr; }
  .match-list { grid-template-columns: 1fr; }
  .modal-content { padding: 1.4rem; }
  .notif-panel { width: calc(100vw - 2rem); }
}
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation: none !important; transition: none !important; }
}
    
    
    
 
</style>
</head>
<body>

<nav class="app-nav">
  <a href="dashboard.php" class="logo" style="text-decoration:none;color:inherit">⚽ PlayPal</a>
  <div class="nav-actions">
    <div class="bell-wrap">
      <button class="bell-btn" id="bellBtn" aria-label="Notifications">
        🔔
        <span class="badge hidden" id="bellBadge">0</span>
      </button>
      <div class="notif-panel hidden" id="notifPanel">
        <div class="notif-head">
          <h3>Notifications</h3>
          <button class="mark-read" id="markAllRead">Mark all read</button>
        </div>
        <div id="notifList"><div class="notif-empty">Loading...</div></div>
      </div>
    </div>

    <div style="position:relative">
      <button class="user-chip" id="userChip">
        <span class="avatar" id="userAvatar">P</span>
        <span id="userChipName">User</span>
        <span class="chev">▾</span>
      </button>
      <div class="user-menu hidden" id="userMenu">
        <div class="menu-header">
          <div class="name" id="menuName"></div>
          <div class="email" id="menuEmail"></div>
        </div>
        <button class="menu-item" data-tab="find"><span class="icon">🔍</span> Find matches</button>
        <button class="menu-item" data-tab="mine"><span class="icon">📌</span> My matches</button>
        <button class="menu-item" data-tab="requests"><span class="icon">📨</span> My requests</button>
        <button class="menu-item" data-tab="tournaments"><span class="icon">🏆</span> Tournaments</button>
        <button class="menu-item" data-tab="mytournaments"><span class="icon">🎯</span> My tournaments</button>
        <button class="menu-item" id="profileBtn"><span class="icon">👤</span> My Profile</button>
        <div class="menu-divider"></div>
        <button class="menu-item" id="logoutBtn"><span class="icon">🚪</span> Logout</button>
      </div>
    </div>
  </div>
</nav>

<div class="tab-bar">
  <button class="tab-btn active" data-tab="find"><span>🔍</span> Find & Create</button>
  <button class="tab-btn" data-tab="mine"><span>📌</span> My Matches <span class="tab-count" id="mineCount">0</span></button>
  <button class="tab-btn" data-tab="requests"><span>📨</span> My Requests <span class="tab-count" id="requestsCount">0</span></button>
  <button class="tab-btn" data-tab="tournaments"><span>🏆</span> Tournaments <span class="tab-count" id="tournamentsCount">0</span></button>
  <button class="tab-btn" data-tab="mytournaments"><span>🎯</span> My Tournaments <span class="tab-count" id="myTournamentsCount">0</span></button>
</div>

<div class="container">

  <!-- ═══════ FIND & CREATE ═══════ -->
  <div class="tab-panel active panel-split" id="panel-find">
    <section class="card">
      <h2>➕ Create a match</h2>
      <form id="matchForm" class="grid">
        <select name="sport" required>
          <option value="">Select Sport</option>
          <option>🏏 Cricket</option><option>⚽ Football</option><option>🏀 Basketball</option>
          <option>🎾 Tennis</option><option>🏸 Badminton</option><option>🏐 Volleyball</option>
          <option>🏓 Table Tennis</option><option>🏑 Hockey</option><option>🤼 Kabaddi</option>
          <option>🎱 Squash</option><option>♟️ Chess</option><option>🏓 Pickleball</option>
        </select>
        <input name="city" placeholder="City" required />
        <input name="location" class="full" placeholder="Venue name (e.g. Sector 5 Ground)" required />
        <input name="mapLink" class="full" placeholder="Google Maps link (optional)" />
        <input name="date" class="full" type="date" required />
        <input name="startTime" type="time" required title="From time" />
        <input name="endTime" type="time" required title="To time" />
        <input name="teamSize" type="number" min="2" max="30" placeholder="Team size (e.g. 11)" required />
        <input name="creatorContact" placeholder="Your contact (optional)" />
        <textarea name="notes" class="full" placeholder="Notes (optional)" rows="2"></textarea>
        <button class="btn primary">Post match</button>
      </form>
      <p id="matchMsg" class="msg"></p>
    </section>

    <section class="card">
      <h2>
        🔍 Find matches
        <span class="nearby-badge" id="nearbyBadge"></span>
        <button class="refresh-btn" id="refreshFind" type="button"><span class="icon">🔄</span> Refresh</button>
      </h2>
      <div class="filters">
        <select id="filterSport">
          <option value="">All Sports</option>
          <option>Cricket</option><option>Football</option><option>Basketball</option>
          <option>Tennis</option><option>Badminton</option><option>Volleyball</option>
          <option>Table Tennis</option><option>Hockey</option><option>Kabaddi</option>
          <option>Squash</option><option>Chess</option><option>Pickleball</option>
        </select>
        <input id="filterCity" placeholder="Filter by city" />
        <input id="filterDate" type="date" />
        <button id="clearFilters" class="btn">Clear</button>
      </div>
      <div id="matchList" class="match-list"></div>
    </section>
  </div>

  <!-- ═══════ MY MATCHES ═══════ -->
  <div class="tab-panel" id="panel-mine">
    <section class="card">
      <h2>📌 My matches <button class="refresh-btn" id="refreshMine" type="button"><span class="icon">🔄</span> Refresh</button></h2>
      <div id="myMatchList" class="match-list"></div>
    </section>
  </div>

  <!-- ═══════ MY REQUESTS ═══════ -->
  <div class="tab-panel" id="panel-requests">
    <section class="card">
      <h2>📨 Matches you asked to join <button class="refresh-btn" id="refreshReq" type="button"><span class="icon">🔄</span> Refresh</button></h2>
      <div id="requestList" class="match-list"></div>
    </section>
  </div>

  <!-- ═══════ TOURNAMENTS ═══════ -->
  <div class="tab-panel panel-split" id="panel-tournaments">
    <section class="card">
      <h2>🏆 Organise a tournament</h2>
      <form id="tournamentForm" class="grid">
        <input name="title" class="full" placeholder="Tournament title (e.g. Monsoon Cup 2026)" required />
        <select name="sport" required>
          <option value="">Select Sport</option>
          <option>🏏 Cricket</option><option>⚽ Football</option><option>🏀 Basketball</option>
          <option>🎾 Tennis</option><option>🏸 Badminton</option><option>🏐 Volleyball</option>
          <option>🏓 Table Tennis</option><option>🏑 Hockey</option><option>🤼 Kabaddi</option>
          <option>🎱 Squash</option><option>♟️ Chess</option><option>🏓 Pickleball</option>
        </select>
        <input name="city" placeholder="City" required />
        <input name="location" class="full" placeholder="Venue / Ground" required />
        <input name="mapLink" class="full" placeholder="Google Maps link (optional)" />
        <label style="font-size:.78rem;font-weight:700;color:var(--muted);margin-top:.3rem">Start date</label>
        <input name="startDate" type="date" required />
        <label style="font-size:.78rem;font-weight:700;color:var(--muted);margin-top:.3rem">End date (optional)</label>
        <input name="endDate" type="date" />
        <input name="maxTeams" type="number" min="2" max="64" placeholder="Max teams (e.g. 8)" required />
        <input name="entryFee" type="number" min="0" placeholder="Entry fee ₹ (0 = free)" value="0" />
        <input name="prizeWinner" type="number" min="0" placeholder="Winner prize ₹" value="0" />
        <input name="prizeRunner" type="number" min="0" placeholder="Runner-up prize ₹" value="0" />
        <input name="contact" class="full" placeholder="Contact for queries (optional)" />
        <textarea name="rules" class="full" placeholder="Rules & regulations, format, schedule, etc." rows="4"></textarea>
        <button class="btn primary">Post tournament</button>
      </form>
      <p id="tournamentMsg" class="msg"></p>
    </section>

    <section class="card">
      <h2>
        🏆 Upcoming tournaments
        <span class="nearby-badge" id="tournNearbyBadge"></span>
        <button class="refresh-btn" id="refreshTournaments" type="button"><span class="icon">🔄</span> Refresh</button>
      </h2>
      <div class="filters">
        <select id="filterTournSport">
          <option value="">All Sports</option>
          <option>Cricket</option><option>Football</option><option>Basketball</option>
          <option>Tennis</option><option>Badminton</option><option>Volleyball</option>
          <option>Table Tennis</option><option>Hockey</option><option>Kabaddi</option>
          <option>Squash</option><option>Chess</option><option>Pickleball</option>
        </select>
        <input id="filterTournCity" placeholder="Filter by city" />
        <button id="clearTournFilters" class="btn">Clear</button>
      </div>
      <div id="tournamentList" class="match-list"></div>
    </section>
  </div>

  <!-- ═══════ MY TOURNAMENTS ═══════ -->
  <div class="tab-panel" id="panel-mytournaments">
    <section class="card">
      <h2>🎯 My tournaments <button class="refresh-btn" id="refreshMyTournaments" type="button"><span class="icon">🔄</span> Refresh</button></h2>
      <div id="myTournamentList" class="match-list"></div>
    </section>
  </div>

</div>

<!-- JOIN MATCH MODAL -->
<div id="joinModal" class="modal hidden">
  <div class="modal-content">
    <button class="modal-close" data-close>&times;</button>
    <h3>Request to join</h3>
    <input id="joinContact" placeholder="Your contact (optional)" />
    <textarea id="joinMessage" placeholder="Short message (optional)"></textarea>
    <div class="modal-actions">
      <button id="joinCancel" class="btn" type="button">Cancel</button>
      <button id="joinSend" class="btn primary" type="button">Send request</button>
    </div>
  </div>
</div>

<!-- JOIN TOURNAMENT MODAL -->
<div id="joinTournModal" class="modal hidden">
  <div class="modal-content">
    <button class="modal-close" data-close>&times;</button>
    <h3>Register your team</h3>
    <input id="teamName" placeholder="Team name" required />
    <input id="teamSize" type="number" min="2" max="30" placeholder="Team size (e.g. 11)" required />
    <input id="teamContact" placeholder="Captain's contact (optional)" />
    <textarea id="teamPlayers" placeholder="Player names (comma-separated, optional)" rows="2"></textarea>
    <textarea id="teamMessage" placeholder="Message to host (optional)" rows="2"></textarea>
    <div class="modal-actions">
      <button id="joinTournCancel" class="btn" type="button">Cancel</button>
      <button id="joinTournSend" class="btn primary" type="button">Register team</button>
    </div>
  </div>
</div>

<!-- TOURNAMENT DETAILS MODAL -->
<div id="tournDetailsModal" class="modal hidden">
  <div class="modal-content wide">
    <button class="modal-close" data-close>&times;</button>
    <div id="tournDetailsBody"></div>
  </div>
</div>

<!-- PROFILE MODAL -->
<div id="profileModal" class="modal hidden">
  <div class="modal-content">
    <button class="modal-close" data-close>&times;</button>
    <div class="profile-head">
      <div class="profile-avatar" id="profileAvatar">P</div>
      <div>
        <div class="profile-name" id="profileName">—</div>
        <div class="profile-email" id="profileEmail">—</div>
      </div>
    </div>
    <div class="profile-stats">
      <div class="profile-stat"><strong id="statCreated">0</strong><span>Created</span></div>
      <div class="profile-stat"><strong id="statJoined">0</strong><span>Joined</span></div>
      <div class="profile-stat"><strong id="statVerified">—</strong><span>Status</span></div>
    </div>
    <div id="profileDetails"></div>
  </div>
</div>

<script>
const API = 'api';
let currentUser = null;
let pendingJoinMatchId = null;
let pendingJoinTournamentId = null;
let myLocation = null;
const $ = (s) => document.querySelector(s);
const $$ = (s) => document.querySelectorAll(s);

/* ═══════ INIT ═══════ */
(async () => {
  await fetchMe();
  if (!currentUser) { location.href = 'index.php'; return; }
  initUI();
  loadAll();
  trackLocation().then(() => { loadMatches(); loadTournaments(); });
  loadNotifications();
  setInterval(loadNotifications, 60000);
})();

function getLocation() {
  return new Promise((resolve) => {
    if (!navigator.geolocation) return resolve(null);
    navigator.geolocation.getCurrentPosition(
      (pos) => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
      () => resolve(null),
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
    );
  });
}

async function trackLocation() {
  const loc = await getLocation();
  if (loc) {
    myLocation = loc;
    try {
      await fetch(API + '/update_location.php', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ lat: loc.lat, lng: loc.lng })
      });
    } catch (e) {}
  }
  return loc;
}

async function fetchMe() {
  try {
    const res = await fetch(API + '/me.php');
    currentUser = res.ok ? await res.json() : null;
  } catch (e) { currentUser = null; }
}

function initUI() {
  const initial = (currentUser.name || 'P').charAt(0).toUpperCase();
  $('#userAvatar').textContent = initial;
  $('#userChipName').textContent = currentUser.name.split(' ')[0];
  $('#menuName').textContent = currentUser.name;
  $('#menuEmail').textContent = currentUser.email;

  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  const tomorrowStr = tomorrow.toISOString().slice(0, 10);

  const mf = $('#matchForm');
  mf.city.value = currentUser.city || '';
  mf.date.value = tomorrowStr;

  const tf = $('#tournamentForm');
  tf.city.value = currentUser.city || '';
  tf.startDate.value = tomorrowStr;
}

/* ═══════ USER MENU ═══════ */
$('#userChip').onclick = (e) => {
  e.stopPropagation();
  $('#userMenu').classList.toggle('hidden');
  $('#notifPanel').classList.add('hidden');
};
document.addEventListener('click', () => {
  $('#userMenu').classList.add('hidden');
  $('#notifPanel').classList.add('hidden');
});
$('#userMenu').onclick = (e) => e.stopPropagation();
$('#logoutBtn').onclick = async () => {
  await fetch(API + '/logout.php');
  location.href = 'index.php';
};
$('#profileBtn').onclick = () => openProfile();

/* ═══════ TABS ═══════ */
$$('.tab-btn').forEach(btn => btn.onclick = () => switchTab(btn.dataset.tab));
$$('.menu-item[data-tab]').forEach(btn => btn.onclick = () => switchTab(btn.dataset.tab));
function switchTab(tab) {
  $$('.tab-btn').forEach(b => b.classList.toggle('active', b.dataset.tab === tab));
  $$('.tab-panel').forEach(p => p.classList.remove('active'));
  const panel = $('#panel-' + tab);
  if (panel) panel.classList.add('active');
  if (tab === 'mine') loadMyMatches();
  if (tab === 'requests') loadMyRequests();
  if (tab === 'tournaments') loadTournaments();
  if (tab === 'mytournaments') loadMyTournaments();
}

/* ═══════ NOTIFICATIONS ═══════ */
$('#bellBtn').onclick = (e) => {
  e.stopPropagation();
  $('#notifPanel').classList.toggle('hidden');
  $('#userMenu').classList.add('hidden');
  if (!$('#notifPanel').classList.contains('hidden')) loadNotifications();
};
$('#notifPanel').onclick = (e) => e.stopPropagation();

async function loadNotifications() {
  try {
    const res = await fetch(API + '/notifications.php');
    if (!res.ok) return;
    const data = await res.json();
    const badge = $('#bellBadge');
    if (data.unread > 0) {
      badge.textContent = data.unread > 9 ? '9+' : data.unread;
      badge.classList.remove('hidden');
    } else {
      badge.classList.add('hidden');
    }
    renderNotifications(data.notifications || []);
  } catch (e) {}
}

function renderNotifications(list) {
  const el = $('#notifList');
  if (!list.length) {
    el.innerHTML = '<div class="notif-empty">No notifications yet</div>';
    return;
  }
  el.innerHTML = list.map(n => {
    const icon = n.type === 'join_request' ? '🔔'
               : n.type === 'request_accepted' ? '✅'
               : n.type === 'request_rejected' ? '❌'
               : n.type === 'match_deleted' ? '🗑️'
               : n.type === 'team_request' ? '🏆'
               : n.type === 'team_accepted' ? '🎉'
               : n.type === 'team_rejected' ? '❌'
               : n.type === 'tournament_deleted' ? '🗑️'
               : '📬';
    const time = timeAgo(n.created_at);
    return `
      <div class="notif-item ${n.is_read == 0 ? 'unread' : ''}">
        <div class="notif-icon">${icon}</div>
        <div>
          <div class="notif-text">${escape(n.message)}</div>
          <div class="notif-time">${time}</div>
        </div>
      </div>
    `;
  }).join('');
}

$('#markAllRead').onclick = async () => {
  await fetch(API + '/notifications.php', { method: 'POST' });
  loadNotifications();
};

function timeAgo(str) {
  if (!str) return '';
  const d = new Date(str.replace(' ', 'T') + 'Z');
  const diff = (Date.now() - d.getTime()) / 1000;
  if (diff < 60) return 'just now';
  if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
  if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
  return Math.floor(diff / 86400) + 'd ago';
}

/* ═══════ CREATE MATCH ═══════ */
$('#matchForm').onsubmit = async (e) => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target));
  const res = await fetch(API + '/create_match.php', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  const json = await res.json();
  if (!res.ok) return showMsg('#matchMsg', json.error, true);
  showMsg('#matchMsg', '✅ Match posted!');
  e.target.reset();
  e.target.city.value = currentUser.city;
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  e.target.date.value = tomorrow.toISOString().slice(0, 10);
  loadMatches();
  loadMyMatches();
};

/* ═══════ CREATE TOURNAMENT ═══════ */
$('#tournamentForm').onsubmit = async (e) => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target));
  const res = await fetch(API + '/create_tournament.php', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  const json = await res.json();
  if (!res.ok) return showMsg('#tournamentMsg', json.error, true);
  showMsg('#tournamentMsg', '✅ Tournament posted!');
  e.target.reset();
  e.target.city.value = currentUser.city;
  const tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  e.target.startDate.value = tomorrow.toISOString().slice(0, 10);
  loadTournaments();
  loadMyTournaments();
};

function showMsg(sel, text, isError = false) {
  const el = $(sel);
  el.textContent = text;
  el.className = 'msg' + (isError ? ' error' : ' success');
  if (!isError) setTimeout(() => { el.textContent = ''; }, 4000);
}

/* ═══════ LOADERS ═══════ */
function showSkeletons(container, n) {
  container.innerHTML = Array(n).fill('<div class="skeleton-card"></div>').join('');
}

function loadAll() {
  loadMatches();
  loadMyMatches();
  loadMyRequests();
  loadTournaments();
  loadMyTournaments();
}

async function loadMatches() {
  showSkeletons($('#matchList'), 3);
  const params = new URLSearchParams();
  const s = $('#filterSport').value; if (s) params.set('sport', s);
  const c = $('#filterCity').value; if (c) params.set('city', c);
  const d = $('#filterDate').value; if (d) params.set('date', d);
  try {
    const res = await fetch(API + '/list_matches.php?' + params);
    const matches = await res.json();
    renderMatches(matches, $('#matchList'), 'find');
    $('#nearbyBadge').textContent = myLocation ? '📍 sorted by nearby' : '';
  } catch {
    $('#matchList').innerHTML = '<div class="empty-state"><div class="icon">⚠️</div><h3>Could not load matches</h3></div>';
  }
}

async function loadMyMatches() {
  showSkeletons($('#myMatchList'), 2);
  try {
    const res = await fetch(API + '/my_matches.php');
    const matches = await res.json();
    $('#mineCount').textContent = matches.length;
    renderMatches(matches, $('#myMatchList'), 'mine');
  } catch {
    $('#myMatchList').innerHTML = '<div class="empty-state"><div class="icon">⚠️</div><h3>Could not load</h3></div>';
  }
}

async function loadMyRequests() {
  showSkeletons($('#requestList'), 2);
  try {
    const res = await fetch(API + '/my_requests.php');
    const rows = await res.json();
    $('#requestsCount').textContent = rows.length;
    renderRequests(rows);
  } catch {
    $('#requestList').innerHTML = '<div class="empty-state"><div class="icon">⚠️</div><h3>Could not load</h3></div>';
  }
}

async function loadTournaments() {
  showSkeletons($('#tournamentList'), 3);
  const params = new URLSearchParams();
  const s = $('#filterTournSport').value; if (s) params.set('sport', s);
  const c = $('#filterTournCity').value; if (c) params.set('city', c);
  try {
    const res = await fetch(API + '/list_tournaments.php?' + params);
    const rows = await res.json();
    $('#tournamentsCount').textContent = rows.length;
    renderTournaments(rows, $('#tournamentList'));
    $('#tournNearbyBadge').textContent = myLocation ? '📍 sorted by nearby' : '';
  } catch {
    $('#tournamentList').innerHTML = '<div class="empty-state"><div class="icon">⚠️</div><h3>Could not load tournaments</h3></div>';
  }
}

async function loadMyTournaments() {
  showSkeletons($('#myTournamentList'), 2);
  try {
    const res = await fetch(API + '/my_tournaments.php');
    const rows = await res.json();
    $('#myTournamentsCount').textContent = rows.length;
    renderTournaments(rows, $('#myTournamentList'));
  } catch {
    $('#myTournamentList').innerHTML = '<div class="empty-state"><div class="icon">⚠️</div><h3>Could not load</h3></div>';
  }
}

$('#refreshFind').onclick = async () => {
  $('#refreshFind').classList.add('spin');
  await trackLocation();
  await loadMatches();
  setTimeout(() => $('#refreshFind').classList.remove('spin'), 400);
};
$('#refreshMine').onclick = async () => {
  $('#refreshMine').classList.add('spin');
  await loadMyMatches();
  setTimeout(() => $('#refreshMine').classList.remove('spin'), 400);
};
$('#refreshReq').onclick = async () => {
  $('#refreshReq').classList.add('spin');
  await loadMyRequests();
  setTimeout(() => $('#refreshReq').classList.remove('spin'), 400);
};
$('#refreshTournaments').onclick = async () => {
  $('#refreshTournaments').classList.add('spin');
  await trackLocation();
  await loadTournaments();
  setTimeout(() => $('#refreshTournaments').classList.remove('spin'), 400);
};
$('#refreshMyTournaments').onclick = async () => {
  $('#refreshMyTournaments').classList.add('spin');
  await loadMyTournaments();
  setTimeout(() => $('#refreshMyTournaments').classList.remove('spin'), 400);
};

$('#filterSport').onchange = loadMatches;
$('#filterCity').oninput = debounce(loadMatches, 350);
$('#filterDate').onchange = loadMatches;
$('#clearFilters').onclick = () => {
  $('#filterSport').value = '';
  $('#filterCity').value = '';
  $('#filterDate').value = '';
  loadMatches();
};
$('#filterTournSport').onchange = loadTournaments;
$('#filterTournCity').oninput = debounce(loadTournaments, 350);
$('#clearTournFilters').onclick = () => {
  $('#filterTournSport').value = '';
  $('#filterTournCity').value = '';
  loadTournaments();
};
function debounce(fn, ms) { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; }

/* ═══════ DISTANCE HELPER ═══════ */
function distChipHtml(distance_km, duration_min) {
  if (distance_km === null || distance_km === undefined) return '';
  const dur = (duration_min !== null && duration_min !== undefined)
    ? ` · 🚗 ${Math.round(duration_min)} min`
    : '';
  return `<span class="chip dist">📍 ${distance_km} km${dur}</span>`;
}

/* ═══════ RENDER MATCHES ═══════ */
function renderMatches(matches, container, mode) {
  if (!Array.isArray(matches) || !matches.length) {
    const msg = mode === 'mine'
      ? 'You haven\'t created or joined any matches yet.'
      : 'No matches yet. Be the first to post one!';
    container.innerHTML = `
      <div class="empty-state">
        <div class="icon">🏟️</div>
        <h3>Nothing here yet</h3>
        <p>${msg}</p>
      </div>`;
    return;
  }
  const uid = Number(currentUser.id);
  container.innerHTML = matches.map((m) => {
    const isCreator = Number(m.createdBy) === uid;
    const alreadyIn = (m.players || []).some((p) => Number(p.id) === uid);
    const playerCount = (m.players || []).length;
    const spotsLeft = m.teamSize - playerCount;
    const pct = Math.round((playerCount / m.teamSize) * 100);
    const hasCoords = m.lat !== null && m.lng !== null;
    const lat = hasCoords ? parseFloat(m.lat) : null;
    const lng = hasCoords ? parseFloat(m.lng) : null;

    let emoji = '🏅', sportName = m.sport || 'Sport';
    const m1 = sportName.match(/^([\p{Emoji}]+)\s*(.*)$/u);
    if (m1) { emoji = m1[1]; sportName = m1[2] || sportName; }

    const distChip = distChipHtml(m.distance_km, m.duration_min);

    const destQuery = hasCoords
      ? `${lat},${lng}`
      : encodeURIComponent(`${m.location}, ${m.city}`);
    const mapActions = `
      <div class="map-actions">
        <a class="btn small map-btn" target="_blank" rel="noopener"
           href="https://www.google.com/maps/dir/?api=1&destination=${destQuery}">🧭 Directions</a>
        <a class="btn small" target="_blank" rel="noopener"
           href="https://www.google.com/maps/search/?api=1&query=${destQuery}">🗺️ View map</a>
      </div>`;

    const waText = encodeURIComponent(`Join my ${sportName} match on PlayPal! ${m.location}, ${m.city} on ${m.date} from ${m.startTime}-${m.endTime}`);
    const waBtn = `<a class="btn small wa-btn" target="_blank" rel="noopener" href="https://wa.me/?text=${waText}">💬 Share</a>`;

    const alreadyRequested = m.my_request_status === 'pending';
    const wasRejected = m.my_request_status === 'rejected';

    let actionBlock;
    if (isCreator) {
      actionBlock = `
        <div class="match-actions">
          <button class="btn danger small" data-delete="${m.id}">Delete match</button>
          ${waBtn}
        </div>`;
    } else if (alreadyIn) {
      actionBlock = `<p style="color:var(--ok);font-weight:800;font-size:.88rem;margin-top:.5rem">✅ You're in this match</p>`;
    } else if (alreadyRequested) {
      actionBlock = `
        <div class="match-actions">
          <span class="chip status-pending">⏳ Request pending</span>
          ${waBtn}
        </div>`;
    } else if (spotsLeft <= 0) {
      actionBlock = `
        <div class="match-actions">
          <span class="chip full">Match Full — already matched</span>
          ${waBtn}
        </div>`;
    } else {
      actionBlock = `
        <div class="match-actions">
          <button class="btn primary small" data-join="${m.id}">
            ${wasRejected ? 'Request again' : 'Request to Join'}
          </button>
          ${waBtn}
        </div>`;
    }

    const requests = (isCreator && m.requests && m.requests.length) ? `
      <div style="margin-top:.6rem">
        <strong style="font-size:.85rem">🔔 Join requests (${m.requests.length})</strong>
        ${m.requests.map((r) => `
          <div class="request-item">
            <strong>${escape(r.name)}</strong>
            ${r.contact ? ` — 📞 ${escape(r.contact)}` : ''}
            ${r.message ? `<div>${escape(r.message)}</div>` : ''}
            <div class="actions">
              <button class="btn success small" data-accept="${r.requestId}">Accept</button>
              <button class="btn danger small" data-reject="${r.requestId}">Reject</button>
            </div>
          </div>
        `).join('')}
      </div>` : '';

    return `
      <article>
        <h4>${emoji} ${escape(sportName)}</h4>
        <div class="chips">
          ${distChip}
          <span class="chip time">⏰ ${escape(m.startTime)} – ${escape(m.endTime)}</span>
          <span class="chip date">📅 ${escape(m.date)}</span>
          <span class="chip city">🏙️ ${escape(m.city)}</span>
          ${spotsLeft <= 0 ? '<span class="chip full">FULL</span>' : ''}
        </div>
        <p><strong>📍</strong> ${escape(m.location)}</p>
        <p><strong>👤</strong> Host: ${escape(m.creatorName)}</p>
        <div class="player-progress">
          <div class="label">
            <span>Players joined</span>
            <span class="count">${playerCount}/${m.teamSize}</span>
          </div>
          <div class="bar"><div class="fill" style="width:${pct}%"></div></div>
        </div>
        ${m.notes ? `<p><strong>📝</strong> ${escape(m.notes)}</p>` : ''}
        ${mapActions}
        ${requests}
        ${actionBlock}
      </article>
    `;
  }).join('');
}

/* ═══════ RENDER REQUESTS ═══════ */
function renderRequests(rows) {
  const container = $('#requestList');
  if (!rows.length) {
    container.innerHTML = `
      <div class="empty-state">
        <div class="icon">📨</div>
        <h3>No requests yet</h3>
        <p>When you ask to join a match, it will appear here.</p>
      </div>`;
    return;
  }
  container.innerHTML = rows.map(r => {
    let emoji = '🏅', sportName = r.sport || 'Sport';
    const m1 = sportName.match(/^([\p{Emoji}]+)\s*(.*)$/u);
    if (m1) { emoji = m1[1]; sportName = m1[2] || sportName; }

    const statusChip = r.status === 'pending'
      ? '<span class="chip status-pending">⏳ Pending</span>'
      : r.status === 'accepted'
        ? '<span class="chip status-accepted">✅ Accepted</span>'
        : '<span class="chip status-rejected">❌ Declined</span>';

    const distChip = distChipHtml(r.distance_km, r.duration_min);

    const hasCoords = r.lat !== null && r.lng !== null;
    const destQuery = hasCoords
      ? `${r.lat},${r.lng}`
      : encodeURIComponent(`${r.location}, ${r.city}`);

    const mapActions = `
      <div class="map-actions">
        <a class="btn small map-btn" target="_blank" rel="noopener"
           href="https://www.google.com/maps/dir/?api=1&destination=${destQuery}">🧭 Directions</a>
        <a class="btn small" target="_blank" rel="noopener"
           href="https://www.google.com/maps/search/?api=1&query=${destQuery}">🗺️ View map</a>
      </div>`;

    const hostContactLine = (r.status === 'accepted' && r.creator_contact)
      ? `<p><strong>📞</strong> Host contact: <a href="tel:${escape(r.creator_contact)}" style="color:var(--court);font-weight:700">${escape(r.creator_contact)}</a></p>` : '';

    return `
      <article>
        <h4>${emoji} ${escape(sportName)}</h4>
        <div class="chips">
          ${statusChip}
          ${distChip}
          <span class="chip time">⏰ ${escape(r.startTime)} – ${escape(r.endTime)}</span>
          <span class="chip date">📅 ${escape(r.match_date)}</span>
          <span class="chip city">🏙️ ${escape(r.city)}</span>
        </div>
        <p><strong>📍</strong> ${escape(r.location)}</p>
        <p><strong>👤</strong> Host: ${escape(r.creator_name)}</p>
        <p><strong>👥</strong> ${r.player_count}/${r.team_size} players</p>
        ${hostContactLine}
        ${r.message ? `<p><strong>📝</strong> ${escape(r.message)}</p>` : ''}
        ${mapActions}
      </article>
    `;
  }).join('');
}

/* ═══════ RENDER TOURNAMENTS ═══════ */
function renderTournaments(rows, container) {
  if (!Array.isArray(rows) || !rows.length) {
    container.innerHTML = `
      <div class="empty-state">
        <div class="icon">🏆</div>
        <h3>No tournaments yet</h3>
        <p>Be the first to organise one!</p>
      </div>`;
    return;
  }
  const uid = Number(currentUser.id);

  container.innerHTML = rows.map(t => {
    const isHost = Number(t.created_by) === uid;
    const teamsJoined = t.teams_joined;
    const maxTeams = t.max_teams;
    const spotsLeft = maxTeams - teamsJoined;
    const pct = Math.round((teamsJoined / maxTeams) * 100);
    const isFull = spotsLeft <= 0;

    let emoji = '🏆', sportName = t.sport || 'Sport';
    const m1 = sportName.match(/^([\p{Emoji}]+)\s*(.*)$/u);
    if (m1) { emoji = m1[1]; sportName = m1[2] || sportName; }

    const distChip = distChipHtml(t.distance_km, t.duration_min);

    const hasCoords = t.lat !== null && t.lng !== null;
    const destQuery = hasCoords
      ? `${t.lat},${t.lng}`
      : encodeURIComponent(`${t.location}, ${t.city}`);

    const entryFee = t.entry_fee > 0 ? `₹${Number(t.entry_fee).toLocaleString()}` : 'Free';
    const winnerPrize = t.prize_winner > 0 ? `₹${Number(t.prize_winner).toLocaleString()}` : '—';
    const runnerPrize = t.prize_runner > 0 ? `₹${Number(t.prize_runner).toLocaleString()}` : '—';

    // Team pills
    const teamPills = (t.accepted_teams || []).map(team =>
      `<span class="team-pill">👥 ${escape(team.team_name)}</span>`
    ).join('');

    // Host-actions: pending team requests
    const pendingTeams = (isHost && t.pending_teams && t.pending_teams.length) ? `
      <div style="margin-top:.6rem">
        <strong style="font-size:.85rem">🔔 Pending team requests (${t.pending_teams.length})</strong>
        ${t.pending_teams.map(p => `
          <div class="request-item">
            <strong>${escape(p.team_name)}</strong> — ${p.team_size} players
            ${p.contact ? ` · 📞 ${escape(p.contact)}` : ''}
            ${p.players ? `<div style="font-size:.8rem;color:var(--muted)">🎽 ${escape(p.players)}</div>` : ''}
            ${p.message ? `<div style="font-style:italic">"${escape(p.message)}"</div>` : ''}
            <div class="actions">
              <button class="btn success small" data-accept-team="${p.id}">Accept</button>
              <button class="btn danger small" data-reject-team="${p.id}">Reject</button>
            </div>
          </div>
        `).join('')}
      </div>` : '';

    // Action block
    let actionBlock;
    if (isHost) {
      actionBlock = `
        <div class="match-actions">
          <button class="btn danger small" data-delete-tourn="${t.id}">Delete tournament</button>
          <button class="btn small" data-view-tourn="${t.id}">📋 View details</button>
        </div>`;
    } else if (t.my_team_status === 'pending') {
      actionBlock = `
        <div class="match-actions">
          <span class="chip status-pending">⏳ Team pending approval</span>
          <button class="btn small" data-view-tourn="${t.id}">📋 View details</button>
        </div>`;
    } else if (t.my_team_status === 'accepted') {
      actionBlock = `
        <div class="match-actions">
          <span class="chip status-accepted">✅ Your team is in!</span>
          <button class="btn small" data-view-tourn="${t.id}">📋 View details</button>
        </div>`;
    } else if (isFull) {
      actionBlock = `
        <div class="match-actions">
          <span class="chip full">All slots filled</span>
          <button class="btn small" data-view-tourn="${t.id}">📋 View details</button>
        </div>`;
    } else {
      actionBlock = `
        <div class="match-actions">
          <button class="btn primary small" data-join-tourn="${t.id}" data-tourn-title="${escape(t.title)}">Register team</button>
          <button class="btn small" data-view-tourn="${t.id}">📋 View details</button>
        </div>`;
    }

    return `
      <article class="tournament-card" style="padding:0;border-radius:var(--r-md)">
        <div class="tournament-hero">
          <div class="tournament-title">${emoji} ${escape(t.title)}</div>
          <div class="chips">
            <span class="chip">🏆 ${escape(sportName)}</span>
            <span class="chip">📅 ${escape(t.start_date)}${t.end_date ? ' → ' + escape(t.end_date) : ''}</span>
            <span class="chip">🏙️ ${escape(t.city)}</span>
            ${distChip}
          </div>
        </div>

        <div class="tournament-body">
          <p><strong>📍</strong> ${escape(t.location)}</p>
          <p><strong>👤</strong> Host: ${escape(t.host_name)}</p>

          <div class="prizes-row">
            <div class="prize-box">
              <div class="p-label">💰 Entry Fee</div>
              <div class="p-value" style="color:var(--court)">${entryFee}</div>
            </div>
            <div class="prize-box">
              <div class="p-label">🥇 Winner</div>
              <div class="p-value">${winnerPrize}</div>
            </div>
          </div>
          ${t.prize_runner > 0 ? `
            <div class="prizes-row" style="grid-template-columns:1fr">
              <div class="prize-box silver">
                <div class="p-label">🥈 Runner-up</div>
                <div class="p-value">${runnerPrize}</div>
              </div>
            </div>
          ` : ''}

          <div class="team-slots">
            <span>Teams registered</span>
            <span class="slots-count">${teamsJoined} / ${maxTeams}</span>
          </div>
          <div class="player-progress">
            <div class="bar"><div class="fill" style="width:${pct}%;background:linear-gradient(90deg,#f59e0b,#b45309)"></div></div>
          </div>

          ${teamPills ? `<div class="accepted-teams">${teamPills}</div>` : ''}

          ${t.rules ? `<div class="rules-box"><strong>📜 Rules</strong>${escape(t.rules)}</div>` : ''}

          <div class="map-actions">
            <a class="btn small map-btn" target="_blank" rel="noopener"
               href="https://www.google.com/maps/dir/?api=1&destination=${destQuery}">🧭 Directions</a>
            <a class="btn small" target="_blank" rel="noopener"
               href="https://www.google.com/maps/search/?api=1&query=${destQuery}">🗺️ View map</a>
          </div>

          ${pendingTeams}
          ${actionBlock}
        </div>
      </article>
    `;
  }).join('');
}

function escape(s) {
  return String(s == null ? '' : s).replace(/[&<>"']/g, (c) =>
    ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

/* ═══════ PROFILE ═══════ */
async function openProfile() {
  const res = await fetch(API + '/profile.php');
  if (!res.ok) return alert('Could not load profile');
  const p = await res.json();
  $('#profileName').textContent = p.name;
  $('#profileEmail').textContent = p.email;
  $('#profileAvatar').textContent = (p.name || 'P').charAt(0).toUpperCase();
  $('#statCreated').textContent = p.matches_created;
  $('#statJoined').textContent = p.matches_joined;
  $('#statVerified').textContent = p.verified ? '✓' : '—';
  const joined = p.created_at ? new Date(p.created_at.replace(' ', 'T')).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' }) : '—';
  $('#profileDetails').innerHTML = `
    <div class="profile-row"><span class="label">Username</span><span class="value">@${escape(p.username)}</span></div>
    <div class="profile-row"><span class="label">Contact</span><span class="value">${escape(p.contact)}</span></div>
    <div class="profile-row"><span class="label">City</span><span class="value">${escape(p.city)}</span></div>
    <div class="profile-row"><span class="label">Email verified</span><span class="value">${p.verified ? '<span class="badge-verified">✓ Verified</span>' : 'Not verified'}</span></div>
    <div class="profile-row"><span class="label">Joined</span><span class="value">${joined}</span></div>
  `;
  $('#profileModal').classList.remove('hidden');
}

/* ═══════ CLICK DELEGATION ═══════ */
document.addEventListener('click', async (e) => {
  const joinBtn = e.target.closest('[data-join]');
  const acceptBtn = e.target.closest('[data-accept]');
  const rejectBtn = e.target.closest('[data-reject]');
  const deleteBtn = e.target.closest('[data-delete]');
  const joinTournBtn = e.target.closest('[data-join-tourn]');
  const acceptTeamBtn = e.target.closest('[data-accept-team]');
  const rejectTeamBtn = e.target.closest('[data-reject-team]');
  const deleteTournBtn = e.target.closest('[data-delete-tourn]');
  const viewTournBtn = e.target.closest('[data-view-tourn]');

  if (joinBtn) {
    pendingJoinMatchId = joinBtn.dataset.join;
    $('#joinContact').value = currentUser.contact || '';
    $('#joinMessage').value = '';
    $('#joinModal').classList.remove('hidden');
  }
  if (acceptBtn) {
    await fetch(API + '/accept_request.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ requestId: acceptBtn.dataset.accept }) });
    loadMatches(); loadMyMatches(); loadNotifications();
  }
  if (rejectBtn) {
    await fetch(API + '/reject_request.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ requestId: rejectBtn.dataset.reject }) });
    loadMatches(); loadMyMatches(); loadNotifications();
  }
  if (deleteBtn) {
    if (!confirm('Delete this match? Approved players will be notified with your contact number.')) return;
    await fetch(API + '/delete_match.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ matchId: deleteBtn.dataset.delete }) });
    loadMatches(); loadMyMatches();
  }
  if (joinTournBtn) {
    pendingJoinTournamentId = joinTournBtn.dataset.joinTourn;
    $('#teamName').value = '';
    $('#teamSize').value = '';
    $('#teamContact').value = currentUser.contact || '';
    $('#teamPlayers').value = '';
    $('#teamMessage').value = '';
    $('#joinTournModal').classList.remove('hidden');
  }
  if (acceptTeamBtn) {
    await fetch(API + '/accept_team.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ teamId: acceptTeamBtn.dataset.acceptTeam }) });
    loadTournaments(); loadMyTournaments(); loadNotifications();
  }
  if (rejectTeamBtn) {
    await fetch(API + '/reject_team.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ teamId: rejectTeamBtn.dataset.rejectTeam }) });
    loadTournaments(); loadMyTournaments(); loadNotifications();
  }
  if (deleteTournBtn) {
    if (!confirm('Delete this tournament? All registered teams will be notified.')) return;
    await fetch(API + '/delete_tournament.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ tournamentId: deleteTournBtn.dataset.deleteTourn }) });
    loadTournaments(); loadMyTournaments();
  }
  if (viewTournBtn) {
    openTournDetails(viewTournBtn.dataset.viewTourn);
  }
});

$('#joinCancel').onclick = () => { $('#joinModal').classList.add('hidden'); pendingJoinMatchId = null; };
$('#joinSend').onclick = async () => {
  if (!pendingJoinMatchId) return;
  const res = await fetch(API + '/request_join.php', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      matchId: pendingJoinMatchId,
      contact: $('#joinContact').value,
      message: $('#joinMessage').value
    })
  });
  const json = await res.json();
  if (!res.ok) return alert(json.error);
  $('#joinModal').classList.add('hidden');
  pendingJoinMatchId = null;
  loadMatches();
  loadMyRequests();
  setTimeout(loadNotifications, 500);
};

$('#joinTournCancel').onclick = () => { $('#joinTournModal').classList.add('hidden'); pendingJoinTournamentId = null; };
$('#joinTournSend').onclick = async () => {
  if (!pendingJoinTournamentId) return;
  const teamName = $('#teamName').value.trim();
  const teamSize = parseInt($('#teamSize').value);
  if (!teamName) return alert('Team name required');
  if (!teamSize || teamSize < 2) return alert('Team size must be 2 or more');

  const res = await fetch(API + '/join_tournament.php', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      tournamentId: pendingJoinTournamentId,
      teamName, teamSize,
      contact: $('#teamContact').value,
      players: $('#teamPlayers').value,
      message: $('#teamMessage').value
    })
  });
  const json = await res.json();
  if (!res.ok) return alert(json.error);
  $('#joinTournModal').classList.add('hidden');
  pendingJoinTournamentId = null;
  loadTournaments();
  loadMyTournaments();
  setTimeout(loadNotifications, 500);
};

/* ═══════ TOURNAMENT DETAILS MODAL ═══════ */
async function openTournDetails(id) {
  const res = await fetch(API + '/tournament_details.php?id=' + id);
  if (!res.ok) return alert('Could not load');
  const t = await res.json();

  let emoji = '🏆', sportName = t.sport || 'Sport';
  const m1 = sportName.match(/^([\p{Emoji}]+)\s*(.*)$/u);
  if (m1) { emoji = m1[1]; sportName = m1[2] || sportName; }

  const entryFee = t.entry_fee > 0 ? `₹${Number(t.entry_fee).toLocaleString()}` : 'Free';
  const winner = t.prize_winner > 0 ? `₹${Number(t.prize_winner).toLocaleString()}` : '—';
  const runner = t.prize_runner > 0 ? `₹${Number(t.prize_runner).toLocaleString()}` : '—';

  const teamsHtml = (t.accepted_teams || []).length
    ? t.accepted_teams.map(team => `
        <div style="background:var(--court-pale);border-radius:10px;padding:.6rem .9rem;font-size:.88rem;display:flex;justify-content:space-between;align-items:center">
          <span><strong>👥 ${escape(team.team_name)}</strong> · ${team.team_size} players</span>
          <span style="color:var(--muted);font-size:.8rem">Captain: ${escape(team.captain_name)}</span>
        </div>
      `).join('')
    : '<p style="color:var(--muted);font-size:.9rem">No teams yet.</p>';

  $('#tournDetailsBody').innerHTML = `
    <div style="background:linear-gradient(135deg,#f59e0b,#b45309);border-radius:18px;padding:1.4rem;color:#fff;margin-bottom:1.2rem">
      <h2 style="font-size:1.4rem;margin-bottom:.4rem">${emoji} ${escape(t.title)}</h2>
      <p style="opacity:.9;font-size:.9rem">🏆 ${escape(sportName)} · Host: ${escape(t.host_name)}</p>
    </div>

    <div class="profile-stats" style="grid-template-columns:repeat(3,1fr);margin-bottom:1rem">
      <div class="profile-stat"><strong>${entryFee}</strong><span>Entry Fee</span></div>
      <div class="profile-stat"><strong style="color:var(--gold)">${winner}</strong><span>🥇 Winner</span></div>
      <div class="profile-stat"><strong style="color:#475569">${runner}</strong><span>🥈 Runner-up</span></div>
    </div>

    <div class="profile-row"><span class="label">📅 Dates</span><span class="value">${escape(t.start_date)}${t.end_date ? ' → ' + escape(t.end_date) : ''}</span></div>
    <div class="profile-row"><span class="label">📍 Venue</span><span class="value">${escape(t.location)}, ${escape(t.city)}</span></div>
    <div class="profile-row"><span class="label">👥 Slots</span><span class="value">${t.teams_joined} / ${t.max_teams} teams</span></div>
    ${t.contact ? `<div class="profile-row"><span class="label">📞 Contact</span><span class="value">${escape(t.contact)}</span></div>` : ''}

    ${t.rules ? `<div class="rules-box" style="margin-top:1rem"><strong>📜 Rules & Regulations</strong>${escape(t.rules)}</div>` : ''}

    <h3 style="margin:1.2rem 0 .6rem;font-size:1.05rem">Registered teams</h3>
    <div style="display:flex;flex-direction:column;gap:.5rem">${teamsHtml}</div>
  `;

  $('#tournDetailsModal').classList.remove('hidden');
}

/* ═══════ MODAL CLOSE ═══════ */
$$('[data-close]').forEach(el => el.onclick = (e) => e.target.closest('.modal').classList.add('hidden'));
$$('.modal').forEach(m => m.onclick = (e) => { if (e.target === m) m.classList.add('hidden'); });

const urlParams = new URLSearchParams(location.search);
if (urlParams.get('tab')) switchTab(urlParams.get('tab'));
</script>
</body>
</html>