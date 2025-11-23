@echo off
echo Creating Vite manifest and assets...

mkdir "public\build" 2>nul
mkdir "public\build\assets" 2>nul

echo Creating manifest file...
echo {> manifest.tmp
echo   "resources/css/app.css": {>> manifest.tmp
echo     "file": "assets/app.css",>> manifest.tmp
echo     "src": "resources/css/app.css">> manifest.tmp
echo   },>> manifest.tmp
echo   "resources/js/app.js": {>> manifest.tmp
echo     "file": "assets/app.js",>> manifest.tmp
echo     "src": "resources/js/app.js">> manifest.tmp
echo   }>> manifest.tmp
echo }>> manifest.tmp

move /Y manifest.tmp "public\build\manifest.json"

echo Creating empty asset files...
echo /* Empty CSS file */ > "public\build\assets\app.css"
echo // Empty JS file > "public\build\assets\app.js"

echo Done! Try refreshing your Laravel application.
pause
