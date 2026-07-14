@echo off
REM ========================================
REM Instalacao Rapida - Informa Igreja
REM ========================================

echo.
echo ========================================
echo   Instalacao - Informa Igreja
echo ========================================
echo.

REM Verificar se XAMPP esta instalado
if not exist "C:\xampp\php\php.exe" (
    echo [ERRO] XAMPP nao encontrado!
    echo Instale o XAMPP em C:\xampp
    pause
    exit /b 1
)

REM Verificar se o projeto existe
if not exist "C:\Projeto\informa-igreja" (
    echo [ERRO] Projeto nao encontrado em C:\Projeto\informa-igreja!
    pause
    exit /b 1
)

REM Copiar para htdocs
echo [1/3] Copiando projeto para htdocs...
if exist "C:\xampp\htdocs\informa-igreja" (
    echo Projeto ja existe no htdocs. Pulando copia.
) else (
    xcopy "C:\Projeto\informa-igreja" "C:\xampp\htdocs\informa-igreja\" /E /I /Q /Y
    echo [OK] Projeto copiado!
)

REM Criar banco de dados
echo.
echo [2/3] Criando banco de dados...
echo CREATE DATABASE IF NOT EXISTS informa_igreja; | "C:\xampp\mysql\bin\mysql.exe" -u root
echo [OK] Banco criado!

REM Importar schema
echo.
echo [3/3] Importando schema...
"C:\xampp\mysql\bin\mysql.exe" -u root informa_igreja < "C:\xampp\htdocs\informa-igreja\database\schema.sql"
"C:\xampp\mysql\bin\mysql.exe" -u root informa_igreja < "C:\xampp\htdocs\informa-igreja\database\seeds\seed.sql"
echo [OK] Schema importado!

echo.
echo ========================================
echo   INSTALACAO CONCLUIDA!
echo ========================================
echo.
echo Acesse: http://localhost/informa-igreja/public/admin
echo Login: admin@informa-igreja.com
echo Senha: admin123
echo.
pause
