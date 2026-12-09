<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$testGuardado = $GLOBALS['testGuardado'] ?? null;
$ciUsu = $_SESSION['CI_usu'] ?? $_SESSION['ci_usu'] ?? ($_SESSION['usuario']['ci'] ?? null);
?>

<div style="max-width: 820px; margin: 0 auto; padding: 20px 15px 60px 15px; color: var(--text-primary);">

    <?php if ($testGuardado): ?>
        <!-- VISTA DE TEST YA REALIZADO (BLOQUEADO / PERMANENTE) -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 20px; padding: 35px; box-shadow: var(--shadow-card); text-align: center;">
            
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 70px; height: 70px; border-radius: 50%; background: rgba(16, 185, 129, 0.15); color: #10b981; font-size: 32px; margin-bottom: 20px; border: 2px solid rgba(16, 185, 129, 0.3);">
                ✓
            </div>

            <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); border-radius: 12px; padding: 15px 20px; margin-bottom: 25px; text-align: left; display: flex; align-items: flex-start; gap: 14px;">
                <span style="font-size: 24px; line-height: 1;">🔒</span>
                <div>
                    <strong style="color: var(--primary-400, #60a5fa); font-size: 15px; display: block; margin-bottom: 4px;">Test Vocacional Registrado Oficialmente</strong>
                    <p style="color: var(--text-secondary); font-size: 13.5px; margin: 0; line-height: 1.5;">
                        Ya has completado tu evaluación vocacional el <strong><?= date('d/m/Y \a \l\a\s H:i', strtotime($testGuardado['fecha_realizado'])) ?></strong>. Por directriz académica de SISVO, cada estudiante dispone de <strong>una única oportunidad</strong> para realizar este test, asegurando la consistencia y validez de los resultados psicométricos.
                    </p>
                </div>
            </div>

            <span style="font-size: 13px; font-weight: 700; color: var(--primary-500); text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 12px;">Tu Perfil Vocacional MBTI</span>

            <?php
            $mbtiSigs = ['E'=>'Extraversión','I'=>'Introversión','S'=>'Sensorial','N'=>'Intuitivo','T'=>'Racional','F'=>'Emocional','J'=>'Calificador','P'=>'Perceptivo'];
            $tipoGuardado = $testGuardado['mbti_tipo'];
            $sigSignifGuardado = implode(' · ', array_map(fn($l) => $mbtiSigs[$l] ?? $l, str_split($tipoGuardado)));
            ?>
            <!-- GIF character -->
            <img src="/SISVOX/imgs/mbti/<?= htmlspecialchars($tipoGuardado) ?>.gif"
                 alt="Personaje <?= htmlspecialchars($tipoGuardado) ?>"
                 style="width:150px; height:150px; border-radius:50%; border:3px solid var(--primary-500); margin-bottom:14px; object-fit:cover;">

            <div style="font-size: 42px; font-weight: 800; color: var(--text-primary); letter-spacing: 3px; margin-bottom: 5px;">
                <?= htmlspecialchars($testGuardado['mbti_tipo']) ?>
            </div>

            <!-- Significado de las siglas -->
            <div style="color: var(--text-muted); font-size: 13px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 8px;">
                <?= htmlspecialchars($sigSignifGuardado) ?>
            </div>

            <div style="color: var(--primary-400, #60a5fa); font-size: 18px; font-weight: 700; margin-bottom: 20px;">
                <?= htmlspecialchars($testGuardado['mbti_nombre']) ?>
            </div>

            <div style="background: var(--bg-body); border: 1px solid var(--border-subtle); border-radius: 14px; padding: 22px; text-align: left; margin-bottom: 25px;">
                <strong style="color: var(--text-primary); display: block; font-size: 15px; margin-bottom: 8px;">Descripción de tu perfil:</strong>
                <p style="color: var(--text-secondary); font-size: 14.5px; line-height: 1.6; margin: 0;">
                    <?= nl2br(htmlspecialchars($testGuardado['descripcion'])) ?>
                </p>
            </div>

            <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 14px; padding: 22px; text-align: left; margin-bottom: 30px;">
                <strong style="color: #10b981; display: block; font-size: 15px; margin-bottom: 8px;">Carreras afines sugeridas para ti:</strong>
                <div style="color: var(--text-secondary); font-size: 14.5px; line-height: 1.7;">
                    <?= nl2br(htmlspecialchars($testGuardado['carreras_sugeridas'])) ?>
                </div>
            </div>

            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="/SISVOX/mis_carreras" style="background: var(--btn-accent-bg); color: var(--btn-accent-text); padding: 12px 26px; border-radius: 30px; font-weight: 600; text-decoration: none; font-size: 14px; box-shadow: 0 4px 14px var(--primary-glow); display: inline-flex; align-items: center; gap: 8px;">
                    🎯 Ver Mis Carreras Recomendadas &rarr;
                </a>
                <a href="/SISVOX/instituciones" style="background: transparent; color: var(--text-primary); border: 1px solid var(--border-subtle); padding: 12px 24px; border-radius: 30px; font-weight: 600; text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
                    🏛️ Explorar Instituciones
                </a>
                <a href="/SISVOX/mi_cuenta" style="background: transparent; color: var(--text-primary); border: 1px solid var(--border-subtle); padding: 12px 24px; border-radius: 30px; font-weight: 600; text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 8px;">
                    👤 Ver en Mi Perfil
                </a>
                <a href="/SISVOX/inicio_estudiante" style="background: transparent; color: var(--text-muted); border: 1px solid var(--border-subtle); padding: 12px 24px; border-radius: 30px; font-weight: 600; text-decoration: none; font-size: 14px;">
                    ← Volver al Inicio
                </a>
            </div>

        </div>

    <?php else: ?>
        <!-- VISTA DE TOMA DE TEST (PRIMERA Y ÚNICA VEZ) -->

        <div style="text-align: center; margin-bottom: 25px;">
            <div style="display: inline-block; background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.3); color: #f59e0b; padding: 6px 16px; border-radius: 20px; font-size: 13px; font-weight: 600; margin-bottom: 15px;">
                ⚠️ Oportunidad Única: Solo podrás realizar este test una sola vez
            </div>
            <h2 style="font-size: 28px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px;">Test Vocacional MBTI (93 Preguntas)</h2>
            <p style="color: var(--text-muted); font-size: 14.5px; max-width: 600px; margin: 0 auto;">
                Responde de forma intuitiva y sincera para descubrir tu tipo de personalidad psicológica y carreras universitarias afines en Bolivia.
            </p>
            
            <div style="background: var(--border-subtle); border-radius: 999px; height: 10px; width: 100%; margin-top: 22px; overflow: hidden;">
                <div id="progress-bar" style="background: var(--brand-gradient); height: 100%; width: 0%; transition: width 0.3s ease; border-radius: 999px;"></div>
            </div>
            <span id="progress-text" style="color: var(--text-muted); font-size: 12px; display: block; margin-top: 6px;">Pregunta 1 de 93</span>
        </div>

        <div id="quiz-card" style="background: var(--bg-card); border: 1px solid var(--border-subtle); border-radius: 20px; padding: 32px; box-shadow: var(--shadow-card);">
            <div id="question-container"></div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px; border-top: 1px solid var(--border-subtle); padding-top: 20px; gap: 12px; flex-wrap: wrap;">
                <button id="btn-anterior" onclick="preguntaAnterior()" style="background: transparent; color: var(--text-muted); border: 1px solid var(--border-subtle); padding: 10px 22px; border-radius: 25px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s;" disabled>← Anterior</button>
                <span id="auto-hint" style="color: var(--text-muted); font-size: 12.5px;">Al elegir una opción se avanzará automáticamente</span>
                <button id="btn-finalizar" onclick="finalizarTest()" style="display: none; background: var(--btn-accent-bg); color: var(--btn-accent-text); border: none; padding: 10px 28px; border-radius: 25px; font-weight: 600; cursor: pointer; font-size: 14px; transition: all 0.2s; box-shadow: 0 4px 14px var(--primary-glow);">Finalizar test 🔒</button>
            </div>
        </div>

        <!-- RESULTADO RECIÉN CALCULADO (GUARDADO EN BD) -->
        <div id="resultado-container" style="display: none; background: var(--bg-card); border: 1px solid var(--primary-500); border-radius: 20px; padding: 35px; text-align: center; box-shadow: var(--shadow-card);">
            
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; border-radius: 50%; background: rgba(16, 185, 129, 0.15); color: #10b981; font-size: 28px; margin-bottom: 16px;">
                ✓
            </div>

            <h3 style="font-size: 24px; color: var(--text-primary); margin-bottom: 6px;">¡Test completado con éxito!</h3>
            <p style="color: var(--accent-emerald, #10b981); font-size: 14px; font-weight: 600; margin-bottom: 20px;" id="guardado-status">
                🔒 Tu resultado se ha guardado de forma permanente en tu cuenta.
            </p>
            
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 10px;">Tu tipo de personalidad MBTI resultante:</p>
            <!-- GIF dinámico -->
            <img id="mbti-gif" src="" alt="Personaje MBTI"
                 style="width:150px; height:150px; border-radius:50%; border:3px solid var(--primary-500); margin-bottom:12px; object-fit:cover; display:none;">
            <div style="font-size: 40px; font-weight: 800; color: var(--text-primary); letter-spacing: 2px; margin-bottom: 5px;" id="mbti-code">----</div>
            <!-- Significado de siglas -->
            <p id="mbti-significado" style="color: var(--text-muted); font-size: 13px; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 6px;"></p>
            <div id="mbti-nombre-calc" style="font-size: 18px; font-weight: 700; color: var(--primary-400, #60a5fa); margin-bottom: 20px;"></div>

            <div style="background: var(--bg-body); border: 1px solid var(--border-subtle); border-radius: 14px; padding: 20px; text-align: left; margin-bottom: 22px;">
                <strong style="color: var(--text-primary); display: block; margin-bottom: 6px;">Descripción de tu perfil:</strong>
                <p id="mbti-descripcion" style="color: var(--text-secondary); font-size: 14.5px; line-height: 1.6; margin: 0;"></p>
            </div>
            
            <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.25); padding: 20px; border-radius: 14px; text-align: left; margin-bottom: 28px;">
                <strong style="color: var(--primary-400, #60a5fa); display: block; margin-bottom: 8px;">Carreras recomendadas para tu perfil:</strong>
                <div id="mbti-carreras" style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;"></div>
            </div>
            
            <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="/SISVOX/instituciones" style="background: var(--btn-accent-bg); color: var(--btn-accent-text); padding: 12px 28px; border-radius: 30px; font-weight: 600; text-decoration: none; font-size: 14px; box-shadow: 0 4px 14px var(--primary-glow);">Explorar Carreras Disponibles</a>
                <a href="/SISVOX/mi_cuenta" style="background: transparent; color: var(--text-primary); border: 1px solid var(--border-subtle); padding: 12px 28px; border-radius: 30px; font-weight: 600; text-decoration: none; font-size: 14px;">Ver en Mi Perfil</a>
                <a href="/SISVOX/inicio_estudiante" style="background: transparent; color: var(--text-muted); border: 1px solid var(--border-subtle); padding: 12px 28px; border-radius: 30px; font-weight: 600; text-decoration: none; font-size: 14px;">Volver al Inicio</a>
            </div>
        </div>

        <div style="margin-top: 35px; text-align: center;">
            <a href="/SISVOX/inicio_estudiante" style="color: var(--text-muted); text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                ← Volver al inicio
            </a>
        </div>

        <script>
        const preguntasMBTI = <?= json_encode($GLOBALS['testPreguntas'] ?? [],
        JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        let indiceActual = 0;
        let autoAvanceTimer = null;
        const respuestasUsuario = {};

        function cargarPregunta() {
            const q = preguntasMBTI[indiceActual];
            const container = document.getElementById('question-container');

            container.innerHTML = `
                <span style="font-size: 12px; font-weight: 700; color: var(--primary-500); text-transform: uppercase; letter-spacing: 0.05em; display: block; margin-bottom: 8px;">Dimensión ${q.dim} • Pregunta ${indiceActual + 1} de ${preguntasMBTI.length}</span>
                <h3 style="font-size: 18px; color: var(--text-primary); margin-bottom: 20px; line-height: 1.5;">${q.texto}</h3>
                
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <label style="background: var(--bg-body); border: 1px solid ${respuestasUsuario[indiceActual] === q.valA ? 'var(--primary-500)' : 'var(--border-subtle)'}; padding: 14px 18px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: all 0.2s;">
                        <input type="radio" name="p_actual" value="${q.valA}" ${respuestasUsuario[indiceActual] === q.valA ? 'checked' : ''} onclick="guardarRespuesta('${q.valA}')" style="accent-color: var(--primary-500);">
                        <span style="color: var(--text-secondary); font-size: 14.5px;">${q.opA}</span>
                    </label>
                    <label style="background: var(--bg-body); border: 1px solid ${respuestasUsuario[indiceActual] === q.valB ? 'var(--primary-500)' : 'var(--border-subtle)'}; padding: 14px 18px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: all 0.2s;">
                        <input type="radio" name="p_actual" value="${q.valB}" ${respuestasUsuario[indiceActual] === q.valB ? 'checked' : ''} onclick="guardarRespuesta('${q.valB}')" style="accent-color: var(--primary-500);">
                        <span style="color: var(--text-secondary); font-size: 14.5px;">${q.opB}</span>
                    </label>
                </div>
            `;

            const porcentaje = ((indiceActual + 1) / preguntasMBTI.length) * 100;
            document.getElementById('progress-bar').style.width = porcentaje + '%';
            document.getElementById('progress-text').textContent = `Pregunta ${indiceActual + 1} de ${preguntasMBTI.length}`;

            const btnAnt = document.getElementById('btn-anterior');
            btnAnt.disabled = indiceActual === 0;
            btnAnt.style.opacity = indiceActual === 0 ? '0.4' : '1';
            btnAnt.style.cursor = indiceActual === 0 ? 'not-allowed' : 'pointer';

            // Última pregunta: no se guarda sola, se espera a que el usuario pulse "Finalizar test"
            const esUltima = indiceActual === preguntasMBTI.length - 1;
            const ultimaRespondida = respuestasUsuario[preguntasMBTI.length - 1] !== undefined;
            const btnFin = document.getElementById('btn-finalizar');
            btnFin.style.display = (esUltima && ultimaRespondida) ? 'inline-block' : 'none';
            const hint = document.getElementById('auto-hint');
            if (hint) {
                if (!esUltima) {
                    hint.textContent = 'Al elegir una opción se avanzará automáticamente';
                } else if (!ultimaRespondida) {
                    hint.textContent = 'Última pregunta: elige una opción y luego pulsa "Finalizar test".';
                } else {
                    hint.textContent = 'Puedes revisar con "Anterior". Al finalizar se guardará de forma permanente.';
                }
            }
        }

        function guardarRespuesta(valor) {
            if (autoAvanceTimer) {
                clearTimeout(autoAvanceTimer);
                autoAvanceTimer = null;
            }
            respuestasUsuario[indiceActual] = valor;
            cargarPregunta();

            if (indiceActual < preguntasMBTI.length - 1) {
                autoAvanceTimer = setTimeout(() => {
                    autoAvanceTimer = null;
                    indiceActual++;
                    cargarPregunta();
                }, 220);
            }
        }

        function finalizarTest() {
            if (autoAvanceTimer) {
                clearTimeout(autoAvanceTimer);
                autoAvanceTimer = null;
            }

            // Verificar que no quede ninguna pregunta sin responder
            for (let i = 0; i < preguntasMBTI.length; i++) {
                if (!respuestasUsuario[i]) {
                    alert('Te falta responder la pregunta ' + (i + 1) + '. Te llevo hasta ella.');
                    indiceActual = i;
                    cargarPregunta();
                    return;
                }
            }

            if (!confirm('Una vez finalizado, tu resultado se guardará de forma permanente y no podrás repetir el test. ¿Deseas finalizar?')) {
                return;
            }

            document.getElementById('btn-finalizar').disabled = true;
            calcularYGuardarResultado();
        }

        function preguntaAnterior() {
            if (autoAvanceTimer) {
                clearTimeout(autoAvanceTimer);
                autoAvanceTimer = null;
            }
            if (indiceActual > 0) {
                indiceActual--;
                cargarPregunta();
            }
        }

        function calcularYGuardarResultado() {
            let conteo = { E: 0, I: 0, S: 0, N: 0, T: 0, F: 0, J: 0, P: 0 };
            
            for (let key in respuestasUsuario) {
                let val = respuestasUsuario[key];
                if (conteo[val] !== undefined) conteo[val]++;
            }

            const e_i = conteo.E >= conteo.I ? 'E' : 'I';
            const s_n = conteo.S >= conteo.N ? 'S' : 'N';
            const t_f = conteo.T >= conteo.F ? 'T' : 'F';
            const j_p = conteo.J >= conteo.P ? 'J' : 'P';

            const mbti = e_i + s_n + t_f + j_p;

            const significados = {
                E: 'Extraversión', I: 'Introversión',
                S: 'Sensorial', N: 'Intuitivo',
                T: 'Racional (Thinking)', F: 'Emocional (Feeling)',
                J: 'Calificador (Judging)', P: 'Perceptivo (Perceiving)'
            };

            const textoSignificado = `${significados[e_i]} • ${significados[s_n]} • ${significados[t_f]} • ${significados[j_p]}`;

            const perfilesInfo = {
                'INTJ': { nombre: 'El Arquitecto / Estratega', desc: 'Pensador analítico y estratégico con un plan para todo. Capaz de resolver problemas de alta complejidad e idear soluciones sistemáticas.', carreras: '• Ingeniería de Sistemas / Software\n• Ingeniería Biomédica\n• Ciencias de la Computación\n• Inteligencia Artificial\n• Economía Cuantitativa' },
                'INTP': { nombre: 'El Lógico / Pensador', desc: 'Innovador e incansable generador de ideas con una inagotable sed de conocimiento abstracto y científico.', carreras: '• Ciencias Físicas y Matemáticas\n• Ingeniería de Software\n• Filosofía\n• Bioquímica y Farmacia\n• Ciberseguridad' },
                'ENTJ': { nombre: 'El Comandante / Líder', desc: 'Líder nato, seguro de sí mismo y con gran visión para alcanzar objetivos organizacionales desafiantes.', carreras: '• Administración y Dirección de Empresas\n• Derecho Corporativo\n• Ingeniería Industrial\n• Finanzas Internacionales' },
                'ENTP': { nombre: 'El Innovador / Visionario', desc: 'Pensador ágil, curioso y creativo, que no teme cuestionar el status quo y crear nuevos modelos.', carreras: '• Emprendimiento e Innovación\n• Marketing Estratégico\n• Ingeniería Mecatrónica\n• Relaciones Internacionales' },
                'INFJ': { nombre: 'El Abogado / Consejero', desc: 'Idealista reflexivo con principios éticos profundos, orientado a transformar positivamente su sociedad.', carreras: '• Psicología Clínica\n• Pedagogía y Educación Especial\n• Sociología\n• Trabajo Social' },
                'INFP': { nombre: 'El Mediador / Humanista', desc: 'Persona sensible, leal y comprometida con sus causas humanitarias y el desarrollo ético de los demás.', carreras: '• Literatura y Creación Literaria\n• Diseño Gráfico y Multimedia\n• Artes Plásticas\n• Psicopedagogía' },
                'ENFJ': { nombre: 'El Protagonista / Mentor', desc: 'Líder carismático e inspirador que motiva a los demás a alcanzar su máximo potencial personal y profesional.', carreras: '• Medicina y Ciencias de la Salud\n• Ciencias de la Comunicación\n• Gestión del Talento Humano\n• Diplomacia' },
                'ENFP': { nombre: 'El Campeón / Inspirador', desc: 'Espíritu libre, alegre, sociable y entusiasta, con gran pasión por crear proyectos creativos e inclusivos.', carreras: '• Publicidad y Marketing Digital\n• Comunicación Social\n• Diseño Crossmedia\n• Turismo y Gestión Cultural' },
                'ISTJ': { nombre: 'El Inspector / Logista', desc: 'Persona práctica, metódica y leal, con un sentido impecable del deber, la honestidad y la precisión.', carreras: '• Contaduría Pública y Auditoría\n• Ingeniería Civil\n• Derecho Notarial\n• Logística y Comercio Internacional' },
                'ISFJ': { nombre: 'El Defensor / Protector', desc: 'Protector muy dedicado y cálido, siempre dispuesto a apoyar y velar por el bienestar de sus seres queridos y comunidad.', carreras: '• Enfermería y Terapia Física\n• Trabajo Social\n• Educación Inicial y Primaria\n• Nutrición y Dietética' },
                'ESTJ': { nombre: 'El Ejecutivo / Administrador', desc: 'Excelente administrador con gran destreza práctica para gestionar tareas, presupuestos y personas.', carreras: '• Administración de Empresas\n• Ingeniería Comercial\n• Gestión Pública y Aduanas\n• Finanzas Bancarias' },
                'ESFJ': { nombre: 'El Cónsul / Colaborador', desc: 'Persona sociable, generosa y cooperativa, siempre atenta a las necesidades del entorno social.', carreras: '• Recursos Humanos y Relaciones Públicas\n• Docencia Universitaria\n• Gestión Hotelera y Eventos\n• Fisioterapia' },
                'ISTP': { nombre: 'El Virtuoso / Operador', desc: 'Experimentador pragmático y hábil, maestro en el uso de todo tipo de herramientas técnicas e ingenieriles.', carreras: '• Ingeniería Mecánica y Automotriz\n• Electricidad Industrial\n• Aviación y Mantenimiento Aeronáutico\n• Redes y Telecomunicaciones' },
                'ISFP': { nombre: 'El Aventurero / Artista', desc: 'Artista flexible y encantador, siempre dispuesto a explorar nuevas posibilidades estéticas y vivencias.', carreras: '• Gastronomía y Arte Culinario\n• Diseño de Modas y Textil\n• Fotografía y Cine\n• Veterinaria y Zootecnia' },
                'ESTP': { nombre: 'El Emprendedor / Dinámico', desc: 'Persona enérgica y perspicaz que disfruta vivir en la acción y resolver desafíos con pragmatismo inmediato.', carreras: '• Negocios y Ventas Internacionales\n• Ingeniería de Minas y Petróleos\n• Criminología y Ciencias Policiales\n• Deporte y Fisioterapia' },
                'ESFP': { nombre: 'El Animador / Creativo', desc: 'Entusiasta y vivaz, llena de energía cada espacio y conecta a las personas a través del arte y la comunicación.', carreras: '• Artes Escénicas y Teatro\n• Animación Digital y Videojuegos\n• Relaciones Públicas y Protocolo\n• Comunicación Multimedia' }
            };

            const info = perfilesInfo[mbti] || {
                nombre: 'Perfil Vocacional Multidisciplinario',
                desc: 'Perfil equilibrado y resolutivo con capacidad de adaptación a múltiples entornos académicos y profesionales.',
                carreras: '• Ingeniería de Sistemas\n• Administración de Empresas\n• Comunicación Social\n• Contaduría Pública'
            };

            // Enviar datos al backend para guardado definitivo
            document.getElementById('quiz-card').style.opacity = '0.5';
            document.getElementById('btn-anterior').disabled = true;
            document.getElementById('btn-finalizar').style.display = 'none';
            const autoHint = document.getElementById('auto-hint');
            if (autoHint) autoHint.textContent = 'Guardando resultado en tu cuenta...';

            fetch('/SISVOX/guardar_test', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    mbti_tipo: mbti,
                    mbti_nombre: info.nombre,
                    descripcion: info.desc,
                    carreras_sugeridas: info.carreras,
                    respuestas_json: respuestasUsuario
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = '/SISVOX/mis_carreras?nuevo=1';
                    return;
                }

                document.getElementById('quiz-card').style.display = 'none';
                document.getElementById('mbti-code').textContent = mbti;
                document.getElementById('mbti-significado').textContent = textoSignificado;
                document.getElementById('mbti-nombre-calc').textContent = info.nombre;
                document.getElementById('mbti-descripcion').textContent = info.desc;
                document.getElementById('mbti-carreras').innerHTML = info.carreras.replace(/\n/g, '<br>');
                const gifEl = document.getElementById('mbti-gif');
                gifEl.src = '/SISVOX/imgs/mbti/' + mbti + '.gif';
                gifEl.style.display = 'block';

                document.getElementById('guardado-status').innerHTML = '⚠️ ' + (data.error || 'Resultado procesado.');
                document.getElementById('guardado-status').style.color = '#f59e0b';

                document.getElementById('resultado-container').style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            })
            .catch(err => {
                console.error(err);
                document.getElementById('quiz-card').style.display = 'none';
                document.getElementById('mbti-code').textContent = mbti;
                document.getElementById('mbti-significado').textContent = textoSignificado;
                document.getElementById('mbti-nombre-calc').textContent = info.nombre;
                document.getElementById('mbti-descripcion').textContent = info.desc;
                document.getElementById('mbti-carreras').innerHTML = info.carreras.replace(/\n/g, '<br>');
                const gifElCatch = document.getElementById('mbti-gif');
                gifElCatch.src = '/SISVOX/imgs/mbti/' + mbti + '.gif';
                gifElCatch.style.display = 'block';
                document.getElementById('guardado-status').innerHTML = '⚠️ No se pudo conectar al servidor para guardar automáticamente, pero tu cálculo está listo.';
                document.getElementById('guardado-status').style.color = '#f59e0b';
                document.getElementById('resultado-container').style.display = 'block';
            });
        }

        window.onload = function () {
            if (!preguntasMBTI.length) {
                document.getElementById('question-container').textContent =
                    'No se pudieron cargar las preguntas del test. Avisa al administrador.';
                document.getElementById('btn-anterior').style.display = 'none';
                document.getElementById('auto-hint').style.display = 'none';
                return;
            }
            cargarPregunta();
        };
        </script>

    <?php endif; ?>

</div>
