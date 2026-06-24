@echo off
echo ===================================================
echo KHOI DONG SERVER VA LOCALTUNNEL CHO PAYOS WEBHOOK
echo ===================================================

:: Chạy php artisan serve ở một cửa sổ nền ẩn (hoặc tab riêng biệt tùy cấu hình)
start "Laravel Server" cmd /c "php artisan serve"

echo [1] Dang khoi dong may chu Laravel o cong 8000...
timeout /t 3 /nobreak >nul

echo [2] Dang mo cong ra Internet bang Localtunnel...
echo Vui long doi giay lat...
echo.
echo ===================================================
echo TUNG BUNG KHAI TRUONG: BAN KHONG CAN COPY LINK NUA!
echo Link co dinh cua ban duoc tao la: 
echo https://photonow-local-test.loca.lt
echo ===================================================
echo.

:: Chạy npx localtunnel ở cửa sổ hiện tại với link cố định
npx localtunnel --port 8000 --subdomain photonow-local-test

pause
