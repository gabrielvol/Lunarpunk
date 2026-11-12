@echo off
setlocal
set "PROJECT_NAME=NombreDeProyecto"

start "" wt.exe -w -1 new-tab --title "%PROJECT_NAME% - PHP localhost:9090" --suppressApplicationTitle -d "%~dp0." cmd.exe /d /k "php -S localhost:9090 -t .\src" ; new-tab --title "%PROJECT_NAME% - Sass watch" --suppressApplicationTitle -d "%~dp0." cmd.exe /d /k "npm run start"

endlocal
