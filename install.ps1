<#
.SYNOPSIS
    Instalação automática do Informa Igreja
.DESCRIPTION
    Script PowerShell para instalar o sistema Informa Igreja no XAMPP
.NOTES
    Execute como administrador se necessário
#>

param(
    [switch]$SkipCopy,
    [switch]$SkipDatabase
)

$ErrorActionPreference = "Stop"

# Configurações
$xamppPath = "C:\xampp"
$phpPath = "$xamppPath\php\php.exe"
$mysqlPath = "$xamppPath\mysql\bin\mysql.exe"
$htdocsPath = "$xamppPath\htdocs"
$sourcePath = "C:\Projeto\informa-igreja"
$targetPath = "$htdocsPath\informa-igreja"
$dbName = "informa_igreja"

Write-Host ""
Write-Host "╔══════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║        INSTALAÇÃO - Informa Igreja v1.0.0               ║" -ForegroundColor Cyan
Write-Host "║        Sistema de Comunicação Digital para Igrejas       ║" -ForegroundColor Cyan
Write-Host "╚══════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""

# Passo 1: Verificar pré-requisitos
Write-Host "[1/5] Verificando pré-requisitos..." -ForegroundColor Yellow

if (-not (Test-Path $phpPath)) {
    Write-Host "  [ERRO] PHP não encontrado. Instale o XAMPP primeiro." -ForegroundColor Red
    exit 1
}
Write-Host "  [OK] PHP encontrado" -ForegroundColor Green

if (-not (Test-Path $mysqlPath)) {
    Write-Host "  [ERRO] MySQL não encontrado." -ForegroundColor Red
    exit 1
}
Write-Host "  [OK] MySQL encontrado" -ForegroundColor Green

if (-not (Test-Path $htdocsPath)) {
    Write-Host "  [ERRO] htdocs não encontrado." -ForegroundColor Red
    exit 1
}
Write-Host "  [OK] htdocs encontrado" -ForegroundColor Green

# Passo 2: Copiar projeto para htdocs
if (-not $SkipCopy) {
    Write-Host ""
    Write-Host "[2/5] Copiando projeto para htdocs..." -ForegroundColor Yellow

    if (Test-Path $targetPath) {
        Write-Host "  [INFO] Projeto já existe no htdocs. Pulando cópia." -ForegroundColor Yellow
    } else {
        Write-Host "  Copiando arquivos..."
        Copy-Item -Path $sourcePath -Destination $targetPath -Recurse -Force
        Write-Host "  [OK] Projeto copiado com sucesso" -ForegroundColor Green
    }
} else {
    Write-Host ""
    Write-Host "[2/5] Cópia pulada (parâmetro -SkipCopy)" -ForegroundColor Yellow
}

# Passo 3: Criar banco de dados
if (-not $SkipDatabase) {
    Write-Host ""
    Write-Host "[3/5] Criando banco de dados..." -ForegroundColor Yellow

    # Criar banco
    $createDbQuery = "CREATE DATABASE IF NOT EXISTS `$dbName DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    echo $createDbQuery | & $mysqlPath -u root 2>&1
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "  [OK] Banco de dados criado" -ForegroundColor Green
    } else {
        Write-Host "  [ERRO] Erro ao criar banco de dados" -ForegroundColor Red
        exit 1
    }

    # Importar schema
    Write-Host "  Importando schema..."
    $schemaPath = "$targetPath\database\schema.sql"
    & $mysqlPath -u root $dbName < $schemaPath 2>&1
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "  [OK] Schema importado" -ForegroundColor Green
    } else {
        Write-Host "  [ERRO] Erro ao importar schema" -ForegroundColor Red
        exit 1
    }

    # Importar seeds
    Write-Host "  Importando dados iniciais..."
    $seedPath = "$targetPath\database\seeds\seed.sql"
    & $mysqlPath -u root $dbName < $seedPath 2>&1
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "  [OK] Dados iniciais importados" -ForegroundColor Green
    } else {
        Write-Host "  [ERRO] Erro ao importar seeds" -ForegroundColor Red
        exit 1
    }
} else {
    Write-Host ""
    Write-Host "[3/5] Database pulada (parâmetro -SkipDatabase)" -ForegroundColor Yellow
}

# Passo 4: Configurar permissões
Write-Host ""
Write-Host "[4/5] Configurando permissões..." -ForegroundColor Yellow

$dirs = @(
    "$targetPath\storage",
    "$targetPath\logs",
    "$targetPath\public\assets\uploads",
    "$targetPath\database\backups"
)

foreach ($dir in $dirs) {
    if (-not (Test-Path $dir)) {
        New-Item -ItemType Directory -Path $dir -Force | Out-Null
    }
}
Write-Host "  [OK] Diretórios configurados" -ForegroundColor Green

# Passo 5: Verificar instalação
Write-Host ""
Write-Host "[5/5] Verificando instalação..." -ForegroundColor Yellow

$checks = @(
    @{ Name = "PHP"; Path = $phpPath },
    { Test-Path "$targetPath\public\index.php" } | ForEach-Object { @{ Name = "index.php"; Test = $_ } },
    { Test-Path "$targetPath\vendor\autoload.php" } | ForEach-Object { @{ Name = "autoload.php"; Test = $_ } },
    { Test-Path "$targetPath\database\schema.sql" } | ForEach-Object { @{ Name = "schema.sql"; Test = $_ } }
)

$allGood = $true
foreach ($check in $checks) {
    if ($check.Test) {
        Write-Host "  [OK] $($check.Name)" -ForegroundColor Green
    } else {
        Write-Host "  [FALHA] $($check.Name)" -ForegroundColor Red
        $allGood = $false
    }
}

Write-Host ""
if ($allGood) {
    Write-Host "╔══════════════════════════════════════════════════════════╗" -ForegroundColor Green
    Write-Host "║           INSTALAÇÃO CONCLUÍDA COM SUCESSO!             ║" -ForegroundColor Green
    Write-Host "╚══════════════════════════════════════════════════════════╝" -ForegroundColor Green
    Write-Host ""
    Write-Host "Acesse o sistema:" -ForegroundColor Cyan
    Write-Host "  Painel Admin: http://localhost/informa-igreja/public/admin" -ForegroundColor White
    Write-Host "  TV Player:    http://localhost/informa-igreja/public/tv" -ForegroundColor White
    Write-Host "  TV Kiosk:     http://localhost/informa-igreja/public/tv/kiosk" -ForegroundColor White
    Write-Host ""
    Write-Host "Login padrão:" -ForegroundColor Cyan
    Write-Host "  E-mail: admin@informa-igreja.com" -ForegroundColor White
    Write-Host "  Senha:  admin123" -ForegroundColor White
    Write-Host ""
} else {
    Write-Host "╔══════════════════════════════════════════════════════════╗" -ForegroundColor Red
    Write-Host "║           INSTALAÇÃO COM PROBLEMAS                      ║" -ForegroundColor Red
    Write-Host "╚══════════════════════════════════════════════════════════╝" -ForegroundColor Red
    Write-Host "Verifique os erros acima e tente novamente." -ForegroundColor Yellow
}
