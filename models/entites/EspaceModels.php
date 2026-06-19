<?php
// models/EspaceModels.php
require_once __DIR__ . '/../core/connexion.php';

class EspaceModels {
    private $id_espace;
    private $statut;
    private $statut_espace;
    private $id_hotel;

    private $con;
    private $tableName;
    private $idTable;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'espace';
        $this->idTable = 'id_espace';
    }

    // GETTERS
    public function getIdEspace() { return $this->id_espace; }
    public function getStatut() { return $this->statut; }
    public function getStatutEspace() { return $this->statut_espace; }
    public function getIdHotel() { return $this->id_hotel; }

    // SETTERS
    public function setIdEspace($x) { $this->id_espace = $x; }
    public function setStatut($x) { $this->statut = $x; }
    public function setStatutEspace($x) { $this->statut_espace = $x; }
    public function setIdHotel($x) { $this->id_hotel = $x; }

    // CREATE avec retour de l'ID
    public function create() {
        $statement = 'INSERT INTO espace(statut, id_hotel) VALUES(?, ?)';
        $data = array($this->statut, $this->id_hotel);
        return $this->con->request($statement, null, $data);
    }

    // Trouver un espace par ID
    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ? AND statut_espace = 1';
        return $this->con->reponse($statement, true, array($id));
    }

    // Trouver tous les espaces libres d'un hôtel
    public function findDisponiblesByHotel($id_hotel) {
        $statement = 'SELECT e.*, 
                     c.id_chambre, c.numero as chambre_numero, c.type_chambre, c.prix as chambre_prix,
                     s.id_salle, s.numero as salle_numero, s.type_salle, s.categorie, s.prix as salle_prix,
                     t.id_table, t.numero_table
                     FROM espace e
                     LEFT JOIN chambre c ON e.id_espace = c.id_espace
                     LEFT JOIN salle s ON e.id_espace = s.id_espace
                     LEFT JOIN table_restaurant t ON e.id_espace = t.id_espace
                     WHERE e.id_hotel = ? AND e.statut = "disponible" AND e.statut_espace = 1';
        return $this->con->reponse($statement, false, array($id_hotel));
    }

    

    // Mettre à jour le statut d'un espace
    public function updateStatut($id_espace, $statut) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut = ? WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_espace, array($statut, $id_espace));
    }

    // Supprimer (désactiver)
    public function delete($id_espace) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_espace = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_espace, array($id_espace));
    }
}
?>