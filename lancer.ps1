<#
    Lance GDC (Gestion des Compétences) en local, sans XAMPP/WAMP :
      1. démarre une instance MySQL 8 dédiée au projet (dossier .mysql, port 3308) ;
      2. crée et remplit la base `gdc` au premier lancement ;
      3. démarre le serveur PHP intégré sur http://localhost:8001.

    Utilisation :  .\lancer.ps1            (Ctrl+C pour arrêter PHP, puis .\arreter.ps1)
                   .\lancer.ps1 -Reinitialiser   (efface la base et réimporte les données de démo)
#>
param(
    [int]$PortWeb = 8001,
    [int]$PortMySql = 3308,
    [switch]$Reinitialiser
)

$ErrorActionPreference = 'Stop'

# Teste rapidement si un port TCP local répond.
function PortOuvert([int]$port) {
    $c = New-Object Net.Sockets.TcpClient
    try { $c.ConnectAsync('127.0.0.1', $port).Wait(300) -and $c.Connected } catch { $false } finally { $c.Close() }
}

# Lance un programme externe sans que ses messages sur stderr soient pris pour des erreurs (PowerShell 5.1).
function Executer([string]$exe, [string[]]$arguments) {
    $ancien = $ErrorActionPreference
    $ErrorActionPreference = 'Continue'
    try { & $exe @arguments 2>&1 | ForEach-Object { "$_" } } finally { $ErrorActionPreference = $ancien }
}
$racine  = $PSScriptRoot
$dossier = Join-Path $racine '.mysql'
$donnees = Join-Path $dossier 'data'

function Trouver($nom, $candidats) {
    $cmd = Get-Command $nom -ErrorAction SilentlyContinue
    if ($cmd) { return $cmd.Source }
    foreach ($c in $candidats) { $f = Get-ChildItem $c -ErrorAction SilentlyContinue | Select-Object -First 1; if ($f) { return $f.FullName } }
    throw "$nom introuvable. Installez-le ou ajoutez-le au PATH (voir README)."
}

$php    = Trouver 'php'    @('C:\laragon\bin\php\*\php.exe', 'C:\xampp\php\php.exe', 'C:\tools\php*\php.exe')
$mysqld = Trouver 'mysqld' @('C:\Program Files\MySQL\MySQL Server 8*\bin\mysqld.exe', 'C:\laragon\bin\mysql\*\bin\mysqld.exe', 'C:\xampp\mysql\bin\mysqld.exe')
$mysql  = Join-Path (Split-Path $mysqld) 'mysql.exe'

Write-Host "PHP    : $php"
Write-Host "MySQL  : $mysqld"

# --- 1. Instance MySQL du projet ---
if ($Reinitialiser -and (Test-Path $dossier)) {
    & (Join-Path $racine 'arreter.ps1') | Out-Null
    Remove-Item $dossier -Recurse -Force
}
$premiereFois = -not (Test-Path $donnees)
if ($premiereFois) {
    Write-Host 'Initialisation de MySQL (premier lancement)...'
    New-Item -ItemType Directory -Force $dossier | Out-Null
    $journal = Executer $mysqld @('--no-defaults', '--initialize-insecure', "--datadir=$donnees", '--console')
    if ($LASTEXITCODE -ne 0) {
        Remove-Item $dossier -Recurse -Force -ErrorAction SilentlyContinue
        throw "Échec de l'initialisation de MySQL :`n$($journal -join "`n")"
    }
}

if (-not (PortOuvert $PortMySql)) {
    Write-Host "Démarrage de MySQL sur le port $PortMySql..."
    $p = Start-Process $mysqld -WindowStyle Hidden -PassThru -ArgumentList @(
        '--no-defaults', "--datadir=$donnees", "--port=$PortMySql", '--bind-address=127.0.0.1',
        '--mysqlx=OFF', '--character-set-server=utf8mb4', '--collation-server=utf8mb4_unicode_ci',
        "--log-error=$(Join-Path $dossier 'erreurs.log')")
    $p.Id | Set-Content (Join-Path $dossier 'mysqld.pid')
    $limite = (Get-Date).AddSeconds(40)
    while (-not (PortOuvert $PortMySql)) {
        if ((Get-Date) -gt $limite) { throw "MySQL ne répond pas. Consultez $dossier\erreurs.log" }
        Start-Sleep -Milliseconds 500
    }
}

# --- 2. Base de données ---
$connexion = @('-uroot', '-h127.0.0.1', "-P$PortMySql", '--default-character-set=utf8mb4')
$existe = Executer $mysql ($connexion + @('-N', '-e', "SHOW DATABASES LIKE 'gdc'"))
if (-not ($existe -match 'gdc')) {
    Write-Host 'Import de database\gdc.sql...'
    # « source » lit le fichier directement : pas de réencodage des accents par la console.
    $sql = (Join-Path $racine 'database\gdc.sql').Replace('\', '/')
    $journal = Executer $mysql ($connexion + @('-e', "source $sql"))
    if ($LASTEXITCODE -ne 0) { throw "Échec de l'import SQL :`n$($journal -join "`n")" }
}

# --- 3. Serveur PHP ---
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = "$PortMySql"
$env:DB_USER = 'root'
$env:DB_PASS = ''

Write-Host ''
Write-Host "  Site public    : http://localhost:$PortWeb/" -ForegroundColor Cyan
Write-Host "  Back-office    : http://localhost:$PortWeb/admin/" -ForegroundColor Cyan
Write-Host '  Comptes de démo : admin@gdc.local / admin123 · entreprises et candidats : demo1234 (voir README)' -ForegroundColor Cyan
Write-Host '  Ctrl+C pour arrêter le serveur web, puis .\arreter.ps1 pour arrêter MySQL.'
Write-Host ''

& $php -d upload_max_filesize=4M -d post_max_size=6M -S "localhost:$PortWeb" -t (Join-Path $racine 'public')
