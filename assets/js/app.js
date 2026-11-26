const state = {
    adbAvailable: false,
    demoMode: false,
    devices: [],
    selectedSerial: '',
    packages: [],
    currentFilter: 'bloatware',
};

const DEMO_DEVICE = {
    serial: 'DEMO-XIAOMI-11T',
    state: 'device',
    model: 'Xiaomi 11T 5G (Demo)',
    product: 'agate',
};

const DEMO_INFO = {
    manufacturer: 'Xiaomi (Demo)',
    model: '21081111RG',
    androidVersion: '14',
    sdk: '34',
    carrier: 'Sin SIM / Libre',
    batteryLevel: 76,
    batteryTemp: 28.4,
    resolution: '1080x2400',
    storage: '57G usados / 225G (26%)',
};

let demoAnimations = { window: '1.0', transition: '1.0', animator: '1.0' };
let demoPackages = [
    { package: 'com.facebook.system', installed: true, isBloatware: true, label: 'Facebook App Installer', category: 'Meta Stub', safety: 'safe' },
    { package: 'com.facebook.appmanager', installed: true, isBloatware: true, label: 'Facebook App Manager', category: 'Meta Stub', safety: 'safe' },
    { package: 'com.claro.miclaro', installed: true, isBloatware: true, label: 'App de Operadora Claro', category: 'Operadora', safety: 'safe' },
    { package: 'com.ironsource.appcloud.oobe', installed: true, isBloatware: true, label: 'AppCloud (Instalador de promociones)', category: 'Adware / Bloat', safety: 'safe' },
    { package: 'com.samsung.android.bixby.agent', installed: true, isBloatware: true, label: 'Bixby Voice', category: 'Samsung', safety: 'safe' },
    { package: 'com.miui.msa.global', installed: true, isBloatware: true, label: 'MSA (MIUI System Ads)', category: 'Xiaomi / MIUI', safety: 'safe' },
    { package: 'com.whatsapp', installed: true, isBloatware: false, label: null, category: null, safety: null },
];

const $ = (id) => document.getElementById(id);

function showToast(msg) {
    const el = $('toast');
    el.textContent = msg;
    el.classList.add('show');
    const lastLog = $('lastLogText');
    if (lastLog) lastLog.textContent = msg;
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => el.classList.remove('show'), 3200);
}

function appendLogs(logs) {
    if (!Array.isArray(logs) || logs.length === 0) return;
    const container = $('consoleLog');
    const emptyMsg = container.querySelector('.console-empty');
    if (emptyMsg) emptyMsg.remove();

    logs.forEach((entry) => {
        const div = document.createElement('div');
        div.className = `log-entry ${entry.ok ? '' : 'err'}`;
        const outText = entry.stdout || entry.stderr || '(sin salida)';
        div.innerHTML = `
            <div class="log-cmd">$ ${escapeHtml(entry.command)} <span style="opacity:.6">(${entry.durationMs} ms)</span></div>
            <div class="log-out">${escapeHtml(outText)}</div>
        `;
        container.prepend(div);
    });
}

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

async function apiGet(action, params = {}) {
    const qs = new URLSearchParams({ action, ...params });
    const res = await fetch(`api.php?${qs.toString()}`);
    const data = await res.json();
    if (data.logs) appendLogs(data.logs);
    return data;
}

async function apiPost(action, body = {}) {
    const res = await fetch(`api.php?action=${encodeURIComponent(action)}`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body),
    });
    const data = await res.json();
    if (data.logs) appendLogs(data.logs);
    return data;
}

async function refreshStatus() {
    if (state.demoMode) {
        state.devices = [DEMO_DEVICE];
        state.selectedSerial = DEMO_DEVICE.serial;
        renderTopbar();
        await loadDeviceData();
        return;
    }

    try {
        const data = await apiGet('status');
        state.adbAvailable = Boolean(data.adbAvailable);
        state.devices = data.devices || [];

        const online = state.devices.find((d) => d.state === 'device');
        if (!state.selectedSerial || !state.devices.some((d) => d.serial === state.selectedSerial)) {
            state.selectedSerial = online ? online.serial : (state.devices[0]?.serial || '');
        }

        $('adbMissingBanner').classList.toggle('hidden', state.adbAvailable);
        renderTopbar();

        if (state.selectedSerial) {
            await loadDeviceData();
        } else {
            renderEmptySpecs();
        }
    } catch (e) {
        showToast('Error al consultar api.php');
    }
}

function renderTopbar() {
    const adbPill = $('adbStatusPill');
    if (state.adbAvailable) {
        adbPill.className = 'pill ok';
        adbPill.innerHTML = '<span class="dot"></span> ADB Listo';
    } else {
        adbPill.className = 'pill warn';
        adbPill.innerHTML = '<span class="dot"></span> ADB no encontrado';
    }

    const select = $('deviceSelect');
    select.innerHTML = '';
    if (state.devices.length === 0) {
        const opt = document.createElement('option');
        opt.value = '';
        opt.textContent = 'Sin dispositivos USB';
        select.appendChild(opt);
    } else {
        state.devices.forEach((d) => {
            const opt = document.createElement('option');
            opt.value = d.serial;
            opt.textContent = `${d.model} (${d.state})`;
            if (d.serial === state.selectedSerial) opt.selected = true;
            select.appendChild(opt);
        });
    }
}

function renderEmptySpecs() {
    $('headerDeviceSub').textContent = 'Esperando dispositivo Android por USB...';
    $('heroBrand').textContent = 'ANDROID';
    $('heroModel').textContent = 'Sin dispositivo';
    $('heroMeta').textContent = 'Conecta por USB con Depuración USB activa';
    $('subBatTemp').textContent = 'Temperatura --';
    $('subBatPct').textContent = '--%';
    $('subRes').textContent = '--';
    $('subCarrier').textContent = '--';

    $('ovAnimWin').textContent = '--';
    $('ovAnimTrans').textContent = '--';
    $('ovAnimDur').textContent = '--';
    $('ovAnimState').textContent = '--';
    $('ovStorageText').textContent = '--';
    $('ovStorageBar').style.width = '0%';
    $('ovBatText').textContent = '--';
    $('ovBatBar').style.width = '0%';
    $('ovBatTemp').textContent = '--';

    $('packagesBody').innerHTML = '<tr><td colspan="4" style="color:var(--text-muted)">Conecta un dispositivo para listar sus paquetes.</td></tr>';
}

async function loadDeviceData() {
    if (!state.selectedSerial) return;
    await Promise.all([loadDeviceInfo(), loadAnimations(), loadPackages()]);
}

async function loadDeviceInfo() {
    if (state.demoMode) {
        renderSpecs(DEMO_INFO);
        return;
    }
    const dev = state.devices.find((d) => d.serial === state.selectedSerial);
    if (!dev || dev.state !== 'device') {
        $('headerDeviceSub').textContent = `Estado ADB: ${dev?.state || 'Desconectado'}`;
        $('heroModel').textContent = dev?.model || 'Autoriza USB en tu teléfono';
        $('heroMeta').textContent = 'Acepta el diálogo "Permitir depuración por USB" en la pantalla del teléfono';
        return;
    }
    const data = await apiGet('device_info', { serial: state.selectedSerial });
    if (data.ok) renderSpecs(data.info);
}

function renderSpecs(info) {
    const batPct = info.batteryLevel !== null ? Math.max(0, Math.min(100, Number(info.batteryLevel))) : null;
    const storageMatch = String(info.storage || '').match(/(\d+)%/);
    const storagePct = storageMatch ? Math.max(0, Math.min(100, Number(storageMatch[1]))) : 0;

    $('headerDeviceSub').textContent = `${info.manufacturer} ${info.model} · Android ${info.androidVersion} (SDK ${info.sdk})`;
    $('heroBrand').textContent = String(info.manufacturer || 'Android').toUpperCase();
    $('heroModel').textContent = info.model || 'Dispositivo Android';
    $('heroMeta').textContent = `Android ${info.androidVersion} · SDK ${info.sdk} · ${info.resolution}`;

    $('subBatPct').textContent = batPct !== null ? `${batPct}%` : '--%';
    $('subBatTemp').textContent = info.batteryTemp !== null ? `${info.batteryTemp} °C` : 'Temperatura N/D';
    $('subRes').textContent = info.resolution || 'N/D';
    $('subCarrier').textContent = info.carrier || 'Sin SIM';

    $('ovBatText').textContent = batPct !== null ? `${batPct}%` : 'N/D';
    $('ovBatBar').style.width = `${batPct ?? 0}%`;
    $('ovBatTemp').textContent = info.batteryTemp !== null ? `${info.batteryTemp} °C` : 'N/D';

    $('ovStorageText').textContent = info.storage || 'N/D';
    $('ovStorageBar').style.width = `${storagePct}%`;
}

async function loadAnimations() {
    if (state.demoMode) {
        updateAnimDisplay(demoAnimations);
        return;
    }
    const data = await apiGet('get_animations', { serial: state.selectedSerial });
    if (data.ok && data.animations) {
        updateAnimDisplay(data.animations);
    }
}

function updateAnimDisplay(anims) {
    setSelectClosest('animWindow', anims.window);
    setSelectClosest('animTransition', anims.transition);
    setSelectClosest('animAnimator', anims.animator);

    const w = parseFloat(anims.window);
    const t = parseFloat(anims.transition);
    const d = parseFloat(anims.animator);

    $('ovAnimWin').textContent = `${anims.window}x`;
    $('ovAnimTrans').textContent = `${anims.transition}x`;
    $('ovAnimDur').textContent = `${anims.animator}x`;

    let label = 'Personalizado';
    if (w === 0 && t === 0 && d === 0) label = 'Turbo (Como nuevo)';
    else if (w === 0.5 && t === 0.5 && d === 0.5) label = 'Ágil (0.5x)';
    else if (w === 1 && t === 1 && d === 1) label = 'Stock (1.0x)';
    $('ovAnimState').textContent = label;
}

function setSelectClosest(id, val) {
    const sel = $(id);
    const num = parseFloat(val);
    const normalized = Number.isNaN(num) ? '1.0' : (num === 0 ? '0' : String(num));
    for (const opt of sel.options) {
        if (parseFloat(opt.value) === parseFloat(normalized)) {
            sel.value = opt.value;
            return;
        }
    }
}

async function applyAnimations(windowVal, transitionVal, animatorVal) {
    if (!state.selectedSerial) return showToast('Selecciona un dispositivo primero.');

    if (state.demoMode) {
        demoAnimations = { window: windowVal, transition: transitionVal, animator: animatorVal };
        appendLogs([
            { ok: true, command: `adb -s ${state.selectedSerial} shell settings put global window_animation_scale ${windowVal}`, stdout: '(demo ok)', durationMs: 12 },
            { ok: true, command: `adb -s ${state.selectedSerial} shell settings put global transition_animation_scale ${transitionVal}`, stdout: '(demo ok)', durationMs: 11 },
            { ok: true, command: `adb -s ${state.selectedSerial} shell settings put global animator_duration_scale ${animatorVal}`, stdout: '(demo ok)', durationMs: 10 },
        ]);
        await loadAnimations();
        showToast(`Escalas de animación ajustadas a ${windowVal}x (Demo).`);
        return;
    }

    const data = await apiPost('set_animations', {
        serial: state.selectedSerial,
        window: windowVal,
        transition: transitionVal,
        animator: animatorVal,
    });
    showToast(data.message || (data.ok ? 'Escalas actualizadas.' : 'Error'));
    await loadAnimations();
}

async function applyComoNuevo() {
    if (!state.selectedSerial) return showToast('Selecciona un dispositivo primero.');
    if (state.demoMode) {
        await applyAnimations('0', '0', '0');
        appendLogs([{ ok: true, command: `adb -s ${state.selectedSerial} shell pm trim-caches 999999999999`, stdout: '(demo ok)', durationMs: 28 }]);
        showToast('Perfil "Como nuevo" aplicado (Demo).');
        return;
    }
    const data = await apiPost('apply_como_nuevo', {
        serial: state.selectedSerial,
        zeroAnimations: true,
        trimCache: true,
    });
    showToast(data.message || 'Perfil aplicado.');
    await loadAnimations();
}

async function loadPackages() {
    if (!state.selectedSerial) return;
    const filter = state.currentFilter;

    if (state.demoMode) {
        if (filter === 'bloatware') {
            state.packages = demoPackages.filter((p) => p.isBloatware);
        } else if (filter === 'uninstalled') {
            state.packages = demoPackages.filter((p) => p.installed === false);
        } else {
            state.packages = demoPackages;
        }
        renderPackages();
        return;
    }

    $('packagesBody').innerHTML = '<tr><td colspan="4" style="color:var(--text-muted)">Cargando paquetes...</td></tr>';
    const data = await apiGet('list_packages', { serial: state.selectedSerial, filter });
    if (data.ok) {
        state.packages = data.packages || [];
        renderPackages();
    } else {
        $('packagesBody').innerHTML = `<tr><td colspan="4" style="color:#ff7b72">${escapeHtml(data.error || 'Error al cargar paquetes')}</td></tr>`;
    }
}

function renderPackages() {
    const query = ($('pkgSearch').value || '').trim().toLowerCase();
    const rows = state.packages.filter((p) => {
        if (!query) return true;
        return p.package.toLowerCase().includes(query) || (p.label && p.label.toLowerCase().includes(query));
    });

    $('pkgCount').textContent = `${rows.length} apps`;

    if (rows.length === 0) {
        $('packagesBody').innerHTML = '<tr><td colspan="4" style="color:var(--text-muted)">No hay aplicaciones en esta categoría.</td></tr>';
        return;
    }

    $('packagesBody').innerHTML = rows.map((p) => {
        const isInstalled = p.installed !== false;
        const badge = !isInstalled
            ? `<span class="badge badge-caution">Eliminada</span>`
            : (p.isBloatware
                ? `<span class="badge ${p.safety === 'caution' ? 'badge-caution' : 'badge-safe'}">${p.safety === 'caution' ? 'Precaución' : 'Segura de quitar'} · ${escapeHtml(p.category || '')}</span>`
                : `<span class="badge badge-neutral">App</span>`);
        const desc = p.label ? `<strong>${escapeHtml(p.label)}</strong>` : '<span style="color:var(--text-muted)">Aplicación</span>';

        const actionBtn = isInstalled
            ? `<button class="danger" onclick="pkgOp('${escapeHtml(p.package)}', 'uninstall')">Quitar</button>`
            : `<button class="solid-accent" onclick="pkgOp('${escapeHtml(p.package)}', 'restore')">Restaurar</button>`;

        return `
            <tr>
                <td><div class="pkg-name" style="${isInstalled ? '' : 'opacity:0.65;'}">${escapeHtml(p.package)}</div></td>
                <td>${desc}</td>
                <td>${badge}</td>
                <td><div style="display:flex; gap:6px; flex-wrap:wrap;">${actionBtn}</div></td>
            </tr>
        `;
    }).join('');
}

window.pkgOp = async function (pkg, operation) {
    if (!state.selectedSerial) return;
    const actionLabel = operation === 'uninstall' ? 'desinstalar para el usuario actual (--user 0)' : 'restaurar';
    if (!confirm(`¿Seguro que quieres ${actionLabel} el paquete?\n\n${pkg}`)) return;

    if (state.demoMode) {
        const cmd = operation === 'uninstall'
            ? `adb -s ${state.selectedSerial} shell pm uninstall --user 0 ${pkg}`
            : `adb -s ${state.selectedSerial} shell cmd package install-existing ${pkg}`;
        appendLogs([{ ok: true, command: cmd, stdout: 'Success (demo)', durationMs: 35 }]);
        if (operation === 'uninstall') {
            const found = demoPackages.find((p) => p.package === pkg);
            if (found) found.installed = false;
        } else if (operation === 'restore') {
            const found = demoPackages.find((p) => p.package === pkg);
            if (found) found.installed = true;
        }
        showToast(`${pkg}: ${operation === 'uninstall' ? 'desinstalada' : 'restaurada'} (Demo)`);
        await loadPackages();
        return;
    }

    const data = await apiPost('package_action', {
        serial: state.selectedSerial,
        package: pkg,
        operation,
    });
    showToast(data.ok ? `${pkg}: ${data.output || 'Listo'}` : `Error: ${data.output || data.error}`);
    await loadPackages();
};

async function runQuickAction(commandKey) {
    if (commandKey !== 'restart_adb' && !state.selectedSerial) {
        return showToast('Selecciona un dispositivo primero.');
    }
    if (commandKey.startsWith('reboot') && !confirm('¿Confirmas reiniciar el dispositivo?')) {
        return;
    }
    if (state.demoMode) {
        appendLogs([{ ok: true, command: `adb ${commandKey}`, stdout: '(demo ok)', durationMs: 18 }]);
        return showToast(`Acción ${commandKey} ejecutada (Demo).`);
    }
    const data = await apiPost('quick_action', {
        serial: state.selectedSerial,
        commandKey,
    });
    showToast(data.message || 'Listo');
    if (commandKey === 'restart_adb') {
        await refreshStatus();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Sidebar navigation
    document.querySelectorAll('.nav-item').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.nav-item').forEach((b) => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach((p) => p.classList.remove('active'));
            btn.classList.add('active');
            $(`tab-${btn.dataset.tab}`).classList.add('active');
            $('pageTitle').textContent = btn.dataset.title || 'DroidCore';
        });
    });

    $('refreshBtn').addEventListener('click', refreshStatus);
    $('installAdbBtn')?.addEventListener('click', async () => {
        const btn = $('installAdbBtn');
        btn.disabled = true;
        btn.textContent = 'Descargando Platform-Tools...';
        try {
            const data = await apiPost('install_adb', {});
            if (data.ok) {
                showToast(data.message || 'ADB instalado correctamente.');
                await refreshStatus();
            } else {
                showToast(data.error || 'No se pudo instalar ADB.');
            }
        } catch (e) {
            showToast('Error de red al descargar ADB.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Instalar ADB automáticamente';
        }
    });

    $('deviceSelect').addEventListener('change', (e) => {
        state.selectedSerial = e.target.value;
        loadDeviceData();
    });

    $('comoNuevoBtn').addEventListener('click', applyComoNuevo);
    $('quickTrimHeaderBtn')?.addEventListener('click', applyComoNuevo);

    $('ovPresetTurbo')?.addEventListener('click', () => applyAnimations('0', '0', '0'));
    $('ovPresetAgil')?.addEventListener('click', () => applyAnimations('0.5', '0.5', '0.5'));
    $('ovPresetStock')?.addEventListener('click', () => applyAnimations('1.0', '1.0', '1.0'));

    $('presetTurbo').addEventListener('click', () => applyAnimations('0', '0', '0'));
    $('presetAgil').addEventListener('click', () => applyAnimations('0.5', '0.5', '0.5'));
    $('presetStock').addEventListener('click', () => applyAnimations('1.0', '1.0', '1.0'));
    $('saveCustomAnim').addEventListener('click', () => {
        applyAnimations($('animWindow').value, $('animTransition').value, $('animAnimator').value);
    });

    document.querySelectorAll('#pkgFilterPills .filter-pill').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#pkgFilterPills .filter-pill').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            state.currentFilter = btn.dataset.filter;
            loadPackages();
        });
    });
    $('pkgSearch').addEventListener('input', renderPackages);
    $('reloadPkgsBtn').addEventListener('click', loadPackages);

    document.querySelectorAll('[data-quick]').forEach((btn) => {
        btn.addEventListener('click', () => runQuickAction(btn.dataset.quick));
    });

    $('toggleConsoleBtn')?.addEventListener('click', () => {
        const sec = $('consoleSection');
        const hidden = sec.classList.toggle('hidden');
        $('toggleConsoleBtn').textContent = hidden
            ? '>_ Ver consola técnica'
            : '>_ Ocultar consola técnica';
    });

    $('clearLogBtn').addEventListener('click', () => {
        $('consoleLog').innerHTML = '<div class="console-empty" style="color:var(--text-dim)">Consola limpia.</div>';
    });

    refreshStatus();
});
