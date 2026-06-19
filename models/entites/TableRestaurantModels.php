<?php
require_once __DIR__ . '/../core/connexion.php';

class TableRestaurantModels {
    private $id_table;
    private $numero_table;
    private $images;
    private $statut_table_restaurant;
    private $id_espace;

    private $con;
    private $tableName;
    private $idTable;
    private $tableName1;
    private $idTable1;  
    private $nomTable1;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'table_restaurant';
        $this->idTable = 'id_table';
         $this->tableName1 = 'espace';
        $this->idTable1 = 'id_espace';
        $this->nomTable1 = 'nom';
    }

    public function getIdTable() {
        return $this->id_table;
    }

    public function getNumeroTable() {
        return $this->numero_table;
    }

    public function getImages() {
        return $this->images;
    }

    public function getStatutTableRestaurant() {
        return $this->statut_table_restaurant;
    }

    public function getIdEspace() {
        return $this->id_espace;
    }

    public function setIdTable($x) {
        $this->id_table = $x;
    }

    public function setNumeroTable($x) {
        $this->numero_table = $x;
    }

    public function setImages($x) {
        $this->images = $x;
    }

    public function setStatutTableRestaurant($x) {
        $this->statut_table_restaurant = $x;
    }

    public function setIdEspace($x) {
        $this->id_espace = $x;
    }

    public function createtable()
{
    $statement = '
    INSERT INTO table_restaurant
    (
        numero_table,
        images,
        id_espace
    )
    VALUES(?,?,?)';

    $data = array(
        $this->numero_table,
        $this->images,
        $this->id_espace
    );

    return $this->con->request(
        $statement,
        null,
        $data
    );
}

    public function InsertLogo(){
       $statement = 'update '.$this->tableName.' set images = ? where '.$this->idTable.' = ?';
        $datahotel = array(
            $this->images,
            $this->id_table
        );
        $result = $this->con->request($statement,$this->id_table,$datahotel);
        return $result;
    }

    /**
 * Récupère toutes les tables disponibles de tous les hôtels avec les informations de l'hôtel
 * return array|false Liste de toutes les tables disponibles avec leurs hôtels
 */
public function getAllAvailableTablesWithHotel() {
    $statement = 'SELECT 
                    t.id_table,
                    t.numero_table,
                    t.images,
                    e.id_espace,
                    e.statut as espace_statut,
                    h.id_hotel,
                    h.nom_hotel,
                    h.nombre_etoile,
                    h.region,
                    h.ville,
                    h.descriptions
                  FROM ' . $this->tableName . ' t
                  INNER JOIN espace e ON t.id_espace = e.id_espace
                  INNER JOIN hotel h ON e.id_hotel = h.id_hotel
                  WHERE t.statut_table_restaurant = 1
                  AND e.statut = "disponible"
                  AND e.statut_espace = 1
                  ORDER BY h.nom_hotel, t.numero_table';
    
    return $this->con->reponse($statement, false);
}

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_table_restaurant = 1';
        return $this->con->reponse($statement, false);
    }

    public function findByEspace($id_espace) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_espace = ? AND statut_table_restaurant = 1';
        return $this->con->reponse($statement, false, array($id_espace));
    }

    public function update($id_table, $numero_table, $images, $id_espace) {
        $statement = 'UPDATE ' . $this->tableName . ' SET numero_table = ?, images = ?, id_espace = ? WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $numero_table,
            $images,
            $id_espace,
            $id_table
        );
        return $this->con->request($statement, $id_table, $data);
    }

    public function delete($id_table) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_table_restaurant = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_table, array($id_table));
    }

    /**
 * Trouver toutes les tables d'un hôtel
 */
public function findTablesByHotel($id_hotel) {
    $statement = 'SELECT 
                    t.*, 
                    e.id_hotel, 
                    e.statut as espace_statut
                  FROM table_restaurant t
                  INNER JOIN espace e ON t.id_espace = e.id_espace
                  WHERE e.id_hotel = ? 
                  AND t.statut_table_restaurant = 1 
                  AND e.statut_espace = 1
                  ORDER BY t.numero_table ASC';
    return $this->con->reponse($statement, false, array($id_hotel));
}

/**
 * Trouver une table avec le statut de son espace
 */
public function findTableWithEspaceStatus($id_table) {
    $statement = 'SELECT 
                    t.*,
                    e.id_espace,
                    e.statut as espace_statut,
                    e.statut_espace,
                    e.id_hotel
                  FROM table_restaurant t
                  INNER JOIN espace e ON t.id_espace = e.id_espace
                  WHERE t.id_table = ? 
                  AND t.statut_table_restaurant = 1';
    return $this->con->reponse($statement, true, array($id_table));
}
}