@echo off
cd /d C:\laragon\www\pointage-gps

start cmd /k php artisan serve --host=127.0.0.1 --port=8000

timeout /t 5 /nobreak > nul

start "" http://127.0.0.1:8000