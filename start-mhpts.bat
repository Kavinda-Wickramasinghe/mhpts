@echo off
setlocal EnableExtensions EnableDelayedExpansion

title MHPTS Launcher
set "PROJECT_DIR=%~dp0"
set "APP_HOST=127.0.0.1"
set "APP_PORT=8000"
set "APP_URL=http://%APP_HOST%:%APP_PORT%/"

rem Find XAMPP from an explicit setting, the project's parent folders, or common drives.
if defined XAMPP_HOME if exist "%XAMPP_HOME%\php\php.exe" set "XAMPP_DIR=%XAMPP_HOME%"
if not defined XAMPP_DIR if exist "%PROJECT_DIR%..\..\php\php.exe" set "XAMPP_DIR=%PROJECT_DIR%..\.."
if not defined XAMPP_DIR if exist "C:\xampp\php\php.exe" set "XAMPP_DIR=C:\xampp"
if not defined XAMPP_DIR if exist "D:\xampp\php\php.exe" set "XAMPP_DIR=D:\xampp"

if not defined XAMPP_DIR (
  call :fail "XAMPP was not found. Install XAMPP in C:\xampp, or set XAMPP_HOME to its folder."
  exit /b 1
)

for %%I in ("%XAMPP_DIR%") do set "XAMPP_DIR=%%~fI"
set "PHP_EXE=%XAMPP_DIR%\php\php.exe"
set "MYSQL_EXE=%XAMPP_DIR%\mysql\bin\mysql.exe"
set "MYSQLADMIN_EXE=%XAMPP_DIR%\mysql\bin\mysqladmin.exe"
set "MYSQLD_EXE=%XAMPP_DIR%\mysql\bin\mysqld.exe"
set "MYSQL_INI=%XAMPP_DIR%\mysql\bin\my.ini"

if not exist "%PROJECT_DIR%router.php" (
  call :fail "router.php is missing from %PROJECT_DIR%"
  exit /b 1
)

rem Reuse an already-running MHPTS server.
powershell -NoProfile -Command "try { $r=Invoke-WebRequest -UseBasicParsing -TimeoutSec 2 '%APP_URL%'; exit ([int]($r.StatusCode -ne 200)) } catch { exit 1 }" >nul 2>&1
if not errorlevel 1 (
  start "" "%APP_URL%"
  exit /b 0
)

rem Start MariaDB when XAMPP has not already started it.
"%MYSQLADMIN_EXE%" -u root ping --silent >nul 2>&1
if errorlevel 1 (
  start "MHPTS MariaDB" /min "%MYSQLD_EXE%" --defaults-file="%MYSQL_INI%" --standalone
  for /L %%N in (1,1,30) do (
    timeout /t 1 /nobreak >nul
    "%MYSQLADMIN_EXE%" -u root ping --silent >nul 2>&1
    if not errorlevel 1 goto mysql_ready
  )
  call :fail "MySQL could not start. Open the XAMPP Control Panel, start MySQL, then double-click Start MHPTS again."
  exit /b 1
)

:mysql_ready
rem Configure the dedicated local application account. Default XAMPP root has no password.
"%MYSQL_EXE%" -u root -e "CREATE DATABASE IF NOT EXISTS mhpts_fixed CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE USER IF NOT EXISTS 'mhpts'@'localhost' IDENTIFIED BY 'mhpts_local_dev'; CREATE USER IF NOT EXISTS 'mhpts'@'127.0.0.1' IDENTIFIED BY 'mhpts_local_dev'; GRANT ALL PRIVILEGES ON mhpts_fixed.* TO 'mhpts'@'localhost'; GRANT ALL PRIVILEGES ON mhpts_fixed.* TO 'mhpts'@'127.0.0.1'; FLUSH PRIVILEGES;" >nul 2>&1
if errorlevel 1 (
  call :fail "Database setup was denied. This launcher supports XAMPP's default root account with an empty password."
  exit /b 1
)

rem Import and seed only when the roles table is absent.
"%MYSQL_EXE%" -u mhpts -pmhpts_local_dev -D mhpts_fixed -e "SELECT 1 FROM roles LIMIT 1;" >nul 2>&1
if errorlevel 1 (
  pushd "%PROJECT_DIR%"
  "%PHP_EXE%" import_sql.php
  if errorlevel 1 (
    popd
    call :fail "The MHPTS database import failed."
    exit /b 1
  )
  "%PHP_EXE%" system_backup\seed_admin.php
  if errorlevel 1 (
    popd
    call :fail "The MHPTS administrator setup failed."
    exit /b 1
  )
  popd
)

rem Start the unified public/admin application and wait briefly before opening it.
start "MHPTS PHP Server" /min /D "%PROJECT_DIR%" "%PHP_EXE%" -S %APP_HOST%:%APP_PORT% "%PROJECT_DIR%router.php"
for /L %%N in (1,1,15) do (
  timeout /t 1 /nobreak >nul
  powershell -NoProfile -Command "try { $r=Invoke-WebRequest -UseBasicParsing -TimeoutSec 2 '%APP_URL%'; exit ([int]($r.StatusCode -ne 200)) } catch { exit 1 }" >nul 2>&1
  if not errorlevel 1 goto app_ready
)
call :fail "The PHP server did not respond on port %APP_PORT%. Another application may be using that port."
exit /b 1

:app_ready
start "" "%APP_URL%"
exit /b 0

:fail
set "MHPTS_LAUNCH_ERROR=%~1"
powershell -NoProfile -Command "Add-Type -AssemblyName PresentationFramework; [System.Windows.MessageBox]::Show($env:MHPTS_LAUNCH_ERROR, 'MHPTS Launcher', 'OK', 'Error')" >nul 2>&1
exit /b 0
