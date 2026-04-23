@echo off
set PORT=8000
set HOST=127.0.0.1
set PHP_BIN=php
if exist C:\xampp\php\php.exe set PHP_BIN=C:\xampp\php\php.exe

set START_URL=http://%HOST%:%PORT%/index.php

echo Lancement de GStock...
start /B %PHP_BIN% -S %HOST%:%PORT% -t www/
timeout /t 2 /nobreak > nul
start %START_URL%
echo Serveur actif sur %START_URL%
pause
