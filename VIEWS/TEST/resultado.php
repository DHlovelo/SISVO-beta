<style>
    .res-wrap { max-width: 780px; margin: 0 auto; padding: 20px 0 50px; }
    .res-card {
        background: var(--bg-card);
        border: 1px solid var(--border-subtle);
        border-radius: 24px;
        padding: 40px 32px;
        box-shadow: var(--shadow-pop);
        text-align: center;
    }
    .res-pill {
        display: inline-block;
        background: var(--primary-soft);
        color: var(--primary-400);
        border: 1px solid rgba(59, 130, 246, .28);
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 18px;
    }
    .res-code {
        font-size: clamp(2.6rem, 6vw, 4rem);
        font-weight: 800;
        letter-spacing: 4px;
        background: var(--brand-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1.1;
    }
    .res-title {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 12px 0 22px;
    }
    .res-desc {
        background: var(--bg-input);
        border: 1px solid var(--border-subtle);
        border-radius: 16px;
        padding: 20px 22px;
        color: var(--text-secondary);
        font-size: 15px;
        line-height: 1.65;
        text-align: left;
        margin-bottom: 26px;
    }
    .res-careers-box {
        text-align: left;
        margin-bottom: 28px;
    }
    .res-careers-box h6 {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: var(--text-muted);
        margin-bottom: 12px;
    }
    .res-careers-box .list-group-item {
        background: var(--bg-input);
        color: var(--text-primary);
        border-color: var(--border-subtle);
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 8px;
    }
    .res-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid var(--border-subtle);
    }
    .res-btn-sec {
        background: var(--bg-input);
        color: var(--text-primary);
        border: 1px solid var(--border-medium);
        border-radius: 999px;
        padding: 11px 24px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: border-color .2s;
    }
    .res-btn-sec:hover { border-color: var(--primary-400); color: var(--primary-400); }
    .res-btn-pri {
        background: var(--brand-gradient);
        color: #fff;
        border-radius: 999px;
        padding: 11px 26px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        box-shadow: 0 8px 20px -6px var(--primary-glow);
        transition: transform .2s;
    }
    .res-btn-pri:hover { transform: translateY(-2px); color: #fff; }
</style>

<main class="res-wrap">
    <div class="res-card">
        <span class="res-pill">🧠 Tu Resultado Vocacional</span>

        <div class="res-code" id="codigo">----</div>

        <h2 class="res-title" id="tituloPerfil">Calculando...</h2>

        <div class="res-desc" id="descPerfil" role="alert"></div>

        <div class="res-careers-box">
            <h6>Carreras afines recomendadas</h6>
            <ul class="list-group list-group-flush" id="listaCarreras"></ul>
        </div>

        <div class="res-actions" id="accionesResultado">
            <a href="<?= url('test') ?>" class="res-btn-sec">Repetir test</a>
            <a href="#" class="res-btn-pri" id="btnVerCarreras">Ver carreras &rarr;</a>
        </div>
    </div>
</main>
