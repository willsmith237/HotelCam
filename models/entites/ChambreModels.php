<?php
// models/ChambreModels.php
require_once __DIR__ . '/../core/connexion.php';

class ChambreModels {
    private $id_chambre;
    private $numero;
    private $prix;
    private $statuts;
    private $type_chambre;
    private $images;
    private $statut_chambre;
    private $id_espace;

    private $con;
    private $tableName;
    private $idTable;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'chambre';
        $this->idTable = 'id_chambre';
    }

    // GETTERS
    public function getIdChambre() { return $this->id_chambre; }
    public function getNumero() { return $this->numero; }
    public function getPrix() { return $this->prix; }
    public function getStatuts() { return $this->statuts; }
    public function getTypeChambre() { return $this->type_chambre; }
    public function getImages() { return $this->images; }
    public function getStatutChambre() { return $this->statut_chambre; }
    public function getIdEspace() { return $this->id_espace; }

    // SETTERS
    public function setIdChambre($x) { $this->id_chambre = $x; }
    public function setNumero($x) { $this->numero = $x; }
    public function setPrix($x) { $this->prix = $x; }
    public function setStatuts($x) { $this->statuts = $x; }
    public function setTypeChambre($x) { $this->type_chambre = $x; }
    public function setImages($x) { $this->images = $x; }
    public function setStatutChambre($x) { $this->statut_chambre = $x; }
    public function setIdEspace($x) { $this->id_espace = $x; }

    // CREATE - Ajouter une chambre
    public function createchambre() {
        $statement = 'INSERT INTO ' . $this->tableName . ' 
            (numero, prix, statuts, type_chambre, images, id_espace) 
            VALUES (?, ?, ?, ?, ?, ?)';
        $data = array(
            $this->numero,
            $this->prix,
            $this->statuts,
            $this->type_chambre,
            $this->images,
            $this->id_espace
        );
        return $this->con->request($statement, null, $data);
    }

    // Mettre à jour l'image (si la méthode InsertLogo est appelée)
    public function InsertLogo() {
        if ($this->id_chambre && $this->images) {
            $statement = 'UPDATE ' . $this->tableName . ' SET images = ? WHERE ' . $this->idTable . ' = ?';
            $data = array($this->images, $this->id_chambre);
            return $this->con->request($statement, $this->id_chambre, $data);
        }
        return false;
    }

    /**
 * Récupère toutes les chambres disponibles de tous les hôtels avec les informations de l'hôtel
 * return array|false Liste de toutes les chambres disponibles avec leurs hôtels
 */
public function getAllAvailableChambresWithHotel() {
    $statement = 'SELECT 
                    c.id_chambre,
                    c.numero,
                    c.prix,
                    c.statuts,
                    c.type_chambre,
                    c.images,
                    e.id_espace,
                    e.statut as espace_statut,
                    h.id_hotel,
                    h.nom_hotel,
                    h.nombre_etoile,
                    h.region,
                    h.ville,
                    h.descriptions
                  FROM ' . $this->tableName . ' c
                  INNER JOIN espace e ON c.id_espace = e.id_espace
                  INNER JOIN hotel h ON e.id_hotel = h.id_hotel
                  WHERE c.statut_chambre = 1
                  AND e.statut = "disponible"
                  AND e.statut_espace = 1
                  ORDER BY h.nom_hotel, c.numero';
    
    return $this->con->reponse($statement, false);
}

    // Trouver une chambre par ID
    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ? AND statut_chambre = 1';
        return $this->con->reponse($statement, true, array($id));
    }

    // Trouver toutes les chambres
    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_chambre = 1';
        return $this->con->reponse($statement, false);
    }

    // Trouver une chambre par espace
    public function findByEspace($id_espace) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_espace = ? AND statut_chambre = 1';
        return $this->con->reponse($statement, true, array($id_espace));
    }

    // Mettre à jour une chambre
    public function update($id_chambre, $numero, $prix, $statuts, $type_chambre, $images, $id_espace) {
        $statement = 'UPDATE ' . $this->tableName . ' 
            SET numero = ?, prix = ?, statuts = ?, type_chambre = ?, images = ?, id_espace = ? 
            WHERE ' . $this->idTable . ' = ?';
        $data = array($numero, $prix, $statuts, $type_chambre, $images, $id_espace, $id_chambre);
        return $this->con->request($statement, $id_chambre, $data);
    }

    // Supprimer (désactiver) une chambre
    public function delete($id_chambre) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_chambre = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_chambre, array($id_chambre));
    }

        /**
     * Trouver toutes les chambres appartenant à un hôtel spécifique
     * param int $id_hotel L'ID de l'hôtel
     * return array|false Liste des chambres de l'hôtel ou false si aucune
     */
    public function findChambresByHotel($id_hotel) {
        $statement = 'SELECT c.*, e.id_hotel, e.statut as espace_statut, h.nom_hotel
                    FROM ' . $this->tableName . ' c
                    INNER JOIN espace e ON c.id_espace = e.id_espace
                    INNER JOIN hotel h ON e.id_hotel = h.id_hotel
                    WHERE e.id_hotel = ? 
                    AND c.statut_chambre = 1 
                    AND e.statut_espace = 1
                    ORDER BY c.numero ASC';
        return $this->con->reponse($statement, false, array($id_hotel));
    }

    /**
     * Trouver toutes les chambres disponibles d'un hôtel
     * param int $id_hotel L'ID de l'hôtel
     * return array|false Liste des chambres disponibles
     */
    public function findChambresDisponiblesByHotel($id_hotel) {
        $statement = 'SELECT c.*, e.id_hotel, e.statut as espace_statut, h.nom_hotel
                    FROM ' . $this->tableName . ' c
                    INNER JOIN espace e ON c.id_espace = e.id_espace
                    INNER JOIN hotel h ON e.id_hotel = h.id_hotel
                    WHERE e.id_hotel = ? 
                    AND c.statut_chambre = 1 
                    AND e.statut_espace = 1
                    AND e.statut = "disponible"
                    ORDER BY c.numero ASC';
        return $this->con->reponse($statement, false, array($id_hotel));
    }

    /**
     * Compter le nombre de chambres d'un hôtel
     * param int $id_hotel L'ID de l'hôtel
     * return int Nombre de chambres
     */
    public function countChambresByHotel($id_hotel) {
        $statement = 'SELECT COUNT(*) as total
                    FROM ' . $this->tableName . ' c
                    INNER JOIN espace e ON c.id_espace = e.id_espace
                    WHERE e.id_hotel = ? 
                    AND c.statut_chambre = 1';
        $result = $this->con->reponse($statement, true, array($id_hotel));
        return $result ? $result->total : 0;
    }
    public function findChambreWithEspaceStatus($id_chambre) {
        $statement = 'SELECT 
                        c.*,
                        e.id_espace,
                        e.statut as espace_statut,
                        e.statut_espace,
                        e.id_hotel
                    FROM ' . $this->tableName . ' c
                    INNER JOIN espace e ON c.id_espace = e.id_espace
                    WHERE c.' . $this->idTable . ' = ? 
                    AND c.statut_chambre = 1';
        return $this->con->reponse($statement, true, array($id_chambre));
    }
    
}
?>