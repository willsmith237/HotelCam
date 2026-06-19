<?php
require_once __DIR__ . '/../core/connexion.php';

class SalleModels {
    private $id_salle;
    private $numero;
    private $prix;
    private $statuts;
    private $type_salle;
    private $categorie;
    private $images;
    private $statut_salle;
    private $id_espace;

    private $con;
    private $tableName;
    private $idTable;
    private $tableName1;
    private $idTable1;  
    private $nomTable1;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'salle';
        $this->idTable = 'id_salle';
         $this->tableName1 = 'espace';
        $this->idTable1 = 'id_espace';
        $this->nomTable1 = 'nom';
    }

    public function getIdSalle() {
        return $this->id_salle;
    }

    public function getNumero() {
        return $this->numero;
    }

    public function getPrix() {
        return $this->prix;
    }

    public function getStatuts() {
        return $this->statuts;
    }

    public function getTypeSalle() {
        return $this->type_salle;
    }

    public function getCategorie() {
        return $this->categorie;
    }

    public function getImages() {
        return $this->images;
    }

    public function getStatutSalle() {
        return $this->statut_salle;
    }

    public function getIdEspace() {
        return $this->id_espace;
    }

    public function setIdSalle($x) {
        $this->id_salle = $x;
    }

    public function setNumero($x) {
        $this->numero = $x;
    }

    public function setPrix($x) {
        $this->prix = $x;
    }

    public function setStatuts($x) {
        $this->statuts = $x;
    }

    public function setTypeSalle($x) {
        $this->type_salle = $x;
    }

    public function setCategorie($x) {
        $this->categorie = $x;
    }

    public function setImages($x) {
        $this->images = $x;
    }

    public function setStatutSalle($x) {
        $this->statut_salle = $x;
    }
    

    public function setIdEspace($x) {
        $this->id_espace = $x;
    }

    public function createsalle()
{
    $statement = '
    INSERT INTO salle
    (
        numero,
        prix,
        statuts,
        type_salle,
        categorie,
        images,
        id_espace
    )
    VALUES(?,?,?,?,?,?,?)';

    $data = array(
        $this->numero,
        $this->prix,
        $this->statuts,
        $this->type_salle,
        $this->categorie,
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
            $this->id_salle
        );
        $result = $this->con->request($statement,$this->id_salle,$datahotel);
        return $result;
    }

    public function findByEspace($id_espace) {
    $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_espace = ? AND statut_salle = 1';
    $result = $this->con->reponse($statement, true, array($id_espace));
    return $result;
}

    /**
 * Récupère toutes les salles disponibles de tous les hôtels avec les informations de l'hôtel
 * return array|false Liste de toutes les salles disponibles avec leurs hôtels
 */
public function getAllAvailableSallesWithHotel() {
    $statement = 'SELECT 
                    s.id_salle,
                    s.numero,
                    s.prix,
                    s.statuts,
                    s.type_salle,
                    s.categorie,
                    s.images,
                    e.id_espace,
                    e.statut as espace_statut,
                    h.id_hotel,
                    h.nom_hotel,
                    h.nombre_etoile,
                    h.region,
                    h.ville,
                    h.descriptions
                  FROM ' . $this->tableName . ' s
                  INNER JOIN espace e ON s.id_espace = e.id_espace
                  INNER JOIN hotel h ON e.id_hotel = h.id_hotel
                  WHERE s.statut_salle = 1
                  AND e.statut = "disponible"
                  AND e.statut_espace = 1
                  ORDER BY h.nom_hotel, s.numero';
    
    return $this->con->reponse($statement, false);
}

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_salle = 1';
        return $this->con->reponse($statement, false);
    }

   

    public function update($id_salle, $numero, $prix, $statuts, $type_salle, $categorie, $images, $id_espace) {
        $statement = 'UPDATE ' . $this->tableName . ' SET numero = ?, prix = ?, statuts = ?, type_salle = ?, categorie = ?, images = ?, id_espace = ? WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $numero,
            $prix,
            $statuts,
            $type_salle,
            $categorie,
            $images,
            $id_espace,
            $id_salle
        );
        return $this->con->request($statement, $id_salle, $data);
    }

    public function delete($id_salle) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_salle = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_salle, array($id_salle));
    }


    /**
 * Trouver toutes les salles d'un hôtel
 */
public function findSallesByHotel($id_hotel) {
    $statement = 'SELECT 
                    s.*, 
                    e.id_hotel, 
                    e.statut as espace_statut
                  FROM salle s
                  INNER JOIN espace e ON s.id_espace = e.id_espace
                  WHERE e.id_hotel = ? 
                  AND s.statut_salle = 1 
                  AND e.statut_espace = 1
                  ORDER BY s.numero ASC';
    return $this->con->reponse($statement, false, array($id_hotel));
}

/**
 * Trouver une salle avec le statut de son espace
 */
public function findSalleWithEspaceStatus($id_salle) {
    $statement = 'SELECT 
                    s.*,
                    e.id_espace,
                    e.statut as espace_statut,
                    e.statut_espace,
                    e.id_hotel
                  FROM salle s
                  INNER JOIN espace e ON s.id_espace = e.id_espace
                  WHERE s.id_salle = ? 
                  AND s.statut_salle = 1';
    return $this->con->reponse($statement, true, array($id_salle));
}
}