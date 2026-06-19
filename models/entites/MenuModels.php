<?php
require_once __DIR__ . '/../core/connexion.php';

class MenuModels {
    private $id_menu;
    private $nom;
    private $descriptions;
    private $prix_total;
    private $type_menu;
    private $disponible;
    private $images;
    private $date_ajoute;
    private $statut_menu;
    private $id_hotel;

    private $con;
    private $tableName;
    private $idTable;
    private $tableName2;
    private $idTable2;
    private $nomTable2;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'menu';
        $this->idTable = 'id_menu';
        $this->tableName2 = 'hotel';
        $this->idTable2 = 'id_hotel';
        $this->nomTable2 = 'nom_hotel';
    }

    public function getIdMenu() {
        return $this->id_menu;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getDescriptions() {
        return $this->descriptions;
    }

    public function getPrixTotal() {
        return $this->prix_total;
    }

    public function getTypeMenu() {
        return $this->type_menu;
    }

    public function getDisponible() {
        return $this->disponible;
    }

    public function getImages() {
        return $this->images;
    }

    public function getDateAjoute() {
        return $this->date_ajoute;
    }

    public function getStatutMenu() {
        return $this->statut_menu;
    }

    public function getIdHotel() {
        return $this->id_hotel;
    }

    public function setIdMenu($x) {
        $this->id_menu = $x;
    }

    public function setNom($x) {
        $this->nom = $x;
    }

    public function setDescriptions($x) {
        $this->descriptions = $x;
    }

    public function setPrixTotal($x) {
        $this->prix_total = $x;
    }

    public function setTypeMenu($x) {
        $this->type_menu = $x;
    }

    public function setDisponible($x) {
        $this->disponible = $x;
    }

    public function setImages($x) {
        $this->images = $x;
    }

    public function setDateAjoute($x) {
        $this->date_ajoute = $x;
    }

    public function setStatutMenu($x) {
        $this->statut_menu = $x;
    }

    public function setIdHotel($x) {
        $this->id_hotel = $x;
    }

    public function create() {
        $statement = 'select '.$this->idTable2.' from ' .$this->tableName2. ' where ' .$this->nomTable2. '=?';
            $data = array(  
                $this->nomTable2
            );

            $resultId = $this->con->reponse($statement, true, $data);


        $statement = 'INSERT INTO ' . $this->tableName . ' (nom, descriptions, prix_total, type_menu, disponible, images, date_ajoute, id_hotel) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
        $data = array(
            $this->nom,
            $this->descriptions,
            $this->prix_total,
            $this->type_menu,
            $this->disponible,
            $this->images,
            $this->date_ajoute,
            $resultId->id_hotel
        );
        return $this->con->request($statement, null, $data);
    }

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_menu = 1';
        return $this->con->reponse($statement, false);
    }

    public function findByHotel($id_hotel) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_hotel = ? AND statut_menu = 1';
        return $this->con->reponse($statement, false, array($id_hotel));
    }

    public function update($id_menu, $nom, $descriptions, $prix_total, $type_menu, $disponible, $images, $date_ajoute, $id_hotel) {
        $statement = 'UPDATE ' . $this->tableName . ' SET nom = ?, descriptions = ?, prix_total = ?, type_menu = ?, disponible = ?, images = ?, date_ajoute = ?, id_hotel = ? WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $nom,
            $descriptions,
            $prix_total,
            $type_menu,
            $disponible,
            $images,
            $date_ajoute,
            $id_hotel,
            $id_menu
        );
        return $this->con->request($statement, $id_menu, $data);
    }

    public function delete($id_menu) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_menu = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_menu, array($id_menu));
    }
}
?>