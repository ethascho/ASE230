@echo off
echo Testing API endpoints...
echo --- GET all students
curl -X GET http://localhost/project1/code/index.php/students
echo.
echo --- POST add student
curl -X POST http://localhost/project1/code/index.php/students -H "Content-Type: application/json" -d "{\"name\":\"John\",\"age\":22,\"major\":\"CS\"}"
echo.
echo --- LOGIN to get token
for /f "tokens=2 delims=:," %%A in ('curl -s -X POST http://localhost/project1/code/index.php/auth/login -H "Content-Type: application/json" -d "{\"username\":\"student\",\"password\":\"password\"}" ^| findstr /i token') do set TOKEN=%%~A
set TOKEN=%TOKEN:~2,-1%
echo TOKEN=%TOKEN%
echo.
echo --- GET profile (protected)
curl -X GET http://localhost/project1/code/index.php/auth/profile -H "Authorization: Bearer %TOKEN%"
echo.
pause
