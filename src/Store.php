<?php
// Projet 49 - Couche de persistance : un simple fichier JSON.
declare(strict_types=1);

final class Store
{
    private static function chemin(): string
    {
        return dirname(__DIR__) . '/data/items.json';
    }

    public static function charger(): array
    {
        $chemin = self::chemin();
        if (!file_exists($chemin)) {
            $depart = [[
                'id' => 1,
                'titre' => 'Bienvenue dans le client e-mail',
                'destinataire' => 'demo@example.com',
                'date' => date('Y-m-d'),
            ]];
            self::ecrire($depart);
            return $depart;
        }
        $donnees = json_decode((string) file_get_contents($chemin), true);
        return is_array($donnees) ? $donnees : [];
    }

    public static function ajouter(array $item): array
    {
        $items = self::charger();
        $id = 1;
        foreach ($items as $ancien) {
            $id = max($id, (int) ($ancien['id'] ?? 0) + 1);
        }
        $item['id'] = $id;
        $item['date'] = $item['date'] ?? date('Y-m-d');
        $items[] = $item;
        self::ecrire($items);
        return $item;
    }

    public static function supprimer(int $id): bool
    {
        $items = self::charger();
        $restant = array_values(array_filter($items, fn($item) => (int) ($item['id'] ?? 0) !== $id));
        if (count($restant) === count($items)) {
            return false;
        }
        self::ecrire($restant);
        return true;
    }

    private static function ecrire(array $items): void
    {
        $dossier = dirname(self::chemin());
        if (!is_dir($dossier)) {
            mkdir($dossier, 0755, true);
        }
        file_put_contents(
            self::chemin(),
            json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
    }
}
