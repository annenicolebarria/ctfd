@echo off
echo Creating necessary directories...
mkdir public\build 2>nul

echo Installing dependencies...
"C:\Program Files\nodejs\npm.cmd" install

echo Building assets...
"C:\Program Files\nodejs\npm.cmd" run build

echo Creating a simple manifest file as a workaround...
echo { "resources/js/app.js": { "file": "assets/app.js" } } > public\build\manifest.json

echo.
echo If you still see the Vite manifest error, try:
echo 1. Delete the node_modules folder
echo 2. Delete the public/build folder
echo 3. Run this script again as Administrator

echo.
pause
