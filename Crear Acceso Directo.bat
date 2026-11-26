@echo off
cd /d "%~dp0"
powershell -NoProfile -ExecutionPolicy Bypass -Command "$s=(New-Object -COM WScript.Shell).CreateShortcut([Environment]::GetFolderPath('Desktop')+'\DroidCore ADB.lnk'); $s.TargetPath='%~dp0DroidCoreADB.exe'; $s.WorkingDirectory='%~dp0'; $s.IconLocation='%~dp0assets\img\logo.ico'; $s.Description='DroidCore ADB - Android Como Nuevo'; $s.Save()"
echo Acceso directo creado en el Escritorio: DroidCore ADB.lnk
timeout /t 2 /nobreak >nul
