<?php
require_once "Etudiant.php";

class EtudiantLicence extends Etudiant {
    private $specialite;

    public function __construct($nom, $prenom, $matricule, $specialite) {
        parent::__construct($nom, $prenom, $matricule);
        $this->specialite = $specialite;
    }

    public function afficherInfosTableau() {
        parent::afficherInfosTableau();
        echo "<td>{$this->specialite}</td>";
        echo "<td>" . number_format($this->calculerMoyenne(), 2) . "</td>";
    }
}
