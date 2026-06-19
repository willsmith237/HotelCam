<?php

use Dom\Document;

require_once __DIR__ . '/../core/connexion.php';

 class HotelModels {
    private $id_hotel; 
    private $nom_hotel; 
    private $nombre_etoile;
    private $region;
    private $ville;
    private $nombre_chambre;
    private $documents;
    private $statut_hotel;

    private $con;
    private $tableName;
    private $idTable;

    // constructeur
    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'hotel';
        $this->idTable = 'id_hotel';
    }

    public function getIdHotel() {
        return $this->id_hotel;
    }

    public function getNomHotel() {
        return $this->nom_hotel;
    }

    public function getNombreEtoile() {
        return $this->nombre_etoile;
    }

    public function getRegion() {
        return $this->region;
    }

    public function getVille() {
        return $this->ville;
    }

    public function getNombreChambre() {
        return $this->nombre_chambre;
    }

    public function getStatutHotel() {
        return $this->statut_hotel;
    }

    public function getDocuments() {
        return $this->documents;
    }

    public function setIdHotel($x) {
        $this->id_hotel = $x;
    }

    public function setNomHotel($x) {
        $this->nom_hotel = $x;
    }

    public function setNombreEtoile($x) {
        $this->nombre_etoile = $x;
    }

    public function setRegion($x) {
        $this->region = $x;
    }

    public function setVille($x) {
        $this->ville = $x;
    }

    public function setNombreChambre($x) {
        $this->nombre_chambre = $x;
    }

    public function setDocuments($x) {
        $this->documents = $x;
    }

    public function setStatutHotel($x) {
        $this->statut_hotel = $x;
    }

    // verifier si le nom de l'hotel existe deja
    public function nomhotelExists($nom_hotel) {
        $statement = "SELECT COUNT(*) AS countNomHotel FROM " . $this->tableName . " WHERE nom_hotel = ?";
        $result = $this->con->reponse($statement, true, array($nom_hotel));
        return $result && $result->countNomHotel > 0;
    }

    // retourner l'id de l'hotel depuis son nom
    // public function getIdByNomHotel($nom_hotel) {
    //     $statement = 'SELECT ' . $this->idTable . ' FROM ' . $this->tableName . ' WHERE nom_hotel = ? LIMIT 1';
    //     $result = $this->con->reponse($statement, true, array($nom_hotel));
    //     return $result ? $result->{$this->idTable} : false;
    // }

    //crud

    public function create() {
        $statement = "INSERT INTO " . $this->tableName . " (nom_hotel, nombre_etoile, region, ville, nombre_chambre, documents) VALUES (?, ?, ?, ?, ?, ?);";
        $data = array(
            $this->nom_hotel,
            $this->nombre_etoile,
            $this->region,
            $this->ville,
            $this->nombre_chambre,
            $this->documents
        );
        return $this->con->request($statement, null, $data);
    }

    public function InsertLogo(){
       $statement = 'update '.$this->tableName.' set documents = ? where '.$this->idTable.' = ?';
        $datahotel = array(
            $this->documents,
            $this->id_hotel
        );
        $result = $this->con->request($statement,$this->id_hotel,$datahotel);
        return $result;
    }

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

   // models/HotelModels.php
    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_hotel = 1';
        return $this->con->reponse($statement, false);
    }

    /**
     * Mettre à jour les informations d'un hôtel (uniquement les champs modifiables)
     * param int $id_hotel ID de l'hôtel
     * param string $nom_hotel Nom de l'hôtel
     * param string $nombre_etoile Nombre d'étoiles
     * param string $descriptions Description
     * param int $nombre_chambre Nombre de chambres
     * param string $documents Document
     * return bool
     */
    public function updateHotel($id_hotel, $nom_hotel, $nombre_etoile, $descriptions, $nombre_chambre, $documents) {
        $statement = 'UPDATE ' . $this->tableName . ' 
                    SET nom_hotel = ?, nombre_etoile = ?, descriptions = ?, nombre_chambre = ?, documents = ? 
                    WHERE ' . $this->idTable . ' = ?';
        $data = array($nom_hotel, $nombre_etoile, $descriptions, $nombre_chambre, $documents, $id_hotel);
        return $this->con->request($statement, $id_hotel, $data);
    }

    public function update($id_hotel, $nom_hotel, $nombre_etoile, $region, $ville, $nombre_chambre, $documents) {
        $statement = 'UPDATE ' . $this->tableName . ' SET nom_hotel = ?, nombre_etoile = ?, region = ?, ville = ?, nombre_chambre = ?, documents =? WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $nom_hotel,
            $nombre_etoile,
            $region,
            $ville,
            $nombre_chambre,
            $documents,
            $id_hotel
        );
        return $this->con->request($statement, $id_hotel, $data);
    }

    public function delete($id_hotel) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_hotel = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_hotel, array($id_hotel));
    }
}

?> 