<?php
// Projet 49 - Client e-mail : API REST en PHP natif.
// Ce fichier sert de routeur au serveur intégré de PHP.
declare(strict_types=1);

require __DIR__ . '/../src/Store.php';

// En-têtes communs à toutes les réponses.
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

$methode = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Les requêtes prévolantes du navigateur ne nécessitent pas de corps.
if ($methode === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function repondre(int $code, array $valeur): void
{
    http_response_code($code);
    echo json_encode($valeur, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// Route 1 : état du service.
if ($uri === '/api/sante') {
    repondre(200, ['success' => true, 'projet' => 'Client e-mail', 'langue' => 'PHP']);
}

// Routes 2 et 3 : lecture et ajout.
if ($uri === '/api/items') {
    if ($methode === 'GET') {
        $items = Store::charger();
        repondre(200, ['count' => count($items), 'items' => $items]);
    }
    if ($methode === 'POST') {
        $corps = json_decode(file_get_contents('php://input'), true);
        if (!is_array($corps)) {
            repondre(400, ['erreur' => 'JSON invalide']);
        }
        $item = Store::ajouter($corps);
        repondre(201, $item);
    }
}

// Route 4 : suppression par identifiant.
if (preg_match('#^/api/items/(\d+)$#', $uri, $morceaux) && $methode === 'DELETE') {
    $ok = Store::supprimer((int) $morceaux[1]);
    repondre($ok ? 200 : 404, $ok ? ['supprime' => (int) $morceaux[1]] : ['erreur' => 'introuvable']);
}

// Pour toute autre URL, le serveur intégré sert le fichier statique demandé.
return false;
