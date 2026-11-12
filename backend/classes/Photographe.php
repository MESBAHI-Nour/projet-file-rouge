<?php
class Photographe {
    private int $id_photographe;
    private string $nom;
    private string $prenom;

    public function __construct(int $id_photographe, string $nom, string $prenom) {
        $this->setIdPhotographe($id_photographe);
        $this->setNom($nom);
        $this->setPrenom($prenom);
    }

    public function getIdPhotographe(): int {
        return $this->id_photographe;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getPrenom(): string {
        return $this->prenom;
    }

    public function setIdPhotographe(int $id_photographe): void {
        if ($id_photographe <= 0) {
            throw new InvalidArgumentException("L'identifiant du photographe doit être un entier positif.");
        }
        $this->id_photographe = $id_photographe;
    }

    public function setNom(string $nom): void {
        $valeur = trim($nom);
        if ($valeur === "") {
            throw new InvalidArgumentException("Le nom du photographe est obligatoire.");
        }
        $this->nom = $valeur;
    }

    public function setPrenom(string $prenom): void {
        $valeur = trim($prenom);
        if ($valeur === "") {
            throw new InvalidArgumentException("Le prénom du photographe est obligatoire.");
        }
        $this->prenom = $valeur;
    }

    public function toArray(): array {
        return [
            "id_photographe" => $this->id_photographe,
            "nom" => $this->nom,
            "prenom" => $this->prenom
        ];
    }
}

