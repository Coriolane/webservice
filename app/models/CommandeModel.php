<?php

class CommandeModel
{
    public static function lister(): array
    {
        return Flight::db()
            ->query('SELECT * FROM commandes ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        $requete = Flight::db()->prepare(
            'SELECT * FROM commandes WHERE id = :id'
        );
        $requete->execute(['id' => $id]);

        return $requete->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $requete = Flight::db()->prepare(
            'INSERT INTO commandes (client, montant, statut, date_cmd)
             VALUES (:client, :montant, :statut, :date_cmd)'
        );

        $requete->execute([
            'client' => $data['client'],
            'montant' => $data['montant'],
            'statut' => $data['statut'],
            'date_cmd' => $data['date_cmd'],
        ]);

        return (int) Flight::db()->lastInsertId();
    }

    public static function modifier(int $id, array $data): bool
    {
        $requete = Flight::db()->prepare(
            'UPDATE commandes
             SET client = :client, montant = :montant,
                 statut = :statut, date_cmd = :date_cmd
             WHERE id = :id'
        );

        $requete->execute([
            'id' => $id,
            'client' => $data['client'],
            'montant' => $data['montant'],
            'statut' => $data['statut'],
            'date_cmd' => $data['date_cmd'],
        ]);

        return $requete->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $requete = Flight::db()->prepare(
            'DELETE FROM commandes WHERE id = :id'
        );
        $requete->execute(['id' => $id]);

        return $requete->rowCount() > 0;
    }

    public static function valider(array $data): array
    {
        $erreurs = [];

        if (empty($data['client'])) {
            $erreurs['client'] = 'obligatoire';
        }

        if (!isset($data['montant']) || !is_numeric($data['montant']) || $data['montant'] < 0) {
            $erreurs['montant'] = 'entier positif attendu';
        }

        if (!isset($data['statut']) || !in_array($data['statut'], ['en_attente', 'payee'], true)) {
            $erreurs['statut'] = 'statut invalide';
        }

        if (!isset($data['date_cmd']) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date_cmd'])) {
            $erreurs['date_cmd'] = 'format AAAA-MM-JJ attendu';
        }

        return $erreurs;
    }
}