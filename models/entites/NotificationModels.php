<?php
// models/NotificationModels.php
require_once __DIR__ . '/../core/connexion.php';

class NotificationModels {
    private $id_notification;
    private $titre;
    private $messages;
    private $type_notification;
    private $statut;
    private $date_notification;
    private $priorite;
    private $statut_notifications;
    private $id_client;
    private $id_paiement;
    private $id_commande;
    private $id_reservation;
    private $id_hotel;
    private $id_employer;
    private $con;
    private $tableName;
    private $idTable;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'notifications';
        $this->idTable = 'id_notification';
    }

    // ============= CRÉER UNE NOTIFICATION =============
    
    /**
     * Créer une notification (version complète avec id_employer)
     */
    public function create($titre, $messages, $type, $id_client = null, $id_hotel = null, $id_reservation = null, $id_employer = null) {
        $statement = 'INSERT INTO ' . $this->tableName . ' 
            (titre, messages, type_notification, statut, date_notification, priorite, id_client, id_hotel, id_reservation, id_employer) 
            VALUES (?, ?, ?, "non_lu", NOW(), "moyenne", ?, ?, ?, ?)';
        $data = array($titre, $messages, $type, $id_client, $id_hotel, $id_reservation, $id_employer);
        return $this->con->request($statement, null, $data);
    }

    // ============= POUR LE CLIENT =============

    /**
     * Trouver les notifications d'un client
     */
    public function findByClient($id_client) {
        $statement = 'SELECT n.*, h.nom_hotel 
                      FROM ' . $this->tableName . ' n
                      LEFT JOIN hotel h ON n.id_hotel = h.id_hotel
                      WHERE n.id_client = ? 
                      ORDER BY n.date_notification DESC';
        return $this->con->reponse($statement, false, array($id_client));
    }

    /**
     * Compter les notifications non lues d'un client
     */
    public function countNonLu($id_client) {
        $statement = "SELECT COUNT(*) as total FROM " . $this->tableName . " 
                      WHERE id_client = ? AND statut = 'non_lu' AND statut_notifications = 1";
        $result = $this->con->reponse($statement, true, array($id_client));
        return $result ? $result->total : 0;
    }

    /**
     * Marquer toutes les notifications d'un client comme lues
     */
    public function marquerToutCommeLu($id_client) {
        $statement = "UPDATE " . $this->tableName . " 
                      SET statut = 'lu' 
                      WHERE id_client = ? AND statut = 'non_lu' AND statut_notifications = 1";
        return $this->con->request($statement, $id_client, array($id_client));
    }

    // ============= POUR L'EMPLOYÉ =============

    /**
     * Trouver les notifications d'un employé par son hôtel (avec détails client)
     */
    public function findByHotel($id_hotel) {
        $statement = 'SELECT n.*, 
                             h.nom_hotel,
                             c.nom as client_nom,
                             c.prenom as client_prenom,
                             r.date_reservation,
                             r.date_arrive,
                             r.date_depart
                      FROM ' . $this->tableName . ' n
                      LEFT JOIN hotel h ON n.id_hotel = h.id_hotel
                      LEFT JOIN clients c ON n.id_client = c.id_client
                      LEFT JOIN reservation r ON n.id_reservation = r.id_reservation
                      WHERE n.id_hotel = ? 
                      AND n.statut_notifications = 1
                      ORDER BY n.date_notification DESC';
        return $this->con->reponse($statement, false, array($id_hotel));
    }

    /**
     * Compter les notifications non lues d'un employé (par hôtel)
     */
    public function countNonLuByHotel($id_hotel) {
        $statement = "SELECT COUNT(*) as total FROM " . $this->tableName . " 
                      WHERE id_hotel = ? AND statut = 'non_lu' AND statut_notifications = 1";
        $result = $this->con->reponse($statement, true, array($id_hotel));
        return $result ? $result->total : 0;
    }

    /**
     * Marquer toutes les notifications d'un hôtel comme lues (pour employé)
     */
    public function marquerToutCommeLuParHotel($id_hotel) {
        $statement = "UPDATE " . $this->tableName . " 
                      SET statut = 'lu' 
                      WHERE id_hotel = ? AND statut = 'non_lu' AND statut_notifications = 1";
        return $this->con->request($statement, $id_hotel, array($id_hotel));
    }

    // ============= COMMUN =============

    /**
     * Marquer une notification comme lue
     */
    public function marquerCommeLu($id_notification) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut = "lu" WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_notification, array($id_notification));
    }

    /**
     * Trouver une notification par son ID
     */
    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ? AND statut_notifications = 1';
        return $this->con->reponse($statement, true, array($id));
    }

    /**
     * Trouver toutes les notifications
     */
    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_notifications = 1';
        return $this->con->reponse($statement, false);
    }

    /**
     * Supprimer une notification (soft delete)
     */
    public function delete($id_notification) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_notifications = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_notification, array($id_notification));
    }

    // ============= GETTERS & SETTERS =============

    public function getIdNotification() { return $this->id_notification; }
    public function getTitre() { return $this->titre; }
    public function getMessages() { return $this->messages; }
    public function getTypeNotification() { return $this->type_notification; }
    public function getStatut() { return $this->statut; }
    public function getDateNotification() { return $this->date_notification; }
    public function getPriorite() { return $this->priorite; }
    public function getStatutNotifications() { return $this->statut_notifications; }
    public function getIdClient() { return $this->id_client; }
    public function getIdPaiement() { return $this->id_paiement; }
    public function getIdCommande() { return $this->id_commande; }
    public function getIdReservation() { return $this->id_reservation; }
    public function getIdHotel() { return $this->id_hotel; }
    public function getIdEmployer() { return $this->id_employer; }

    public function setIdNotification($x) { $this->id_notification = $x; }
    public function setTitre($x) { $this->titre = $x; }
    public function setMessages($x) { $this->messages = $x; }
    public function setTypeNotification($x) { $this->type_notification = $x; }
    public function setStatut($x) { $this->statut = $x; }
    public function setDateNotification($x) { $this->date_notification = $x; }
    public function setPriorite($x) { $this->priorite = $x; }
    public function setStatutNotifications($x) { $this->statut_notifications = $x; }
    public function setIdClient($x) { $this->id_client = $x; }
    public function setIdPaiement($x) { $this->id_paiement = $x; }
    public function setIdCommande($x) { $this->id_commande = $x; }
    public function setIdReservation($x) { $this->id_reservation = $x; }
    public function setIdHotel($x) { $this->id_hotel = $x; }
    public function setIdEmployer($x) { $this->id_employer = $x; }
}
?>