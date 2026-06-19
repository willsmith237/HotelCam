<?php
// models/EmployerModels.php
require_once __DIR__ . '/../core/connexion.php';

class EmployerModels {
    private $id_employer;
    private $nom;
    private $prenom;
    private $email;
    private $fonction;
    private $telephone;
    private $mot_passe;
    private $statut_employer;
    private $id_hotel;
    private $id_commande;
    private $id_reservation;

    private $con;
    private $tableName;
    private $idTable;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'employer';
        $this->idTable = 'id_employer';
    }

    // GETTERS
    public function getIdEmployer() {
        return $this->id_employer;
    }

    public function getNom() {
        return $this->nom;
    }

    public function getPrenom() {
        return $this->prenom;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getFonction() {
        return $this->fonction;
    }

    public function getTelephone() {
        return $this->telephone;
    }

    public function getMotPasse() {
        return $this->mot_passe;
    }

    public function getStatutEmployer() {
        return $this->statut_employer;
    }

    public function getIdHotel() {
        return $this->id_hotel;
    }

    // SETTERS
    public function setIdEmployer($x) {
        $this->id_employer = $x;
    }

    public function setNom($x) {
        $this->nom = $x;
    }

    public function setPrenom($x) {
        $this->prenom = $x;
    }

    public function setEmail($x) {
        $this->email = $x;
    }

    public function setFonction($x) {
        $this->fonction = $x;
    }

    public function setTelephone($x) {
        $this->telephone = $x;
    }

    public function setMotPasse($x) {
        $this->mot_passe = $x;
    }

    public function setStatutEmployer($x) {
        $this->statut_employer = $x;
    }

    public function setIdHotel($x) {
        $this->id_hotel = $x;
    }

    public function setIdCommande($x) {
        $this->id_commande = $x;
    }

    public function setIdReservation($x) {
        $this->id_reservation = $x;
    }

    // Vérifier si l'email existe déjà
    public function emailExists($email) {
        $statement = "SELECT COUNT(*) AS countEmail FROM " . $this->tableName . " WHERE email = ?";
        $result = $this->con->reponse($statement, true, array($email));
        return $result && $result->countEmail > 0;
    }

    // Vérifier si le numéro de téléphone existe déjà
    public function telephoneExists($telephone) {
        $statement = "SELECT COUNT(*) AS countTelephone FROM " . $this->tableName . " WHERE telephone = ?";
        $result = $this->con->reponse($statement, true, array($telephone));
        return $result && $result->countTelephone > 0;
    }

    /**
     * Mettre à jour les informations d'un employé
     * param int $id_employer ID de l'employé
     * param string $nom Nom
     * param string $prenom Prénom
     * param string $email Email
     * param string $fonction Fonction
     * param string $telephone Téléphone
     * param string|null $mot_passe Mot de passe (optionnel)
     * return bool
     */
    public function updateEmployer($id_employer, $nom, $prenom, $email, $fonction, $telephone, $mot_passe = null) {
        if ($mot_passe) {
            $statement = 'UPDATE ' . $this->tableName . ' 
                        SET nom = ?, prenom = ?, email = ?, fonction = ?, telephone = ?, mot_passe = ? 
                        WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $fonction, $telephone, $mot_passe, $id_employer);
        } else {
            $statement = 'UPDATE ' . $this->tableName . ' 
                        SET nom = ?, prenom = ?, email = ?, fonction = ?, telephone = ? 
                        WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $fonction, $telephone, $id_employer);
        }
        return $this->con->request($statement, $id_employer, $data);
    }

    // Récupérer l'hôtel par son ID
    public function getHotelById($id_hotel) {
        $statement = 'SELECT * FROM hotel WHERE id_hotel = ? AND statut_hotel = 1';
        return $this->con->reponse($statement, true, array($id_hotel));
    }

    /**
     * Trouver un employé par son email
     * param string $email Email
     * return object|false
     */
    public function findByEmail($email) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE email = ? AND statut_employer = 1';
        return $this->con->reponse($statement, true, array($email));
    }

    // CRUD - CREATE avec attribution automatique de l'id_hotel
    public function create() {
        $statement = 'INSERT INTO ' . $this->tableName . ' 
            (nom, prenom, email, fonction, telephone, mot_passe, id_hotel) 
            VALUES (?, ?, ?, ?, ?, ?, ?)';
        
        $data = array(
            $this->nom,
            $this->prenom,
            $this->email,
            $this->fonction,
            $this->telephone,
            $this->mot_passe,
            $this->id_hotel
        );
        
        $result = $this->con->request($statement, null, $data);
        return $result;
    }

    // Trouver un employé par ID
    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    // Trouver tous les employés
    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_employer = 1';
        return $this->con->reponse($statement, false);
    }

    // Trouver les employés d'un hôtel spécifique
    public function findByHotel($id_hotel) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_hotel = ? AND statut_employer = 1';
        return $this->con->reponse($statement, false, array($id_hotel));
    }

    // models/EmployerModels.php - Ajouter ou mettre à jour cette méthode
    public function update($id_employer, $nom, $prenom, $email, $fonction, $telephone, $mot_passe, $id_hotel) {
        if ($mot_passe) {
            $statement = 'UPDATE ' . $this->tableName . ' 
                SET nom = ?, prenom = ?, email = ?, fonction = ?, telephone = ?, mot_passe = ?, id_hotel = ? 
                WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $fonction, $telephone, $mot_passe, $id_hotel, $id_employer);
        } else {
            $statement = 'UPDATE ' . $this->tableName . ' 
                SET nom = ?, prenom = ?, email = ?, fonction = ?, telephone = ?, id_hotel = ? 
                WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $fonction, $telephone, $id_hotel, $id_employer);
        }
        
        return $this->con->request($statement, $id_employer, $data);
    }

    // Supprimer (désactiver) un employé
    public function delete($id_employer) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_employer = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_employer, array($id_employer));
    }
}
?>