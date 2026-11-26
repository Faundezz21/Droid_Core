<?php
declare(strict_types=1);

class AdbRunner
{
    private string $adbPath = '';
    private array $commandLog = [];

    public function __construct(?string $customPath = null)
    {
        $this->adbPath = $this->resolveAdbPath($customPath);
    }

    /**
     * Locate adb executable on Windows/Laragon environments.
     */
    private function resolveAdbPath(?string $customPath): string
    {
        $candidates = [];

        if ($customPath !== null && $customPath !== '') {
            $candidates[] = $customPath;
        }

        // Local bundled platform-tools inside Proyecto-adb/bin/platform-tools/adb.exe
        $baseDir = dirname(__DIR__);
        $candidates[] = $baseDir . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'platform-tools' . DIRECTORY_SEPARATOR . 'adb.exe';
        $candidates[] = $baseDir . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'adb.exe';

        // Common Windows SDK & Laragon locations
        $localAppData = getenv('LOCALAPPDATA') ?: '';
        if ($localAppData !== '') {
            $candidates[] = $localAppData . DIRECTORY_SEPARATOR . 'Android' . DIRECTORY_SEPARATOR . 'Sdk' . DIRECTORY_SEPARATOR . 'platform-tools' . DIRECTORY_SEPARATOR . 'adb.exe';
        }
        $userProfile = getenv('USERPROFILE') ?: '';
        if ($userProfile !== '') {
            $candidates[] = $userProfile . DIRECTORY_SEPARATOR . 'AppData' . DIRECTORY_SEPARATOR . 'Local' . DIRECTORY_SEPARATOR . 'Android' . DIRECTORY_SEPARATOR . 'Sdk' . DIRECTORY_SEPARATOR . 'platform-tools' . DIRECTORY_SEPARATOR . 'adb.exe';
        }
        $candidates[] = 'C:\\platform-tools\\adb.exe';
        $candidates[] = 'C:\\adb\\adb.exe';

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        // Fallback: check system PATH via `where adb` on Windows
        $whereOutput = @shell_exec('where adb 2>NUL');
        if (is_string($whereOutput) && trim($whereOutput) !== '') {
            $lines = preg_split('/\r\n|\r|\n/', trim($whereOutput));
            if (!empty($lines[0]) && is_file(trim($lines[0]))) {
                return trim($lines[0]);
            }
        }

        return '';
    }

    public function isAvailable(): bool
    {
        return $this->adbPath !== '' && is_file($this->adbPath);
    }

    public function getAdbPath(): string
    {
        return $this->adbPath;
    }

    public function getCommandLog(): array
    {
        return $this->commandLog;
    }

    /**
     * Execute an ADB command with an array of arguments (safe against shell injection).
     *
     * @param string[] $args
     * @return array{ok: bool, exitCode: int, stdout: string, stderr: string, command: string, durationMs: int}
     */
    public function run(array $args, ?string $serial = null): array
    {
        if (!$this->isAvailable()) {
            return [
                'ok' => false,
                'exitCode' => -1,
                'stdout' => '',
                'stderr' => 'ADB no encontrado. Coloca platform-tools en bin/platform-tools/ o agrégalo al PATH.',
                'command' => 'adb ' . implode(' ', $args),
                'durationMs' => 0,
            ];
        }

        $cmdParts = [$this->adbPath];
        if ($serial !== null && $serial !== '') {
            if (!preg_match('/^[a-zA-Z0-9._:-]+$/', $serial)) {
                return [
                    'ok' => false,
                    'exitCode' => -1,
                    'stdout' => '',
                    'stderr' => 'Serial de dispositivo inválido.',
                    'command' => '',
                    'durationMs' => 0,
                ];
            }
            $cmdParts[] = '-s';
            $cmdParts[] = $serial;
        }

        foreach ($args as $arg) {
            $cmdParts[] = $arg;
        }

        $displayCmd = 'adb ' . ($serial ? "-s {$serial} " : '') . implode(' ', $args);
        $start = microtime(true);

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = @proc_open($cmdParts, $descriptors, $pipes);
        if (!is_resource($process)) {
            $result = [
                'ok' => false,
                'exitCode' => -1,
                'stdout' => '',
                'stderr' => 'No se pudo iniciar el proceso ADB.',
                'command' => $displayCmd,
                'durationMs' => 0,
            ];
            $this->commandLog[] = $result;
            return $result;
        }

        fclose($pipes[0]);
        $stdout = stream_get_contents($pipes[1]) ?: '';
        $stderr = stream_get_contents($pipes[2]) ?: '';
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);
        $durationMs = (int) round((microtime(true) - $start) * 1000);

        $result = [
            'ok' => $exitCode === 0,
            'exitCode' => $exitCode,
            'stdout' => trim($stdout),
            'stderr' => trim($stderr),
            'command' => $displayCmd,
            'durationMs' => $durationMs,
        ];

        $this->commandLog[] = $result;
        return $result;
    }

    /**
     * Convenience wrapper for `adb shell ...`
     *
     * @param string[] $shellArgs
     */
    public function shell(array $shellArgs, ?string $serial = null): array
    {
        return $this->run(array_merge(['shell'], $shellArgs), $serial);
    }

    /**
     * Parse `adb devices -l` into structured device entries.
     */
    public function listDevices(): array
    {
        $res = $this->run(['devices', '-l']);
        if (!$res['ok']) {
            return [];
        }

        $devices = [];
        $lines = preg_split('/\r\n|\r|\n/', $res['stdout']);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, 'List of devices')) {
                continue;
            }
            // Example: R58N123ABC device product:beyond1 model:SM_G973F device:beyond1 transport_id:1
            if (preg_match('/^(\S+)\s+(device|unauthorized|offline|recovery|sideload)\b(.*)$/', $line, $m)) {
                $serial = $m[1];
                $state = $m[2];
                $metaRaw = trim($m[3]);

                $model = '';
                $product = '';
                if (preg_match('/model:(\S+)/', $metaRaw, $mm)) {
                    $model = str_replace('_', ' ', $mm[1]);
                }
                if (preg_match('/product:(\S+)/', $metaRaw, $pm)) {
                    $product = $pm[1];
                }

                $devices[] = [
                    'serial' => $serial,
                    'state' => $state,
                    'model' => $model ?: $serial,
                    'product' => $product,
                ];
            }
        }

        return $devices;
    }
}
