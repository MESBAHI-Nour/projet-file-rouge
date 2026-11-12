<?php
class Licence {
    private int $id_licence;
    private string $nom_licence;
    private string $description;
    private string $conditions;

    public function __construct(int $id_licence, string $nom_licence, string $description, string $conditions) {
        $this->setIdLicence($id_licence);
        $this->setNomLicence($nom_licence);
        $this->setDescription($description);
        $this->setConditions($conditions);
    }

    public function getIdLicence(): int {
        return $this->id_licence;
    }

    public function getNomLicence(): string {
        return $this->nom_licence;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getConditions(): string {
        return $this->conditions;
    }

    public function setIdLicence(int $id_licence): void {
        if ($id_licence <= 0) {
            throw new InvalidArgumentException("L'identifiant de la licence doit être un entier positif.");
        }
        $this->id_licence = $id_licence;
    }

    public function setNomLicence(string $nom_licence): void {
        $valeur = trim($nom_licence);
        if ($valeur === "") {
            throw new InvalidArgumentException("Le nom de la licence est obligatoire.");
        }
        $this->nom_licence = $valeur;
    }

    public function setDescription(string $description): void {
        $valeur = trim($description);
        if ($valeur === "") {
            throw new InvalidArgumentException("La description de la licence est obligatoire.");
        }
        $this->description = $valeur;
    }

    public function setConditions(string $conditions): void {
        $valeur = trim($conditions);
        if ($valeur === "") {
            throw new InvalidArgumentException("Les conditions de la licence sont obligatoires.");
        }
        $this->conditions = $valeur;
    }

    public function toArray(): array {
        return [
            "id_licence" => $this->id_licence,
            "nom_licence" => $this->nom_licence,
            "description" => $this->description,
            "conditions" => $this->conditions
        ];
    }
}

