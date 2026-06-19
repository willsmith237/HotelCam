<?php
// models/PaiementModels.php
require_once __DIR__ . '/../core/connexion.php';

class PaiementModels {
    private $id_paiement;
    private $montant;
    private $date_paiement;
    private $mode_paiement;
    private $statut_paiement;
    private $id_commande;
    private $id_reservation;

    private $con;
    private $tableName;
    private $idTable;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'paiement';
        $this->idTable = 'id_paiement';
    }

    public function getIdPaiement() {
        return $this->id_paiement;
    }

    public function getMontant() {
        return $this->montant;
    }

    public function getDatePaiement() {
        return $this->date_paiement;
    }

    public function getModePaiement() {
        return $this->mode_paiement;
    }

    public function getStatutPaiement() {
        return $this->statut_paiement;
    }

    public function getIdCommande() {
        return $this->id_commande;
    }

    public function getIdReservation() {
        return $this->id_reservation;
    }

    public function setIdPaiement($x) {
        $this->id_paiement = $x;
    }

    public function setMontant($x) {
        $this->montant = $x;
    }

    public function setDatePaiement($x) {
        $this->date_paiement = $x;
    }

    public function setModePaiement($x) {
        $this->mode_paiement = $x;
    }

    public function setStatutPaiement($x) {
        $this->statut_paiement = $x;
    }

    public function setIdCommande($x) {
        $this->id_commande = $x;
    }

    public function setIdReservation($x) {
        $this->id_reservation = $x;
    }
    public function create() {
        $statement = 'INSERT INTO ' . $this->tableName . ' (montant, date_paiement, mode_paiement, id_reservation) 
                      VALUES (?, ?, ?, ?)';
        $data = array($this->montant, $this->date_paiement, $this->mode_paiement, $this->id_reservation);
        return $this->con->request($statement, null, $data);
    }

    public function findByReservation($id_reservation) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_reservation = ?';
        return $this->con->reponse($statement, true, array($id_reservation));
    }

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_paiement = 1';
        return $this->con->reponse($statement, false);
    }

    public function findByCommande($id_commande) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_commande = ? AND statut_paiement = 1';
        return $this->con->reponse($statement, false, array($id_commande));
    }

    /**
     * Récupérer tous les paiements d'un client
     * param int $id_client L'ID du client
     * return array|false Liste des paiements du client
     */
    public function findPaiementsByClient($id_client) {
        $statement = 'SELECT 
                        p.id_paiement,
                        p.montant,
                        p.date_paiement,
                        p.mode_paiement,
                        p.statut_paiement,
                        r.id_reservation,
                        r.date_reservation,
                        r.date_arrive,
                        r.date_depart,
                        r.statut as reservation_statut,
                        h.nom_hotel,
                        h.ville
                    FROM ' . $this->tableName . ' p
                    INNER JOIN reservation r ON p.id_reservation = r.id_reservation
                    INNER JOIN ligne_reservation lr ON r.id_reservation = lr.id_reservation
                    INNER JOIN espace e ON lr.id_espace = e.id_espace
                    INNER JOIN hotel h ON e.id_hotel = h.id_hotel
                    WHERE r.id_client = ?
                    AND p.statut_paiement = 1
                    ORDER BY p.date_paiement DESC';
        
        return $this->con->reponse($statement, false, array($id_client));
    }

    public function update($id_paiement, $montant, $date_paiement, $mode_paiement, $id_commande, $id_reservation) {
        $statement = 'UPDATE ' . $this->tableName . ' SET montant = ?, date_paiement = ?, mode_paiement = ?, id_commande = ?, id_reservation = ? WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $montant,
            $date_paiement,
            $mode_paiement,
            $id_commande,
            $id_reservation,
            $id_paiement
        );
        return $this->con->request($statement, $id_paiement, $data);
    }

    // controlleurs/paiement/PaiementControllers.php
public static function confirmerPaiement() {
    if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'client') {
        echo json_encode(['success' => false, 'message' => 'Non autorisé']);
        exit;
    }
    
    $id_reservation = isset($_POST['id_reservation']) ? intval($_POST['id_reservation']) : 0;
    $mode_paiement = isset($_POST['mode_paiement']) ? $_POST['mode_paiement'] : '';
    
    if (!$id_reservation) {
        echo json_encode(['success' => false, 'message' => 'ID invalide']);
        exit;
    }
    
    $reservationModel = new ReservationModels();
    $reservation = $reservationModel->find($id_reservation);
    
    if (!$reservation || $reservation->id_client != $_SESSION['user']['id']) {
        echo json_encode(['success' => false, 'message' => 'Réservation non trouvée']);
        exit;
    }
    
    // Mettre à jour le statut de paiement
    $result = $reservationModel->updatePaiement($id_reservation, 'payee');
    
    if ($result) {
        // Créer une notification
        $notificationModel = new NotificationModels();
        $notificationModel->create(
            'Paiement confirmé',
            'Votre paiement a été confirmé avec succès. Votre réservation est maintenant confirmée.',
            'paiement',
            $_SESSION['user']['id']
        );
        
        echo json_encode(['success' => true, 'message' => 'Paiement confirmé']);
        exit;
    } else {
        echo json_encode(['success' =>false, 'message' => 'Erreur lors de la confirmation']);
        exit;
    }
}

    public function delete($id_paiement) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_paiement = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_paiement, array($id_paiement));
    }
}
?>