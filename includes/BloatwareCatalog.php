<?php
declare(strict_types=1);

class BloatwareCatalog
{
    /**
     * Curated catalog of common preinstalled bloatware / carrier apps.
     * Keys are exact package names or prefixes ending with '*'.
     */
    private const CATALOG = [
        // Meta / Facebook preinstalled stubs & services
        'com.facebook.katana' => ['label' => 'Facebook', 'category' => 'Redes / Terceros', 'safety' => 'safe'],
        'com.facebook.system' => ['label' => 'Facebook App Installer', 'category' => 'Meta Stub', 'safety' => 'safe'],
        'com.facebook.appmanager' => ['label' => 'Facebook App Manager', 'category' => 'Meta Stub', 'safety' => 'safe'],
        'com.facebook.services' => ['label' => 'Facebook Services', 'category' => 'Meta Stub', 'safety' => 'safe'],
        'com.instagram.android' => ['label' => 'Instagram', 'category' => 'Redes / Terceros', 'safety' => 'safe'],

        // Carrier bloatware (LATAM / US / Global)
        'com.claro.*' => ['label' => 'App de Operadora Claro', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.americamovil.*' => ['label' => 'Servicios América Móvil / Claro', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.movistar.*' => ['label' => 'App de Operadora Movistar', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.telefonica.*' => ['label' => 'Servicios Telefónica / Movistar', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.telcel.*' => ['label' => 'App de Operadora Telcel', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.entel.*' => ['label' => 'App de Operadora Entel', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.tigo.*' => ['label' => 'App de Operadora Tigo', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.personal.*' => ['label' => 'App de Operadora Personal', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.att.*' => ['label' => 'App de Operadora AT&T', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.verizon.*' => ['label' => 'App de Operadora Verizon', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.tmobile.*' => ['label' => 'App de Operadora T-Mobile', 'category' => 'Operadora', 'safety' => 'safe'],
        'com.ironsource.appcloud*' => ['label' => 'AppCloud (Instalador de promociones)', 'category' => 'Adware / Bloat', 'safety' => 'safe'],
        'com.aura.oobe*' => ['label' => 'Aura / Instalador de apps de operadora', 'category' => 'Adware / Bloat', 'safety' => 'safe'],

        // Samsung bloatware
        'com.samsung.android.bixby.agent' => ['label' => 'Bixby Voice', 'category' => 'Samsung', 'safety' => 'safe'],
        'com.samsung.android.bixby.wakeup' => ['label' => 'Bixby Wakeup', 'category' => 'Samsung', 'safety' => 'safe'],
        'com.samsung.android.app.spage' => ['label' => 'Samsung Free / Daily', 'category' => 'Samsung', 'safety' => 'safe'],
        'com.samsung.android.game.gamehome' => ['label' => 'Samsung Game Launcher', 'category' => 'Samsung', 'safety' => 'safe'],
        'com.samsung.android.arzone' => ['label' => 'Samsung AR Zone', 'category' => 'Samsung', 'safety' => 'safe'],
        'com.samsung.android.aremoji' => ['label' => 'Samsung AR Emoji', 'category' => 'Samsung', 'safety' => 'safe'],
        'com.samsung.sree' => ['label' => 'Samsung Global Goals', 'category' => 'Samsung', 'safety' => 'safe'],
        'com.samsung.android.kidsinstaller' => ['label' => 'Samsung Kids Installer', 'category' => 'Samsung', 'safety' => 'safe'],

        // Xiaomi / MIUI / HyperOS bloatware
        'com.miui.analytics' => ['label' => 'MIUI Analytics (Telemetría)', 'category' => 'Xiaomi / MIUI', 'safety' => 'safe'],
        'com.miui.msa.global' => ['label' => 'MSA (MIUI System Ads)', 'category' => 'Xiaomi / MIUI', 'safety' => 'safe'],
        'com.xiaomi.mipicks' => ['label' => 'GetApps (Tienda Xiaomi)', 'category' => 'Xiaomi / MIUI', 'safety' => 'safe'],
        'com.miui.daemon' => ['label' => 'MIUI Daemon (Telemetría)', 'category' => 'Xiaomi / MIUI', 'safety' => 'caution'],
        'com.miui.videoplayer' => ['label' => 'Mi Video', 'category' => 'Xiaomi / MIUI', 'safety' => 'safe'],
        'com.miui.player' => ['label' => 'Mi Music', 'category' => 'Xiaomi / MIUI', 'safety' => 'safe'],
        'com.xiaomi.glgm' => ['label' => 'Xiaomi Games', 'category' => 'Xiaomi / MIUI', 'safety' => 'safe'],
        'com.mi.globalbrowser' => ['label' => 'Mi Browser', 'category' => 'Xiaomi / MIUI', 'safety' => 'safe'],

        // Motorola bloatware
        'com.motorola.ccc.notification' => ['label' => 'Motorola Notifications', 'category' => 'Motorola', 'safety' => 'safe'],
        'com.motorola.demo' => ['label' => 'Motorola Retail Demo', 'category' => 'Motorola', 'safety' => 'safe'],
        'com.motorola.genie' => ['label' => 'Moto Help / Device Help', 'category' => 'Motorola', 'safety' => 'safe'],

        // Microsoft / Preinstalled Partner Apps
        'com.microsoft.skydrive' => ['label' => 'OneDrive', 'category' => 'Partner / Preinstalada', 'safety' => 'safe'],
        'com.linkedin.android' => ['label' => 'LinkedIn', 'category' => 'Partner / Preinstalada', 'safety' => 'safe'],
        'com.netflix.mediaclient' => ['label' => 'Netflix', 'category' => 'Partner / Preinstalada', 'safety' => 'safe'],
        'com.netflix.partner.activation' => ['label' => 'Netflix Partner Activation', 'category' => 'Partner / Preinstalada', 'safety' => 'safe'],
        'com.spotify.music' => ['label' => 'Spotify', 'category' => 'Partner / Preinstalada', 'safety' => 'safe'],
        'com.zhiliaoapp.musically' => ['label' => 'TikTok', 'category' => 'Partner / Preinstalada', 'safety' => 'safe'],
    ];

    public static function identify(string $packageName): ?array
    {
        if (isset(self::CATALOG[$packageName])) {
            return self::CATALOG[$packageName];
        }

        foreach (self::CATALOG as $pattern => $meta) {
            if (str_ends_with($pattern, '*')) {
                $prefix = substr($pattern, 0, -1);
                if (str_starts_with($packageName, $prefix)) {
                    return $meta;
                }
            }
        }

        return null;
    }
}
