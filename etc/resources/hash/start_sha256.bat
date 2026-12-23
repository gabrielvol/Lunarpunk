@echo off
setlocal
title SHA-256 Generator - localhost:57391

where php >nul 2>&1
if errorlevel 1 (
    echo PHP was not found. Install PHP and add it to your PATH, then try again.
    pause
    exit /b 1
)

echo Open this URL in your browser:
echo http://127.0.0.1:57391/SHA256Generator.php
echo.
echo Keep this window open while using the generator.
echo Press Ctrl+C to stop the server.
echo.

php -S 127.0.0.1:57391 -t "%~dp0."

echo.
echo The server has stopped. If the port is already in use, close the other server and try again.
pause
endlocal
