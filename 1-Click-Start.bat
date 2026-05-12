@echo off
echo =======================================
echo     FoodieExpress 1-Click Starter
echo =======================================
echo Starting XAMPP Servers in the background...

:: Start the XAMPP servers
start /B C:\xampp\xampp_start.exe

echo Waiting for servers to initialize...
timeout /t 3 /nobreak > nul

echo Opening FoodieExpress in your default browser...
start http://localhost/FoodOrderingSystem/

echo.
echo Done! You can close this window now.
echo Note: Servers will keep running in the background. To stop them, run C:\xampp\xampp_stop.exe
timeout /t 5 > nul
