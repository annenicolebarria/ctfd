@echo off
echo Creating manifest file...
mkdir "public\build" 2>nul
echo { } > "public\build\manifest.json"
echo Manifest file created successfully!
pause
