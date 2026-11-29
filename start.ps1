# start.ps1 — Projet 49 : Client e-mail (PHP 8)
# Script de lancement : il vérifie le runtime puis affiche la commande exacte.
$ErrorActionPreference = 'Stop'
Set-Location -LiteralPath $PSScriptRoot

# 1) Vérification du runtime (aucune installation automatique).
$cmd = Get-Command 'php' -ErrorAction SilentlyContinue
if (-not $cmd) {
    Write-Host "PHP 8 n'est pas installé sur cette machine." -ForegroundColor Red
    Write-Host "Installation : PHP est déjà installé ici (C:\xampp\php\php.exe)." -ForegroundColor Yellow
    exit 1
}

# 2) Réservation du port 6049.
$tcp = New-Object System.Net.Sockets.TcpClient
try { $tcp.Connect('127.0.0.1', 6049); $libre = $true } catch { $libre = $false }
$tcp.Close()
if ($libre) {
    Write-Host "Port 6049 déjà utilisé : arrête l'autre serveur ou change le port." -ForegroundColor Red
    exit 1
}

# 3) Lancement effectif.
Write-Host "Démarrage PHP 8 : http://127.0.0.1:6049/api/sante" -ForegroundColor Cyan
php -S 127.0.0.1:6049 -t public public/index.php
