
@echo off
chcp 65001 >nul
cd /d "%~dp0"

echo ================================================
echo    QL_CakeShop - DATABASE SETUP
echo ================================================

where php >nul 2>nul
if errorlevel 1 (
    echo ERROR: PHP is not installed or not in PATH.
    echo Please check PHP using: php -v
    pause
    exit /b 1
)

if not exist "%~dp0ImportDatabase.php" (
    echo ERROR: ImportDatabase.php was not found.
    pause
    exit /b 1
)

php "%~dp0ImportDatabase.php"

if errorlevel 1 (
    echo.
    echo Database setup failed. Check the error above.
    pause
    exit /b 1
)

echo.
echo ================================================
echo    DATABASE SETUP FINISHED
echo ================================================
pause
