param(
    [int]$Port = 8084,
    [string]$HostAddress = '127.0.0.1',
    [string]$PhpPath = 'C:\xampp\php\php.exe'
)

$ErrorActionPreference = 'Stop'

if (-not (Test-Path $PhpPath)) {
    Write-Error "PHP binary tidak ditemukan di: $PhpPath. Sesuaikan parameter -PhpPath."
    exit 1
}

Push-Location $PSScriptRoot
try {
    Write-Host '=== ShopEase — CodeIgniter 4 Launcher ===' -ForegroundColor Cyan

    if (-not (Test-Path (Join-Path $PSScriptRoot '.env')) -and (Test-Path (Join-Path $PSScriptRoot '.env.example'))) {
        Copy-Item (Join-Path $PSScriptRoot '.env.example') (Join-Path $PSScriptRoot '.env')
        Write-Host '[INFO] File .env dibuat otomatis dari .env.example.' -ForegroundColor Yellow
    }

    Write-Host '[1/3] Menjalankan database migration...' -ForegroundColor Green
    & $PhpPath -d extension=intl -d extension=sqlite3 -d extension=gd spark migrate --all

    Write-Host '[2/3] Menjalankan database seeder (idempotent)...' -ForegroundColor Green
    & $PhpPath -d extension=intl -d extension=sqlite3 -d extension=gd spark db:seed DatabaseSeeder

    Write-Host "[3/3] Menjalankan ShopEase di http://${HostAddress}:${Port}" -ForegroundColor Cyan
    Write-Host 'Tekan Ctrl+C untuk menghentikan server.' -ForegroundColor DarkGray
    & $PhpPath -d extension=intl -d extension=sqlite3 -d extension=gd -S "${HostAddress}:${Port}" -t public system\Commands\Server\rewrite.php
}
finally {
    Pop-Location
}
