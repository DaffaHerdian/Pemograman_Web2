$ErrorActionPreference='Stop'
Set-Location -LiteralPath (Join-Path $PSScriptRoot 'restore-local')
php artisan koperasi:demo
if($LASTEXITCODE -ne 0){throw 'Persiapan mode latihan gagal'}
php artisan serve --env=demo --host=127.0.0.1 --port=8002 --tries=1 --no-reload