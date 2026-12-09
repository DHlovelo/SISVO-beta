<style>
    .home-hero {
        max-width: 820px;
        margin: 0 auto 44px;
        text-align: center;
    }
    .home-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--primary-soft);
        color: var(--primary-400);
        border: 1px solid rgba(59, 130, 246, 0.28);
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.4px;
        margin-bottom: 16px;
    }
    .home-title {
        font-size: clamp(2rem, 4.5vw, 3.1rem);
        font-weight: 800;
        color: var(--text-primary);
        letter-spacing: -0.8px;
        line-height: 1.15;
        margin-bottom: 16px;
    }
    .home-title span {
        background: var(--brand-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .home-lead {
        color: var(--text-muted);
        font-size: 1.06rem;
        line-height: 1.65;
        max-width: 660px;
        margin: 0 auto 28px;
    }
    .home-cta-group {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .home-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--brand-gradient);
        color: #fff;
        padding: 13px 26px;
        border-radius: 999px;
        font-weight: 700;
        font-size: 14.5px;
        text-decoration: none;
        box-shadow: 0 10px 24px -6px var(--primary-glow);
        transition: transform 0.2s, filter 0.2s;
    }
    .home-btn-primary:hover {
        transform: translateY(-2px);
        filter: brightness(1.08);
        color: #fff;
    }
    .home-btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--bg-card);
        color: var(--text-primary);
        border: 1px solid var(--border-medium);
        padding: 13px 26px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 14.5px;
        text-decoration: none;
        transition: transform 0.2s, border-color 0.2s;
    }
    .home-btn-secondary:hover {
        transform: translateY(-2px);
        border-color: var(--primary-400);
        color: var(--primary-400);
    }
    .home-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 22px;
        text-align: left;
    }
    .home-feature-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 20px;
        padding: 28px 24px;
        box-shadow: var(--shadow-card);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }
    .home-feature-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary-400);
        box-shadow: var(--shadow-pop);
    }
    .home-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: var(--primary-soft);
        border: 1px solid rgba(59, 130, 246, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
    }
    .home-feature-card h5 {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 10px;
    }
    .home-feature-card p {
        color: var(--text-muted);
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 18px;
    }
    .home-card-link {
        color: var(--primary-400);
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .home-card-link:hover {
        text-decoration: underline;
        text-underline-offset: 3px;
    }
</style>

<main class="container py-5">
    <div class="home-hero">
        <span class="home-pill">✨ Plataforma de Orientación Vocacional</span>
        <h1 class="home-title">Descubre qué <span>carrera</span> va contigo</h1>
        <p class="home-lead">
            SISVO te orienta con un test de personalidad vocacional MBTI, catálogo de carreras universitarias, directorios de instituciones, convocatorias y becas en Bolivia.
        </p>

        <div class="home-cta-group">
            <a href="<?= function_exists('url') ? url('test') : '/SISVOX/test' ?>" class="home-btn-primary">
                📝 Hacer el test vocacional
            </a>
            <a href="<?= function_exists('url') ? url('carreras') : '/SISVOX/carreras' ?>" class="home-btn-secondary">
                🎓 Explorar carreras
            </a>
            <a href="/SISVOX/acerca" class="home-btn-secondary">
                ℹ️ Acerca de SISVO
            </a>
        </div>
    </div>

    <div class="home-cards-grid">
        <div class="home-feature-card">
            <div>
                <div class="home-icon-box">📝</div>
                <h5>Test Vocacional MBTI</h5>
                <p>93 preguntas con avance automático para descubrir tu personalidad vocacional y carreras afines.</p>
            </div>
            <a href="<?= function_exists('url') ? url('test') : '/SISVOX/test' ?>" class="home-card-link">Comenzar test &rarr;</a>
        </div>

        <div class="home-feature-card">
            <div>
                <div class="home-icon-box">🎓</div>
                <h5>Catálogo de Carreras</h5>
                <p>Explora licenciaturas y carreras técnicas con sedes, duración y modalidad académica.</p>
            </div>
            <a href="<?= function_exists('url') ? url('carreras') : '/SISVOX/carreras' ?>" class="home-card-link">Ver carreras &rarr;</a>
        </div>

        <div class="home-feature-card">
            <div>
                <div class="home-icon-box">🏛️</div>
                <h5>Instituciones y Becas</h5>
                <p>Universidades públicas, privadas e institutos técnicos con convocatorias y becas vigentes.</p>
            </div>
            <a href="<?= function_exists('url') ? url('instituciones') : '/SISVOX/instituciones' ?>" class="home-card-link">Ver instituciones &rarr;</a>
        </div>
    </div>
</main>
