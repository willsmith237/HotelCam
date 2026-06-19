<?php
// models/LigneReservationModels.php
require_once __DIR__ . '/../core/connexion.php';

class LigneReservationModels {
    private $id_espace_reservation;
    private $prix_total;
    private $id_espace;
    private $id_reservation;

    private $con;
    private $tableName;
    private $idTable;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'ligne_reservation';
        $this->idTable = 'id_espace_reservation';
    }

    // SETTERS
    public function getIdEspaceReservation() {
        return $this->id_espace_reservation;
    }

    

    public function getPrixTotal() {
        return $this->prix_total;
    }

    public function getIdEspace() {
        return $this->id_espace;
    }

    public function getIdReservation() {
        return $this->id_reservation;
    }

    public function setIdEspaceReservation($x) {
        $this->id_espace_reservation = $x;
    }

   

    public function setPrixTotal($x) {
        $this->prix_total = $x;
    }

    public function setIdEspace($x) {
        $this->id_espace = $x;
    }

    public function setIdReservation($x) {
        $this->id_reservation = $x;
    }
    public function create() {
        $statement = 'INSERT INTO ' . $this->tableName . ' (prix_total, id_espace, id_reservation) 
                      VALUES (?, ?, ?)';
        $data = array($this->prix_total, $this->id_espace, $this->id_reservation);
        return $this->con->request($statement, null, $data);
    }

    public function delete($id_ligne) {
        $statement = 'DELETE FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_ligne, array($id_ligne));
    }

    public function deleteByReservation($id_reservation) {
        $statement = 'DELETE FROM ' . $this->tableName . ' WHERE id_reservation = ?';
        return $this->con->request($statement, $id_reservation, array($id_reservation));
    }

    public function findByReservation($id_reservation) {
    $statement = 'SELECT l.*, 
                         e.statut, 
                         e.id_hotel,
                         h.nom_hotel,
                         h.ville,
                         c.id_chambre,
                         c.numero as chambre_numero, 
                         c.type_chambre, 
                         c.prix as chambre_prix,
                         s.id_salle,
                         s.numero as salle_numero, 
                         s.type_salle, 
                         s.categorie, 
                         s.prix as salle_prix,
                         t.id_table,
                         t.numero_table
                  FROM ' . $this->tableName . ' l
                  LEFT JOIN espace e ON l.id_espace = e.id_espace
                  LEFT JOIN hotel h ON e.id_hotel = h.id_hotel
                  LEFT JOIN chambre c ON e.id_espace = c.id_espace
                  LEFT JOIN salle s ON e.id_espace = s.id_espace
                  LEFT JOIN table_restaurant t ON e.id_espace = t.id_espace
                  WHERE l.id_reservation = ?';
    return $this->con->reponse($statement, false, array($id_reservation));
}

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName;
        return $this->con->reponse($statement, false);
    }

    public function findByEspace($id_espace) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_espace = ?';
        return $this->con->reponse($statement, false, array($id_espace));
    }

    public function update($id_espace_reservation, $prix_total, $id_espace, $id_reservation) {
        $statement = 'UPDATE ' . $this->tableName . ' SET prix_total = ?, id_espace = ?, id_reservation = ? WHERE ' . $this->idTable . ' = ?';
        $data = array(

            $prix_total,
            $id_espace,
            $id_reservation,
            $id_espace_reservation
        );
        return $this->con->request($statement, $id_espace_reservation, $data);
    }

    
}

?>
