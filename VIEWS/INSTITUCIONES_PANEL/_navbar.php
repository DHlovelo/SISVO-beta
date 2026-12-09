<?php
$instNavActivo = $instNavActivo ?? 'dashboard';
$nombreInstitucion = $nombreInstitucion ?? ($_SESSION['nombre'] ?? $_SESSION['nombre_institucion'] ?? 'Institución');
?>
<style>
    .inst-navbar-wrap {
        position: sticky;
        top: 0;
        z-index: 100;
        width: 100%;
        background: var(--bg-navbar);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border-bottom: 1px solid var(--border-subtle);
    }
    .inst-navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 32px;
        max-width: 1380px;
        width: 100%;
        margin: 0 auto;
        gap: 16px;
    }
    .inst-logo {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: 0.4px;
        color: var(--text-primary);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
        white-space: nowrap;
    }
    .inst-logo-img {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        object-fit: cover;
        display: block;
        box-shadow: 0 4px 14px var(--primary-glow);
    }
    .inst-logo span.inst-logo-accent {
        background: var(--brand-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .inst-logo-tag {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        background: var(--primary-soft);
        color: var(--primary-400);
        border: 1px solid rgba(56, 189, 248, 0.35);
        padding: 3px 9px;
        border-radius: 6px;
        line-height: 1.2;
    }
    .inst-nav-toggle {
        display: none;
        background: var(--bg-card);
        border: 1px solid var(--border-medium);
        color: var(--text-primary);
        width: 40px;
        height: 40px;
        border-radius: 10px;
        font-size: 18px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
    }
    .inst-nav-links {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }
    .inst-nav-links a {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 999px;
        transition: color 0.2s, background-color 0.2s, transform 0.15s;
        white-space: nowrap;
        border: 1px solid transparent;
    }
    .inst-nav-links a:hover {
        color: var(--text-primary);
        background: var(--primary-soft);
    }
    .inst-nav-links a.active {
        color: #ffffff;
        background: var(--brand-gradient);
        box-shadow: 0 4px 14px var(--primary-glow);
    }
    .inst-nav-links a.inst-user-chip {
        color: var(--primary-400);
        background: var(--primary-soft);
        border-color: rgba(56, 189, 248, 0.25);
        max-width: 210px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .inst-nav-links a.inst-logout {
        color: var(--accent-rose);
        background: var(--accent-rose-soft);
    }
    .inst-nav-links a.inst-logout:hover {
        background: var(--accent-rose);
        color: #ffffff;
    }
    @media (max-width: 1040px) {
        .inst-navbar {
            padding: 14px 20px;
            flex-wrap: wrap;
        }
        .inst-nav-toggle {
            display: inline-flex;
        }
        .inst-nav-links {
            display: none;
            width: 100%;
            flex-direction: column;
            align-items: stretch;
            padding-top: 12px;
            border-top: 1px solid var(--border-subtle);
            gap: 6px;
        }
        .inst-nav-links.open {
            display: flex;
        }
        .inst-nav-links a {
            border-radius: 12px;
            padding: 10px 14px;
        }
        .inst-nav-links a.inst-user-chip {
            max-width: 100%;
        }
    }
</style>
<header class="inst-navbar-wrap">
    <div class="inst-navbar">
        <a href="/SISVOX/institucion/dashboard" class="inst-logo">
            <img src="/SISVOX/imgs/logo_sisvo.jpg" alt="SISVO" class="inst-logo-img">
            <span>SIS<span class="inst-logo-accent">VO</span></span>
            <span class="inst-logo-tag">Institucional</span>
        </a>

        <button type="button" class="inst-nav-toggle" aria-label="Menú" onclick="document.getElementById('instNavLinks').classList.toggle('open')">☰</button>

        <nav class="inst-nav-links" id="instNavLinks">
            <a href="/SISVOX/institucion/dashboard" class="<?= $instNavActivo === 'dashboard' ? 'active' : '' ?>">Inicio</a>
            <a href="/SISVOX/institucion/carreras" class="<?= $instNavActivo === 'carreras' ? 'active' : '' ?>">Carreras</a>
            <a href="/SISVOX/institucion/sedes" class="<?= $instNavActivo === 'sedes' ? 'active' : '' ?>">Sedes</a>
            <a href="/SISVOX/institucion/convocatorias" class="<?= $instNavActivo === 'convocatorias' ? 'active' : '' ?>">Convocatorias</a>
            <a href="/SISVOX/institucion/becas" class="<?= $instNavActivo === 'becas' ? 'active' : '' ?>">Becas</a>
            <a href="/SISVOX/institucion/cuenta" class="<?= $instNavActivo === 'cuenta' ? 'active' : '' ?>">Mi Cuenta</a>

            <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" id="themeToggleBtn" title="Cambiar a Modo Claro / Oscuro">
                <span class="theme-icon">🌙</span>
                <span class="theme-label">Oscuro</span>
            </button>

            <a href="/SISVOX/institucion/cuenta" class="inst-user-chip" title="Ir a Mi Cuenta">🏛️ <?= htmlspecialchars($nombreInstitucion) ?></a>
            <a href="/SISVOX/logout" class="inst-logout">Salir</a>
        </nav>
    </div>
</header>
