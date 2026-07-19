@echo off
setlocal EnableExtensions EnableDelayedExpansion

rem Stop only the process listening on the MHPTS development port.
for /f "tokens=5" %%P in ('netstat -aon ^| findstr "127.0.0.1:8000" ^| findstr "LISTENING"') do (
  taskkill /PID %%P /F >nul 2>&1
)

powershell -NoProfile -Command "Add-Type -AssemblyName PresentationFramework; [System.Windows.MessageBox]::Show('MHPTS has been stopped. MySQL was left running to protect other local projects.', 'MHPTS Launcher', 'OK', 'Information')" >nul 2>&1
