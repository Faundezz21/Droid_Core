@echo off
setlocal enabledelayedexpansion
title Proyecto ADB - Launcher
cd /d "%~dp0"

REM 1. Buscar PHP en PATH o en rutas comunes de Laragon
set "PHP_BIN=php"
where php >nul 2>&1
if %errorlevel% neq 0 (
    for %%D in ("C:\laragon\bin\php" "D:\laragon\bin\php" "D:\Programacion\laragon\bin\php") do (
        if exist %%D (
            for /d %%P in ("%%~D\php-*") do (
                if exist "%%~P\php.exe" set "PHP_BIN=%%~P\php.exe"
            )
        )
    )
)

REM 2. Auto-instalar Android Platform-Tools (ADB) si no existe
where adb >nul 2>&1
if %errorlevel% neq 0 (
    if not exist "%~dp0bin\platform-tools\adb.exe" (
        echo [Proyecto ADB] Descargando Android Platform-Tools oficial de Google...
        if not exist "%~dp0bin" mkdir "%~dp0bin"
        powershell -NoProfile -ExecutionPolicy Bypass -Command "try { Invoke-WebRequest -Uri 'https://dl.google.com/android/repository/platform-tools-latest-windows.zip' -OutFile '%~dp0bin\platform-tools.zip' -UseBasicParsing; Expand-Archive -Path '%~dp0bin\platform-tools.zip' -DestinationPath '%~dp0bin' -Force; Remove-Item '%~dp0bin\platform-tools.zip' -Force } catch { Write-Host 'No se pudo descargar automaticamente, podras hacerlo desde la web.' }"
    )
)

REM 3. Levantar servidor local silencioso y abrir como App de Escritorio
wscript //nologo "%~dp0run_proyecto_adb.vbs"
exit
