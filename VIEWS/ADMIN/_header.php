<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);

$baseAdm = '/SISVOX';
$navItems = [
    'dashboard'     => ['Panel',          "$baseAdm/admin/dashboard"],
    'estadisticas'  => ['Estadísticas',   "$baseAdm/admin/estadisticas"],
    'usuarios'      => ['Usuarios',       "$baseAdm/admin/usuarios"],
    'directorio'    => ['Universidades',  "$baseAdm/admin/directorio"],
    'instituciones'  => ['Instituciones',  "$baseAdm/admin/instituciones"],
    'verificaciones' => ['Verificaciones', "$baseAdm/admin/verificaciones"],
    'becas'          => ['Becas',          "$baseAdm/admin/becas"],
    'convocatorias' => ['Convocatorias',  "$baseAdm/admin/convocatorias"],
    'anuncios'      => ['Publicaciones',  "$baseAdm/admin/anuncios"],
    'bitacora'      => ['Bitácora',       "$baseAdm/admin/bitacora"],
];
$navActivo = $navActivo ?? '';
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= adm_h($tituloPagina ?? 'Administración') ?> - SISVO</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/SISVOX/css/theme.css?v=3">
    <script>
        (function() {
            var s = localStorage.getItem('sisvo_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', s);
        })();
    </script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color:var(--bg-body); background-image:var(--bg-mesh); background-attachment:fixed; color:var(--text-primary); font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; flex-direction:column; transition: background-color 0.25s ease, color 0.25s ease; }
        .navbar { display:flex; justify-content:space-between; align-items:center; gap:20px; flex-wrap:wrap; padding:18px 40px; max-width:1400px; width:100%; margin:0 auto; border-bottom:1px solid var(--border-subtle); background: var(--bg-navbar); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); position:sticky; top:0; z-index:100; }
        .logo { font-size:22px; font-weight:700; letter-spacing:1px; color:var(--text-primary); text-decoration:none; display:inline-flex; align-items:center; gap:10px; }
        .logo-img { width:48px; height:48px; border-radius:12px; object-fit:cover; display:block; box-shadow:0 4px 12px rgba(0,0,0,0.25); }
        .logo span { color:var(--primary-500); }
        .logo small { font-size:11px; color:var(--text-muted); margin-left:4px; font-weight:500; letter-spacing:0; }
        .nav-links { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
        .nav-links a { color:var(--text-muted); text-decoration:none; font-size:13.5px; font-weight:500; padding:6px 12px; border-radius:999px; transition: color 0.2s, background-color 0.2s; }
        .nav-links a:hover { color:var(--text-primary); background:var(--bg-input); }
        .nav-links a.active { color:var(--primary-400); background:var(--primary-soft); font-weight:700; }
        .nav-links a.logout { color:var(--accent-rose); font-weight:600; }
        main { flex:1; max-width:1440px; width:100%; margin:0 auto; padding:32px 24px; }
        .page-head { display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:14px; margin-bottom:22px; }
        .page-head .sub { margin-bottom:0; }
        h1 { font-size:26px; margin-bottom:6px; color:var(--text-primary); letter-spacing:-0.3px; }
        .sub { color:var(--text-muted); font-size:14px; margin-bottom:25px; }
        .card { background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:18px; padding:24px; margin-bottom:24px; box-shadow: var(--shadow-card); }
        .card h3 { font-size:16px; margin-bottom:14px; color:var(--text-primary); }
        .stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; margin-bottom:24px; }
        .stat { background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:16px; padding:20px; text-decoration:none; color:var(--text-primary); display:block; box-shadow: var(--shadow-card); transition: transform 0.2s, border-color 0.2s; }
        .stat:hover { border-color:var(--primary-500); transform: translateY(-2px); }
        .stat b { font-size:30px; display:block; }
        .stat span { color:var(--text-muted); font-size:13px; }
        .stat.warn b { color:var(--accent-amber); } .stat.danger b { color:var(--accent-rose); }
        .table-wrap { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; font-size:14px; }
        th { text-align:left; color:var(--text-muted); font-weight:600; font-size:12px; text-transform:uppercase; letter-spacing:.5px; padding:10px 12px; border-bottom:1px solid var(--border-medium); white-space:nowrap; }
        td { padding:12px; border-bottom:1px solid var(--border-subtle); vertical-align:middle; color:var(--text-primary); }
        tr:hover td { background:var(--primary-soft); }
        tr.is-inactive td { opacity: 0.58; }
        .acciones { display:flex; gap:8px; align-items:center; white-space:nowrap; }
        .btn { display:inline-flex; align-items:center; gap:6px; background:var(--brand-gradient); color:#fff; border:none; padding:9px 18px; border-radius:30px; font-weight:700; font-size:13px; cursor:pointer; text-decoration:none; font-family:inherit; transition: transform 0.15s, filter 0.2s; box-shadow: 0 6px 18px -6px var(--primary-glow); }
        .btn:hover { filter:brightness(1.08); transform:translateY(-1px); }
        .btn.sec { background:transparent; border:1px solid var(--border-medium); color:var(--text-secondary); box-shadow:none; }
        .btn.sec:hover { border-color:var(--primary-500); color:var(--primary-500); }
        .btn.ok { background:linear-gradient(135deg, #059669, #10b981); color:#fff; box-shadow: 0 6px 18px -6px rgba(16,185,129,.45); }
        .btn.warn { background:transparent; border:1px solid rgba(245,158,11,.5); color:var(--accent-amber); box-shadow:none; }
        .btn.warn:hover { background:var(--accent-amber-soft); }
        .btn.del { background:transparent; border:1px solid rgba(239,68,68,.5); color:var(--accent-rose); box-shadow:none; }
        .btn.del:hover { background:var(--accent-rose-soft); }
        .btn.sm { padding:6px 14px; font-size:12px; }
        .form-group { margin-bottom:18px; }
        .form-group label { display:block; margin-bottom:6px; font-size:13px; color:var(--text-secondary); font-weight:500; }
        .form-control { width:100%; padding:11px 12px; background:var(--bg-input); border:1px solid var(--border-subtle); border-radius:8px; color:var(--text-primary); font-size:14px; font-family:inherit; outline:none; }
        .form-control:focus { border-color:var(--primary-500); box-shadow: 0 0 0 3px var(--primary-glow); }
        textarea.form-control { min-height:120px; resize:vertical; }
        .hint { font-size:12px; color:var(--text-dim); margin-top:5px; }
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:0 24px; }
        @media (max-width:760px) { .grid-2 { grid-template-columns:1fr; } .navbar { padding:16px 20px; } }
        .alert { padding:12px 18px; border-radius:8px; margin-bottom:20px; font-size:14px; }
        .alert.ok { background:var(--accent-emerald-soft); color:var(--accent-emerald); border:1px solid rgba(16,185,129,.25); }
        .alert.error { background:var(--accent-rose-soft); color:var(--accent-rose); border:1px solid rgba(239,68,68,.25); }
        .alert.info { background:var(--primary-soft); color:var(--primary-400); border:1px solid rgba(59,130,246,.25); }
        .alert ul { margin:6px 0 0 18px; }
        .toolbar { display:flex; gap:12px; flex-wrap:wrap; align-items:end; margin-bottom:18px; }
        .toolbar .form-group { margin-bottom:0; }
        .badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600; background:var(--bg-input); color:var(--text-muted); border:1px solid var(--border-subtle); }
        .badge.green { background:var(--accent-emerald-soft); color:var(--accent-emerald); border-color:rgba(16,185,129,.3); }
        .badge.red { background:var(--accent-rose-soft); color:var(--accent-rose); border-color:rgba(239,68,68,.3); }
        .badge.blue { background:var(--primary-soft); color:var(--primary-400); border-color:rgba(59,130,246,.3); }
        .badge.amber { background:var(--accent-amber-soft); color:var(--accent-amber); border-color:rgba(245,158,11,.3); }
        .pager { display:flex; gap:8px; align-items:center; justify-content:center; margin-top:18px; color:var(--text-muted); font-size:13px; }
        details summary { cursor:pointer; color:var(--primary-400); font-size:13px; }
        .diff { margin-top:8px; font-size:13px; }
        .diff td, .diff th { padding:6px 10px; }
        .old { color:var(--accent-rose); } .new { color:var(--accent-emerald); }
        .muted { color:var(--text-muted); font-size:13px; }
        footer { border-top:1px solid var(--border-subtle); text-align:center; padding:22px; color:var(--text-muted); font-size:13px; }
    </style>
</head>
<body>
<header class="navbar">
    <a href="<?= $baseAdm ?>/admin/dashboard" class="logo"><img src="/SISVOX/imgs/logo_sisvo.jpg" alt="SISVO" class="logo-img">SIS<span>VO</span><small>Administración</small></a>
    <nav class="nav-links">
        <?php foreach ($navItems as $clave => [$texto, $url]): ?>
            <a href="<?= $url ?>" class="<?= $navActivo === $clave ? 'active' : '' ?>"><?= $texto ?></a>
        <?php endforeach; ?>

        <!-- Selector de Tema Claro / Oscuro -->
        <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
            <span class="theme-icon">🌙</span>
            <span class="theme-label">Oscuro</span>
        </button>

        <span class="muted">👤 <?= adm_h($admin['nombre'] ?? '') ?></span>
        <a href="<?= $baseAdm ?>/logout" class="logout">Cerrar sesión</a>
    </nav>
</header>
<main>
<?php if ($flash): ?>
    <div class="alert <?= adm_h($flash['tipo']) ?>"><?= adm_h($flash['msg']) ?></div>
<?php endif; ?>
