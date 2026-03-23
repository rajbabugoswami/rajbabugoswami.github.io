@echo off
echo ========================================
echo   Portfolio Backend Test Script
echo ========================================
echo.

echo Checking if server is running...
curl -s http://localhost:3000/api/health >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Server is not running!
    echo Please start the server first with: npm start
    echo Or in development mode: npm run dev
    pause
    exit /b 1
)

echo Server is running! Testing endpoints...
echo.

echo Testing health endpoint:
curl -s http://localhost:3000/api/health | findstr "status"
echo.

echo Testing contact form (this will fail without proper .env setup):
curl -s -X POST http://localhost:3000/api/contact ^
  -H "Content-Type: application/json" ^
  -d "{\"name\":\"Test User\",\"email\":\"test@example.com\",\"message\":\"Test message\"}" | findstr "success\|error"
echo.

echo If you see errors above, check your .env configuration.
echo The server should be accessible at: http://localhost:3000
echo.
pause