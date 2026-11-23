<main class="container py-5 text-center">
    <div style="max-width: 800px; margin: 0 auto;">
        <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis mb-3 px-3 py-2 fw-semibold">
            ✨ Plataforma de Orientación Vocacional
        </span>
        <h1 class="display-5 fw-bold mb-3 text-white">Descubre qué carrera va contigo</h1>
        <p class="lead text-secondary mb-4">
            SISVOX te orienta con un test de personalidad vocacional, catálogo de carreras universitarias, directorios de instituciones y becas en La Paz y El Alto.
        </p>

        <div class="d-flex justify-content-center flex-wrap gap-3 mb-5">
            <a href="<?= function_exists('url') ? url('test') : '/SISVOX/PUBLIC/index.php?route=test' ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm">
                📝 Hacer el test vocacional
            </a>
            <a href="<?= function_exists('url') ? url('carreras') : '/SISVOX/PUBLIC/index.php?route=carreras' ?>" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                🎓 Explorar carreras
            </a>
        </div>
    </div>

    <div class="row g-4 text-start mt-2">
        <div class="col-md-4">
            <div class="card card-sisvov rounded-4 h-100 shadow-sm border-0" style="background-color: #1e293b;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="fs-1 mb-2">📝</div>
                        <h5 class="fw-bold text-white">Test Vocacional MBTI</h5>
                        <p class="text-secondary mb-3">93 preguntas con avance automático para descubrir tu personalidad y carreras afines.</p>
                    </div>
                    <a href="<?= function_exists('url') ? url('test') : '/SISVOX/PUBLIC/index.php?route=test' ?>" class="text-primary text-decoration-none fw-semibold">Comenzar test &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-sisvov rounded-4 h-100 shadow-sm border-0" style="background-color: #1e293b;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="fs-1 mb-2">🎓</div>
                        <h5 class="fw-bold text-white">Catálogo de Carreras</h5>
                        <p class="text-secondary mb-3">Explora licenciaturas y carreras técnicas con sedes, duración y facultades.</p>
                    </div>
                    <a href="<?= function_exists('url') ? url('carreras') : '/SISVOX/PUBLIC/index.php?route=carreras' ?>" class="text-primary text-decoration-none fw-semibold">Ver carreras &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-sisvov rounded-4 h-100 shadow-sm border-0" style="background-color: #1e293b;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="fs-1 mb-2">🏛️</div>
                        <h5 class="fw-bold text-white">Instituciones Superiores</h5>
                        <p class="text-secondary mb-3">Universidades públicas y privadas de La Paz y El Alto con datos de contacto.</p>
                    </div>
                    <a href="<?= function_exists('url') ? url('instituciones') : '/SISVOX/PUBLIC/index.php?route=instituciones' ?>" class="text-primary text-decoration-none fw-semibold">Ver instituciones &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</main>