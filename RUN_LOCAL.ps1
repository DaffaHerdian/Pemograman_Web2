$ErrorActionPreference='Stop'
Set-Location -LiteralPath (Join-Path $PSScriptRoot 'restore-local')
php artisan serve --host=127.0.0.1 --port=8001 --tries=1