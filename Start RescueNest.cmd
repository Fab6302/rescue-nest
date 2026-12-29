@echo off
setlocal
cd /d "%~dp0"
title RescueNest - CSE470
set "PHP_EXE=php"
if exist "C:\xampp\php\php.exe" set "PHP_EXE=C:\xampp\php\php.exe"
if exist "runtime\php.exe" set "PHP_EXE=%CD%\runtime\php.exe"
"%PHP_EXE%" setup.php
if errorlevel 1 goto failed
echo RescueNest is starting. Leave this window open.
echo http://127.0.0.1:8470/
start "" "http://127.0.0.1:8470/"
"%PHP_EXE%" -S 127.0.0.1:8470 -t public serve.php
if errorlevel 1 goto failed
exit /b
:failed
echo Cannot start. If the site is already running, use its open window. See README.md.
pause
exit /b 1
