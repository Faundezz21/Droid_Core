<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/includes/AdbRunner.php';
require_once __DIR__ . '/includes/BloatwareCatalog.php';

$runner = new AdbRunner();
$action = $_GET['action'] ?? '';

function jsonResponse(array $data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function getJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function requireSerial(?string $serial): string
{
    $serial = trim((string) $serial);
    if ($serial === '' || !preg_match('/^[a-zA-Z0-9._:-]+$/', $serial)) {
        jsonResponse(['ok' => false, 'error' => 'Debes seleccionar un dispositivo válido.'], 400);
    }
    return $serial;
}

function requireValidPackage(?string $pkg): string
{
    $pkg = trim((string) $pkg);
    if ($pkg === '' || !preg_match('/^[a-zA-Z0-9._-]+$/', $pkg) || str_contains($pkg, '..')) {
        jsonResponse(['ok' => false, 'error' => 'Nombre de paquete inválido.'], 400);
    }
    return $pkg;
}

switch ($action) {
    case 'status': {
        $available = $runner->isAvailable();
        $devices = $available ? $runner->listDevices() : [];
        jsonResponse([
            'ok' => true,
            'adbAvailable' => $available,
            'adbPath' => $runner->getAdbPath(),
            'devices' => $devices,
            'logs' => $runner->getCommandLog(),
        ]);
    }

    case 'device_info': {
        if (!$runner->isAvailable()) {
            jsonResponse(['ok' => false, 'error' => 'ADB no disponible.'], 503);
        }
        $serial = requireSerial($_GET['serial'] ?? '');

        $manufacturer = $runner->shell(['getprop', 'ro.product.manufacturer'], $serial)['stdout'] ?? '';
        $model = $runner->shell(['getprop', 'ro.product.model'], $serial)['stdout'] ?? '';
        $androidVer = $runner->shell(['getprop', 'ro.build.version.release'], $serial)['stdout'] ?? '';
        $sdk = $runner->shell(['getprop', 'ro.build.version.sdk'], $serial)['stdout'] ?? '';
        $carrier = $runner->shell(['getprop', 'gsm.operator.alpha'], $serial)['stdout'] ?? '';

        $batteryRaw = $runner->shell(['dumpsys', 'battery'], $serial)['stdout'] ?? '';
        $batteryLevel = null;
        $batteryTemp = null;
        if (preg_match('/level:\s*(\d+)/i', $batteryRaw, $m)) {
            $batteryLevel = (int) $m[1];
        }
        if (preg_match('/temperature:\s*(\d+)/i', $batteryRaw, $m)) {
            $batteryTemp = round(((int) $m[1]) / 10, 1);
        }

        $wmSize = $runner->shell(['wm', 'size'], $serial)['stdout'] ?? '';
        $resolution = preg_match('/Physical size:\s*(\S+)/i', $wmSize, $m) ? $m[1] : '';

        $dfRaw = $runner->shell(['df', '-h', '/data'], $serial)['stdout'] ?? '';
        $storageSummary = '';
        $dfLines = preg_split('/\r\n|\r|\n/', trim($dfRaw));
        if (count($dfLines) >= 2) {
            $cols = preg_split('/\s+/', trim($dfLines[1]));
            if (count($cols) >= 5) {
                // Filesystem Size Used Avail Use%
                $storageSummary = "{$cols[2]} usados / {$cols[1]} ({$cols[4]})";
            }
        }

        $cleanCarrier = trim(preg_replace('/\s*,\s*/', ', ', trim($carrier)), " ,\t\n\r\0\x0B");

        jsonResponse([
            'ok' => true,
            'info' => [
                'manufacturer' => $manufacturer ?: 'Desconocido',
                'model' => $model ?: $serial,
                'androidVersion' => $androidVer ?: '?',
                'sdk' => $sdk ?: '?',
                'carrier' => $cleanCarrier ?: 'Sin SIM / Libre',
                'batteryLevel' => $batteryLevel,
                'batteryTemp' => $batteryTemp,
                'resolution' => $resolution ?: 'N/D',
                'storage' => $storageSummary ?: 'N/D',
            ],
            'logs' => $runner->getCommandLog(),
        ]);
    }

    case 'get_animations': {
        if (!$runner->isAvailable()) {
            jsonResponse(['ok' => false, 'error' => 'ADB no disponible.'], 503);
        }
        $serial = requireSerial($_GET['serial'] ?? '');

        $keys = [
            'window' => 'window_animation_scale',
            'transition' => 'transition_animation_scale',
            'animator' => 'animator_duration_scale',
        ];
        $values = [];
        foreach ($keys as $alias => $settingKey) {
            $res = $runner->shell(['settings', 'get', 'global', $settingKey], $serial);
            $val = trim($res['stdout']);
            if ($val === '' || $val === 'null') {
                $val = '1.0';
            }
            $values[$alias] = $val;
        }

        jsonResponse([
            'ok' => true,
            'animations' => $values,
            'logs' => $runner->getCommandLog(),
        ]);
    }

    case 'set_animations': {
        if (!$runner->isAvailable()) {
            jsonResponse(['ok' => false, 'error' => 'ADB no disponible.'], 503);
        }
        $body = getJsonBody();
        $serial = requireSerial($body['serial'] ?? '');

        $allowed = ['0', '0.0', '0.25', '0.5', '0.75', '1', '1.0', '1.5', '2', '2.0'];
        $map = [
            'window_animation_scale' => (string) ($body['window'] ?? '0'),
            'transition_animation_scale' => (string) ($body['transition'] ?? '0'),
            'animator_duration_scale' => (string) ($body['animator'] ?? '0'),
        ];

        foreach ($map as $key => $val) {
            if (!in_array($val, $allowed, true)) {
                jsonResponse(['ok' => false, 'error' => "Valor de escala inválido para {$key}."], 400);
            }
        }

        $allOk = true;
        foreach ($map as $key => $val) {
            $res = $runner->shell(['settings', 'put', 'global', $key, $val], $serial);
            if (!$res['ok']) {
                $allOk = false;
            }
        }

        jsonResponse([
            'ok' => $allOk,
            'message' => $allOk ? 'Escalas de animación actualizadas.' : 'Alguna escala no se pudo actualizar.',
            'logs' => $runner->getCommandLog(),
        ]);
    }

    case 'list_packages': {
        if (!$runner->isAvailable()) {
            jsonResponse(['ok' => false, 'error' => 'ADB no disponible.'], 503);
        }
        $serial = requireSerial($_GET['serial'] ?? '');
        $filter = $_GET['filter'] ?? 'bloatware';

        $parseList = static function (string $stdout): array {
            $map = [];
            $lines = preg_split('/\r\n|\r|\n/', $stdout);
            foreach ($lines as $line) {
                $line = trim($line);
                if (str_starts_with($line, 'package:')) {
                    $pkg = substr($line, 8);
                    $map[$pkg] = true;
                }
            }
            return $map;
        };

        // Lista de paquetes actualmente instalados para el usuario 0
        $installedRes = $runner->shell(['pm', 'list', 'packages'], $serial);
        if (!$installedRes['ok']) {
            jsonResponse([
                'ok' => false,
                'error' => $installedRes['stderr'] ?: 'Error al listar paquetes.',
                'logs' => $runner->getCommandLog(),
            ], 500);
        }
        $installedSet = $parseList($installedRes['stdout']);

        $args = ['pm', 'list', 'packages'];
        if ($filter === 'third_party') {
            $args[] = '-3';
        } elseif ($filter === 'system') {
            $args[] = '-s';
        } elseif ($filter === 'disabled') {
            $args[] = '-d';
        } elseif (in_array($filter, ['bloatware', 'uninstalled', 'all'], true)) {
            // -u incluye paquetes desinstalados para --user 0 que aún pueden restaurarse
            $args[] = '-u';
        }

        $res = ($args === ['pm', 'list', 'packages']) ? $installedRes : $runner->shell($args, $serial);
        if (!$res['ok']) {
            jsonResponse([
                'ok' => false,
                'error' => $res['stderr'] ?: 'Error al listar paquetes.',
                'logs' => $runner->getCommandLog(),
            ], 500);
        }

        $targetSet = $parseList($res['stdout']);
        $packages = [];
        foreach (array_keys($targetSet) as $pkg) {
            $isInstalled = isset($installedSet[$pkg]);
            if ($filter === 'uninstalled' && $isInstalled) {
                continue;
            }

            $bloatMeta = BloatwareCatalog::identify($pkg);
            if ($filter === 'bloatware' && $bloatMeta === null) {
                continue;
            }

            $packages[] = [
                'package' => $pkg,
                'installed' => $isInstalled,
                'isBloatware' => $bloatMeta !== null,
                'label' => $bloatMeta['label'] ?? null,
                'category' => $bloatMeta['category'] ?? null,
                'safety' => $bloatMeta['safety'] ?? null,
            ];
        }

        usort($packages, fn($a, $b) => strcmp($a['package'], $b['package']));

        jsonResponse([
            'ok' => true,
            'count' => count($packages),
            'packages' => $packages,
            'logs' => $runner->getCommandLog(),
        ]);
    }

    case 'package_action': {
        if (!$runner->isAvailable()) {
            jsonResponse(['ok' => false, 'error' => 'ADB no disponible.'], 503);
        }
        $body = getJsonBody();
        $serial = requireSerial($body['serial'] ?? '');
        $pkg = requireValidPackage($body['package'] ?? '');
        $op = $body['operation'] ?? '';

        switch ($op) {
            case 'uninstall':
                $res = $runner->shell(['pm', 'uninstall', '--user', '0', $pkg], $serial);
                break;
            case 'restore':
                $res = $runner->shell(['cmd', 'package', 'install-existing', $pkg], $serial);
                break;
            case 'disable':
                $res = $runner->shell(['pm', 'disable-user', '--user', '0', $pkg], $serial);
                break;
            case 'enable':
                $res = $runner->shell(['pm', 'enable', $pkg], $serial);
                break;
            default:
                jsonResponse(['ok' => false, 'error' => 'Operación no soportada.'], 400);
        }

        $success = $res['ok'] && !str_contains(strtolower($res['stdout']), 'failure');
        jsonResponse([
            'ok' => $success,
            'output' => $res['stdout'] ?: $res['stderr'],
            'logs' => $runner->getCommandLog(),
        ]);
    }

    case 'apply_como_nuevo': {
        if (!$runner->isAvailable()) {
            jsonResponse(['ok' => false, 'error' => 'ADB no disponible.'], 503);
        }
        $body = getJsonBody();
        $serial = requireSerial($body['serial'] ?? '');
        $zeroAnimations = (bool) ($body['zeroAnimations'] ?? true);
        $trimCache = (bool) ($body['trimCache'] ?? true);

        if ($zeroAnimations) {
            $runner->shell(['settings', 'put', 'global', 'window_animation_scale', '0'], $serial);
            $runner->shell(['settings', 'put', 'global', 'transition_animation_scale', '0'], $serial);
            $runner->shell(['settings', 'put', 'global', 'animator_duration_scale', '0'], $serial);
        }

        if ($trimCache) {
            $runner->shell(['pm', 'trim-caches', '999999999999'], $serial);
        }

        jsonResponse([
            'ok' => true,
            'message' => 'Perfil "Como nuevo" aplicado correctamente.',
            'logs' => $runner->getCommandLog(),
        ]);
    }

    case 'quick_action': {
        $body = getJsonBody();
        $commandKey = $body['commandKey'] ?? '';

        if ($commandKey === 'restart_adb') {
            if (!$runner->isAvailable()) {
                jsonResponse(['ok' => false, 'error' => 'ADB no disponible.'], 503);
            }
            $runner->run(['kill-server']);
            $res = $runner->run(['start-server']);
            jsonResponse([
                'ok' => $res['ok'],
                'message' => 'Servidor ADB reiniciado.',
                'logs' => $runner->getCommandLog(),
            ]);
        }

        if (!$runner->isAvailable()) {
            jsonResponse(['ok' => false, 'error' => 'ADB no disponible.'], 503);
        }
        $serial = requireSerial($body['serial'] ?? '');

        switch ($commandKey) {
            case 'trim_caches':
                $res = $runner->shell(['pm', 'trim-caches', '999999999999'], $serial);
                break;
            case 'reboot':
                $res = $runner->run(['reboot'], $serial);
                break;
            case 'reboot_recovery':
                $res = $runner->run(['reboot', 'recovery'], $serial);
                break;
            case 'reboot_bootloader':
                $res = $runner->run(['reboot', 'bootloader'], $serial);
                break;
            default:
                jsonResponse(['ok' => false, 'error' => 'Acción rápida desconocida.'], 400);
        }

        jsonResponse([
            'ok' => $res['ok'],
            'message' => $res['ok'] ? 'Comando ejecutado.' : ($res['stderr'] ?: 'Error al ejecutar comando.'),
            'logs' => $runner->getCommandLog(),
        ]);
    }

    case 'install_adb': {
        if ($runner->isAvailable()) {
            jsonResponse([
                'ok' => true,
                'adbPath' => $runner->getAdbPath(),
                'message' => 'ADB ya está disponible.',
            ]);
        }

        if (!function_exists('curl_init') || !class_exists('ZipArchive')) {
            jsonResponse(['ok' => false, 'error' => 'Se requieren las extensiones PHP curl y zip para auto-instalar ADB.'], 500);
        }

        $binDir = __DIR__ . DIRECTORY_SEPARATOR . 'bin';
        if (!is_dir($binDir) && !@mkdir($binDir, 0775, true)) {
            jsonResponse(['ok' => false, 'error' => 'No se pudo crear la carpeta bin/.'], 500);
        }

        $zipPath = $binDir . DIRECTORY_SEPARATOR . 'platform-tools.zip';
        $url = 'https://dl.google.com/android/repository/platform-tools-latest-windows.zip';

        $fp = @fopen($zipPath, 'wb');
        if (!$fp) {
            jsonResponse(['ok' => false, 'error' => 'No se pudo escribir platform-tools.zip.'], 500);
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_FILE => $fp,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 180,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_USERAGENT => 'Proyecto-ADB/1.0',
        ]);
        $downloaded = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);
        fclose($fp);

        if (!$downloaded || $httpCode >= 400) {
            @unlink($zipPath);
            jsonResponse(['ok' => false, 'error' => "Error al descargar Platform-Tools (HTTP {$httpCode}): {$curlErr}"], 502);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            @unlink($zipPath);
            jsonResponse(['ok' => false, 'error' => 'El archivo descargado no es un ZIP válido.'], 500);
        }

        $zip->extractTo($binDir);
        $zip->close();
        @unlink($zipPath);

        $newRunner = new AdbRunner();
        if (!$newRunner->isAvailable()) {
            jsonResponse(['ok' => false, 'error' => 'Se extrajo el ZIP pero no se encontró adb.exe.'], 500);
        }

        jsonResponse([
            'ok' => true,
            'adbPath' => $newRunner->getAdbPath(),
            'message' => 'Android Platform-Tools instalado correctamente.',
        ]);
    }

    default:
        jsonResponse(['ok' => false, 'error' => 'Acción no válida.'], 404);
}
