<p align="center">
  <img src="assets/img/logo.svg" width="96" alt="DroidCore ADB Logo">
</p>

<h1 align="center">DroidCore ADB</h1>

<p align="center">
  Aplicación de escritorio para Windows (sin root) que permite optimizar teléfonos Android conectados por USB en segundos.
  <br>
  Desarrollado por <strong>Faundezz21</strong>.
</p>

## Características

- **Perfil "Dejar como nuevo" (1 clic):** Ajusta las 3 escalas de animación (`window_animation_scale`, `transition_animation_scale`, `animator_duration_scale`) a `0` y limpia cachés temporales (`pm trim-caches`).
- **Telemetría en vivo:** Muestra marca, modelo, versión de Android/SDK, batería, temperatura, almacenamiento, resolución y operadora.
- **Velocidad personalizada:** Cambia entre modos **Turbo (0x)**, **Ágil (0.5x)**, **Normal (1.0x)** o configura cada escala por separado.
- **Limpieza segura y reversible:** Identifica bloatware conocido de operadoras y fabricantes para desinstalarlo solo para el usuario actual (`pm uninstall --user 0`), sin borrar fotos ni chats, y con botón **Restaurar** (`cmd package install-existing`).
- **Auto-instalación de ADB:** Si no detecta `adb.exe`, lo descarga e instala automáticamente en `bin/platform-tools/` desde la interfaz.

## Requisitos y uso

1. Descarga el repositorio y abre **`DroidCoreADB.exe`** (requiere PHP 8+ en `PATH` o Laragon instalado, y Microsoft Edge/Chrome/Brave en Windows).
2. Activa **Depuración por USB** en tu teléfono Android y conéctalo por cable.
3. Si aún no tienes ADB en tu equipo, haz clic en **Instalar automáticamente** dentro de la app.
