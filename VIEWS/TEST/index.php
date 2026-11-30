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
        const preguntasMBTI = [
            // --- Dimensión E / I (21 preguntas) ---
            { id: 1, dim: 'EI', texto: "Cuando vas a una fiesta o reunión social, ¿cómo te sientes al terminar?", opA: "Con mucha energía y ganas de seguir conversando", opB: "Agotado, con ganas de volver a casa a descansar", valA: "E", valB: "I" },
            { id: 2, dim: 'EI', texto: "¿Cómo prefieres trabajar en un proyecto académico importante?", opA: "En equipo, intercambiando ideas en voz alta", opB: "De forma individual, concentrado en mi propio espacio", valA: "E", valB: "I" },
            { id: 3, dim: 'EI', texto: "Al conocer personas nuevas, ¿qué sueles hacer?", opA: "Inicio la conversación con facilidad", opB: "Espero a que los demás se acerquen o hablen primero", valA: "E", valB: "I" },
            { id: 4, dim: 'EI', texto: "¿Cómo procesas mejor tus ideas?", opA: "Hablando con otras personas mientras las ordeno", opB: "Pensándolas en silencio antes de expresarlas", valA: "E", valB: "I" },
            { id: 5, dim: 'EI', texto: "En tu tiempo libre, ¿qué actividad recarga más tus baterías?", opA: "Salir con amigos o asistir a eventos", opB: "Leer, ver algo tranquilo o hacer una actividad a solas", valA: "E", valB: "I" },
            { id: 6, dim: 'EI', texto: "¿Cómo describirías tu círculo de amistades?", opA: "Amplio, conozco y me llevo bien con mucha gente", opB: "Pequeño, prefiero pocos amigos pero muy cercanos", valA: "E", valB: "I" },
            { id: 7, dim: 'EI', texto: "En una clase o debate, ¿con qué frecuencia participas?", opA: "Participo activamente casi desde el inicio", opB: "Prefiero escuchar primero y hablar solo si es necesario", valA: "E", valB: "I" },
            { id: 8, dim: 'EI', texto: "Cuando suena el teléfono con un número desconocido o inesperado:", opA: "Contesto sin problema", opB: "Prefiero que escriban un mensaje antes de llamar", valA: "E", valB: "I" },
            { id: 9, dim: 'EI', texto: "¿Te resulta fácil ser el centro de atención en un grupo?", opA: "Sí, me siento cómodo y natural", opB: "No, prefiero pasar desapercibido", valA: "E", valB: "I" },
            { id: 10, dim: 'EI', texto: "Si tienes un fin de semana completamente libre:", opA: "Busco planes para salir y ver gente", opB: "Aprovecho para quedarme tranquilo en casa", valA: "E", valB: "I" },
            { id: 11, dim: 'EI', texto: "¿Qué ambiente de estudio te ayuda a rendir mejor?", opA: "Un lugar con movimiento o acompañado de compañeros", opB: "Un espacio silencioso y sin interrupciones", valA: "E", valB: "I" },
            { id: 12, dim: 'EI', texto: "Cuando tienes una buena noticia:", opA: "La cuento enseguida a varias personas", opB: "La comparto solo con una o dos personas de confianza", valA: "E", valB: "I" },
            { id: 13, dim: 'EI', texto: "¿Cómo te perciben las personas que recién te conocen?", opA: "Abierto, expresivo y fácil de descifrar", opB: "Reservado, tranquilo y algo difícil de conocer al principio", valA: "E", valB: "I" },
            { id: 14, dim: 'EI', texto: "En una actividad grupal nueva:", opA: "Me integro rápido y propongo dinámicas", opB: "Observo primero cómo funciona el grupo antes de actuar", valA: "E", valB: "I" },
            { id: 15, dim: 'EI', texto: "¿Prefieres tener:", opA: "Muchas experiencias variadas aunque sean breves", opB: "Pocas experiencias pero vividas con profundidad", valA: "E", valB: "I" },
            { id: 16, dim: 'EI', texto: "Después de pasar varios días en actividades con mucha gente:", opA: "Me siento motivado y activo", opB: "Necesito urgentemente un tiempo a solas", valA: "E", valB: "I" },
            { id: 17, dim: 'EI', texto: "Al explicar un tema que dominas:", opA: "Prefiero exponerlo oralmente frente al grupo", opB: "Prefiero redactarlo o explicarlo uno a uno", valA: "E", valB: "I" },
            { id: 18, dim: 'EI', texto: "En conversaciones cotidianas:", opA: "Suelo hablar más de lo que escucho", opB: "Suelo escuchar más de lo que hablo", valA: "E", valB: "I" },
            { id: 19, dim: 'EI', texto: "Cuando enfrentas un problema difícil:", opA: "Busco comentarlo con alguien para encontrar salida", opB: "Lo analizo por mi cuenta hasta tener claridad", valA: "E", valB: "I" },
            { id: 20, dim: 'EI', texto: "¿Qué prefieres en una carrera universitaria?", opA: "Trato constante con personas, clientes o equipos", opB: "Trabajo enfocado, técnico o de investigación personal", valA: "E", valB: "I" },
            { id: 21, dim: 'EI', texto: "¿Sueles expresar tus opiniones de inmediato?", opA: "Sí, digo lo que pienso en el momento", opB: "No, prefiero madurar la idea antes de decirla", valA: "E", valB: "I" },

            // --- Dimensión S / N (26 preguntas) ---
            { id: 22, dim: 'SN', texto: "¿En qué confías más al analizar una situación?", opA: "En los hechos concretos y mi experiencia directa", opB: "En mi intuición y los patrones que percibo", valA: "S", valB: "N" },
            { id: 23, dim: 'SN', texto: "¿Qué tipo de materias o tareas disfrutas más?", opA: "Las prácticas, con pasos claros y aplicación inmediata", opB: "Las teóricas, creativas o que invitan a imaginar posibilidades", valA: "S", valB: "N" },
            { id: 24, dim: 'SN', texto: "Al leer instrucciones para armar o usar algo nuevo:", opA: "Las sigo paso a paso exactamente como indican", opB: "Las reviso por encima y pruebo intuitivamente", valA: "S", valB: "N" },
            { id: 25, dim: 'SN', texto: "¿Qué te llama más la atención de una idea?", opA: "Si es realista, útil y funciona hoy", opB: "Si es original, innovadora y abre nuevas rutas", valA: "S", valB: "N" },
            { id: 26, dim: 'SN', texto: "Cuando recuerdas un evento pasado, ¿qué recuerdas mejor?", opA: "Detalles exactos: qué se dijo, colores, fechas o lugares", opB: "La impresión general o el significado que tuvo para mí", valA: "S", valB: "N" },
            { id: 27, dim: 'SN', texto: "¿Con cuál descripción te identificas más?", opA: "Realista y con los pies en la tierra", opB: "Imaginativo y visionario", valA: "S", valB: "N" },
            { id: 28, dim: 'SN', texto: "Si escribes o cuentas una historia, prefieres:", opA: "Ir directo a los hechos en orden cronológico", opB: "Usar metáforas, analogías y explorar significados", valA: "S", valB: "N" },
            { id: 29, dim: 'SN', texto: "¿Qué prefieres aprender primero sobre un tema?", opA: "Cómo se aplica en la vida real", opB: "El concepto global y por qué funciona así", valA: "S", valB: "N" },
            { id: 30, dim: 'SN', texto: "¿Hacia dónde tiende más tu mente?", opA: "Al presente y a lo que ocurre ahora", opB: "Al futuro y a lo que podría llegar a ocurrir", valA: "S", valB: "N" },
            { id: 31, dim: 'SN', texto: "Al resolver un problema:", opA: "Uso métodos comprobados que ya sé que funcionan", opB: "Busco inventar una forma nueva o diferente de resolverlo", valA: "S", valB: "N" },
            { id: 32, dim: 'SN', texto: "¿Qué tipo de errores te molestan más en un trabajo?", opA: "Errores de datos, cifras o detalles concretos", opB: "Falta de coherencia conceptual o visión general", valA: "S", valB: "N" },
            { id: 33, dim: 'SN', texto: "¿Prefieres trabajar con:", opA: "Hechos, cifras y resultados tangibles", opB: "Teorías, símbolos e ideas abstractas", valA: "S", valB: "N" },
            { id: 34, dim: 'SN', texto: "Cuando escuchas una canción o ves una película:", opA: "Disfruto la historia literal, el ritmo y la producción", opB: "Busco mensajes ocultos, simbolismos e interpretaciones", valA: "S", valB: "N" },
            { id: 35, dim: 'SN', texto: "¿Qué te parece más interesante?", opA: "Mejorar lo que ya existe para que sea más eficiente", opB: "Crear algo completamente nuevo desde cero", valA: "S", valB: "N" },
            { id: 36, dim: 'SN', texto: "En clase, prefieres profesores que:", opA: "Den ejemplos claros, ejercicios prácticos y guías exactas", opB: "Fomenten el debate abierto y el pensamiento abstracto", valA: "S", valB: "N" },
            { id: 37, dim: 'SN', texto: "¿Te consideras una persona:", opA: "Observadora de los detalles de tu entorno", opB: "Distraída porque suele estar perdida en sus pensamientos", valA: "S", valB: "N" },
            { id: 38, dim: 'SN', texto: "¿Cuál cualidad valoras más?", opA: "El sentido común y la practicidad", opB: "La creatividad y la inventiva", valA: "S", valB: "N" },
            { id: 39, dim: 'SN', texto: "Cuando compras algo importante:", opA: "Comparo especificaciones técnicas, precio y durabilidad", opB: "Me dejo llevar por el diseño, el concepto y cómo me proyecta", valA: "S", valB: "N" },
            { id: 40, dim: 'SN', texto: "¿Cómo prefieres que te expliquen una tarea?", opA: "De forma literal, específica y sin ambigüedades", opB: "Con la idea general, dejándome libertad para interpretarla", valA: "S", valB: "N" },
            { id: 41, dim: 'SN', texto: "¿Qué te aburre más rápido?", opA: "Las discusiones filosóficas sin conclusión práctica", opB: "Las tareas repetitivas y mecánicas de rutina", valA: "S", valB: "N" },
            { id: 42, dim: 'SN', texto: "Al describir un lugar que visitaste:", opA: "Cuento exactamente cómo era, qué había y qué hice", opB: "Describo la atmósfera, lo que sentí y lo que me inspiró", valA: "S", valB: "N" },
            { id: 43, dim: 'SN', texto: "Si tienes que elegir un proyecto:", opA: "Uno con resultados concretos y medibles a corto plazo", opB: "Uno experimental aunque su resultado sea incierto", valA: "S", valB: "N" },
            { id: 44, dim: 'SN', texto: "¿Sueles notar rápidamente cuando alguien cambia algo pequeño en una habitación?", opA: "Sí, noto enseguida los cambios físicos o de detalle", opB: "Casi nunca, suelo fijarme poco en esos detalles", valA: "S", valB: "N" },
            { id: 45, dim: 'SN', texto: "En tu forma de hablar:", opA: "Voy al grano con ejemplos reales", opB: "Salto de una idea a otra conectando conceptos", valA: "S", valB: "N" },
            { id: 46, dim: 'SN', texto: "¿Qué palabra te representa mejor?", opA: "Preciso", opB: "Visionario", valA: "S", valB: "N" },
            { id: 47, dim: 'SN', texto: "Cuando piensas en tu futura profesión:", opA: "Quiero dominar habilidades concretas y especializadas", opB: "Quiero explorar ideas nuevas y transformar paradigmas", valA: "S", valB: "N" },

            // --- Dimensión T / F (24 preguntas) ---
            { id: 48, dim: 'TF', texto: "Al tomar una decisión difícil, ¿qué pesa más?", opA: "La lógica objetiva y los pros y contras", opB: "Los valores personales y el impacto en las personas", valA: "T", valB: "F" },
            { id: 49, dim: 'TF', texto: "¿Qué prefieres que reconozcan en ti?", opA: "Que eres justo, competente y racional", opB: "Que eres empático, cálido y comprensivo", valA: "T", valB: "F" },
            { id: 50, dim: 'TF', texto: "Cuando un amigo te cuenta un problema:", opA: "Busco analizar la causa y darle soluciones prácticas", opB: "Lo escucho, valido sus emociones y le doy apoyo afectivo", valA: "T", valB: "F" },
            { id: 51, dim: 'TF', texto: "En una discusión o desacuerdo:", opA: "Defiendo la verdad objetiva aunque incomode", opB: "Busco mantener la armonía y evitar herir susceptibilidades", valA: "T", valB: "F" },
            { id: 52, dim: 'TF', texto: "¿Qué te convence más en un argumento?", opA: "Datos verificables y razonamiento lógico", opB: "Historias humanas y el beneficio emocional o social", valA: "T", valB: "F" },
            { id: 53, dim: 'TF', texto: "Si debes evaluar el trabajo de un compañero:", opA: "Señalo con franqueza lo que está mal para mejorarlo", opB: "Cuido mucho cómo decirlo para no desanimarlo", valA: "T", valB: "F" },
            { id: 54, dim: 'TF', texto: "¿Qué consideras peor defecto?", opA: "Ser irracional o dejarse llevar demasiado por las emociones", opB: "Ser frío, insensible o indiferente con los demás", valA: "T", valB: "F" },
            { id: 55, dim: 'TF', texto: "Al trabajar en equipo, ¿qué priorizas?", opA: "Cumplir el objetivo con eficiencia técnica", opB: "Que todos se sientan cómodos, escuchados e integrados", valA: "T", valB: "F" },
            { id: 56, dim: 'TF', texto: "Cuando ves una injusticia:", opA: "Analizo qué norma o principio lógico se rompió", opB: "Siento de inmediato compasión por quien la sufre", valA: "T", valB: "F" },
            { id: 57, dim: 'TF', texto: "¿Cómo te describes frente a las críticas?", opA: "Las tomo de forma objetiva si tienen fundamento", opB: "Me afectan personalmente aunque intente disimularlo", valA: "T", valB: "F" },
            { id: 58, dim: 'TF', texto: "¿Qué cualidad valoras más en un líder?", opA: "Firmeza, imparcialidad y claridad estratégica", opB: "Cercanía, empatía y capacidad de inspirar al equipo", valA: "T", valB: "F" },
            { id: 59, dim: 'TF', texto: "Cuando debes elegir entre dos opciones igualmente buenas:", opA: "Uso un criterio numérico o de costo-beneficio", opB: "Sigo lo que siente mi corazón o lo que me ilusiona más", valA: "T", valB: "F" },
            { id: 60, dim: 'TF', texto: "¿Qué te motiva más en una carrera?", opA: "Resolver problemas complejos y dominar sistemas", opB: "Ayudar directamente a las personas y mejorar vidas", valA: "T", valB: "F" },
            { id: 61, dim: 'TF', texto: "En un debate académico:", opA: "Disfruto cuestionar ideas para encontrar fallas lógicas", opB: "Me incomoda el conflicto y prefiero encontrar puntos en común", valA: "T", valB: "F" },
            { id: 62, dim: 'TF', texto: "¿Te resulta fácil decir 'no' cuando una petición no tiene sentido?", opA: "Sí, digo que no sin culpa si no es lógico", opB: "Me cuesta, porque temo decepcionar a la otra persona", valA: "T", valB: "F" },
            { id: 63, dim: 'TF', texto: "¿Qué es más importante al aplicar una regla?", opA: "Que se aplique igual para todos sin excepciones", opB: "Considerar las circunstancias personales de cada caso", valA: "T", valB: "F" },
            { id: 64, dim: 'TF', texto: "Cuando alguien llora frente a ti:", opA: "Intento calmar la situación y buscar una solución racional", opB: "Me conmuevo fácilmente y trato de consolarlo", valA: "T", valB: "F" },
            { id: 65, dim: 'TF', texto: "¿Qué elogio te hace sentir mejor?", opA: "‘Qué inteligente y capaz eres’", opB: "‘Qué buena persona y qué atento eres’", valA: "T", valB: "F" },
            { id: 66, dim: 'TF', texto: "Al elegir un grupo de trabajo:", opA: "Elijo a los más capaces aunque no seamos tan amigos", opB: "Elijo a quienes me generan confianza y buena relación", valA: "T", valB: "F" },
            { id: 67, dim: 'TF', texto: "¿Cómo tomas la mayoría de tus decisiones diarias?", opA: "Con la cabeza fría", opB: "Guiado por mis sentimientos", valA: "T", valB: "F" },
            { id: 68, dim: 'TF', texto: "Si una verdad duele:", opA: "Es mejor decirla clara y directamente", opB: "Es mejor suavizarla para proteger a la persona", valA: "T", valB: "F" },
            { id: 69, dim: 'TF', texto: "¿Qué te genera más satisfacción?", opA: "Alcanzar una meta difícil con precisión", opB: "Saber que alguien está bien gracias a tu apoyo", valA: "T", valB: "F" },
            { id: 70, dim: 'TF', texto: "Frente a una película dramática:", opA: "Analizo el guion, las actuaciones y la coherencia", opB: "Me involucro emocionalmente con los personajes", valA: "T", valB: "F" },
            { id: 71, dim: 'TF', texto: "¿Cuál palabra te define mejor?", opA: "Objetivo", opB: "Compasivo", valA: "T", valB: "F" },

            // --- Dimensión J / P (22 preguntas) ---
            { id: 72, dim: 'JP', texto: "¿Cómo manejas tus tareas y plazos de entrega?", opA: "Empiezo con tiempo para terminar antes de la fecha límite", opB: "Trabajo mejor bajo presión cuando falta poco para entregar", valA: "J", valB: "P" },
            { id: 73, dim: 'JP', texto: "Al planear un viaje o salida:", opA: "Hago un itinerario detallado de horarios y lugares", opB: "Prefiero improvisar y decidir sobre la marcha", valA: "J", valB: "P" },
            { id: 74, dim: 'JP', texto: "¿Cómo suele estar tu escritorio o espacio de estudio?", opA: "Ordenado y con cada cosa en su lugar", opB: "Con cierto desorden creativo donde igual encuentro todo", valA: "J", valB: "P" },
            { id: 75, dim: 'JP', texto: "Cuando tienes una lista de pendientes:", opA: "La sigo paso a paso y tacho cada punto completado", opB: "La uso solo como referencia y voy cambiando según el ánimo", valA: "J", valB: "P" },
            { id: 76, dim: 'JP', texto: "¿Cómo te sientes cuando cambian tus planes a último minuto?", opA: "Me estresa o molesta porque ya me había organizado", opB: "Me adapto rápido, incluso me parece emocionante", valA: "J", valB: "P" },
            { id: 77, dim: 'JP', texto: "Al tomar una decisión sobre un tema abierto:", opA: "Prefiero definirlo cuanto antes y cerrar el asunto", opB: "Prefiero dejar las opciones abiertas por si aparece algo mejor", valA: "J", valB: "P" },
            { id: 78, dim: 'JP', texto: "¿Cómo prefieres trabajar?", opA: "Con metas claras, horarios fijos y estructura", opB: "Con flexibilidad, libertad de horarios y variedad", valA: "J", valB: "P" },
            { id: 79, dim: 'JP', texto: "Antes de divertirte o descansar:", opA: "Necesito haber terminado primero mis obligaciones", opB: "Puedo descansar tranquilo y luego retomar lo pendiente", valA: "J", valB: "P" },
            { id: 80, dim: 'JP', texto: "¿Qué te describe mejor respecto a la puntualidad?", opA: "Llego puntual o unos minutos antes", opB: "A veces se me pasa la hora y llego justo o tarde", valA: "J", valB: "P" },
            { id: 81, dim: 'JP', texto: "Al iniciar varios proyectos a la vez:", opA: "Prefiero terminar uno completamente antes de pasar al otro", opB: "Avanzo un poco en varios al mismo tiempo según me inspire", valA: "J", valB: "P" },
            { id: 82, dim: 'JP', texto: "¿Cómo ves las reglas y procedimientos?", opA: "Son necesarios para mantener el orden y la eficiencia", opB: "A veces limitan la creatividad y conviene flexibilizarlos", valA: "J", valB: "P" },
            { id: 83, dim: 'JP', texto: "Cuando haces compras para la semana:", opA: "Llevo una lista preparada y compro exactamente eso", opB: "Recorro los pasillos y elijo lo que me provoca en el momento", valA: "J", valB: "P" },
            { id: 84, dim: 'JP', texto: "En tu día a día, te sientes más tranquilo cuando:", opA: "Todo está decidido, agendado y bajo control", opB: "Tienes espacio libre para improvisar si surge algo nuevo", valA: "J", valB: "P" },
            { id: 85, dim: 'JP', texto: "¿Cómo estudias para un examen importante?", opA: "Repaso por bloques organizados desde días antes", opB: "Estudio intensivamente en sesiones largas cerca del examen", valA: "J", valB: "P" },
            { id: 86, dim: 'JP', texto: "Si alguien te invita a salir de forma repentina hoy:", opA: "Reviso si encaja en mi agenda antes de aceptar", opB: "Acepto encantado sin pensarlo mucho", valA: "J", valB: "P" },
            { id: 87, dim: 'JP', texto: "¿Qué te genera más ansiedad?", opA: "La incertidumbre y no saber qué pasará después", opB: "Sentirme atado a una rutina rígida sin escapatoria", valA: "J", valB: "P" },
            { id: 88, dim: 'JP', texto: "Cuando empiezas a leer un libro o serie:", opA: "No me gusta dejarlo a medias; lo termino aunque sea lento", opB: "Si me aburre, lo dejo y paso a otro sin problema", valA: "J", valB: "P" },
            { id: 89, dim: 'JP', texto: "¿Cómo prefieres que sea tu futuro trabajo?", opA: "Predecible, estable y con procesos bien definidos", opB: "Dinámico, cambiante y lleno de retos inesperados", valA: "J", valB: "P" },
            { id: 90, dim: 'JP', texto: "Respecto a tus archivos, apuntes o carpetas digitales:", opA: "Los tengo clasificados por carpetas y nombres claros", opB: "Los guardo rápido donde caigan y luego uso el buscador", valA: "J", valB: "P" },
            { id: 91, dim: 'JP', texto: "Cuando terminas una tarea grande:", opA: "Siento alivio por haber cerrado un ciclo", opB: "Ya estoy pensando en qué otra cosa nueva explorar", valA: "J", valB: "P" },
            { id: 92, dim: 'JP', texto: "En una conversación de grupo sobre qué hacer:", opA: "Propongo concretar hora y lugar para definir ya", opB: "Dejo que fluyan propuestas sin apurar la decisión", valA: "J", valB: "P" },
            { id: 93, dim: 'JP', texto: "¿Cuál estilo de vida te atrae más?", opA: "Planificado, metódico y constante", opB: "Espontáneo, adaptable y abierto al cambio", valA: "J", valB: "P" }
        ];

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
        }

        function guardarRespuesta(valor) {
            if (autoAvanceTimer) {
                clearTimeout(autoAvanceTimer);
                autoAvanceTimer = null;
            }
            respuestasUsuario[indiceActual] = valor;
            cargarPregunta();

            autoAvanceTimer = setTimeout(() => {
                autoAvanceTimer = null;
                if (indiceActual < preguntasMBTI.length - 1) {
                    indiceActual++;
                    cargarPregunta();
                } else {
                    calcularYGuardarResultado();
                }
            }, 220);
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

        window.onload = cargarPregunta;
        </script>

    <?php endif; ?>

</div>
