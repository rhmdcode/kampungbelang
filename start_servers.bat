@echo off
echo Starting PHP Server...
echo Admin Panel: http://localhost:8080/admin
echo User Page: http://localhost:8080/user
start http://localhost:8080
php -S localhost:8080
