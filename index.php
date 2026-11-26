<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DroidCore ADB — by Faundezz21</title>
    <link rel="icon" type="image/svg+xml" href="assets/img/logo.svg">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="app-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="assets/img/logo.svg" alt="DroidCore Logo">
            <div class="sidebar-brand-name">DroidCore</div>
            <div class="sidebar-brand-ver">v1.0</div>
        </div>

        <nav class="sidebar-nav" aria-label="Navegación principal">
            <button class="nav-item active" data-tab="overview" data-title="Inicio" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                Inicio
            </button>
            <button class="nav-item" data-tab="animations" data-title="Velocidad del sistema" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                Velocidad
            </button>
            <button class="nav-item" data-tab="bloatware" data-title="Quitar apps basura" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                Limpieza
            </button>
            <button class="nav-item" data-tab="tools" data-title="Ayuda y herramientas" type="button">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                Opciones
            </button>
        </nav>

        <div class="sidebar-footer">
            <div class="creator-badge">F</div>
            <span style="font-size:0.6rem; color:var(--text-dim);">desarrollado por</span>
            <strong style="font-size:0.68rem; color:var(--text);">Faundezz21</strong>
        </div>
    </aside>

    <!-- MAIN WORKSPACE -->
    <main class="main-wrap">
        <header class="page-header">
            <div>
                <div id="headerDeviceSub" class="header-sub">Conecta tu teléfono por cable USB para comenzar</div>
                <h1 id="pageTitle" class="header-title">Inicio</h1>
            </div>
            <div class="header-controls">
                <button id="quickTrimHeaderBtn" class="primary" type="button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                    Dejar como nuevo
                </button>
                <span id="adbStatusPill" class="pill warn"><span class="dot"></span> Verificando...</span>
                <select id="deviceSelect" aria-label="Teléfono conectado">
                    <option value="">Sin teléfono</option>
                </select>
                <button id="refreshBtn" type="button" title="Buscar teléfono nuevamente">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                    Buscar
                </button>
            </div>
        </header>

        <div id="adbMissingBanner" class="alert-banner hidden">
            <div class="alert-banner-left">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><strong>Falta el driver de conexión (ADB).</strong> Haz clic en el botón para descargarlo automáticamente en segundos.</span>
            </div>
            <button id="installAdbBtn" class="solid-accent" type="button">Instalar automáticamente</button>
        </div>

        <!-- TAB: INICIO -->
        <section id="tab-overview" class="tab-panel active">
            <div class="guide-steps">
                <div class="guide-step">
                    <div class="step-num">1</div>
                    <div class="step-text">
                        <strong>Conecta por USB</strong>
                        <span>Activa Depuración USB y acepta el aviso en tu celular.</span>
                    </div>
                </div>
                <div class="guide-step">
                    <div class="step-num">2</div>
                    <div class="step-text">
                        <strong>Acelera en 1 clic</strong>
                        <span>Pulsa "Dejar como nuevo" para quitar la lentitud visual.</span>
                    </div>
                </div>
                <div class="guide-step">
                    <div class="step-num">3</div>
                    <div class="step-text">
                        <strong>Limpia apps basura</strong>
                        <span>Ve a Limpieza para quitar apps preinstaladas sin borrar tus fotos.</span>
                    </div>
                </div>
            </div>

            <div class="overview-grid">
                <!-- LEFT: DEVICE HERO + QUICK STATUS -->
                <div>
                    <div class="card device-hero">
                        <div class="phone-illustration">
                            <img src="assets/img/logo.svg" alt="Android">
                        </div>
                        <div id="heroBrand" class="hero-brand">ANDROID</div>
                        <h2 id="heroModel" class="hero-model">Ningún teléfono conectado</h2>
                        <p id="heroMeta" class="hero-meta">Conecta el cable USB y acepta la depuración en pantalla</p>
                    </div>

                    <div class="sub-list" id="heroSubList">
                        <div class="sub-row">
                            <div class="sub-row-left">
                                <div class="sub-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="6" width="18" height="12" rx="2"></rect><line x1="23" y1="13" x2="23" y2="11"></line></svg></div>
                                <div>
                                    <div class="sub-title">Batería</div>
                                    <div id="subBatTemp" class="sub-desc">Temperatura --</div>
                                </div>
                            </div>
                            <span id="subBatPct" class="sub-badge">--%</span>
                        </div>
                        <div class="sub-row">
                            <div class="sub-row-left">
                                <div class="sub-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg></div>
                                <div>
                                    <div class="sub-title">Pantalla</div>
                                    <div class="sub-desc">Resolución</div>
                                </div>
                            </div>
                            <span id="subRes" class="sub-badge">--</span>
                        </div>
                        <div class="sub-row">
                            <div class="sub-row-left">
                                <div class="sub-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12.55a11 11 0 0 1 14.08 0"></path><path d="M1.42 9a16 16 0 0 1 21.16 0"></path><path d="M8.53 16.11a6 6 0 0 1 6.95 0"></path><line x1="12" y1="20" x2="12.01" y2="20"></line></svg></div>
                                <div>
                                    <div class="sub-title">Operadora</div>
                                    <div class="sub-desc">Chip / Red móvil</div>
                                </div>
                            </div>
                            <span id="subCarrier" class="sub-badge">--</span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: SENSORS 2x2 + MODES -->
                <div class="sensors-col">
                    <div class="card-title-row" style="margin-bottom:0;">
                        <h2 style="font-size:0.86rem; color:var(--text-muted); font-weight:600;">Estado de tu teléfono</h2>
                        <span class="live-tag"><span class="dot"></span> En vivo</span>
                    </div>

                    <div class="sensors-grid">
                        <div class="sensor-card">
                            <h3>Velocidad de interfaz</h3>
                            <div class="kv-line"><span>Abrir ventanas</span><span id="ovAnimWin">--</span></div>
                            <div class="kv-line"><span>Cambiar pantallas</span><span id="ovAnimTrans">--</span></div>
                            <div class="kv-line"><span>Animaciones internas</span><span id="ovAnimDur">--</span></div>
                            <div class="kv-line"><span>Modo actual</span><span id="ovAnimState" style="color:var(--cyan)">--</span></div>
                        </div>

                        <div class="sensor-card">
                            <h3>Espacio disponible</h3>
                            <div class="metric-row">
                                <div class="metric-head"><span>Memoria interna</span><span id="ovStorageText" class="metric-val">--</span></div>
                                <div class="bar-track"><div id="ovStorageBar" class="bar-fill" style="width:0%"></div></div>
                            </div>
                            <div class="kv-line"><span>Limpieza de basura</span><span>Sin borrar fotos ni chats</span></div>
                        </div>

                        <div class="sensor-card">
                            <h3>Salud de batería</h3>
                            <div class="metric-row">
                                <div class="metric-head"><span>Carga actual</span><span id="ovBatText" class="metric-val">--</span></div>
                                <div class="bar-track"><div id="ovBatBar" class="bar-fill" style="width:0%"></div></div>
                            </div>
                            <div class="kv-line"><span>Temperatura</span><span id="ovBatTemp">--</span></div>
                        </div>

                        <div class="sensor-card">
                            <h3>Optimización rápida</h3>
                            <p style="margin:0; font-size:0.78rem; color:var(--text-muted);">
                                Elimina la espera al abrir apps y libera archivos temporales basura de forma 100% segura.
                            </p>
                            <button id="comoNuevoBtn" class="solid-accent" style="margin-top:auto;" type="button">
                                Dejar teléfono como nuevo
                            </button>
                        </div>
                    </div>

                    <!-- MODO DE FLUIDEZ -->
                    <div class="card">
                        <div class="card-title-row">
                            <h2>Elige qué tan rápido quieres el teléfono</h2>
                            <span style="font-size:0.74rem; color:var(--text-muted);">Cambio instantáneo</span>
                        </div>
                        <div class="mode-strip">
                            <button id="ovPresetTurbo" class="mode-btn featured" type="button">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon></svg>
                                <strong>Máxima rapidez (0x)</strong>
                                <span>Sin animaciones · Como nuevo</span>
                            </button>
                            <button id="ovPresetAgil" class="mode-btn" type="button">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <strong>Ágil y suave (0.5x)</strong>
                                <span>El doble de rápido que fábrica</span>
                            </button>
                            <button id="ovPresetStock" class="mode-btn" type="button">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
                                <strong>Normal (1.0x)</strong>
                                <span>Como venía de fábrica</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TAB: VELOCIDAD / ANIMACIONES -->
        <section id="tab-animations" class="tab-panel">
            <div class="card">
                <div class="card-title-row">
                    <div>
                        <h2>Velocidad del sistema</h2>
                        <p style="margin:2px 0 0; font-size:0.79rem; color:var(--text-muted);">Elige un modo rápido o ajusta cada efecto visual por separado.</p>
                    </div>
                </div>

                <div class="mode-strip" style="margin-bottom:14px;">
                    <button id="presetTurbo" class="mode-btn featured" type="button">
                        <strong>Máxima rapidez (0)</strong>
                        <span>Sin esperas</span>
                    </button>
                    <button id="presetAgil" class="mode-btn" type="button">
                        <strong>Ágil (0.5x)</strong>
                        <span>Rápido y suave</span>
                    </button>
                    <button id="presetStock" class="mode-btn" type="button">
                        <strong>Normal (1.0x)</strong>
                        <span>Fábrica</span>
                    </button>
                </div>

                <div class="anim-row">
                    <div>
                        <div><strong>Velocidad al abrir ventanas</strong></div>
                        <code>window_animation_scale</code>
                    </div>
                    <select id="animWindow">
                        <option value="0">0 (Sin espera — Recomendado)</option>
                        <option value="0.25">0.25x (Muy rápido)</option>
                        <option value="0.5">0.5x (Rápido)</option>
                        <option value="0.75">0.75x</option>
                        <option value="1.0">1.0x (Normal de fábrica)</option>
                        <option value="1.5">1.5x (Lento)</option>
                        <option value="2.0">2.0x (Muy lento)</option>
                    </select>
                </div>

                <div class="anim-row">
                    <div>
                        <div><strong>Transiciones entre pantallas</strong></div>
                        <code>transition_animation_scale</code>
                    </div>
                    <select id="animTransition">
                        <option value="0">0 (Sin espera — Recomendado)</option>
                        <option value="0.25">0.25x (Muy rápido)</option>
                        <option value="0.5">0.5x (Rápido)</option>
                        <option value="0.75">0.75x</option>
                        <option value="1.0">1.0x (Normal de fábrica)</option>
                        <option value="1.5">1.5x (Lento)</option>
                        <option value="2.0">2.0x (Muy lento)</option>
                    </select>
                </div>

                <div class="anim-row">
                    <div>
                        <div><strong>Animaciones internas de apps</strong></div>
                        <code>animator_duration_scale</code>
                    </div>
                    <select id="animAnimator">
                        <option value="0">0 (Sin espera — Recomendado)</option>
                        <option value="0.25">0.25x (Muy rápido)</option>
                        <option value="0.5">0.5x (Rápido)</option>
                        <option value="0.75">0.75x</option>
                        <option value="1.0">1.0x (Normal de fábrica)</option>
                        <option value="1.5">1.5x (Lento)</option>
                        <option value="2.0">2.0x (Muy lento)</option>
                    </select>
                </div>

                <div style="margin-top:6px;">
                    <button id="saveCustomAnim" class="orange" type="button">Aplicar cambios</button>
                </div>
            </div>
        </section>

        <!-- TAB: LIMPIEZA / BLOATWARE -->
        <section id="tab-bloatware" class="tab-panel">
            <div class="card">
                <div class="card-title-row">
                    <div>
                        <h2>Quitar apps basura e innecesarias</h2>
                        <p style="margin:2px 0 0; font-size:0.79rem; color:var(--text-muted);">
                            Elimina apps de operadora o preinstaladas que no usas. <strong>No borra tus datos</strong> y si te arrepientes puedes devolverlas en la pestaña <em>Eliminadas</em>.
                        </p>
                    </div>
                    <span id="pkgCount" class="pill">0 apps</span>
                </div>

                <div class="toolbar">
                    <div class="filter-pills" id="pkgFilterPills">
                        <button class="filter-pill active" data-filter="bloatware" type="button">Apps basura recomendadas</button>
                        <button class="filter-pill" data-filter="uninstalled" type="button">Eliminadas (Restaurar)</button>
                        <button class="filter-pill" data-filter="third_party" type="button">Mis apps</button>
                        <button class="filter-pill" data-filter="system" type="button">Sistema</button>
                        <button class="filter-pill" data-filter="all" type="button">Todas</button>
                    </div>
                    <div class="toolbar-left">
                        <input id="pkgSearch" type="text" placeholder="Buscar app (ej: Facebook, Claro)...">
                        <button id="reloadPkgsBtn" type="button">Actualizar lista</button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Identificador</th>
                                <th>App / Nombre</th>
                                <th>Seguridad</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody id="packagesBody">
                            <tr><td colspan="4" style="color:var(--text-muted)">Conecta tu teléfono para ver las aplicaciones...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- TAB: OPCIONES / HERRAMIENTAS -->
        <section id="tab-tools" class="tab-panel">
            <div class="sensors-grid">
                <div class="card">
                    <div class="card-title-row"><h2>Acciones útiles</h2></div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        <button data-quick="trim_caches" type="button">Limpiar basura temporal (Caché)</button>
                        <button data-quick="restart_adb" type="button">Reconectar cable / ADB</button>
                        <button data-quick="reboot" type="button">Reiniciar teléfono</button>
                        <button data-quick="reboot_recovery" type="button">Modo Recovery (Avanzado)</button>
                        <button data-quick="reboot_bootloader" type="button">Modo Fastboot (Avanzado)</button>
                    </div>
                </div>

                <div class="card">
                    <div class="card-title-row"><h2>¿Cómo conectar mi teléfono?</h2></div>
                    <ol style="margin:0 0 0 18px; color:var(--text-muted); font-size:0.81rem; display:grid; gap:6px;">
                        <li>En tu Android ve a <strong>Ajustes → Acerca del teléfono</strong> y toca 7 veces en <strong>Número de compilación</strong> (o versión de MIUI/HyperOS).</li>
                        <li>Entra a <strong>Opciones de desarrollador</strong> y activa <strong>Depuración por USB</strong>.</li>
                        <li>Conecta el cable USB a la PC y toca <strong>Aceptar / Permitir</strong> en el aviso de tu teléfono.</li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- BARRA INFERIOR DE REGISTRO -->
        <div class="status-bar">
            <div class="status-bar-left">
                <span style="color:var(--cyan); font-weight:700;">Estado</span>
                <span id="lastLogText">Listo. Esperando acciones...</span>
            </div>
            <button id="toggleConsoleBtn" class="ghost" type="button" style="padding:3px 9px; font-size:0.72rem;">
                &gt;_ Registro técnico
            </button>
        </div>

        <section id="consoleSection" class="console-card hidden">
            <div class="console-header">
                <h3>&gt;_ Consola ADB en vivo</h3>
                <button id="clearLogBtn" class="ghost" type="button" style="padding:3px 9px; font-size:0.72rem;">Limpiar</button>
            </div>
            <div id="consoleLog" class="console-log">
                <div class="console-empty" style="color:var(--text-dim)">Los comandos ADB ejecutados aparecerán aquí...</div>
            </div>
        </section>
    </main>
</div>

<div id="toast" class="toast"></div>
<script src="assets/js/app.js"></script>
</body>
</html>
