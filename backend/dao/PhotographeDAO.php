<?php
require_once __DIR__ . "/../classes/Photographe.php";

class PhotographeDAO {
    private static string $dataFile = __DIR__ . "/../data/gestionPhotographe.json";

    public function AfficherTous(): array {
        if (!file_exists(self::$dataFile)) {
            file_put_contents(self::$dataFile, json_encode([], JSON_PRETTY_PRINT));
            return [];
        }
        $json = file_get_contents(self::$dataFile);
        $data = json_decode($json, true);
        if (!is_array($data)) {
            return [];
        }

        $photographes = [];
        foreach ($data as $ligne) {
            $photographes[] = new Photographe(
                (int)$ligne["id_photographe"],
                (string)$ligne["nom"],
                (string)$ligne["prenom"]
            );
        }
        return $photographes;
    }

    public function getAll(): array {
        return $this->AfficherTous();
    }

    public function getById(int $id): ?Photographe {
        $photographes = $this->AfficherTous();
        foreach ($photographes as $p) {
            if ($p->getIdPhotographe() === $id) {
                return $p;
            }
        }
        return null;
    }

    public function existe(int $id): bool {
        return ($this->getById($id) !== null);
    }
}

