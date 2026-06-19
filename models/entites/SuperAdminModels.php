<?php
// models/SuperAdminModels.php
require_once __DIR__ . '/../core/connexion.php';

class SuperAdminModels {
    private $id_super;
    private $nom;
    private $prenom;
    private $email;
    private $telephone;
    private $mot_passe;
    private $statut_super_admin;

    private $con;
    private $tableName;
    private $idTable;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'super_admin';
        $this->idTable = 'id_super';
    }

    // ============= GETTERS =============
    public function getIdSuper() {
        return $this->id_super;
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

    public function getStatutSuperAdmin() {
        return $this->statut_super_admin;
    }

    // ============= SETTERS =============
    public function setIdSuper($x) {
        $this->id_super = $x;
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

    public function setStatutSuperAdmin($x) {
        $this->statut_super_admin = $x;
    }

    // ============= CRUD =============

    /**
     * Créer un super administrateur
     * @return int|false
     */
    public function create() {
        $statement = "INSERT INTO " . $this->tableName . " 
            (nom, prenom, email, telephone, mot_passe) 
            VALUES (?, ?, ?, ?, ?)";
        
        $data = array(
            $this->nom,
            $this->prenom,
            $this->email,
            $this->telephone,
            $this->mot_passe
        );

        return $this->con->request($statement, null, $data);
    }

    /**
     * Trouver un super admin par son ID
     * @param int $id
     * @return object|false
     */
    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' 
                      WHERE ' . $this->idTable . ' = ? 
                      AND statut_super_admin = 1';
        return $this->con->reponse($statement, true, array($id));
    }

    /**
     * Trouver un super admin par son email
     * @param string $email
     * @return object|false
     */
    public function findByEmail($email) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' 
                      WHERE email = ? 
                      AND statut_super_admin = 1';
        return $this->con->reponse($statement, true, array($email));
    }

    /**
     * Récupérer tous les super admins
     * @return array|false
     */
    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' 
                      WHERE statut_super_admin = 1 
                      ORDER BY nom ASC';
        return $this->con->reponse($statement, false);
    }

    /**
     * Vérifier si l'email existe déjà
     * @param string $email
     * @return bool
     */
    public function emailExists($email) {
        $statement = "SELECT COUNT(*) AS countEmail FROM " . $this->tableName . " WHERE email = ?";
        $result = $this->con->reponse($statement, true, array($email));
        return $result && $result->countEmail > 0;
    }

    /**
     * Vérifier si le téléphone existe déjà
     * @param string $telephone
     * @return bool
     */
    public function telephoneExists($telephone) {
        $statement = "SELECT COUNT(*) AS countTelephone FROM " . $this->tableName . " WHERE telephone = ?";
        $result = $this->con->reponse($statement, true, array($telephone));
        return $result && $result->countTelephone > 0;
    }

    /**
     * Vérifier si l'email et le mot de passe correspondent
     * @param string $email
     * @param string $mot_passe
     * @return bool
     */
    public function emailPasswordExists($email, $mot_passe) {
        $statement = "SELECT mot_passe FROM " . $this->tableName . " WHERE email = ?";
        $result = $this->con->reponse($statement, true, array($email));
        
        if ($result && isset($result->mot_passe)) {
            return password_verify($mot_passe, $result->mot_passe);
        }
        return false;
    }

    /**
     * Mettre à jour un super admin
     * @param int $id_super
     * @param string $nom
     * @param string $prenom
     * @param string $email
     * @param string $telephone
     * @param string|null $mot_passe
     * @return bool
     */
    public function update($id_super, $nom, $prenom, $email, $telephone, $mot_passe = null) {
        if ($mot_passe) {
            $statement = 'UPDATE ' . $this->tableName . ' 
                          SET nom = ?, prenom = ?, email = ?, telephone = ?, mot_passe = ? 
                          WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $telephone, $mot_passe, $id_super);
        } else {
            $statement = 'UPDATE ' . $this->tableName . ' 
                          SET nom = ?, prenom = ?, email = ?, telephone = ? 
                          WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $telephone, $id_super);
        }
        
        return $this->con->request($statement, $id_super, $data);
    }

    /**
     * Supprimer un super admin (soft delete)
     * @param int $id_super
     * @return bool
     */
    public function delete($id_super) {
        $statement = 'UPDATE ' . $this->tableName . ' 
                      SET statut_super_admin = 0 
                      WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_super, array($id_super));
    }

    /**
     * Compter le nombre de super admins actifs
     * @return int
     */
    public function countAll() {
        $statement = 'SELECT COUNT(*) AS total FROM ' . $this->tableName . ' 
                      WHERE statut_super_admin = 1';
        $result = $this->con->reponse($statement, true);
        return $result ? $result->total : 0;
    }

    /**
     * Récupérer le dernier super admin créé
     * @return object|false
     */
    public function getLast() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' 
                      WHERE statut_super_admin = 1 
                      ORDER BY ' . $this->idTable . ' DESC 
                      LIMIT 1';
        return $this->con->reponse($statement, true);
    }
}
?>