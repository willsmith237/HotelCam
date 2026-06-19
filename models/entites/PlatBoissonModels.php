<?php
require_once __DIR__ . '/../core/connexion.php';

class PlatBoissonModels {
    private $id_plat;
    private $nom_plat;
    private $descriptions;
    private $prix_plat;
    private $images;
    private $statut_plat_boisson;
    private $id_menu;

    private $con;
    private $tableName;
    private $idTable;
    private $tableName2;
    private $idTable2;
    private $nomTable2;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'plat_boisson';
        $this->idTable = 'id_plat';
        $this->tableName2 = 'menu';
        $this->idTable2 = 'id_menu';
        $this->nomTable2 = 'nom';
    }

    public function getIdPlat() {
        return $this->id_plat;
    }

    public function getNomPlat() {
        return $this->nom_plat;
    }

    public function getDescriptions() {
        return $this->descriptions;
    }

    public function getPrixPlat() {
        return $this->prix_plat;
    }

    public function getImages() {
        return $this->images;
    }

    public function getStatutPlatBoisson() {
        return $this->statut_plat_boisson;
    }

    public function getIdMenu() {
        return $this->id_menu;
    }

    public function setIdPlat($x) {
        $this->id_plat = $x;
    }

    public function setNomPlat($x) {
        $this->nom_plat = $x;
    }

    public function setDescriptions($x) {
        $this->descriptions = $x;
    }

    public function setPrixPlat($x) {
        $this->prix_plat = $x;
    }

    public function setImages($x) {
        $this->images = $x;
    }

    public function setStatutPlatBoisson($x) {
        $this->statut_plat_boisson = $x;
    }

    public function setIdMenu($x) {
        $this->id_menu = $x;
    }

    public function create() {
        $statement = 'select '.$this->idTable2.' from ' .$this->tableName2. ' where ' .$this->nomTable2. '=?';
            $data = array(  
                $this->nomTable2
            );

            $resultId = $this->con->reponse($statement, true, $data);

        $statement = 'INSERT INTO ' . $this->tableName . ' (nom_plat, descriptions, prix_plat, images, id_menu) VALUES (?, ?, ?, ?, ?)';
        $data = array(
            $this->nom_plat,
            $this->descriptions,
            $this->prix_plat,
            $this->images,
            $resultId->id_menu
        );
        return $this->con->request($statement, null, $data);
    }

    public function InsertLogo(){
       $statement = 'update '.$this->tableName.' set images = ? where '.$this->idTable.' = ?';
        $datahotel = array(
            $this->images,
            $this->id_plat
        );
        $result = $this->con->request($statement,$this->id_plat,$datahotel);
        return $result;
    }

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_plat_boisson = 1';
        return $this->con->reponse($statement, false);
    }

    public function findByMenu($id_menu) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_menu = ? AND statut_plat_boisson = 1';
        return $this->con->reponse($statement, false, array($id_menu));
    }

    public function update($id_plat, $nom_plat, $descriptions, $prix_plat, $images, $id_menu) {
        $statement = 'UPDATE ' . $this->tableName . ' SET nom_plat = ?, descriptions = ?, prix_plat = ?, images = ?, id_menu = ? WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $nom_plat,
            $descriptions,
            $prix_plat,
            $images,
            $id_menu,
            $id_plat
        );
        return $this->con->request($statement, $id_plat, $data);
    }

    public function delete($id_plat) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_plat_boisson = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_plat, array($id_plat));
    }
}
?>