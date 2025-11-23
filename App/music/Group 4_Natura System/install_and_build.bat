@echo off
echo Installing Node.js dependencies...
"C:\Program Files\nodejs\npm.cmd" install
echo Building assets...
"C:\Program Files\nodejs\npm.cmd" run build
echo Done! You can now start the server with: php artisan serve
pause
