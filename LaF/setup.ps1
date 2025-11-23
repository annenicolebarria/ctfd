# PLMUN Lost and Found Platform - Setup Script
# Run this script after XAMPP installation

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "PLMUN Lost and Found Platform Setup" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if XAMPP is installed
$xamppPath = "C:\xampp"
if (-not (Test-Path $xamppPath)) {
    Write-Host "ERROR: XAMPP not found at $xamppPath" -ForegroundColor Red
    Write-Host "Please install XAMPP first from https://www.apachefriends.org/" -ForegroundColor Yellow
    exit 1
}

Write-Host "[1/5] Checking XAMPP installation..." -ForegroundColor Green
Write-Host "      XAMPP found at $xamppPath" -ForegroundColor Gray

# Create required directories
Write-Host ""
Write-Host "[2/5] Creating upload directories..." -ForegroundColor Green

$directories = @(
    "C:\xampp\htdocs\LaF\uploads\lost",
    "C:\xampp\htdocs\LaF\uploads\found",
    "C:\xampp\htdocs\LaF\assets\images"
)

foreach ($dir in $directories) {
    if (-not (Test-Path $dir)) {
        New-Item -ItemType Directory -Force -Path $dir | Out-Null
        Write-Host "      Created: $dir" -ForegroundColor Gray
    }
    else {
        Write-Host "      Already exists: $dir" -ForegroundColor Gray
    }
}

# Set folder permissions
Write-Host ""
Write-Host "[3/5] Setting folder permissions..." -ForegroundColor Green
try {
    icacls "C:\xampp\htdocs\LaF\uploads" /grant Everyone:F /T | Out-Null
    Write-Host "      Upload folder permissions set successfully" -ForegroundColor Gray
}
catch {
    Write-Host "      WARNING: Could not set permissions. You may need to do this manually." -ForegroundColor Yellow
}

# Check if Apache and MySQL are running
Write-Host ""
Write-Host "[4/5] Checking XAMPP services..." -ForegroundColor Green

$apacheRunning = Get-Process -Name "httpd" -ErrorAction SilentlyContinue
$mysqlRunning = Get-Process -Name "mysqld" -ErrorAction SilentlyContinue

if ($apacheRunning) {
    Write-Host "      Apache is running" -ForegroundColor Gray
}
else {
    Write-Host "      WARNING: Apache is not running" -ForegroundColor Yellow
    Write-Host "      Please start Apache from XAMPP Control Panel" -ForegroundColor Yellow
}

if ($mysqlRunning) {
    Write-Host "      MySQL is running" -ForegroundColor Gray
}
else {
    Write-Host "      WARNING: MySQL is not running" -ForegroundColor Yellow
    Write-Host "      Please start MySQL from XAMPP Control Panel" -ForegroundColor Yellow
}

# Display next steps
Write-Host ""
Write-Host "[5/5] Setup complete!" -ForegroundColor Green
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "NEXT STEPS:" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Start XAMPP services:" -ForegroundColor White
Write-Host "   - Open XAMPP Control Panel" -ForegroundColor Gray
Write-Host "   - Start Apache" -ForegroundColor Gray
Write-Host "   - Start MySQL" -ForegroundColor Gray
Write-Host ""
Write-Host "2. Create database:" -ForegroundColor White
Write-Host "   - Open: http://localhost/phpmyadmin" -ForegroundColor Gray
Write-Host "   - Create database: 'plmun_lostfound'" -ForegroundColor Gray
Write-Host "   - Import: C:\xampp\htdocs\LaF\database\schema.sql" -ForegroundColor Gray
Write-Host ""
Write-Host "3. Access the system:" -ForegroundColor White
Write-Host "   - Homepage: http://localhost/LaF/" -ForegroundColor Gray
Write-Host "   - Admin Login: admin@plmun.edu.ph / password123" -ForegroundColor Gray
Write-Host ""
Write-Host "4. Important:" -ForegroundColor Yellow
Write-Host "   - Change admin password after first login!" -ForegroundColor Red
Write-Host "   - Configure email settings in config/config.php" -ForegroundColor Gray
Write-Host ""
Write-Host "For detailed documentation, see README.md" -ForegroundColor Cyan
Write-Host ""
Write-Host "Setup completed successfully!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan

# Offer to open browser
Write-Host ""
$openBrowser = Read-Host "Would you like to open the system in your browser? (Y/N)"
if ($openBrowser -eq "Y" -or $openBrowser -eq "y") {
    Start-Process "http://localhost/LaF/"
    Write-Host "Opening browser..." -ForegroundColor Green
}
