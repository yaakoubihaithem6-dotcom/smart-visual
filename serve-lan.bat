@echo off
cd /d "%~dp0"
echo Demarrage : php artisan serve:lan (ecoute 0.0.0.0 - telephone + QR sur le port 8000)
echo Arreter avec Ctrl+C
php artisan serve:lan
pause
