@echo off
cd C:\xampp\htdocs\zips_ms_with_livewire
start cmd /k "php artisan serve --host=0.0.0.0 --port=8080"

cd C:\xampp\htdocs\ZMIS
start cmd /k "php artisan serve --host=0.0.0.0 --port=8090"