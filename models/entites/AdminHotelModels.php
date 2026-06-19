<?php
require_once __DIR__ . '/../core/connexion.php';
   
    class AdminHotelModels {
        private $id_admin;
        private $nom;
        private $prenom;
        private $email;
        private $telephone;
        private $mot_passe;
        private $statut_admin_hotel;
        private $nom_hotel;

        private $con;
        private $tableName;
        private $idTable;
        private $tableName2;
        private $idTable2;
        private $nomTable2;

        // Constructeur
        public function __construct() {
            $this->con = new Connexion();
            $this->tableName = 'admin_hotel';
            $this->idTable = 'id_admin';
            $this->tableName2 = 'hotel';
            $this->idTable2 = 'id_hotel';
            $this->nomTable2 = 'nom_hotel';
        }

        // Getters
        public function getIdAdmin() {
            return $this->id_admin;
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

        public function getTelephone() {
            return $this->telephone;
        }

        public function getMotPasse() {
            return $this->mot_passe;
        }

        public function getStatutAdminHotel() {
            return $this->statut_admin_hotel;
        }

        public function getNomHotel() {
            return $this->nom_hotel;
        }

        // Setters
        public function setIdAdmin($x) {
            $this->id_admin = $x;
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

        public function setTelephone($x) {
            $this->telephone = $x;
        }

        public function setMotPasse($x) {
            $this->mot_passe = $x;
        }

        public function setStatutAdminHotel($x) {
            $this->statut_admin_hotel = $x;
        }

        public function setNomHotel($x) {
            $this->nom_hotel = $x;
        }
        
        // verifier si l'email existe déjà
    public function emailExists($email) {
        $statement = "SELECT COUNT(*) AS countEmail FROM " . $this->tableName . " WHERE email = ?";
        $result = $this->con->reponse($statement, true, array($email));
        return $result && $result->countEmail > 0;
    }

    // verifier si le numero de telephone existe deja
    public function telephoneExists($telephone) {
        $statement = "SELECT COUNT(*) AS countTelephone FROM " . $this->tableName . " WHERE telephone = ?";
        $result = $this->con->reponse($statement, true, array($telephone));
        return $result && $result->countTelephone > 0;
    }

        /**
     * Trouver un administrateur par son email
     * param string $email Email
     * return object|false
     */
    public function findByEmail($email) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE email = ?';
        return $this->con->reponse($statement, true, array($email));
    }

    // verifier si l'email et le mot de passe existent
    public function emailPasswordExists($email, $mot_passe) {
        $statement = "SELECT COUNT(*) AS countLogin FROM " . $this->tableName . " WHERE email = ? AND mot_passe = ?";
        $result = $this->con->reponse($statement, true, array($email, $mot_passe));
        return $result && $result->countLogin > 0;
    }

    /**
     * Mettre à jour les informations d'un administrateur
     * param int $id_admin ID de l'admin
     * param string $nom Nom
     * param string $prenom Prénom
     * param string $email Email
     * param string $telephone Téléphone
     * param string|null $mot_passe Mot de passe (optionnel)
     * return bool
     */
    public function updateAdmin($id_admin, $nom, $prenom, $email, $telephone, $mot_passe = null) {
        if ($mot_passe) {
            $statement = 'UPDATE ' . $this->tableName . ' 
                        SET nom = ?, prenom = ?, email = ?, telephone = ?, mot_passe = ? 
                        WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $telephone, $mot_passe, $id_admin);
        } else {
            $statement = 'UPDATE ' . $this->tableName . ' 
                        SET nom = ?, prenom = ?, email = ?, telephone = ? 
                        WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $telephone, $id_admin);
        }
        return $this->con->request($statement, $id_admin, $data);
    }

        // Methodes CRUD
        public function create() {  
            $statement = 'select '.$this->idTable2.' from ' .$this->tableName2. ' where ' .$this->nomTable2. '=?';
            $data = array(  
                $this->nom_hotel
            );
           
            $resultId = $this->con->reponse($statement, true, $data);

            $statement = 'INSERT into '.$this->tableName.' SET nom=?, prenom=?, email=?, telephone=?, mot_passe=?, id_hotel=?';
            $dataAdminHotel = array(
                $this->nom,
                $this->prenom,
                $this->email,
                $this->telephone,
                $this->mot_passe,
               $resultId->id_hotel
            );
            $result = $this->con->request($statement, null, $dataAdminHotel);
            return $result;
        }

         

        public function getHotelById($id_hotel) {
            $statement = 'SELECT * FROM hotel WHERE id_hotel = ? AND statut_hotel = 1';
            return $this->con->reponse($statement, true, array($id_hotel));
        }

        public function find($id) {
            $statement = 'SELECT * FROM '. $this->tableName .' WHERE '.$this->idTable . ' = ?';
            return $this->con->reponse($statement, true, array($id));
        }

        public function findAll() {
            $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_admin_hotel = 1';
            return $this->con->reponse($statement, false);
        }

        public function findByHotel($id_hotel) {
            $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_hotel = ? AND statut_admin_hotel = 1';
            return $this->con->reponse($statement, false, array($id_hotel));
        }

        public function update($id_admin, $nom, $prenom, $email, $telephone, $mot_passe, $id_hotel) {
            $statement = 'UPDATE '.$this->tableName.' SET nom = ?, prenom = ?, email = ?, telephone = ?, mot_passe = ?, id_hotel = ? WHERE '.$this->idTable.' = ?';
            $data = array(
                $nom,
                $prenom,
                $email,
                $telephone,
                $mot_passe,
                $id_hotel,
                $id_admin
            );
            return $this->con->request($statement, $id_admin, $data);
        }

        public function delete($id_admin) {
            $statement = 'UPDATE ' . $this->tableName . ' SET statut_admin_hotel = 0 WHERE ' . $this->idTable . ' = ?';
            return $this->con->request($statement, $id_admin, array($id_admin));
        }
    }

?>
