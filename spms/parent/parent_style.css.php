/* === SPMS Parent — Dark Theme === */
*   { font-family:'Outfit',sans-serif; box-sizing:border-box; }
body{ margin:0; background:#0d0d1f; min-height:100vh; font-size:13px; color:white; }

/* Sidebar */
#sb {
    position:fixed;top:0;left:0;height:100vh;width:230px;
    background:linear-gradient(180deg,#12122a 0%,#1a1a3e 100%);
    display:flex;flex-direction:column;z-index:50;
    border-right:1px solid #1e1e3f;
    box-shadow:4px 0 20px rgba(0,0,0,.4);
    transition:.3s;
}
#main { margin-left:230px; min-height:100vh; display:flex; flex-direction:column; width:calc(100% - 230px); }

/* Topbar */
#topbar {
    background:#12122a; border-bottom:1px solid #1e1e3f;
    padding:14px 24px; display:flex; align-items:center;
    justify-content:space-between; position:sticky; top:0; z-index:40;
    width:100%;
}

.page-content { padding:24px; flex:1; width:100%; }

/* Sidebar nav */
.nl { display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:12px;
      color:rgba(255,255,255,.55);text-decoration:none;font-size:13px;font-weight:500;transition:.2s;margin:1px 0; }
.nl:hover  { background:rgba(167,139,250,.15); color:#c4b5fd; }
.nl.active { background:rgba(167,139,250,.2);  color:#a78bfa; font-weight:700; }
.nl i { width:16px;text-align:center;font-size:13px; }
.sec  { font-size:9px;color:rgba(255,255,255,.25);text-transform:uppercase;letter-spacing:1.5px;padding:10px 14px 3px;font-weight:700; }

/* Hero banner */
.hero-banner {
    background:linear-gradient(135deg,#2e1065,#4338ca,#6366f1);
    border-radius:20px;padding:28px;margin-bottom:20px;
    position:relative;overflow:hidden;
}

/* Stat grid */
.stat-grid {
    display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));
    gap:14px;margin-bottom:20px;
}
.stat-card {
    background:#1a1a2e;border-radius:16px;padding:18px;
    border:1px solid #252545;text-decoration:none;
    text-align:center;transition:.2s;display:block;
}
.stat-card:hover { border-color:#6366f1;transform:translateY(-3px);background:#1e1e38; }
.stat-label { color:rgba(255,255,255,.45);font-size:11px;font-weight:600;margin-top:4px; }

/* Dark card */
.dcard {
    background:#1a1a2e;border-radius:16px;padding:20px;
    border:1px solid #252545;
}

/* Announcement item */
.ann-item {
    display:flex;align-items:center;gap:12px;padding:12px;
    border-radius:12px;text-decoration:none;transition:.2s;
    background:rgba(255,255,255,.03);border:1px solid #252545;
}
.ann-item:hover { background:rgba(99,102,241,.12);border-color:#4338ca; }
.ann-icon {
    width:38px;height:38px;border-radius:10px;
    background:rgba(99,102,241,.15);display:flex;align-items:center;
    justify-content:center;font-size:18px;flex-shrink:0;
}

/* Quick link */
.quick-link {
    display:flex;align-items:center;gap:10px;padding:10px 13px;
    border-radius:11px;background:rgba(255,255,255,.04);
    border:1px solid #252545;color:rgba(255,255,255,.65);
    text-decoration:none;font-size:12.5px;font-weight:500;transition:.2s;
}
.quick-link:hover { background:rgba(99,102,241,.15);border-color:#4338ca;color:white; }
.quick-link i { width:14px;text-align:center;font-size:13px; }

/* Table */
.dtable { width:100%;border-collapse:collapse;font-size:12.5px; }
.dtable thead th { background:#1e1e38;color:rgba(255,255,255,.5);padding:11px 13px;text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px; }
.dtable tbody tr { border-bottom:1px solid #1e1e3f;transition:.15s; }
.dtable tbody tr:hover { background:#1e1e2e; }
.dtable tbody td { padding:11px 13px;color:rgba(255,255,255,.7); }

/* Badge */
.badge { display:inline-flex;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600; }
.b-v { background:rgba(139,92,246,.2);color:#c4b5fd; }
.b-g { background:rgba(74,222,128,.15);color:#4ade80; }
.b-r { background:rgba(248,113,113,.15);color:#f87171; }
.b-y { background:rgba(251,191,36,.15);color:#fbbf24; }
.b-o { background:rgba(251,146,60,.15);color:#fb923c; }
.b-b { background:rgba(96,165,250,.15);color:#60a5fa; }

/* Input */
.inp { width:100%;padding:10px 14px;border-radius:10px;background:#1e1e38;
       border:1px solid #252545;color:white;outline:none;font-size:13px;transition:.3s; }
.inp::placeholder { color:rgba(255,255,255,.3); }
.inp:focus { border-color:#6366f1;background:#1e1e42; }

/* Textarea */
textarea.inp { resize:vertical; }

/* Btn */
.btn-p {
    background:linear-gradient(135deg,#4338ca,#6366f1);color:white;
    padding:10px 20px;border-radius:12px;font-weight:700;font-size:13px;
    text-decoration:none;border:none;cursor:pointer;display:inline-flex;
    align-items:center;gap:6px;transition:.2s;
}
.btn-p:hover { opacity:.9;transform:translateY(-1px); }

select.inp option { background:#1a1a2e; }

@media(max-width:768px){
  #sb{transform:translateX(-100%);}#sb.open{transform:translateX(0);}
  #main{margin-left:0;}
  .mob-menu-btn{display:block !important;}
}

/* ═══════════════════════════════════════
   RESPONSIVE — SPMS Parent
═══════════════════════════════════════ */

/* Tablet: 641px – 1024px */
@media (max-width: 1024px) {
  #sb { width: 200px; }
  #main { margin-left: 200px; width: calc(100% - 200px); }
  #topbar { width: 100%; }
  .page-content { padding: 16px; }
}

/* Mobile: ≤ 768px */
@media (max-width: 768px) {
  /* Sidebar hidden off-screen */
  #sb {
    transform: translateX(-100%);
    width: 260px;
    z-index: 100;
    transition: transform .3s ease;
  }
  #sb.open { transform: translateX(0); }

  /* Overlay when sidebar open */
  #sb-overlay {
    display: none;
    position: fixed; inset: 0;
    background: rgba(0,0,0,.55);
    z-index: 99;
  }
  #sb.open ~ #sb-overlay,
  body.sb-open #sb-overlay { display: block; }

  /* Main fills full width */
  #main { margin-left: 0 !important; width: 100% !important; }
  .page-content { padding: 14px; }

  /* Show hamburger */
  .mob-menu-btn { display: inline-flex !important; }

  /* Stack grids */
  .stat-grid { grid-template-columns: 1fr 1fr !important; }
  .roles-grid, [style*="grid-template-columns:1fr 1fr"] {
    display: flex !important; flex-direction: column !important;
  }
  [style*="grid-template-columns:repeat(3"] {
    display: flex !important; flex-direction: column !important;
  }
  [style*="grid-template-columns:repeat(4"] {
    display: flex !important; flex-direction: column !important;
  }

  /* Tables scroll horizontally */
  .dtable, table { font-size: 11px; }
  .tbl, .dtable { display: block; overflow-x: auto; }

  /* Cards stack */
  .dcard { padding: 14px; }

  /* Chat window on mobile */
  #chatBox { max-height: 260px !important; }

  /* Report card on mobile */
  .rc { padding: 14px; font-size: 11px; }
  .rc table th, .rc table td { font-size: 9px; padding: 4px 3px; }

  /* Hero banner text */
  .hero-banner { padding: 20px !important; }
  .hero-banner h2 { font-size: 22px !important; }

  /* Quick links vertical */
  .quick-link { font-size: 12px; padding: 9px 12px; }

  /* Topbar */
  #topbar { padding: 12px 16px; }

  /* Announcements list */
  .ann-item { padding: 10px 12px; }
  .ann-icon { width: 32px; height: 32px; font-size: 14px; }
}

/* Very small: ≤ 400px */
@media (max-width: 400px) {
  .stat-grid { grid-template-columns: 1fr !important; }
  .page-content { padding: 10px; }
  .hero-banner h2 { font-size: 18px !important; }
  .dcard { border-radius: 12px; }
}
