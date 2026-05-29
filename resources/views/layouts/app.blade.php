<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title') — Sarpras SRMP 3</title>
  <link rel="icon" type="image/png" href="{{ asset('img/Logo SRMP 3.png') }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    *, body { font-family: 'Nunito', sans-serif; }
    :root {
      --primary: #C0392B; --primary-dark: #922B21;
      --sidebar-bg: #1B2E4A; --sidebar-text: rgba(255,255,255,.62);
      --sidebar-hover: rgba(255,255,255,.08); --sidebar-active: #C0392B;
      --sidebar-w: 220px; --topbar-h: 56px;
      --border: #EAECF0; --text-muted: #9CA3AF; --bg-page: #F5F6FA;
    }
    .sidebar { position:fixed; top:0; left:0; width:var(--sidebar-w); height:100vh; background:var(--sidebar-bg); display:flex; flex-direction:column; z-index:200; overflow-y:auto; overflow-x:hidden; transition:transform .25s ease; }
    .sidebar-brand { display:flex; align-items:center; gap:10px; padding:16px 16px 14px; border-bottom:1px solid rgba(255,255,255,.08); cursor:pointer; transition:background .15s; }
    .sidebar-brand:hover { background:rgba(255,255,255,.06); }
    .sidebar-brand img { width:36px; height:36px; border-radius:50%; object-fit:cover; background:white; padding:2px; flex-shrink:0; }
    .sidebar-brand-text { font-size:13.5px; font-weight:800; color:white; line-height:1.2; flex:1; }
    .sidebar-brand-info { font-size:11px; color:rgba(255,255,255,.4); margin-left:auto; flex-shrink:0; }
    .sidebar-category { font-size:10px; font-weight:700; letter-spacing:1px; color:rgba(255,255,255,.28); text-transform:uppercase; padding:18px 18px 6px; }
    .nav-item { list-style:none; }
    .nav-link { display:flex; align-items:center; gap:10px; padding:9px 18px; color:var(--sidebar-text); font-size:13.5px; font-weight:600; text-decoration:none; transition:background .15s,color .15s; border-left:3px solid transparent; }
    .nav-link i { font-size:16px; flex-shrink:0; }
    .nav-link:hover { background:var(--sidebar-hover); color:white; }
    .nav-link.active { background:var(--sidebar-active); color:white; }
    .sub-menu { list-style:none; padding:0; margin:0; background:rgba(0,0,0,.15); }
    .sub-menu .nav-link { font-size:12.5px; padding:7px 18px 7px 42px; font-weight:600; border-left:none; }
    .sub-menu .nav-link i { font-size:13px; }
    .sub-menu .nav-link.active { background:rgba(192,57,43,.5); color:white; }
    .nav-link .sub-arrow { margin-left:auto; font-size:11px; transition:transform .2s; }
    .nav-link[aria-expanded="true"] .sub-arrow { transform:rotate(180deg); }
    .sidebar-footer { margin-top:auto; padding:12px 0; border-top:1px solid rgba(255,255,255,.08); }
    .sidebar::-webkit-scrollbar { width:4px; }
    .sidebar::-webkit-scrollbar-thumb { background:rgba(255,255,255,.12); border-radius:4px; }

    .topbar { position:fixed; top:0; left:var(--sidebar-w); right:0; height:var(--topbar-h); background:white; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 24px; z-index:99; transition:left .25s ease; }
    .topbar-title { font-size:13px; font-weight:600; color:#6B7280; }
    .topbar-right { display:flex; align-items:center; gap:14px; }
    .topbar-bell-btn { width:38px; height:38px; border-radius:50%; background:var(--bg-page); border:none; display:flex; align-items:center; justify-content:center; color:#6B7280; font-size:17px; cursor:pointer; position:relative; transition:background .15s; }
    .topbar-bell-btn:hover { background:#EAECF0; }
    .notif-badge { position:absolute; top:4px; right:4px; width:17px; height:17px; border-radius:50%; background:#C0392B; color:white; font-size:10px; font-weight:800; display:flex; align-items:center; justify-content:center; border:2px solid white; }
    .notif-dropdown { position:absolute; top:calc(var(--topbar-h) + 6px); right:24px; width:340px; background:white; border-radius:16px; box-shadow:0 8px 32px rgba(0,0,0,.13); border:1px solid var(--border); z-index:200; display:none; animation:fadeDown .18s ease; }
    .notif-dropdown.open { display:block; }
    @keyframes fadeDown { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
    .notif-header { padding:14px 18px 10px; border-bottom:1px solid var(--border); font-size:14px; font-weight:800; color:#1a1a1a; }
    .notif-item { display:flex; gap:12px; align-items:flex-start; padding:12px 18px; border-bottom:1px solid #F5F6FA; transition:background .12s; }
    .notif-item:hover { background:#F9FAFB; }
    .notif-item:last-child { border-bottom:none; }
    .notif-icon { width:36px; height:36px; border-radius:10px; background:#FDECEA; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:16px; color:#C0392B; }
    .notif-icon.yellow { background:#FEF3C7; color:#D97706; }
    .notif-title { font-size:13px; font-weight:700; color:#1a1a1a; margin-bottom:2px; }
    .notif-sub { font-size:11.5px; color:var(--text-muted); }
    .notif-empty { padding:32px 18px; text-align:center; color:var(--text-muted); font-size:13px; }
    .notif-empty i { font-size:32px; display:block; margin-bottom:8px; opacity:.35; }
    .topbar-user { display:flex; align-items:center; gap:10px; }
    .topbar-user-info { text-align:right; line-height:1.3; }
    .topbar-user-name { font-size:13.5px; font-weight:700; color:#1a1a1a; }
    .topbar-user-role { font-size:11.5px; color:var(--text-muted); }
    .topbar-avatar { width:36px; height:36px; border-radius:50%; background:var(--primary); color:white; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:800; }

    .main-content { margin-left:var(--sidebar-w); margin-top:var(--topbar-h); min-height:calc(100vh - var(--topbar-h)); background:var(--bg-page); padding:28px; }
    .page-header { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:20px; }
    .page-title { font-size:22px; font-weight:800; color:#1a1a1a; margin:0; }
    .page-subtitle { font-size:13.5px; color:var(--text-muted); margin:3px 0 0; }

    .stat-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-top:22px; }
    .stat-card { background:white; border-radius:14px; padding:20px; border:1px solid var(--border); transition:transform .2s,box-shadow .2s; }
    .stat-card:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,.08); }
    .stat-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:12px; }
    .stat-icon.red{background:#FDECEA} .stat-icon.yellow{background:#FEF9E7} .stat-icon.green{background:#E8F8F0} .stat-icon.blue{background:#EBF5FB}
    .stat-label { font-size:11px; font-weight:700; letter-spacing:.8px; text-transform:uppercase; color:var(--text-muted); margin-bottom:6px; }
    .stat-value { font-size:28px; font-weight:800; color:#1a1a1a; line-height:1; }

    .chart-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:16px; }
    .chart-card { background:white; border-radius:14px; padding:20px; border:1px solid var(--border); }
    .chart-title { font-size:14px; font-weight:700; color:#1a1a1a; margin-bottom:16px; }

    .table-card { background:white; border-radius:14px; border:1px solid var(--border); overflow:hidden; }
    .table-toolbar { display:flex; align-items:center; gap:10px; padding:14px 20px; border-bottom:1px solid var(--border); flex-wrap:wrap; }
    .table-toolbar-right { margin-left:auto; display:flex; align-items:center; gap:8px; }

    .filter-select { border:1.5px solid var(--border); border-radius:8px; padding:6px 28px 6px 12px; font-size:13px; font-weight:600; color:#374151; cursor:pointer; background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 10px center; appearance:none; -webkit-appearance:none; font-family:'Nunito',sans-serif; transition:border-color .15s; }
    .filter-select:focus { outline:none; border-color:var(--primary); }

    .search-wrap { position:relative; }
    .search-wrap input { border:1.5px solid var(--border); border-radius:8px; padding:6px 12px 6px 34px; font-size:13px; font-family:'Nunito',sans-serif; width:200px; transition:border-color .15s; color:#374151; }
    .search-wrap input:focus { outline:none; border-color:var(--primary); }
    .search-wrap i { position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#9CA3AF; font-size:14px; }

    table { width:100%; border-collapse:collapse; }
    thead tr { background:#F9FAFB; }
    th { padding:11px 16px; font-size:11px; font-weight:700; letter-spacing:.6px; text-transform:uppercase; color:var(--text-muted); text-align:left; border-bottom:1px solid var(--border); white-space:nowrap; }
    td { padding:13px 16px; font-size:13.5px; color:#1a1a1a; border-bottom:1px solid var(--border); vertical-align:middle; }
    tbody tr { transition:background .12s; }
    tbody tr:hover { background:#F9FAFB; }
    tbody tr:last-child td { border-bottom:none; }

    .kode-link { color:var(--primary); font-weight:700; text-decoration:none; font-size:13px; }
    .kode-link:hover { text-decoration:underline; }

    .badge-baik      { background:#DCFCE7; color:#166534; padding:3px 10px; border-radius:20px; font-size:11.5px; font-weight:700; }
    .badge-perbaikan { background:#FEF3C7; color:#92400E; padding:3px 10px; border-radius:20px; font-size:11.5px; font-weight:700; }
    .badge-rusak     { background:#FEE2E2; color:#991B1B; padding:3px 10px; border-radius:20px; font-size:11.5px; font-weight:700; }
    .badge-status    { padding:4px 10px; border-radius:20px; font-size:11.5px; font-weight:700; }
    .badge-warning   { background:#FEF9C3; color:#854D0E; padding:4px 10px; border-radius:20px; font-size:11.5px; font-weight:700; }
    .badge-proses    { background:#DBEAFE; color:#1E40AF; padding:4px 10px; border-radius:20px; font-size:11.5px; font-weight:700; }

    .action-btns { display:flex; align-items:center; gap:6px; }
    .btn-icon { width:30px; height:30px; border-radius:7px; border:none; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:background .15s,color .15s; text-decoration:none; font-size:14px; }
    .btn-view  { background:#EBF5FB; color:#2980B9; } .btn-view:hover  { background:#2980B9; color:white; }
    .btn-edit  { background:#FEF9E7; color:#D68910; } .btn-edit:hover  { background:#D68910; color:white; }
    .btn-delete{ background:#FDECEA; color:#C0392B; } .btn-delete:hover{ background:#C0392B; color:white; }

    .btn-primary-custom { background:var(--primary); color:white; border:none; border-radius:9px; padding:9px 18px; font-size:13.5px; font-weight:700; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:7px; transition:background .15s; font-family:'Nunito',sans-serif; }
    .btn-primary-custom:hover { background:var(--primary-dark); color:white; }
    .btn-outline-custom { border:1.5px solid var(--border); background:white; color:#555; border-radius:9px; padding:7px 14px; font-size:12.5px; font-weight:700; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:border-color .15s,color .15s; font-family:'Nunito',sans-serif; }
    .btn-outline-custom:hover { border-color:var(--primary); color:var(--primary); }
    .btn-sm-custom { padding:5px 12px !important; font-size:12px !important; }

    .pagination-wrap { display:flex; align-items:center; justify-content:space-between; padding:14px 20px; border-top:1px solid var(--border); }
    .pagination-info { font-size:13px; color:var(--text-muted); }
    .pagination-btns { display:flex; align-items:center; gap:4px; }
    .page-btn { min-width:32px; height:32px; border-radius:7px; border:1.5px solid var(--border); background:white; color:#374151; font-size:13px; font-weight:600; cursor:pointer; display:flex; align-items:center; justify-content:center; text-decoration:none; transition:all .15s; font-family:'Nunito',sans-serif; padding:0 8px; }
    .page-btn:hover { border-color:var(--primary); color:var(--primary); }
    .page-btn.active { background:var(--primary); border-color:var(--primary); color:white; }
    .page-btn.disabled { opacity:.4; pointer-events:none; }

    .form-card { background:white; border-radius:14px; border:1px solid var(--border); padding:28px; }
    .form-section-title { font-size:14px; font-weight:800; color:#1a1a1a; margin-bottom:16px; padding-bottom:10px; border-bottom:1px solid var(--border); }
    .form-label { font-size:13px; font-weight:700; color:#374151; margin-bottom:5px; }
    .form-control, .form-select { border:1.5px solid var(--border); border-radius:9px; padding:9px 14px; font-size:13.5px; font-family:'Nunito',sans-serif; color:#1a1a1a; transition:border-color .15s,box-shadow .15s; }
    .form-control:focus, .form-select:focus { border-color:var(--primary); box-shadow:0 0 0 3px rgba(192,57,43,.1); outline:none; }
    .form-control::placeholder { color:rgba(100,100,100,.4); }

    .detail-row { display:flex; padding:12px 0; border-bottom:1px solid var(--border); }
    .detail-row:last-child { border-bottom:none; }
    .detail-label { width:180px; flex-shrink:0; font-size:13px; font-weight:700; color:var(--text-muted); }
    .detail-value { font-size:13.5px; color:#1a1a1a; font-weight:600; }

    @keyframes fadeInUp { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }
    .anim { opacity:0; animation:fadeInUp .4s ease forwards; }
    .anim-1{animation-delay:.05s} .anim-2{animation-delay:.12s} .anim-3{animation-delay:.19s}
    .anim-4{animation-delay:.26s} .anim-5{animation-delay:.33s} .anim-6{animation-delay:.40s}

    /* ── TOAST ── */
    .toast-container { position:fixed; top:70px; right:24px; z-index:9999; display:flex; flex-direction:column; gap:10px; }
    .toast-notif { display:flex; align-items:flex-start; gap:12px; min-width:300px; max-width:380px; background:white; border-radius:14px; padding:14px 16px; box-shadow:0 8px 32px rgba(0,0,0,.14); border-left:4px solid #ccc; animation:slideInRight .3s cubic-bezier(.34,1.56,.64,1); position:relative; overflow:hidden; }
    .toast-notif.hiding { animation:slideOutRight .25s ease forwards; }
    .toast-notif.success { border-left-color:#22C55E; } .toast-notif.error { border-left-color:#EF4444; }
    .toast-notif.warning { border-left-color:#F59E0B; } .toast-notif.info  { border-left-color:#3B82F6; }
    .toast-icon { width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:17px; }
    .toast-notif.success .toast-icon { background:#DCFCE7; color:#16A34A; }
    .toast-notif.error   .toast-icon { background:#FEE2E2; color:#DC2626; }
    .toast-notif.warning .toast-icon { background:#FEF3C7; color:#D97706; }
    .toast-notif.info    .toast-icon { background:#DBEAFE; color:#2563EB; }
    .toast-body { flex:1; }
    .toast-title { font-size:13.5px; font-weight:800; color:#1a1a1a; margin-bottom:2px; }
    .toast-msg   { font-size:12.5px; color:#6B7280; line-height:1.4; }
    .toast-close { background:none; border:none; color:#9CA3AF; cursor:pointer; font-size:16px; padding:0; line-height:1; align-self:flex-start; }
    .toast-close:hover { color:#374151; }
    .toast-progress { position:absolute; bottom:0; left:0; height:3px; border-radius:0 0 0 14px; animation:toastProgress linear forwards; }
    .toast-notif.success .toast-progress { background:#22C55E; } .toast-notif.error   .toast-progress { background:#EF4444; }
    .toast-notif.warning .toast-progress { background:#F59E0B; } .toast-notif.info    .toast-progress { background:#3B82F6; }
    @keyframes slideInRight  { from{opacity:0;transform:translateX(120%)} to{opacity:1;transform:translateX(0)} }
    @keyframes slideOutRight { from{opacity:1;transform:translateX(0)} to{opacity:0;transform:translateX(120%)} }
    @keyframes toastProgress { from{width:100%} to{width:0%} }

    /* ── CONFIRM MODAL ── */
    .confirm-overlay { position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:10000; display:flex; align-items:center; justify-content:center; animation:fadeIn .2s ease; backdrop-filter:blur(4px); }
    .confirm-overlay.hidden { display:none; }
    .confirm-box { background:white; border-radius:20px; padding:32px 28px 24px; width:100%; max-width:400px; box-shadow:0 20px 60px rgba(0,0,0,.2); animation:popIn .25s cubic-bezier(.34,1.56,.64,1); text-align:center; }
    @keyframes fadeIn { from{opacity:0} to{opacity:1} }
    @keyframes popIn  { from{opacity:0;transform:scale(.85)} to{opacity:1;transform:scale(1)} }
    .confirm-icon-wrap { width:64px; height:64px; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:28px; }
    .confirm-icon-wrap.danger  { background:#FEE2E2; color:#DC2626; } .confirm-icon-wrap.warning { background:#FEF3C7; color:#D97706; }
    .confirm-icon-wrap.info    { background:#DBEAFE; color:#2563EB; } .confirm-icon-wrap.success { background:#DCFCE7; color:#16A34A; }
    .confirm-title { font-size:18px; font-weight:800; color:#1a1a1a; margin-bottom:8px; }
    .confirm-msg   { font-size:13.5px; color:#6B7280; line-height:1.6; margin-bottom:24px; }
    .confirm-btns  { display:flex; gap:10px; justify-content:center; }
    .confirm-btn-cancel { flex:1; padding:10px; border:1.5px solid #E5E7EB; border-radius:10px; background:white; color:#374151; font-size:14px; font-weight:700; cursor:pointer; font-family:'Nunito',sans-serif; transition:all .15s; }
    .confirm-btn-cancel:hover { border-color:#9CA3AF; }
    .confirm-btn-ok { flex:1; padding:10px; border:none; border-radius:10px; color:white; font-size:14px; font-weight:700; cursor:pointer; font-family:'Nunito',sans-serif; transition:opacity .15s; }
    .confirm-btn-ok.danger  { background:linear-gradient(135deg,#DC2626,#EF4444); box-shadow:0 4px 14px rgba(220,38,38,.3); }
    .confirm-btn-ok.warning { background:linear-gradient(135deg,#D97706,#F59E0B); box-shadow:0 4px 14px rgba(217,119,6,.3); }
    .confirm-btn-ok.info    { background:linear-gradient(135deg,#2563EB,#3B82F6); box-shadow:0 4px 14px rgba(37,99,235,.3); }
    .confirm-btn-ok.success { background:linear-gradient(135deg,#16A34A,#22C55E); box-shadow:0 4px 14px rgba(22,163,74,.3); }
    .confirm-btn-ok:hover { opacity:.88; }

    /* ── SCHOOL MODAL ── */
    .school-modal-overlay { position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:9999; display:none; align-items:center; justify-content:center; backdrop-filter:blur(4px); }
    .school-modal-overlay.open { display:flex; }
    .school-modal { background:white; border-radius:20px; width:100%; max-width:380px; margin:16px; box-shadow:0 20px 60px rgba(0,0,0,.2); overflow:hidden; animation:popIn .25s cubic-bezier(.34,1.56,.64,1); }
    .school-modal-header { background:linear-gradient(135deg,#1B2E4A,#2E5090); padding:24px; text-align:center; position:relative; }
    .school-modal-header .close-btn { position:absolute; top:12px; right:12px; background:rgba(255,255,255,.15); border:none; color:white; width:28px; height:28px; border-radius:50%; font-size:14px; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:background .15s; }
    .school-modal-header .close-btn:hover { background:rgba(255,255,255,.25); }
    .school-modal-logo { width:72px; height:72px; border-radius:50%; object-fit:cover; border:3px solid rgba(255,255,255,.3); margin-bottom:12px; }
    .school-modal-logo-placeholder { width:72px; height:72px; border-radius:50%; background:rgba(255,255,255,.15); display:flex; align-items:center; justify-content:center; margin:0 auto 12px; font-size:22px; font-weight:800; color:white; border:3px solid rgba(255,255,255,.3); }
    .school-modal-name { font-size:15px; font-weight:800; color:white; line-height:1.3; }
    .school-modal-short { font-size:12px; color:rgba(255,255,255,.7); margin-top:3px; }
    .school-modal-body { padding:20px; }
    .school-modal-desc { font-size:13px; color:#6B7280; line-height:1.7; margin-bottom:14px; text-align:justify; }
    .school-modal-info { display:flex; flex-direction:column; gap:8px; border-top:1px solid #EAECF0; padding-top:14px; margin-bottom:16px; }
    .school-modal-info-row { display:flex; align-items:center; gap:10px; font-size:12.5px; color:#6B7280; }
    .school-modal-info-row i { color:#C0392B; width:16px; flex-shrink:0; }
    .school-modal-edit { display:flex; align-items:center; justify-content:center; gap:8px; padding:10px; border-radius:10px; background:#FDECEA; color:#C0392B; font-size:13px; font-weight:700; text-decoration:none; transition:background .15s; }
    .school-modal-edit:hover { background:#FECACA; color:#C0392B; }

    /* Dark mode school modal */
    [data-theme="dark"] .school-modal { background:#1E293B; }
    [data-theme="dark"] .school-modal-desc { color:#94A3B8; }
    [data-theme="dark"] .school-modal-info { border-top-color:#2D3748; }
    [data-theme="dark"] .school-modal-info-row { color:#94A3B8; }
    [data-theme="dark"] .school-modal-edit { background:rgba(192,57,43,.15); }
    [data-theme="dark"] .school-modal-edit:hover { background:rgba(192,57,43,.25); }

    /* ── RESPONSIVE MOBILE ── */
    .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:199; backdrop-filter:blur(2px); }
    .sidebar-overlay.show { display:block; }
    .btn-hamburger { display:none; width:38px; height:38px; border-radius:8px; background:var(--bg-page); border:none; align-items:center; justify-content:center; color:#6B7280; font-size:20px; cursor:pointer; transition:background .15s; flex-shrink:0; }
    .btn-hamburger:hover { background:#EAECF0; }

    /* ── THEME TOGGLE BUTTON ── */
    .btn-theme-toggle { width:38px; height:38px; border-radius:50%; background:var(--bg-page); border:none; display:flex; align-items:center; justify-content:center; color:#6B7280; font-size:17px; cursor:pointer; transition:background .15s,color .15s,transform .2s; }
    .btn-theme-toggle:hover { background:#EAECF0; color:#1a1a1a; transform:rotate(20deg); }

    /* ── DARK MODE ── */
    [data-theme="dark"] { --border:#2D3748; --text-muted:#718096; --bg-page:#0F172A; }
    [data-theme="dark"] body                     { background:#0F172A; color:#E2E8F0; }
    [data-theme="dark"] .topbar                  { background:#1E293B; border-bottom-color:#2D3748; }
    [data-theme="dark"] .topbar-title            { color:#94A3B8; }
    [data-theme="dark"] .topbar-bell-btn         { background:#0F172A; color:#94A3B8; }
    [data-theme="dark"] .topbar-bell-btn:hover   { background:#2D3748; }
    [data-theme="dark"] .btn-theme-toggle        { background:#0F172A; color:#94A3B8; }
    [data-theme="dark"] .btn-theme-toggle:hover  { background:#2D3748; color:#E2E8F0; }
    [data-theme="dark"] .btn-hamburger           { background:#0F172A; color:#94A3B8; }
    [data-theme="dark"] .topbar-user-name        { color:#E2E8F0; }
    [data-theme="dark"] .main-content            { background:#0F172A; }
    [data-theme="dark"] .stat-card,
    [data-theme="dark"] .chart-card,
    [data-theme="dark"] .form-card,
    [data-theme="dark"] .table-card,
    [data-theme="dark"] .notif-dropdown          { background:#1E293B; border-color:#2D3748; }
    [data-theme="dark"] .stat-value,
    [data-theme="dark"] .chart-title,
    [data-theme="dark"] .page-title,
    [data-theme="dark"] .form-section-title,
    [data-theme="dark"] .notif-title,
    [data-theme="dark"] .notif-header,
    [data-theme="dark"] .confirm-title,
    [data-theme="dark"] .detail-value            { color:#E2E8F0; }
    [data-theme="dark"] .page-subtitle           { color:#64748B; }
    [data-theme="dark"] thead tr                 { background:#162032; }
    [data-theme="dark"] th                       { color:#94A3B8; border-bottom-color:#2D3748; }
    [data-theme="dark"] td                       { color:#CBD5E1; border-bottom-color:#2D3748; }
    [data-theme="dark"] tbody tr:hover           { background:#162032; }
    [data-theme="dark"] .form-control,
    [data-theme="dark"] .form-select             { background:#0F172A; border-color:#2D3748; color:#E2E8F0; }
    [data-theme="dark"] .form-control:focus,
    [data-theme="dark"] .form-select:focus       { background:#0F172A; border-color:#C0392B; }
    [data-theme="dark"] .form-control::placeholder { color:rgba(200,200,200,.25); }
    [data-theme="dark"] .filter-select           { background:#0F172A; border-color:#2D3748; color:#CBD5E1; }
    [data-theme="dark"] .search-wrap input       { background:#0F172A; border-color:#2D3748; color:#E2E8F0; }
    [data-theme="dark"] .btn-outline-custom      { background:#1E293B; border-color:#2D3748; color:#94A3B8; }
    [data-theme="dark"] .btn-outline-custom:hover{ border-color:#C0392B; color:#C0392B; }
    [data-theme="dark"] .detail-row              { border-bottom-color:#2D3748; }
    [data-theme="dark"] .detail-label            { color:#64748B; }
    [data-theme="dark"] .notif-item:hover        { background:#162032; }
    [data-theme="dark"] .notif-item              { border-bottom-color:#1E293B; }
    [data-theme="dark"] .notif-sub               { color:#64748B; }
    [data-theme="dark"] .confirm-box             { background:#1E293B; }
    [data-theme="dark"] .confirm-msg             { color:#94A3B8; }
    [data-theme="dark"] .confirm-btn-cancel      { background:#0F172A; border-color:#2D3748; color:#94A3B8; }
    [data-theme="dark"] .toast-notif             { background:#1E293B; }
    [data-theme="dark"] .toast-title             { color:#E2E8F0; }
    [data-theme="dark"] .toast-msg               { color:#94A3B8; }
    [data-theme="dark"] .pagination-wrap         { border-top-color:#2D3748; }
    [data-theme="dark"] .page-btn                { background:#0F172A; border-color:#2D3748; color:#94A3B8; }
    [data-theme="dark"] .page-btn:hover          { border-color:#C0392B; color:#C0392B; }
    [data-theme="dark"] .page-btn.active         { background:#C0392B; border-color:#C0392B; color:white; }
    [data-theme="dark"] .table-toolbar           { border-bottom-color:#2D3748; }
    [data-theme="dark"] .kode-link               { color:#F87171; }
    [data-theme="dark"] .form-label              { color:#94A3B8; }
    [data-theme="dark"] .notif-badge             { border-color:#1E293B; }

    @media (max-width: 768px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.open { transform: translateX(0); }
      .main-content { margin-left:0 !important; padding:16px; }
      .topbar { left:0 !important; padding:0 12px; }
      .topbar-title { display:none; }
      .btn-hamburger { display:flex; }
      .topbar-user-info { display:none; }
      .stat-grid { grid-template-columns:repeat(2,1fr) !important; gap:10px; margin-top:14px; }
      .stat-card { padding:14px; }
      .stat-value { font-size:22px; }
      .stat-icon { width:34px; height:34px; }
      .chart-grid { grid-template-columns:1fr !important; gap:12px; }
      .table-card { overflow-x:auto; }
      .table-card table { min-width:550px; }
      .table-toolbar { flex-wrap:wrap; gap:8px; padding:10px 12px; }
      .table-toolbar-right { margin-left:0; width:100%; flex-wrap:wrap; gap:6px; }
      .search-wrap { flex:1; }
      .search-wrap input { width:100%; }
      .form-card { padding:16px; }
      .page-header { flex-direction:column; gap:10px; align-items:flex-start !important; }
      .page-title { font-size:18px; }
      .detail-label { width:120px; font-size:12px; }
      .detail-value { font-size:13px; }
      .notif-dropdown { width:calc(100vw - 24px); right:12px; }
      .toast-notif { min-width:calc(100vw - 48px); max-width:calc(100vw - 48px); }
      .toast-container { right:12px; left:12px; }
      .pagination-wrap { flex-direction:column; gap:8px; align-items:flex-start; }
      .row > [class*="col-lg"], .row > [class*="col-md"] { width:100% !important; max-width:100% !important; }
      .confirm-box { margin:16px; width:calc(100% - 32px); padding:24px 20px 18px; }
    }
    @media (max-width: 480px) {
      .stat-grid { grid-template-columns:repeat(2,1fr) !important; }
      .stat-value { font-size:20px; }
      .page-title { font-size:16px; }
      .topbar-avatar { width:32px; height:32px; font-size:12px; }
    }
  </style>
  @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

@php
  $notifList      = collect();
  $kategoriBarang = \App\Models\Kategori::orderBy('nama_kategori')->get();
  $schoolSetting  = \App\Models\SchoolSetting::get();

  $logoUrl = $schoolSetting->logo
    ? (str_starts_with($schoolSetting->logo, 'img/')
        ? asset($schoolSetting->logo)
        : \Illuminate\Support\Facades\Storage::url($schoolSetting->logo))
    : asset('img/Logo SRMP 3.png');

  if (auth()->check()) {
    $role = auth()->user()->role;

    if ($role === 'petugas_sarpras') {
      $notifLaporan = \App\Models\LaporanKerusakan::with('barang')
        ->where('status', 'menunggu')->latest()->take(5)->get()
        ->map(fn($l) => ['icon' => 'bi-exclamation-triangle', 'icon_class' => '', 'title' => 'Laporan Kerusakan Baru', 'sub' => ($l->barang->nama_barang ?? '-') . ' • ' . $l->created_at->diffForHumans()]);

      $notifPeminjaman = \App\Models\PeminjamanBarang::with('peminjam')
        ->where('status', 'menunggu')->latest()->take(5)->get()
        ->map(fn($p) => ['icon' => 'bi-bag-check', 'icon_class' => '', 'title' => 'Peminjaman Baru: ' . $p->nama_kegiatan, 'sub' => ($p->peminjam->name ?? '-') . ' • ' . $p->created_at->diffForHumans()]);

      $jatuhTempoList = \App\Models\PeminjamanBarang::with('peminjam')
        ->where('status', 'disetujui')
        ->whereDate('tanggal_kembali', \Carbon\Carbon::tomorrow())
        ->latest()->get()
        ->map(fn($p) => ['icon' => 'bi-clock-history', 'icon_class' => 'yellow', 'title' => 'Jatuh Tempo Besok: ' . $p->nama_kegiatan, 'sub' => 'Peminjam: ' . ($p->peminjam->name ?? '-') . ' • Segera tandai selesai']);

      $notifList = $notifLaporan->concat($notifPeminjaman)->concat($jatuhTempoList)->values();

    } elseif ($role === 'guru') {
      $notifLaporan = \App\Models\LaporanKerusakan::with('barang')
        ->where('pelapor_id', auth()->id())->whereIn('status', ['diproses', 'selesai', 'ditolak'])->latest()->take(5)->get()
        ->map(fn($l) => ['icon' => 'bi-info-circle', 'icon_class' => '', 'title' => 'Update Laporan: ' . ($l->barang->nama_barang ?? '-'), 'sub' => ucfirst($l->status) . ' • ' . $l->updated_at->diffForHumans()]);

      $notifPeminjaman = \App\Models\PeminjamanBarang::where('peminjam_id', auth()->id())
        ->whereIn('status', ['disetujui', 'ditolak', 'selesai'])->latest()->take(5)->get()
        ->map(fn($p) => ['icon' => 'bi-bag-check', 'icon_class' => '', 'title' => 'Peminjaman ' . ucfirst($p->status) . ': ' . $p->nama_kegiatan, 'sub' => $p->updated_at->diffForHumans()]);

      $notifList = $notifLaporan->concat($notifPeminjaman)->values();

    } elseif ($role === 'wakil_kepala') {
      $notifLaporan = \App\Models\LaporanKerusakan::with('barang')
        ->where('status', 'menunggu')->latest()->take(5)->get()
        ->map(fn($l) => ['icon' => 'bi-check2-circle', 'icon_class' => '', 'title' => 'Menunggu Konfirmasi Laporan', 'sub' => ($l->barang->nama_barang ?? '-') . ' • ' . $l->created_at->diffForHumans()]);

      $notifPeminjaman = \App\Models\PeminjamanBarang::with('peminjam')
        ->where('status', 'menunggu')->latest()->take(5)->get()
        ->map(fn($p) => ['icon' => 'bi-bag-check', 'icon_class' => '', 'title' => 'Peminjaman Menunggu: ' . $p->nama_kegiatan, 'sub' => ($p->peminjam->name ?? '-') . ' • ' . $p->created_at->diffForHumans()]);

      $notifList = $notifLaporan->concat($notifPeminjaman)->values();
    }
  }
@endphp

<div class="toast-container" id="toastContainer"></div>

<div class="confirm-overlay hidden" id="confirmOverlay">
  <div class="confirm-box">
    <div class="confirm-icon-wrap danger" id="confirmIconWrap"><i class="bi bi-exclamation-triangle-fill" id="confirmIcon"></i></div>
    <div class="confirm-title" id="confirmTitle">Konfirmasi</div>
    <div class="confirm-msg" id="confirmMsg">Apakah kamu yakin?</div>
    <div class="confirm-btns">
      <button class="confirm-btn-cancel" id="confirmCancel">Batal</button>
      <button class="confirm-btn-ok danger" id="confirmOk">Ya, Lanjutkan</button>
    </div>
  </div>
</div>

{{-- School Info Modal --}}
<div class="school-modal-overlay" id="schoolModal">
  <div class="school-modal">
    <div class="school-modal-header">
      <button class="close-btn" onclick="closeSchoolModal()"><i class="bi bi-x"></i></button>
      <img src="{{ $logoUrl }}" alt="Logo" class="school-modal-logo">
      <div class="school-modal-name">{{ $schoolSetting->nama_sekolah }}</div>
      @if($schoolSetting->singkatan)
        <div class="school-modal-short">{{ $schoolSetting->singkatan }}</div>
      @endif
    </div>
    <div class="school-modal-body">
      @if($schoolSetting->deskripsi && $schoolSetting->deskripsi !== '-')
        <p class="school-modal-desc">{{ $schoolSetting->deskripsi }}</p>
      @endif
      <div class="school-modal-info">
        @if($schoolSetting->alamat)
          <div class="school-modal-info-row">
            <i class="bi bi-geo-alt-fill"></i>{{ $schoolSetting->alamat }}
          </div>
        @endif
        @if($schoolSetting->email)
          <div class="school-modal-info-row">
            <i class="bi bi-envelope-fill"></i>{{ $schoolSetting->email }}
          </div>
        @endif
        @if($schoolSetting->telepon && $schoolSetting->telepon !== '-')
          <div class="school-modal-info-row">
            <i class="bi bi-telephone-fill"></i>{{ $schoolSetting->telepon }}
          </div>
        @endif
      </div>
      @if(auth()->user()->role === 'petugas_sarpras')
        <a href="{{ route('school-setting.edit') }}" class="school-modal-edit">
          <i class="bi bi-pencil-fill"></i> Edit Informasi Sekolah
        </a>
      @endif
    </div>
  </div>
</div>

@if(session('success'))<script>document.addEventListener('DOMContentLoaded',()=>showToast('success','Berhasil!',@json(session('success'))));</script>@endif
@if(session('error'))<script>document.addEventListener('DOMContentLoaded',()=>showToast('error','Gagal!',@json(session('error'))));</script>@endif
@if(session('warning'))<script>document.addEventListener('DOMContentLoaded',()=>showToast('warning','Perhatian!',@json(session('warning'))));</script>@endif

<aside class="sidebar" id="sidebar">
  {{-- Brand / Logo — klik untuk popup info sekolah --}}
  <div class="sidebar-brand" id="schoolBrandBtn">
    <img src="{{ $logoUrl }}" alt="Logo">
    <div class="sidebar-brand-text">
      {{ $schoolSetting->singkatan ?? 'SRMP 3 Pekanbaru' }}
    </div>
    <i class="bi bi-info-circle sidebar-brand-info"></i>
  </div>

  <nav><ul class="p-0 m-0">
    <li class="sidebar-category">Utama</li>
    <li class="nav-item">
      <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
      </a>
    </li>
    <li class="sidebar-category">Barang & Ruangan</li>
    <li class="nav-item">
      <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#menuBarang" role="button" aria-expanded="{{ request()->routeIs('barang.*') ? 'true' : 'false' }}">
        <i class="bi bi-box-seam"></i> Data Barang Sarpras <i class="bi bi-chevron-down sub-arrow"></i>
      </a>
      <div class="collapse {{ request()->routeIs('barang.*') ? 'show' : '' }}" id="menuBarang">
        <ul class="sub-menu">
          @php
            $mitraConfig = [
              'biro umum' => ['icon' => 'bi-bank2',           'color' => '#3B82F6', 'label' => 'Biro Umum'],
              'pusdiklat' => ['icon' => 'bi-mortarboard-fill', 'color' => '#10B981', 'label' => 'Pusdiklat'],
              'pu'        => ['icon' => 'bi-cone-striped',     'color' => '#F59E0B', 'label' => 'PU'],
              'kemensos'  => ['icon' => 'bi-people-fill',      'color' => '#8B5CF6', 'label' => 'Kemensos'],
            ];
          @endphp
          @foreach($kategoriBarang as $kat)
            @php
              $key = strtolower(trim($kat->nama_kategori));
              $cfg = $mitraConfig[$key] ?? ['icon' => 'bi-building-check', 'color' => '#6B7280', 'label' => $kat->nama_kategori];
              $isActive = request('kategori') == $kat->id;
            @endphp
            <li class="nav-item">
              <a href="{{ route('barang.index', ['kategori' => $kat->id]) }}" class="nav-link {{ $isActive ? 'active' : '' }}">
                <i class="bi {{ $cfg['icon'] }}" style="color:{{ $isActive ? 'white' : $cfg['color'] }}"></i>
                {{ $cfg['label'] }}
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </li>
    <li class="nav-item">
      <a href="{{ route('ruangan.index') }}" class="nav-link {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i> Data Ruangan
      </a>
    </li>
    @if(auth()->user()->role === 'petugas_sarpras')
      <li class="nav-item">
        <a href="{{ route('pengadaan.index') }}" class="nav-link {{ request()->routeIs('pengadaan.*') ? 'active' : '' }}">
          <i class="bi bi-cart-plus"></i> Pengadaan
        </a>
      </li>
    @endif
    <li class="sidebar-category">Peminjaman</li>
    @if(auth()->user()->role === 'guru')
      <li class="nav-item">
        <a href="{{ route('peminjaman-barang.index') }}" class="nav-link {{ request()->routeIs('peminjaman-barang.*') ? 'active' : '' }}">
          <i class="bi bi-bag-check"></i> Peminjaman Barang
        </a>
      </li>
    @else
      <li class="nav-item">
        <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
          <i class="bi bi-bag-check"></i> Peminjaman Barang
        </a>
      </li>
    @endif
    <li class="sidebar-category">Laporan & Jadwal</li>
    @if(auth()->user()->role === 'petugas_sarpras')
      <li class="nav-item">
        <a href="{{ route('laporan-kerusakan.index') }}" class="nav-link {{ request()->routeIs('laporan-kerusakan.*') ? 'active' : '' }}">
          <i class="bi bi-exclamation-triangle"></i> Laporan Kerusakan
        </a>
      </li>
    @endif
    @if(auth()->user()->role === 'guru')
      <li class="nav-item">
        <a href="{{ route('pengajuan-laporan.index') }}" class="nav-link {{ request()->routeIs('pengajuan-laporan.*') ? 'active' : '' }}">
          <i class="bi bi-exclamation-triangle"></i> Laporan Kerusakan
        </a>
      </li>
    @endif
    @if(auth()->user()->role === 'wakil_kepala')
      <li class="nav-item">
        <a href="{{ route('konfirmasi-laporan.index') }}" class="nav-link {{ request()->routeIs('konfirmasi-laporan.*') ? 'active' : '' }}">
          <i class="bi bi-check2-circle"></i> Konfirmasi Laporan
        </a>
      </li>
    @endif
    @if(in_array(auth()->user()->role, ['petugas_sarpras', 'wakil_kepala']))
      <li class="sidebar-category">Rekap & Export</li>
      <li class="nav-item">
        @if(auth()->user()->role === 'wakil_kepala')
          <a href="{{ route('laporan-sarpras.index') }}" class="nav-link {{ request()->routeIs('laporan-sarpras.*') ? 'active' : '' }}">
        @else
          <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        @endif
          <i class="bi bi-file-earmark-bar-graph"></i> Laporan & Export
        </a>
      </li>
    @endif
    @if(auth()->user()->role === 'petugas_sarpras')
      <li class="sidebar-category">Administrasi</li>
      <li class="nav-item">
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
          <i class="bi bi-people"></i> Kelola Pengguna
        </a>
      </li>
    @endif
  </ul></nav>
  <div class="sidebar-footer">
    <form method="POST" action="{{ route('logout') }}">@csrf
      <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start" 
        style="cursor:pointer;color:#C0392B"
        data-confirm="Kamu akan keluar dari sistem. Sampai jumpa!"
        data-confirm-type="warning" data-confirm-title="Keluar dari Sistem?" data-confirm-ok="Ya, Keluar">
        <i class="bi bi-box-arrow-left"></i> Logout
      </button>
    </form>
  </div>
</aside>

<header class="topbar">
  <div style="display:flex;align-items:center;gap:10px">
    <button class="btn-hamburger" id="btnHamburger" type="button"><i class="bi bi-list"></i></button>
    <span class="topbar-title">Sistem Informasi Sarana &amp; Prasarana SRMP 3 Pekanbaru</span>
  </div>
  <div class="topbar-right">
    <button class="btn-theme-toggle" id="btnTheme" type="button" title="Ganti tema">
      <i class="bi bi-moon-fill" id="themeIcon"></i>
    </button>
    <button class="topbar-bell-btn" id="bellBtn" type="button">
      <i class="bi bi-bell"></i>
      @if($notifList->count() > 0)
        <span class="notif-badge">{{ $notifList->count() > 9 ? '9+' : $notifList->count() }}</span>
      @endif
    </button>
    <div class="notif-dropdown" id="notifDropdown">
      <div class="notif-header">
        <i class="bi bi-bell-fill me-2" style="color:#C0392B"></i>Notifikasi
        @if($notifList->count() > 0)
          <span class="badge ms-1" style="background:#FDECEA;color:#C0392B;font-size:11px">{{ $notifList->count() }} baru</span>
        @endif
      </div>
      @forelse($notifList as $n)
        <div class="notif-item">
          <div class="notif-icon {{ $n['icon_class'] ?? '' }}"><i class="bi {{ $n['icon'] }}"></i></div>
          <div>
            <div class="notif-title">{{ $n['title'] }}</div>
            <div class="notif-sub">{{ $n['sub'] }}</div>
          </div>
        </div>
      @empty
        <div class="notif-empty">
          <i class="bi bi-bell-slash"></i>
          Tidak ada informasi yang diumumkan
        </div>
      @endforelse
    </div>
    <div class="topbar-user">
      <div class="topbar-user-info">
        <div class="topbar-user-name">{{ auth()->user()->name }}</div>
        <div class="topbar-user-role">
          @php
            $roles = ['petugas_sarpras' => 'Petugas Sarpras', 'guru' => 'Guru / Wali Asrama', 'wakil_kepala' => 'Wakil Kepala'];
            echo $roles[auth()->user()->role] ?? auth()->user()->role;
          @endphp
        </div>
      </div>
      <div class="topbar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
    </div>
  </div>
</header>

<main class="main-content">@yield('content')</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // ── THEME TOGGLE ──────────────────────────────────────────────
  const btnTheme  = document.getElementById('btnTheme');
  const themeIcon = document.getElementById('themeIcon');
  function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    themeIcon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    localStorage.setItem('sarpras-theme', theme);
  }
  applyTheme(localStorage.getItem('sarpras-theme') || 'light');
  btnTheme.addEventListener('click', () => {
    applyTheme(document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
  });

  // ── SCHOOL INFO MODAL ─────────────────────────────────────────
  const schoolModal     = document.getElementById('schoolModal');
  const schoolBrandBtn  = document.getElementById('schoolBrandBtn');
  function openSchoolModal()  { schoolModal.classList.add('open'); }
  function closeSchoolModal() { schoolModal.classList.remove('open'); }
  schoolBrandBtn.addEventListener('click', openSchoolModal);
  schoolModal.addEventListener('click', e => { if (e.target === schoolModal) closeSchoolModal(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSchoolModal(); });

  // ── SIDEBAR MOBILE ────────────────────────────────────────────
  const sidebar   = document.getElementById('sidebar');
  const overlay   = document.getElementById('sidebarOverlay');
  const hamburger = document.getElementById('btnHamburger');
  function openSidebar()  { sidebar.classList.add('open'); overlay.classList.add('show'); document.body.style.overflow='hidden'; }
  function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('show'); document.body.style.overflow=''; }
  if (hamburger) hamburger.addEventListener('click', openSidebar);
  if (overlay)   overlay.addEventListener('click', closeSidebar);
  document.querySelectorAll('.sidebar .nav-link:not([data-bs-toggle])').forEach(link => {
    link.addEventListener('click', () => { if (window.innerWidth <= 768) closeSidebar(); });
  });

  // ── BELL NOTIF ────────────────────────────────────────────────
  const bell = document.getElementById('bellBtn');
  const dd   = document.getElementById('notifDropdown');
  if (bell) { bell.addEventListener('click', e => { e.stopPropagation(); dd.classList.toggle('open'); }); }
  document.addEventListener('click', () => dd && dd.classList.remove('open'));
  dd && dd.addEventListener('click', e => e.stopPropagation());

  // ── TOAST ─────────────────────────────────────────────────────
  const toastIcons  = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', warning:'bi-exclamation-triangle-fill', info:'bi-info-circle-fill' };
  const toastTitles = { success:'Berhasil!', error:'Gagal!', warning:'Perhatian!', info:'Info' };
  function showToast(type='success', title='', msg='', duration=4000) {
    const container = document.getElementById('toastContainer');
    const t = document.createElement('div');
    t.className = `toast-notif ${type}`;
    t.innerHTML = `<div class="toast-icon"><i class="bi ${toastIcons[type]||'bi-bell'}"></i></div><div class="toast-body"><div class="toast-title">${title||toastTitles[type]}</div>${msg?`<div class="toast-msg">${msg}</div>`:''}</div><button class="toast-close" onclick="dismissToast(this.parentElement)"><i class="bi bi-x"></i></button><div class="toast-progress" style="animation-duration:${duration}ms"></div>`;
    container.appendChild(t);
    setTimeout(() => dismissToast(t), duration);
  }
  function dismissToast(el) {
    if (!el || el.classList.contains('hiding')) return;
    el.classList.add('hiding');
    setTimeout(() => el.remove(), 250);
  }

  // ── CONFIRM MODAL ─────────────────────────────────────────────
  let confirmCallback = null;
  function showConfirm({ title, msg, type='danger', okText='Ya, Lanjutkan', cancelText='Batal', onOk }) {
    const icons = { danger:'bi-trash-fill', warning:'bi-exclamation-triangle-fill', info:'bi-question-circle-fill', success:'bi-check-circle-fill' };
    document.getElementById('confirmIconWrap').className = `confirm-icon-wrap ${type}`;
    document.getElementById('confirmIcon').className     = `bi ${icons[type]||'bi-question-circle-fill'}`;
    document.getElementById('confirmTitle').textContent  = title || 'Konfirmasi';
    document.getElementById('confirmMsg').textContent    = msg   || 'Apakah kamu yakin?';
    document.getElementById('confirmOk').className       = `confirm-btn-ok ${type}`;
    document.getElementById('confirmOk').textContent     = okText;
    document.getElementById('confirmCancel').textContent = cancelText;
    confirmCallback = onOk;
    document.getElementById('confirmOverlay').classList.remove('hidden');
  }
  document.getElementById('confirmOk').addEventListener('click', () => {
    document.getElementById('confirmOverlay').classList.add('hidden');
    if (typeof confirmCallback === 'function') confirmCallback();
    confirmCallback = null;
  });
  document.getElementById('confirmCancel').addEventListener('click', () => {
    document.getElementById('confirmOverlay').classList.add('hidden');
    confirmCallback = null;
  });
  document.getElementById('confirmOverlay').addEventListener('click', e => {
    if (e.target === e.currentTarget) { document.getElementById('confirmOverlay').classList.add('hidden'); confirmCallback = null; }
  });

  // ── DATA-CONFIRM HANDLER ──────────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      const form   = btn.closest('form');
      const msg    = btn.dataset.confirm;
      const type   = btn.dataset.confirmType  || 'danger';
      const title  = btn.dataset.confirmTitle || (type==='danger'?'Konfirmasi Hapus':type==='warning'?'Keluar dari Sistem?':type==='success'?'Konfirmasi Penerimaan':'Konfirmasi');
      const okText = btn.dataset.confirmOk    || (type==='danger'?'Ya, Hapus':type==='warning'?'Ya, Keluar':type==='success'?'Ya, Terima':'Ya, Lanjutkan');
      showConfirm({ title, msg, type, okText, onOk: () => form && form.submit() });
    });
  });
</script>
@stack('scripts')
</body>
</html>