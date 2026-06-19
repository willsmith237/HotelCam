<?php
require_once __DIR__ . '/../core/connexion.php';

class AbonnementModels {
    private $id_abonnement;
    private $date_debut;
    private $date_fin;
    private $formule;
    private $prix;
    private $statut_abonnement;
    private $id_hotel;

    private $con;
    private $tableName;
    private $idTable;
    private $tableName1;
    private $idTable1;
    private $nomTable1;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'abonnement';
        $this->idTable = 'id_abonnement';
        $this->tableName1 ='hotel';
        $this->idTable1 = 'id_hotel';
        $this->nomTable1 = 'nom_hotel';
    }

    public function getIdAbonnement() {
        return $this->id_abonnement;
    }

    public function getDateDebut() {
        return $this->date_debut;
    }

    public function getDateFin() {
        return $this->date_fin;
    }

    public function getFormule() {
        return $this->formule;
    }

    public function getPrix() {
        return $this->prix;
    }

    public function getStatutAbonnement() {
        return $this->statut_abonnement;
    }

    public function getIdHotel() {
        return $this->id_hotel;
    }

    public function setIdAbonnement($x) {
        $this->id_abonnement = $x;
    }

    public function setDateDebut($x) {
        $this->date_debut = $x;
    }

    public function setDateFin($x) {
        $this->date_fin = $x;
    }

    public function setFormule($x) {
        $this->formule = $x;
    }

    public function setPrix($x) {
        $this->prix = $x;
    }

    public function setStatutAbonnement($x) {
        $this->statut_abonnement = $x;
    }

    public function setIdHotel($x) {
        $this->id_hotel = $x;
    }

    public function create() {
        $statement = 'select '.$this->idTable1.' from ' .$this->tableName1. ' where ' .$this->nomTable1. '=?';
            $data = array(  
                $this->nomTable1
            );

            $resultId = $this->con->reponse($statement, true, $data);


        $statement = 'INSERT INTO ' . $this->tableName . ' (date_debut, date_fin, formule, prix, id_hotel) VALUES (?, ?, ?, ?, ?)';
        $data = array(
            $this->date_debut,
            $this->date_fin,
            $this->formule,
            $this->prix,
            $resultId->id_hotel
        );
        return $this->con->request($statement, null, $data);
    }

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_abonnement = 1';
        return $this->con->reponse($statement, false);
    }

    public function findByHotel($id_hotel) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_hotel = ? AND statut_abonnement = 1';
        return $this->con->reponse($statement, false, array($id_hotel));
    }

    public function update($id_abonnement, $date_debut, $date_fin, $formule, $prix, $id_hotel) {
        $statement = 'UPDATE ' . $this->tableName . ' SET date_debut = ?, date_fin = ?, formule = ?, prix = ?, id_hotel = ? WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $date_debut,
            $date_fin,
            $formule,
            $prix,
            $id_hotel,
            $id_abonnement
        );
        return $this->con->request($statement, $id_abonnement, $data);
    }

    public function delete($id_abonnement) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_abonnement = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_abonnement, array($id_abonnement));
    }
}
?>