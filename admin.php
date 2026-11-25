<?php require_once __DIR__ . '/helpers.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="theme-color" content="#0a0e1a" />
<title>Admin — PlayPal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<style>
:root {
  --bg: #0a0e1a;
  --bg-2: #0f1422;
  --panel: #141a2e;
  --panel-2: #1a2138;
  --border: #242c48;
  --text: #e6eaf5;
  --text-dim: #8b93ad;
  --muted: #5a6280;
  --accent: #6366f1;
  --accent-2: #8b5cf6;
  --success: #10b981;
  --warning: #f59e0b;
  --danger: #ef4444;
  --cyan: #06b6d4;
  --sidebar-w: 240px;
}
*, *::before, *::after { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  margin: 0;
  font-family: 'Inter', system-ui, sans-serif;
  font-size: 14px;
  line-height: 1.5;
  background: var(--bg);
  color: var(--text);
  -webkit-font-smoothing: antialiased;
}
.mono { font-family: 'JetBrains Mono', monospace; font-size: .82rem; }
.hidden { display: none !important; }
button { font-family: inherit; cursor: pointer; }
a { color: inherit; text-decoration: none; }
input, select { font-family: inherit; }
h1, h2, h3, h4 { margin: 0; font-weight: 700; letter-spacing: -.02em; }

/* ═══════ LOGIN SCREEN ═══════ */
#loginScreen {
  min-height: 100vh;
  display: grid;
  place-items: center;
  padding: 2rem 1rem;
  background:
    radial-gradient(60% 60% at 50% 0%, rgba(99, 102, 241, .15), transparent 70%),
    radial-gradient(50% 50% at 100% 100%, rgba(139, 92, 246, .12), transparent 70%),
    var(--bg);
  position: relative;
  overflow: hidden;
}
#loginScreen::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(99, 102, 241, .06) 1px, transparent 1px),
    linear-gradient(90deg, rgba(99, 102, 241, .06) 1px, transparent 1px);
  background-size: 40px 40px;
  mask-image: radial-gradient(ellipse at center, black, transparent 70%);
  -webkit-mask-image: radial-gradient(ellipse at center, black, transparent 70%);
  pointer-events: none;
}
.login-card {
  position: relative;
  width: 100%;
  max-width: 420px;
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 2.5rem 2rem;
  box-shadow: 0 40px 100px -30px rgba(0, 0, 0, .8);
}
.login-card::before {
  content: '';
  position: absolute;
  top: -1px; left: 20%; right: 20%;
  height: 3px;
  background: linear-gradient(90deg, transparent, var(--accent), var(--accent-2), transparent);
  border-radius: 999px;
}
.login-badge {
  display: inline-flex; align-items: center; gap: .5rem;
  background: rgba(99, 102, 241, .12);
  border: 1px solid rgba(99, 102, 241, .3);
  color: #a5b4fc;
  padding: .35rem .85rem;
  border-radius: 999px;
  font-size: .72rem;
  font-weight: 800;
  letter-spacing: .08em;
  text-transform: uppercase;
  margin-bottom: 1.5rem;
}
.login-badge::before {
  content: '';
  width: 6px; height: 6px;
  border-radius: 50%;
  background: var(--success);
  box-shadow: 0 0 0 0 rgba(16, 185, 129, .5);
  animation: pulse 2s infinite;
}
@keyframes pulse {
  0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, .5); }
  50% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
}
.login-card h1 {
  font-size: 1.9rem;
  margin-bottom: .4rem;
  background: linear-gradient(135deg, #fff, #a5b4fc);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}
.login-card p { color: var(--text-dim); margin-bottom: 1.8rem; font-size: .9rem; }
.login-field { margin-bottom: 1rem; }
.login-field label {
  display: block;
  font-size: .78rem;
  font-weight: 700;
  color: var(--text-dim);
  margin-bottom: .4rem;
  text-transform: uppercase;
  letter-spacing: .06em;
}
.login-field input {
  width: 100%;
  padding: .85rem 1rem;
  background: var(--bg);
  border: 1.5px solid var(--border);
  border-radius: 12px;
  color: var(--text);
  font-size: .95rem;
  transition: all .2s;
}
.login-field input:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, .15);
}
.login-btn {
  width: 100%;
  padding: .95rem;
  background: linear-gradient(135deg, var(--accent), var(--accent-2));
  border: none;
  border-radius: 12px;
  color: #fff;
  font-size: .95rem;
  font-weight: 700;
  margin-top: .5rem;
  transition: all .2s;
  box-shadow: 0 10px 30px -10px rgba(99, 102, 241, .6);
}
.login-btn:hover { transform: translateY(-2px); box-shadow: 0 15px 40px -10px rgba(99, 102, 241, .7); }
.login-btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }
.login-msg {
  text-align: center;
  margin-top: 1rem;
  font-size: .85rem;
  font-weight: 600;
  min-height: 1.2rem;
}
.login-msg.error { color: var(--danger); }
.login-back {
  text-align: center;
  margin-top: 1.5rem;
  font-size: .82rem;
  color: var(--muted);
}
.login-back a:hover { color: var(--accent); }

/* ═══════ DASHBOARD SHELL ═══════ */
#dash { display: flex; min-height: 100vh; }

.sidebar {
  width: var(--sidebar-w);
  background: var(--bg-2);
  border-right: 1px solid var(--border);
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0; left: 0; bottom: 0;
  z-index: 50;
  transition: transform .3s;
}
.sidebar-brand {
  padding: 1.5rem 1.25rem 1rem;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  gap: .65rem;
}
.sidebar-brand .brand-icon {
  width: 34px; height: 34px;
  background: linear-gradient(135deg, var(--accent), var(--accent-2));
  border-radius: 10px;
  display: grid; place-items: center;
  font-size: 1rem;
  box-shadow: 0 8px 20px -8px rgba(99, 102, 241, .8);
}
.sidebar-brand .brand-name {
  font-weight: 800;
  font-size: 1.05rem;
  letter-spacing: -.02em;
}
.sidebar-brand .brand-name span {
  display: block;
  font-size: .68rem;
  font-weight: 700;
  color: var(--accent);
  text-transform: uppercase;
  letter-spacing: .1em;
  margin-top: .1rem;
}

.sidebar-nav { padding: 1rem .75rem; flex: 1; overflow-y: auto; }
.nav-section {
  padding: .5rem .5rem .35rem;
  font-size: .68rem;
  font-weight: 800;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .1em;
}
.nav-item {
  display: flex;
  align-items: center;
  gap: .75rem;
  padding: .65rem .85rem;
  border-radius: 10px;
  color: var(--text-dim);
  font-size: .88rem;
  font-weight: 600;
  cursor: pointer;
  border: none;
  background: transparent;
  width: 100%;
  text-align: left;
  transition: all .15s;
  margin-bottom: .15rem;
}
.nav-item:hover { background: var(--panel); color: var(--text); }
.nav-item.active {
  background: linear-gradient(135deg, rgba(99, 102, 241, .2), rgba(139, 92, 246, .15));
  color: #c7d2fe;
  box-shadow: inset 0 0 0 1px rgba(99, 102, 241, .3);
}
.nav-item .ico { font-size: 1.1rem; width: 22px; text-align: center; }
.nav-item .badge {
  margin-left: auto;
  background: var(--danger);
  color: #fff;
  font-size: .68rem;
  font-weight: 800;
  padding: .15rem .5rem;
  border-radius: 999px;
  min-width: 20px;
  text-align: center;
}

.sidebar-foot {
  padding: 1rem .75rem;
  border-top: 1px solid var(--border);
}
.sidebar-user {
  display: flex;
  align-items: center;
  gap: .7rem;
  padding: .6rem .7rem;
  background: var(--panel);
  border-radius: 12px;
}
.sidebar-user .s-avatar {
  width: 34px; height: 34px;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--accent), var(--accent-2));
  display: grid; place-items: center;
  font-weight: 800;
  font-size: .9rem;
  flex-shrink: 0;
}
.sidebar-user .s-info { flex: 1; min-width: 0; }
.sidebar-user .s-name {
  font-weight: 700;
  font-size: .85rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.sidebar-user .s-role {
  font-size: .68rem;
  color: var(--accent);
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .06em;
}
.logout-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: .5rem;
  width: 100%;
  margin-top: .5rem;
  padding: .6rem;
  background: transparent;
  border: 1.5px solid var(--border);
  border-radius: 10px;
  color: var(--text-dim);
  font-size: .82rem;
  font-weight: 700;
  transition: all .15s;
}
.logout-btn:hover { background: rgba(239, 68, 68, .1); border-color: var(--danger); color: var(--danger); }

.main {
  flex: 1;
  margin-left: var(--sidebar-w);
  min-width: 0;
  display: flex;
  flex-direction: column;
}
.topbar {
  padding: 1rem 2rem;
  background: rgba(15, 20, 34, .85);
  backdrop-filter: blur(14px);
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  position: sticky;
  top: 0;
  z-index: 40;
}
.topbar h1 { font-size: 1.15rem; }
.topbar .subtitle { color: var(--text-dim); font-size: .82rem; margin-top: .15rem; }
.topbar-actions { display: flex; gap: .5rem; align-items: center; }
.icon-btn {
  width: 38px; height: 38px;
  border-radius: 10px;
  background: var(--panel);
  border: 1px solid var(--border);
  color: var(--text-dim);
  display: grid; place-items: center;
  font-size: 1rem;
  transition: all .15s;
}
.icon-btn:hover { background: var(--panel-2); color: var(--text); border-color: var(--accent); }

.content { padding: 1.5rem 2rem 3rem; flex: 1; }
.panel { display: none; animation: fadeIn .3s ease; }
.panel.active { display: block; }
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: none; }
}

/* Stats grid */
.stats-grid {
  display: grid;
  gap: 1rem;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  margin-bottom: 1.5rem;
}
.stat-card {
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 1.35rem;
  position: relative;
  overflow: hidden;
  transition: all .25s;
}
.stat-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--c1, var(--accent)), var(--c2, var(--accent-2)));
}
.stat-card:hover {
  transform: translateY(-3px);
  border-color: rgba(99, 102, 241, .4);
  box-shadow: 0 20px 40px -20px rgba(99, 102, 241, .3);
}
.stat-card .s-icon {
  width: 40px; height: 40px;
  border-radius: 12px;
  background: linear-gradient(135deg, rgba(99, 102, 241, .15), rgba(139, 92, 246, .1));
  display: grid; place-items: center;
  font-size: 1.15rem;
  margin-bottom: .8rem;
}
.stat-card .s-value {
  font-size: 2rem;
  font-weight: 800;
  line-height: 1;
  letter-spacing: -.03em;
  margin-bottom: .3rem;
}
.stat-card .s-label {
  color: var(--text-dim);
  font-size: .78rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .06em;
}
.stat-card .s-trend {
  margin-top: .6rem;
  font-size: .75rem;
  color: var(--success);
  font-weight: 700;
}

/* ═══════ CHARTS ═══════ */
.charts-grid {
  display: grid;
  gap: 1.25rem;
  margin-top: 1.5rem;
  grid-template-columns: 1fr;
}
@media (min-width: 900px) {
  .charts-grid { grid-template-columns: 1.5fr 1fr; }
  .charts-grid .chart-card.wide { grid-column: 1 / -1; }
}

.chart-card {
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: 16px;
  padding: 1.35rem;
  position: relative;
  transition: border-color .25s;
}
.chart-card:hover {
  border-color: rgba(99, 102, 241, .35);
}
.chart-card-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 1rem;
  gap: 1rem;
}
.chart-card-head .cc-title {
  font-size: .95rem;
  font-weight: 700;
  letter-spacing: -.01em;
}
.chart-card-head .cc-sub {
  font-size: .75rem;
  color: var(--muted);
  margin-top: .15rem;
  font-weight: 600;
}
.chart-card-head .cc-badge {
  padding: .25rem .65rem;
  border-radius: 999px;
  font-size: .68rem;
  font-weight: 800;
  letter-spacing: .04em;
  background: rgba(99, 102, 241, .15);
  color: #a5b4fc;
  white-space: nowrap;
}
.chart-card-head .cc-badge.green { background: rgba(16, 185, 129, .15); color: #34d399; }
.chart-card-head .cc-badge.amber { background: rgba(245, 158, 11, .15); color: #fbbf24; }

.chart-body {
  position: relative;
  height: 240px;
}
.chart-body.tall { height: 300px; }
.chart-body canvas { max-height: 100%; }

.chart-center-label {
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  text-align: center;
  pointer-events: none;
}
.chart-center-label .cl-value {
  font-size: 2rem;
  font-weight: 800;
  line-height: 1;
  letter-spacing: -.03em;
  background: linear-gradient(135deg, #fff, #a5b4fc);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}
.chart-center-label .cl-label {
  font-size: .68rem;
  font-weight: 700;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .08em;
  margin-top: .3rem;
}

.host-list {
  display: flex;
  flex-direction: column;
  gap: .85rem;
}
.host-row {
  display: flex;
  align-items: center;
  gap: .75rem;
}
.host-rank {
  width: 26px; height: 26px;
  border-radius: 8px;
  background: linear-gradient(135deg, var(--accent), var(--accent-2));
  color: #fff;
  font-weight: 800;
  font-size: .72rem;
  display: grid; place-items: center;
  flex-shrink: 0;
}
.host-rank.gold { background: linear-gradient(135deg, #f59e0b, #b45309); }
.host-rank.silver { background: linear-gradient(135deg, #94a3b8, #64748b); }
.host-rank.bronze { background: linear-gradient(135deg, #d97706, #78350f); }
.host-info { flex: 1; min-width: 0; }
.host-name {
  font-weight: 700;
  font-size: .88rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-bottom: .25rem;
}
.host-bar {
  height: 5px;
  background: var(--bg);
  border-radius: 999px;
  overflow: hidden;
}
.host-bar > div {
  height: 100%;
  background: linear-gradient(90deg, var(--accent), var(--accent-2));
  border-radius: 999px;
  transition: width .6s cubic-bezier(.4, 0, .2, 1);
}
.host-count {
  font-weight: 800;
  font-size: .95rem;
  color: #c7d2fe;
  flex-shrink: 0;
  min-width: 30px;
  text-align: right;
}

/* Toolbar */
.toolbar {
  display: flex;
  align-items: center;
  gap: .75rem;
  margin-bottom: 1rem;
  flex-wrap: wrap;
}
.search-box {
  flex: 1;
  min-width: 220px;
  max-width: 400px;
  position: relative;
}
.search-box input {
  width: 100%;
  padding: .7rem 1rem .7rem 2.6rem;
  background: var(--panel);
  border: 1.5px solid var(--border);
  border-radius: 12px;
  color: var(--text);
  font-size: .9rem;
  transition: all .15s;
}
.search-box input:focus {
  outline: none;
  border-color: var(--accent);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, .12);
}
.search-box::before {
  content: '🔍';
  position: absolute;
  left: .9rem;
  top: 50%;
  transform: translateY(-50%);
  font-size: .85rem;
  opacity: .6;
}
.toolbar .btn-sm {
  padding: .7rem 1.1rem;
  background: var(--panel);
  border: 1.5px solid var(--border);
  border-radius: 12px;
  color: var(--text-dim);
  font-weight: 700;
  font-size: .85rem;
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  transition: all .15s;
}
.toolbar .btn-sm:hover { background: var(--panel-2); color: var(--text); border-color: var(--accent); }

/* Data table */
.data-table-wrap {
  background: var(--panel);
  border: 1px solid var(--border);
  border-radius: 16px;
  overflow: hidden;
}
.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: .88rem;
}
.data-table thead th {
  padding: .9rem 1.1rem;
  text-align: left;
  font-size: .72rem;
  font-weight: 800;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .08em;
  background: var(--bg-2);
  border-bottom: 1px solid var(--border);
  white-space: nowrap;
}
.data-table tbody td {
  padding: .95rem 1.1rem;
  border-bottom: 1px solid var(--border);
  color: var(--text);
  vertical-align: middle;
}
.data-table tbody tr { transition: background .15s; }
.data-table tbody tr:hover { background: var(--panel-2); }
.data-table tbody tr:last-child td { border-bottom: none; }

.avatar-cell { display: flex; align-items: center; gap: .7rem; }
.mini-avatar {
  width: 34px; height: 34px;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--accent), var(--accent-2));
  display: grid; place-items: center;
  font-weight: 800;
  font-size: .85rem;
  color: #fff;
  flex-shrink: 0;
}
.cell-name { font-weight: 700; font-size: .9rem; }
.cell-sub { font-size: .75rem; color: var(--muted); }

.pill {
  display: inline-flex;
  align-items: center;
  gap: .3rem;
  padding: .25rem .65rem;
  border-radius: 999px;
  font-size: .7rem;
  font-weight: 800;
  letter-spacing: .03em;
}
.pill.success { background: rgba(16, 185, 129, .12); color: #34d399; }
.pill.warning { background: rgba(245, 158, 11, .12); color: #fbbf24; }
.pill.danger { background: rgba(239, 68, 68, .12); color: #f87171; }
.pill.accent { background: rgba(99, 102, 241, .15); color: #a5b4fc; }
.pill.muted { background: rgba(90, 98, 128, .15); color: #8b93ad; }

.row-actions { display: flex; gap: .4rem; justify-content: flex-end; }
.action-btn {
  width: 32px; height: 32px;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: transparent;
  color: var(--text-dim);
  display: grid; place-items: center;
  font-size: .85rem;
  transition: all .15s;
}
.action-btn:hover { background: var(--panel-2); color: var(--text); border-color: var(--accent); }
.action-btn.danger:hover { background: rgba(239, 68, 68, .12); border-color: var(--danger); color: #f87171; }

.empty-row {
  text-align: center;
  padding: 3rem 1rem !important;
  color: var(--muted);
  font-size: .9rem;
}
.loading-row {
  text-align: center;
  padding: 3rem 1rem !important;
  color: var(--muted);
}
.spinner {
  display: inline-block;
  width: 20px; height: 20px;
  border: 2px solid var(--border);
  border-top-color: var(--accent);
  border-radius: 50%;
  animation: spin .7s linear infinite;
  margin-right: .5rem;
  vertical-align: middle;
}
@keyframes spin { to { transform: rotate(360deg); } }

.menu-toggle {
  display: none;
  width: 38px; height: 38px;
  border-radius: 10px;
  background: var(--panel);
  border: 1px solid var(--border);
  color: var(--text);
  font-size: 1.1rem;
}

@media (max-width: 900px) {
  .sidebar { transform: translateX(-100%); }
  .sidebar.open { transform: translateX(0); }
  .main { margin-left: 0; }
  .menu-toggle { display: grid; place-items: center; }
  .content { padding: 1rem; }
  .topbar { padding: .85rem 1rem; }
  .data-table { font-size: .8rem; }
  .data-table thead th, .data-table tbody td { padding: .7rem .75rem; }
  .hide-mobile { display: none; }
  .charts-grid { grid-template-columns: 1fr; }
}

/* Toast */
.toast {
  position: fixed;
  bottom: 2rem;
  right: 2rem;
  padding: 1rem 1.4rem;
  background: var(--panel);
  border: 1px solid var(--border);
  border-left: 4px solid var(--success);
  border-radius: 12px;
  color: var(--text);
  font-weight: 600;
  font-size: .9rem;
  box-shadow: 0 20px 40px -15px rgba(0, 0, 0, .6);
  z-index: 200;
  animation: toastIn .3s cubic-bezier(.2, 1.2, .4, 1);
}
.toast.error { border-left-color: var(--danger); }
@keyframes toastIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: none; }
}
    
    
</style>
</head>
<body>

<!-- ═══════ LOGIN ═══════ -->
<div id="loginScreen">
  <div class="login-card">
    <span class="login-badge">Restricted Access</span>
    <h1>Admin Console</h1>
    <p>Sign in with your admin credentials to manage PlayPal.</p>

    <form id="adminLoginForm">
      <div class="login-field">
        <label for="adminUser">Username or Email</label>
        <input id="adminUser" name="username" placeholder="admin" required autocomplete="username" />
      </div>
      <div class="login-field">
        <label for="adminPass">Password</label>
        <input id="adminPass" name="password" type="password" placeholder="••••••••" required autocomplete="current-password" />
      </div>
      <button class="login-btn" type="submit" id="loginBtn">Sign In to Console</button>
      <p id="loginMsg" class="login-msg"></p>
    </form>

    <p class="login-back">← <a href="index.php">Back to PlayPal</a></p>
  </div>
</div>

<!-- ═══════ DASHBOARD ═══════ -->
<div id="dash" class="hidden">

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon">⚽</div>
      <div class="brand-name">
        PlayPal
        <span>Admin Console</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">Overview</div>
      <button class="nav-item active" data-panel="overview"><span class="ico">📊</span> Dashboard</button>

      <div class="nav-section" style="margin-top:.75rem">Manage</div>
      <button class="nav-item" data-panel="users"><span class="ico">👥</span> Users</button>
      <button class="nav-item" data-panel="matches"><span class="ico">🏟️</span> Matches</button>
      <button class="nav-item" data-panel="tournaments"><span class="ico">🏆</span> Tournaments</button>
    </nav>

    <div class="sidebar-foot">
      <div class="sidebar-user">
        <div class="s-avatar" id="adminAvatar">A</div>
        <div class="s-info">
          <div class="s-name" id="adminName">Admin</div>
          <div class="s-role">Administrator</div>
        </div>
      </div>
      <button class="logout-btn" id="logoutBtn">🚪 Sign Out</button>
    </div>
  </aside>

  <main class="main">
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:.75rem">
        <button class="menu-toggle" id="menuToggle">☰</button>
        <div>
          <h1 id="pageTitle">Dashboard</h1>
          <div class="subtitle" id="pageSub">Platform overview & activity</div>
        </div>
      </div>
      <div class="topbar-actions">
        <button class="icon-btn" id="refreshBtn" title="Refresh">🔄</button>
      </div>
    </header>

    <div class="content">

      <!-- OVERVIEW -->
      <div class="panel active" id="panel-overview">
        <div class="stats-grid" id="statsGrid"></div>

        <div class="charts-grid">

          <div class="chart-card wide">
            <div class="chart-card-head">
              <div>
                <div class="cc-title">📈 Platform Activity</div>
                <div class="cc-sub">New users & matches over the last 14 days</div>
              </div>
              <span class="cc-badge green">Live</span>
            </div>
            <div class="chart-body tall">
              <canvas id="activityChart"></canvas>
            </div>
          </div>

          <div class="chart-card">
            <div class="chart-card-head">
              <div>
                <div class="cc-title">✅ Email Verification</div>
                <div class="cc-sub">Verified vs unverified users</div>
              </div>
            </div>
            <div class="chart-body">
              <canvas id="verifyChart"></canvas>
              <div class="chart-center-label" id="verifyCenterLabel">
                <div class="cl-value">0%</div>
                <div class="cl-label">Verified</div>
              </div>
            </div>
          </div>

          <div class="chart-card">
            <div class="chart-card-head">
              <div>
                <div class="cc-title">👑 Top Hosts</div>
                <div class="cc-sub">Most matches created</div>
              </div>
            </div>
            <div class="chart-body" id="topHostsBody" style="height:auto">
              <div class="host-list" id="topHostsList">
                <div style="text-align:center;padding:2rem;color:var(--muted)">Loading...</div>
              </div>
            </div>
          </div>

          <div class="chart-card">
            <div class="chart-card-head">
              <div>
                <div class="cc-title">🏅 Matches by Sport</div>
                <div class="cc-sub">Top sports by posts</div>
              </div>
            </div>
            <div class="chart-body">
              <canvas id="matchSportsChart"></canvas>
            </div>
          </div>

          <div class="chart-card">
            <div class="chart-card-head">
              <div>
                <div class="cc-title">🏆 Tournaments by Sport</div>
                <div class="cc-sub">Top sports by tournaments</div>
              </div>
            </div>
            <div class="chart-body">
              <canvas id="tournSportsChart"></canvas>
            </div>
          </div>

        </div>
      </div>

      <!-- USERS -->
      <div class="panel" id="panel-users">
        <div class="toolbar">
          <div class="search-box">
            <input id="userSearch" placeholder="Search by name, username, email, or city..." />
          </div>
          <button class="btn-sm" id="reloadUsers">🔄 Reload</button>
        </div>
        <div class="data-table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>User</th>
                <th class="hide-mobile">Contact</th>
                <th class="hide-mobile">City</th>
                <th>Status</th>
                <th class="hide-mobile">Matches</th>
                <th class="hide-mobile">Joined</th>
                <th style="text-align:right">Actions</th>
              </tr>
            </thead>
            <tbody id="usersTableBody">
              <tr><td colspan="7" class="loading-row"><span class="spinner"></span>Loading users...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- MATCHES -->
      <div class="panel" id="panel-matches">
        <div class="toolbar">
          <div class="search-box">
            <input id="matchSearch" placeholder="Search by sport, location, or host..." />
          </div>
          <button class="btn-sm" id="reloadMatches">🔄 Reload</button>
        </div>
        <div class="data-table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Match</th>
                <th class="hide-mobile">Host</th>
                <th class="hide-mobile">When</th>
                <th>Players</th>
                <th style="text-align:right">Actions</th>
              </tr>
            </thead>
            <tbody id="matchesTableBody">
              <tr><td colspan="5" class="loading-row"><span class="spinner"></span>Loading matches...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- TOURNAMENTS -->
      <div class="panel" id="panel-tournaments">
        <div class="toolbar">
          <div class="search-box">
            <input id="tournSearch" placeholder="Search by title, sport, or host..." />
          </div>
          <button class="btn-sm" id="reloadTournaments">🔄 Reload</button>
        </div>
        <div class="data-table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Tournament</th>
                <th class="hide-mobile">Host</th>
                <th class="hide-mobile">Dates</th>
                <th>Teams</th>
                <th class="hide-mobile">Entry</th>
                <th style="text-align:right">Actions</th>
              </tr>
            </thead>
            <tbody id="tournTableBody">
              <tr><td colspan="6" class="loading-row"><span class="spinner"></span>Loading tournaments...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </main>
</div>

<script>
const API = 'api';
const $ = (s) => document.querySelector(s);
const $$ = (s) => document.querySelectorAll(s);

let admin = null;
let allUsers = [];
let allMatches = [];
let allTournaments = [];

let activityChart = null;
let verifyChart = null;
let matchSportsChart = null;
let tournSportsChart = null;

/* ═══════ BOOT ═══════ */
(async () => {
  try {
    const res = await fetch(API + '/me.php');
    if (res.ok) {
      const u = await res.json();
      const chk = await fetch(API + '/admin_check.php');
      const c = await chk.json();
      if (c.admin) {
        admin = u;
        showDash();
      }
    }
  } catch (e) {}
})();

/* ═══════ LOGIN ═══════ */
$('#adminLoginForm').onsubmit = async (e) => {
  e.preventDefault();
  const btn = $('#loginBtn');
  btn.disabled = true;
  btn.textContent = 'Signing in...';
  $('#loginMsg').textContent = '';

  const data = Object.fromEntries(new FormData(e.target));
  const res = await fetch(API + '/admin_login.php', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  });
  const json = await res.json();
  btn.disabled = false;
  btn.textContent = 'Sign In to Console';

  if (!res.ok) {
    $('#loginMsg').textContent = json.error || 'Login failed';
    $('#loginMsg').className = 'login-msg error';
    return;
  }
  admin = json;
  showDash();
};

/* ═══════ SHOW DASHBOARD ═══════ */
function showDash() {
  $('#loginScreen').classList.add('hidden');
  $('#dash').classList.remove('hidden');
  if (admin) {
    $('#adminName').textContent = admin.name || admin.username;
    $('#adminAvatar').textContent = (admin.name || 'A').charAt(0).toUpperCase();
  }
  setupChartDefaults();
  loadStats();
  loadCharts();
  loadUsers();
  loadMatches();
  loadTournaments();
}

$('#logoutBtn').onclick = async () => {
  await fetch(API + '/logout.php');
  location.reload();
};

/* ═══════ NAV ═══════ */
const panelMeta = {
  overview: { title: 'Dashboard', sub: 'Platform overview & activity' },
  users: { title: 'Users', sub: 'Manage all registered users' },
  matches: { title: 'Matches', sub: 'All posted matches' },
  tournaments: { title: 'Tournaments', sub: 'All organised tournaments' }
};

$$('.nav-item').forEach(item => {
  item.onclick = () => {
    const panel = item.dataset.panel;
    $$('.nav-item').forEach(i => i.classList.toggle('active', i === item));
    $$('.panel').forEach(p => p.classList.remove('active'));
    $('#panel-' + panel).classList.add('active');
    const meta = panelMeta[panel];
    $('#pageTitle').textContent = meta.title;
    $('#pageSub').textContent = meta.sub;
    if (window.innerWidth <= 900) $('#sidebar').classList.remove('open');
    if (panel === 'overview') { loadStats(); loadCharts(); }
    if (panel === 'users') loadUsers();
    if (panel === 'matches') loadMatches();
    if (panel === 'tournaments') loadTournaments();
  };
});

$('#menuToggle').onclick = () => $('#sidebar').classList.toggle('open');
document.addEventListener('click', (e) => {
  if (window.innerWidth <= 900 && !e.target.closest('.sidebar') && !e.target.closest('#menuToggle')) {
    $('#sidebar').classList.remove('open');
  }
});

$('#refreshBtn').onclick = () => {
  const active = document.querySelector('.nav-item.active').dataset.panel;
  if (active === 'overview') { loadStats(); loadCharts(); }
  if (active === 'users') loadUsers();
  if (active === 'matches') loadMatches();
  if (active === 'tournaments') loadTournaments();
  toast('Refreshed');
};

/* ═══════ STATS ═══════ */
async function loadStats() {
  const grid = $('#statsGrid');
  grid.innerHTML = '<div style="grid-column:1/-1;padding:2rem;text-align:center;color:var(--text-dim)"><span class="spinner"></span>Loading stats...</div>';
  try {
    const res = await fetch(API + '/admin_stats.php');
    const s = await res.json();
    grid.innerHTML = `
      ${statCard('👥', s.total_users, 'Total Users', `${s.new_users_week} new this week`, '#6366f1', '#8b5cf6')}
      ${statCard('✅', s.verified_users, 'Verified Users', `${Math.round(s.verified_users / Math.max(1,s.total_users) * 100)}% verified`, '#10b981', '#06b6d4')}
      ${statCard('🏟️', s.total_matches, 'Active Matches', `${s.pending_requests} pending requests`, '#f59e0b', '#ef4444')}
      ${statCard('🏆', s.total_tournaments, 'Tournaments', `${s.pending_teams} team requests`, '#8b5cf6', '#ec4899')}
      ${statCard('🎽', s.total_teams, 'Accepted Teams', 'In tournaments', '#06b6d4', '#6366f1')}
    `;
  } catch (e) {
    grid.innerHTML = '<div style="grid-column:1/-1;padding:2rem;text-align:center;color:var(--danger)">Failed to load stats</div>';
  }
}

function statCard(icon, value, label, sub, c1, c2) {
  return `
    <div class="stat-card" style="--c1:${c1};--c2:${c2}">
      <div class="s-icon">${icon}</div>
      <div class="s-value">${Number(value).toLocaleString()}</div>
      <div class="s-label">${label}</div>
      <div class="s-trend">${sub}</div>
    </div>
  `;
}

/* ═══════ CHART DEFAULTS ═══════ */
function setupChartDefaults() {
  if (!window.Chart) return;
  Chart.defaults.color = '#8b93ad';
  Chart.defaults.borderColor = '#242c48';
  Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
  Chart.defaults.font.size = 11;
  Chart.defaults.plugins.legend.labels.usePointStyle = true;
  Chart.defaults.plugins.legend.labels.boxWidth = 8;
  Chart.defaults.plugins.legend.labels.padding = 14;
  Chart.defaults.plugins.tooltip.backgroundColor = '#1a2138';
  Chart.defaults.plugins.tooltip.borderColor = '#6366f1';
  Chart.defaults.plugins.tooltip.borderWidth = 1;
  Chart.defaults.plugins.tooltip.padding = 10;
  Chart.defaults.plugins.tooltip.titleColor = '#e6eaf5';
  Chart.defaults.plugins.tooltip.bodyColor = '#c7d2fe';
  Chart.defaults.plugins.tooltip.cornerRadius = 8;
}

async function loadCharts() {
  try {
    const res = await fetch(API + '/admin_charts.php');
    if (!res.ok) {
      console.warn('admin_charts.php failed', res.status);
      return;
    }
    const d = await res.json();

    renderActivityChart(d);
    renderVerifyChart(d);
    renderMatchSportsChart(d);
    renderTournSportsChart(d);
    renderTopHosts(d);
  } catch (e) {
    console.error('Charts failed', e);
  }
}

function renderActivityChart(d) {
  const ctx = document.getElementById('activityChart');
  if (!ctx) return;
  if (activityChart) activityChart.destroy();

  const c2d = ctx.getContext('2d');
  const grad1 = c2d.createLinearGradient(0, 0, 0, 300);
  grad1.addColorStop(0, 'rgba(99, 102, 241, .35)');
  grad1.addColorStop(1, 'rgba(99, 102, 241, 0)');

  const grad2 = c2d.createLinearGradient(0, 0, 0, 300);
  grad2.addColorStop(0, 'rgba(16, 185, 129, .35)');
  grad2.addColorStop(1, 'rgba(16, 185, 129, 0)');

  activityChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: d.signups.labels,
      datasets: [
        {
          label: 'New Users',
          data: d.signups.data,
          borderColor: '#6366f1',
          backgroundColor: grad1,
          borderWidth: 2.5,
          tension: 0.4,
          fill: true,
          pointBackgroundColor: '#6366f1',
          pointBorderColor: '#0a0e1a',
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6,
        },
        {
          label: 'New Matches',
          data: d.matchesOverTime.data,
          borderColor: '#10b981',
          backgroundColor: grad2,
          borderWidth: 2.5,
          tension: 0.4,
          fill: true,
          pointBackgroundColor: '#10b981',
          pointBorderColor: '#0a0e1a',
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: { legend: { position: 'top', align: 'end' } },
      scales: {
        x: { grid: { color: 'rgba(36, 44, 72, .4)', drawTicks: false }, ticks: { padding: 8 } },
        y: { beginAtZero: true, grid: { color: 'rgba(36, 44, 72, .4)', drawTicks: false }, ticks: { padding: 8, precision: 0 } }
      }
    }
  });
}

function renderVerifyChart(d) {
  const ctx = document.getElementById('verifyChart');
  if (!ctx) return;
  if (verifyChart) verifyChart.destroy();

  const total = d.verification.verified + d.verification.unverified;
  const pct = total ? Math.round(d.verification.verified / total * 100) : 0;

  const centerLabel = document.getElementById('verifyCenterLabel');
  if (centerLabel) centerLabel.querySelector('.cl-value').textContent = pct + '%';

  verifyChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Verified', 'Unverified'],
      datasets: [{
        data: [d.verification.verified, d.verification.unverified],
        backgroundColor: ['#10b981', '#f59e0b'],
        borderColor: '#141a2e',
        borderWidth: 3,
        hoverOffset: 6,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '72%',
      plugins: { legend: { position: 'bottom' } }
    }
  });
}

function renderMatchSportsChart(d) {
  const ctx = document.getElementById('matchSportsChart');
  if (!ctx) return;
  if (matchSportsChart) matchSportsChart.destroy();

  matchSportsChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: d.matchSports.map(x => x.sport),
      datasets: [{
        label: 'Matches',
        data: d.matchSports.map(x => x.count),
        backgroundColor: (context) => {
          const c = context.chart.ctx;
          const g = c.createLinearGradient(0, 0, 0, 240);
          g.addColorStop(0, '#6366f1');
          g.addColorStop(1, '#8b5cf6');
          return g;
        },
        borderRadius: 6,
        borderSkipped: false,
        barThickness: 22,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false }, ticks: { padding: 6, maxRotation: 30, minRotation: 0 } },
        y: { beginAtZero: true, grid: { color: 'rgba(36, 44, 72, .4)', drawTicks: false }, ticks: { padding: 8, precision: 0 } }
      }
    }
  });
}

function renderTournSportsChart(d) {
  const ctx = document.getElementById('tournSportsChart');
  if (!ctx) return;
  if (tournSportsChart) tournSportsChart.destroy();

  tournSportsChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: d.tournSports.map(x => x.sport),
      datasets: [{
        label: 'Tournaments',
        data: d.tournSports.map(x => x.count),
        backgroundColor: (context) => {
          const c = context.chart.ctx;
          const g = c.createLinearGradient(0, 0, 0, 240);
          g.addColorStop(0, '#f59e0b');
          g.addColorStop(1, '#b45309');
          return g;
        },
        borderRadius: 6,
        borderSkipped: false,
        barThickness: 22,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false }, ticks: { padding: 6, maxRotation: 30, minRotation: 0 } },
        y: { beginAtZero: true, grid: { color: 'rgba(36, 44, 72, .4)', drawTicks: false }, ticks: { padding: 8, precision: 0 } }
      }
    }
  });
}

function renderTopHosts(d) {
  const list = document.getElementById('topHostsList');
  if (!list) return;
  if (!d.topHosts || !d.topHosts.length) {
    list.innerHTML = '<div style="text-align:center;padding:2rem;color:var(--muted)">No hosts yet</div>';
    return;
  }
  const max = Math.max(...d.topHosts.map(h => h.count));
  const rankClass = (i) => i === 0 ? 'gold' : i === 1 ? 'silver' : i === 2 ? 'bronze' : '';
  list.innerHTML = d.topHosts.map((h, i) => `
    <div class="host-row">
      <div class="host-rank ${rankClass(i)}">${i + 1}</div>
      <div class="host-info">
        <div class="host-name">${escape(h.name)}</div>
        <div class="host-bar"><div style="width:${(h.count / max) * 100}%"></div></div>
      </div>
      <div class="host-count">${h.count}</div>
    </div>
  `).join('');
}

/* ═══════ USERS ═══════ */
async function loadUsers() {
  const tbody = $('#usersTableBody');
  tbody.innerHTML = '<tr><td colspan="7" class="loading-row"><span class="spinner"></span>Loading users...</td></tr>';
  try {
    const res = await fetch(API + '/admin_users.php');
    allUsers = await res.json();
    renderUsers(allUsers);
  } catch (e) {
    tbody.innerHTML = '<tr><td colspan="7" class="empty-row">Failed to load users</td></tr>';
  }
}

function renderUsers(users) {
  const tbody = $('#usersTableBody');
  if (!users.length) {
    tbody.innerHTML = '<tr><td colspan="7" class="empty-row">No users found</td></tr>';
    return;
  }
  tbody.innerHTML = users.map(u => {
    const initial = (u.name || 'U').charAt(0).toUpperCase();
    const date = u.created_at ? new Date(u.created_at.replace(' ', 'T')).toLocaleDateString('en-IN', { day: 'numeric', month: 'short' }) : '—';
    return `
      <tr>
        <td>
          <div class="avatar-cell">
            <div class="mini-avatar">${initial}</div>
            <div>
              <div class="cell-name">${escape(u.name)} ${u.is_admin ? '<span class="pill accent" style="margin-left:.4rem">Admin</span>' : ''}</div>
              <div class="cell-sub mono">@${escape(u.username)}</div>
            </div>
          </div>
        </td>
        <td class="hide-mobile">
          <div class="cell-name" style="font-size:.82rem">${escape(u.email)}</div>
          <div class="cell-sub mono">${escape(u.contact)}</div>
        </td>
        <td class="hide-mobile">${escape(u.city)}</td>
        <td>${u.verified ? '<span class="pill success">✓ Verified</span>' : '<span class="pill warning">Unverified</span>'}</td>
        <td class="hide-mobile mono">${u.matches_created}c / ${u.matches_joined}j</td>
        <td class="hide-mobile">${date}</td>
        <td>
          <div class="row-actions">
            <button class="action-btn" title="Toggle verify" onclick="toggleVerify(${u.id})">${u.verified ? '⭕' : '✅'}</button>
            <button class="action-btn danger" title="Delete" onclick="deleteItem('user', ${u.id}, '${escape(u.username)}')">🗑️</button>
          </div>
        </td>
      </tr>
    `;
  }).join('');
}

$('#userSearch').oninput = debounce(() => {
  const q = $('#userSearch').value.toLowerCase().trim();
  if (!q) return renderUsers(allUsers);
  const filtered = allUsers.filter(u =>
    (u.name || '').toLowerCase().includes(q) ||
    (u.username || '').toLowerCase().includes(q) ||
    (u.email || '').toLowerCase().includes(q) ||
    (u.city || '').toLowerCase().includes(q)
  );
  renderUsers(filtered);
}, 200);
$('#reloadUsers').onclick = loadUsers;

/* ═══════ MATCHES ═══════ */
async function loadMatches() {
  const tbody = $('#matchesTableBody');
  tbody.innerHTML = '<tr><td colspan="5" class="loading-row"><span class="spinner"></span>Loading matches...</td></tr>';
  try {
    const res = await fetch(API + '/admin_matches.php');
    allMatches = await res.json();
    renderMatches(allMatches);
  } catch (e) {
    tbody.innerHTML = '<tr><td colspan="5" class="empty-row">Failed to load matches</td></tr>';
  }
}

function renderMatches(matches) {
  const tbody = $('#matchesTableBody');
  if (!matches.length) {
    tbody.innerHTML = '<tr><td colspan="5" class="empty-row">No matches found</td></tr>';
    return;
  }
  tbody.innerHTML = matches.map(m => {
    let emoji = '🏅', sportName = m.sport || 'Sport';
    const m1 = sportName.match(/^([\p{Emoji}]+)\s*(.*)$/u);
    if (m1) { emoji = m1[1]; sportName = m1[2] || sportName; }
    const pct = Math.round((m.player_count / m.team_size) * 100);
    return `
      <tr>
        <td>
          <div class="cell-name">${emoji} ${escape(sportName)}</div>
          <div class="cell-sub">📍 ${escape(m.location)}, ${escape(m.city)}</div>
        </td>
        <td class="hide-mobile">
          <div class="cell-name" style="font-size:.82rem">${escape(m.creator_name)}</div>
          <div class="cell-sub mono">${escape(m.creator_email)}</div>
        </td>
        <td class="hide-mobile">
          <div class="cell-name" style="font-size:.82rem">${escape(m.match_date)}</div>
          <div class="cell-sub mono">${(m.match_time || '').substring(0,5)} – ${(m.end_time || '').substring(0,5)}</div>
        </td>
        <td>
          <div style="display:flex;align-items:center;gap:.5rem">
            <span class="mono">${m.player_count}/${m.team_size}</span>
            <span class="pill ${pct >= 100 ? 'danger' : pct > 50 ? 'warning' : 'success'}">${pct}%</span>
          </div>
        </td>
        <td>
          <div class="row-actions">
            <button class="action-btn danger" title="Delete" onclick="deleteItem('match', ${m.id}, 'this match')">🗑️</button>
          </div>
        </td>
      </tr>
    `;
  }).join('');
}

$('#matchSearch').oninput = debounce(() => {
  const q = $('#matchSearch').value.toLowerCase().trim();
  if (!q) return renderMatches(allMatches);
  const filtered = allMatches.filter(m =>
    (m.sport || '').toLowerCase().includes(q) ||
    (m.location || '').toLowerCase().includes(q) ||
    (m.city || '').toLowerCase().includes(q) ||
    (m.creator_name || '').toLowerCase().includes(q)
  );
  renderMatches(filtered);
}, 200);
$('#reloadMatches').onclick = loadMatches;

/* ═══════ TOURNAMENTS ═══════ */
async function loadTournaments() {
  const tbody = $('#tournTableBody');
  tbody.innerHTML = '<tr><td colspan="6" class="loading-row"><span class="spinner"></span>Loading tournaments...</td></tr>';
  try {
    const res = await fetch(API + '/admin_tournaments.php');
    allTournaments = await res.json();
    renderTournaments(allTournaments);
  } catch (e) {
    tbody.innerHTML = '<tr><td colspan="6" class="empty-row">Failed to load tournaments</td></tr>';
  }
}

function renderTournaments(tournaments) {
  const tbody = $('#tournTableBody');
  if (!tournaments.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="empty-row">No tournaments found</td></tr>';
    return;
  }
  tbody.innerHTML = tournaments.map(t => {
    let emoji = '🏆', sportName = t.sport || 'Sport';
    const m1 = sportName.match(/^([\p{Emoji}]+)\s*(.*)$/u);
    if (m1) { emoji = m1[1]; sportName = m1[2] || sportName; }
    const fee = t.entry_fee > 0 ? '₹' + Number(t.entry_fee).toLocaleString() : 'Free';
    return `
      <tr>
        <td>
          <div class="cell-name">${emoji} ${escape(t.title)}</div>
          <div class="cell-sub">📍 ${escape(t.location)}, ${escape(t.city)}</div>
        </td>
        <td class="hide-mobile">
          <div class="cell-name" style="font-size:.82rem">${escape(t.host_name)}</div>
          <div class="cell-sub mono">${escape(t.host_email)}</div>
        </td>
        <td class="hide-mobile">
          <div class="cell-name" style="font-size:.82rem">${escape(t.start_date)}</div>
          <div class="cell-sub mono">${t.end_date ? '→ ' + escape(t.end_date) : 'single day'}</div>
        </td>
        <td>
          <div style="display:flex;align-items:center;gap:.5rem;flex-wrap:wrap">
            <span class="mono">${t.teams_joined}/${t.max_teams}</span>
            ${t.pending_count > 0 ? `<span class="pill warning">${t.pending_count} pending</span>` : ''}
          </div>
        </td>
        <td class="hide-mobile"><span class="mono">${fee}</span></td>
        <td>
          <div class="row-actions">
            <button class="action-btn danger" title="Delete" onclick="deleteItem('tournament', ${t.id}, '${escape(t.title)}')">🗑️</button>
          </div>
        </td>
      </tr>
    `;
  }).join('');
}

$('#tournSearch').oninput = debounce(() => {
  const q = $('#tournSearch').value.toLowerCase().trim();
  if (!q) return renderTournaments(allTournaments);
  const filtered = allTournaments.filter(t =>
    (t.title || '').toLowerCase().includes(q) ||
    (t.sport || '').toLowerCase().includes(q) ||
    (t.city || '').toLowerCase().includes(q) ||
    (t.host_name || '').toLowerCase().includes(q)
  );
  renderTournaments(filtered);
}, 200);
$('#reloadTournaments').onclick = loadTournaments;

/* ═══════ ACTIONS ═══════ */
window.deleteItem = async function(type, id, label) {
  if (!confirm(`Delete ${label}? This cannot be undone.`)) return;
  const res = await fetch(API + '/admin_delete.php', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ type, id })
  });
  const json = await res.json();
  if (!res.ok) return toast(json.error || 'Delete failed', true);
  toast(`Deleted ${type}`);
  if (type === 'user') loadUsers();
  if (type === 'match') loadMatches();
  if (type === 'tournament') loadTournaments();
  loadStats();
  loadCharts();
};

window.toggleVerify = async function(userId) {
  const res = await fetch(API + '/admin_toggle_verify.php', {
    method: 'POST', headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ userId })
  });
  const json = await res.json();
  if (!res.ok) return toast(json.error || 'Failed', true);
  toast(json.verified ? 'User verified' : 'User unverified');
  loadUsers();
  loadStats();
  loadCharts();
};

/* ═══════ HELPERS ═══════ */
function debounce(fn, ms) { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; }
function escape(s) {
  return String(s == null ? '' : s).replace(/[&<>"']/g, (c) =>
    ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}
function toast(msg, isError = false) {
  const el = document.createElement('div');
  el.className = 'toast' + (isError ? ' error' : '');
  el.textContent = (isError ? '❌ ' : '✅ ') + msg;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 3000);
}
</script>
</body>
</html>