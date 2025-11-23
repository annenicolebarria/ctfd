@echo off
echo Creating detailed manifest file...
mkdir "public\build" 2>nul
echo {
  "resources/css/app.css": {
    "file": "assets/app.css",
    "src": "resources/css/app.css"
  },
  "resources/js/app.js": {
    "file": "assets/app.js",
    "src": "resources/js/app.js"
  }
} > "public\build\manifest.json"

echo Creating assets directory...
mkdir "public\build\assets" 2>nul

echo Creating empty asset files...
echo /* Empty CSS file */ > "public\build\assets\app.css"
echo // Empty JS file > "public\build\assets\app.js"

echo Manifest and asset files created successfully!
pause
