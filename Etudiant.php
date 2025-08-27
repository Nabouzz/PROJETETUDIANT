<?php
class Etudiant {
    private $nom;
    private $prenom;
    private $matricule;
    private $notes = [];

    public function __construct($nom, $prenom, $matricule) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->matricule = $matricule;
    }

    public function ajouterNote($note) {
        $this->notes[] = $note;
    }

    public function calculerMoyenne() {
        if (count($this->notes) === 0) {
            return 0;
        }
        return array_sum($this->notes) / count($this->notes);
    }

    public function afficherInfosTableau() {
        echo "<td>{$this->matricule}</td>";
        echo "<td>{$this->nom}</td>";
        echo "<td>{$this->prenom}</td>";
    }
}
