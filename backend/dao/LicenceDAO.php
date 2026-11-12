<?php
require_once __DIR__ . "/../classes/Licence.php";

class LicenceDAO {
    private static string $dataFile = __DIR__ . "/../data/gestionLicence.json";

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

        $licences = [];
        foreach ($data as $ligne) {
            $licences[] = new Licence(
                (int)$ligne["id_licence"],
                (string)$ligne["nom_licence"],
                (string)$ligne["description"],
                (string)$ligne["conditions"]
            );
        }
        return $licences;
    }

    public function getAll(): array {
        return $this->AfficherTous();
    }

    public function getById(int $id): ?Licence {
        $licences = $this->AfficherTous();
        foreach ($licences as $l) {
            if ($l->getIdLicence() === $id) {
                return $l;
            }
        }
        return null;
    }

    public function existe(int $id): bool {
        return ($this->getById($id) !== null);
    }
}

