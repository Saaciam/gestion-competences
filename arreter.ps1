<#  Arrête l'instance MySQL lancée par lancer.ps1 (les données sont conservées). #>
param([int]$PortMySql = 3308)

$dossier = Join-Path $PSScriptRoot '.mysql'
$admin   = (Get-Command mysqladmin -ErrorAction SilentlyContinue).Source
if (-not $admin) {
    $admin = (Get-ChildItem 'C:\Program Files\MySQL\MySQL Server 8*\bin\mysqladmin.exe', 'C:\laragon\bin\mysql\*\bin\mysqladmin.exe' -ErrorAction SilentlyContinue | Select-Object -First 1).FullName
}

if ($admin) {
    & $admin -uroot -h127.0.0.1 "-P$PortMySql" shutdown 2>$null
}

$pidFile = Join-Path $dossier 'mysqld.pid'
if (Test-Path $pidFile) {
    $id = Get-Content $pidFile
    Start-Sleep -Seconds 2
    Get-Process -Id $id -ErrorAction SilentlyContinue | Stop-Process -Force
    Remove-Item $pidFile
}
Write-Host 'MySQL du projet arrêté.'
