<?php
// models/ReservationModels.php
require_once __DIR__ . '/../core/connexion.php';

class ReservationModels {
    private $id_reservation;
    private $date_reservation;
    private $date_arrive;
    private $date_depart;
    private $statut;
    private $statut_reservation;
    private $id_client;

    private $con;
    private $tableName;
    private $idTable;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'reservation';
        $this->idTable = 'id_reservation';
    }

    // GETTERS & SETTERS
     public function getIdReservation() {
        return $this->id_reservation;
    }

    public function getDateReservation() {
        return $this->date_reservation;
    }

    public function getDateArrive() {
        return $this->date_arrive;
    }

    public function getDateDepart() {
        return $this->date_depart;
    }

    public function getStatut() {
        return $this->statut;
    }

    public function getStatutReservation() {
        return $this->statut_reservation;
    }

    public function getIdClient() {
        return $this->id_client;
    }

    public function setIdReservation($x) {
        $this->id_reservation = $x;
    }

    public function setDateReservation($x) {
        $this->date_reservation = $x;
    }

    public function setDateArrive($x) {
        $this->date_arrive = $x;
    }

    public function setDateDepart($x) {
        $this->date_depart = $x;
    }

    public function setStatut($x) {
        $this->statut = $x;
    }

    public function setStatutReservation($x) {
        $this->statut_reservation = $x;
    }

    public function setIdClient($x) {
        $this->id_client = $x;
    }
    public function create() {
        $statement = 'INSERT INTO ' . $this->tableName . ' 
            (date_reservation, date_arrive, date_depart, statut, id_client) 
            VALUES (?, ?, ?, ?, ?)';
        $data = array($this->date_reservation, $this->date_arrive, $this->date_depart, $this->statut, $this->id_client);
        return $this->con->request($statement, null, $data);
    }

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    /**
     * Récupérer tous les clients qui ont fait une réservation dans un hôtel spécifique
     * param int $id_hotel L'ID de l'hôtel
     * return array|false Liste des clients
     */
    public function getClientsByHotel($id_hotel) {
        $statement = 'SELECT DISTINCT 
                        c.id_client,
                        c.nom,
                        c.prenom,
                        c.email,
                        c.telephone,
                        COUNT(r.id_reservation) as nombre_reservations,
                        SUM(lr.prix_total) as montant_total,
                        MAX(r.date_reservation) as derniere_reservation
                    FROM clients c
                    INNER JOIN reservation r ON c.id_client = r.id_client
                    INNER JOIN ligne_reservation lr ON r.id_reservation = lr.id_reservation
                    INNER JOIN espace e ON lr.id_espace = e.id_espace
                    WHERE e.id_hotel = ?
                    AND r.statut_reservation = 1
                    AND c.statut_client = 1
                    GROUP BY c.id_client
                    ORDER BY c.nom ASC';
        
        return $this->con->reponse($statement, false, array($id_hotel));
    }

    /**
     * Vérifier si le paiement a été effectué dans les 15 minutes
     */
    public function verifierExpirationPaiement($id_reservation) {
        $statement = 'SELECT date_validation, statut_paiement FROM ' . $this->tableName . ' 
                    WHERE ' . $this->idTable . ' = ?';
        $result = $this->con->reponse($statement, true, array($id_reservation));
        
        if ($result && $result->statut_paiement == 'en_attente' && $result->date_validation) {
            $dateValidation = new DateTime($result->date_validation);
            $now = new DateTime();
            $interval = $dateValidation->diff($now);
            $minutes = $interval->i + ($interval->h * 60);
            
            if ($minutes >= 15) {
                // Marquer comme expiré et libérer l'espace
                $this->marquerExpire($id_reservation);
                return true;
            }
        }
        return false;
    }


    
    //Accepter une réservation et démarrer le timer de 15 minutes
    
    public function accepterReservation($id_reservation, $id_employer) {
        $statement = 'UPDATE ' . $this->tableName . ' 
                    SET statut = "acceptee", 
                        id_employer = ?, 
                        date_validation = NOW(), 
                        statut_paiement = "en_attente" 
                    WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_reservation, array($id_employer, $id_reservation));
    }

    /**
     * Enregistrer le paiement d'une réservation
     */
    public function enregistrerPaiement($id_reservation, $mode_paiement) {
        $statement = 'UPDATE ' . $this->tableName . ' 
                    SET statut_paiement = "paye", statut = "confirmee" 
                    WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_reservation, array($id_reservation));
    }


    /**
     * Trouver les réservations d'un hôtel
     */
    public function findReservationsByHotel($id_hotel) {
        $statement = 'SELECT DISTINCT 
                        r.*,
                        c.nom as client_nom,
                        c.prenom as client_prenom,
                        c.email as client_email,
                        c.telephone as client_telephone
                    FROM reservation r
                    INNER JOIN ligne_reservation lr ON r.id_reservation = lr.id_reservation
                    INNER JOIN espace e ON lr.id_espace = e.id_espace
                    INNER JOIN clients c ON r.id_client = c.id_client
                    WHERE e.id_hotel = ? 
                    AND r.statut_reservation = 1
                    ORDER BY r.date_reservation DESC';
        return $this->con->reponse($statement, false, array($id_hotel));
    }
    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_reservation = 1';
        return $this->con->reponse($statement, false);
    }

    public function getTempsRestantEnSecondes($id_reservation) {
    $statement = 'SELECT date_validation FROM ' . $this->tableName . ' 
                  WHERE ' . $this->idTable . ' = ? 
                  AND statut = "acceptee" 
                  AND statut_paiement = "en_attente"';
    $result = $this->con->reponse($statement, true, array($id_reservation));
    
    if ($result && !empty($result->date_validation)) {
        $dateValidation = new DateTime($result->date_validation);
        $now = new DateTime();
        $diff = $dateValidation->diff($now);
        $secondesEcoulees = ($diff->days * 86400) + ($diff->h * 3600) + ($diff->i * 60) + $diff->s;
        $secondesRestantes = (15 * 60) - $secondesEcoulees;
        return $secondesRestantes > 0 ? $secondesRestantes : 0;
    }
    return 0;
}

    
     // Récupérer le temps restant pour le paiement d'une réservation
     
    public function getTempsRestant($id_reservation) {
        $statement = 'SELECT date_validation, statut_paiement FROM ' . $this->tableName . ' 
                    WHERE ' . $this->idTable . ' = ?';
        $result = $this->con->reponse($statement, true, array($id_reservation));
        
        if ($result && $result->statut_paiement == 'en_attente' && !empty($result->date_validation)) {
            $dateValidation = new DateTime($result->date_validation);
            $now = new DateTime();
            $diff = $dateValidation->diff($now);
            $minutesEcoulees = ($diff->i) + ($diff->h * 60);
            $tempsRestant = 15 - $minutesEcoulees;
            return $tempsRestant > 0 ? $tempsRestant : 0;
        }
        return 0;
    }


    public function findByClient($id_client) {
    $statement = 'SELECT r.*, 
                         r.statut_paiement, 
                         r.date_validation,
                         r.id_employer
                  FROM ' . $this->tableName . ' r 
                  WHERE r.id_client = ? 
                  AND r.statut_reservation = 1 
                  ORDER BY r.date_reservation DESC';
    return $this->con->reponse($statement, false, array($id_client));
}

    public function update($id_reservation, $date_reservation, $date_arrive, $date_depart, $statut, $id_client) {
        $statement = 'UPDATE ' . $this->tableName . ' SET date_reservation = ?, date_arrive = ?, date_depart = ?, statut = ?, id_client = ? 
        WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $date_reservation,
            $date_arrive,
            $date_depart,
            $statut,
            $id_client,
            $id_reservation
        );
        return $this->con->request($statement, $id_reservation, $data);
    }

    public function delete($id_reservation) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_reservation = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_reservation, array($id_reservation));
    }

    
// ////////////////models/ReservationModels.php - Ajouter ces méthodes

// Mettre à jour le statut d'une réservation
public function updateStatut($id_reservation, $statut) {
    if ($statut === 'acceptee') {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut = ?, statut_paiement = "en_attente", date_validation = NOW() WHERE ' . $this->idTable . ' = ?';
    } else {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut = ? WHERE ' . $this->idTable . ' = ?';
    }
    return $this->con->request($statement, $id_reservation, array($statut, $id_reservation));
}


/**
 * Mettre à jour le statut de paiement d'une réservation
 * param int $id_reservation L'ID de la réservation
 * param string $statut Le nouveau statut ('paye', 'expire')
 * return bool
 */
public function updatePaiement($id_reservation, $statut) {
    $statement = 'UPDATE ' . $this->tableName . ' 
                  SET statut_paiement = ?, statut = "payee" 
                  WHERE ' . $this->idTable . ' = ?';
    return $this->con->request($statement, $id_reservation, array($statut, $id_reservation));
}

/**
 * Vérifier toutes les réservations en attente de paiement et les expirer si nécessaire
 */
public function verifierExpirations() {
    $statement = 'SELECT id_reservation, id_client, date_validation 
                  FROM ' . $this->tableName . ' 
                  WHERE statut = "acceptee" 
                  AND statut_paiement = "en_attente"
                  AND date_validation <= DATE_SUB(NOW(), INTERVAL 15 MINUTE)';
    $expired = $this->con->reponse($statement, false);
    
    if ($expired) {
        foreach ($expired as $reservation) {
            // Expirer la réservation
            $this->marquerExpire($reservation->id_reservation);
            
            // Notifier le client
            $notificationModel = new NotificationModels();
            $notificationModel->create(
                'Réservation expirée',
                'Le délai de paiement de 15 minutes a expiré. Votre réservation a été annulée.',
                'systeme',
                $reservation->id_client,
                null,
                $reservation->id_reservation
            );
        }
    }
}

    /**
 * Marquer une réservation comme expirée et libérer l'espace
 * param int $id_reservation L'ID de la réservation
 * return bool
 */
public function marquerExpire($id_reservation) {
    // Mettre à jour le statut
    $statement = 'UPDATE ' . $this->tableName . ' 
                  SET statut = "annulee", statut_paiement = "expire" 
                  WHERE ' . $this->idTable . ' = ?';
    $this->con->request($statement, $id_reservation, array($id_reservation));
    
    // Libérer les espaces
    $ligneModel = new LigneReservationModels();
    $lignes = $ligneModel->findByReservation($id_reservation);
    $espaceModel = new EspaceModels();
    foreach ($lignes as $ligne) {
        $espaceModel->updateStatut($ligne->id_espace, 'disponible');
    }
    return true;
}


// Trouver les réservations en attente d'un hôtel
public function findReservationsEnAttenteByHotel($id_hotel) {
    $statement = 'SELECT DISTINCT 
                    r.*,
                    c.nom as client_nom,
                    c.prenom as client_prenom,
                    c.email as client_email,
                    c.telephone as client_telephone
                  FROM reservation r
                  INNER JOIN ligne_reservation lr ON r.id_reservation = lr.id_reservation
                  INNER JOIN espace e ON lr.id_espace = e.id_espace
                  INNER JOIN clients c ON r.id_client = c.id_client
                  WHERE e.id_hotel = ? 
                  AND r.statut = "en_attente"
                  AND r.statut_reservation = 1
                  ORDER BY r.date_reservation DESC';
    return $this->con->reponse($statement, false, array($id_hotel));
}

// Annuler une réservation et libérer les espaces
public function annulerReservation($id_reservation) {
    // Récupérer les lignes de réservation
    $stmt = 'SELECT id_espace FROM ligne_reservation WHERE id_reservation = ?';
    $lignes = $this->con->reponse($stmt, false, array($id_reservation));
    
    if ($lignes) {
        foreach ($lignes as $ligne) {
            // Libérer l'espace
            $stmtUpdate = 'UPDATE espace SET statut = "disponible" WHERE id_espace = ?';
            $this->con->request($stmtUpdate, null, array($ligne->id_espace));
        }
    }
    
    // Mettre à jour le statut de la réservation
    $stmtUpdateRes = 'UPDATE ' . $this->tableName . ' SET statut = "annulee" WHERE ' . $this->idTable . ' = ?';
    return $this->con->request($stmtUpdateRes, $id_reservation, array($id_reservation));
}

}
?>