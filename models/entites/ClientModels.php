<?php
require_once __DIR__ . '/../core/connexion.php';

class ClientModels {
    private $id_client; 
    private $nom ;
    private $prenom ;
    private $email ;
    private $telephone ;
    private $mot_passe ;
    private $statut_client;

    private $con;
    private $tableName;
    private $idTable;

    function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'clients';
        $this->idTable = 'id_client';
    }

    // Getters et Setters (gardez votre code existant)
    
    /**
 * Mettre à jour les informations d'un client
 * param int $id_client ID du client
 * param string $nom Nom
 * param string $prenom Prénom
 * param string $email Email
 * param string $telephone Téléphone
 * param string|null $mot_passe Mot de passe (optionnel)
 * return bool
 */
public function updateClient($id_client, $nom, $prenom, $email, $telephone, $mot_passe = null) {
    if ($mot_passe) {
        $statement = 'UPDATE ' . $this->tableName . ' 
                      SET nom = ?, prenom = ?, email = ?, telephone = ?, mot_passe = ? 
                      WHERE ' . $this->idTable . ' = ?';
        $data = array($nom, $prenom, $email, $telephone, $mot_passe, $id_client);
    } else {
        $statement = 'UPDATE ' . $this->tableName . ' 
                      SET nom = ?, prenom = ?, email = ?, telephone = ? 
                      WHERE ' . $this->idTable . ' = ?';
        $data = array($nom, $prenom, $email, $telephone, $id_client);
    }
    return $this->con->request($statement, $id_client, $data);
}
    // Vérification de l'email
    public function emailExists($email) {
        $statement = "SELECT COUNT(*) AS countEmail FROM " . $this->tableName . " WHERE email = ?";
        $result = $this->con->reponse($statement, true, array($email));
        return $result && $result->countEmail > 0;
    }

    // Vérification du téléphone
    public function telephoneExists($telephone) {
        $statement = "SELECT COUNT(*) AS countTelephone FROM " . $this->tableName . " WHERE telephone = ?";
        $result = $this->con->reponse($statement, true, array($telephone));
        return $result && $result->countTelephone > 0;
    }

    // Vérification email/mot de passe (À améliorer : utiliser password_verify)
    public function emailPasswordExists($email, $mot_passe) {
        $statement = "SELECT mot_passe FROM " . $this->tableName . " WHERE email = ?";
        $result = $this->con->reponse($statement, true, array($email));
        
        if ($result && isset($result->mot_passe)) {
            return password_verify($mot_passe, $result->mot_passe);
        }
        return false;
    }
    
    /**
 * Trouver un client par son email
 * param string $email Email
 * return object|false
 */
public function findByEmail($email) {
    $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE email = ? AND statut_client = 1';
    return $this->con->reponse($statement, true, array($email));
}

    // CREATE - avec hachage du mot de passe
    public function create() {
        $hashedPassword = password_hash($this->mot_passe, PASSWORD_DEFAULT);
        
        $statement = "INSERT INTO " . $this->tableName . " 
            (nom, prenom, email, telephone, mot_passe) 
            VALUES (?, ?, ?, ?, ?)";
        
        $data = array(
            $this->nom,
            $this->prenom,
            $this->email,
            $this->telephone,
            $hashedPassword
        );

        return $this->con->request($statement, null, $data);
    }

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_client = 1';
        return $this->con->reponse($statement, false);
    }

    // UPDATE corrigé
    public function update($id_client, $nom, $prenom, $email, $telephone, $mot_passe = null) {
        if ($mot_passe) {
            $hashedPassword = password_hash($mot_passe, PASSWORD_DEFAULT);
            $statement = 'UPDATE ' . $this->tableName . ' 
                SET nom = ?, prenom = ?, email = ?, telephone = ?, mot_passe = ? 
                WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $telephone, $hashedPassword, $id_client);
        } else {
            $statement = 'UPDATE ' . $this->tableName . ' 
                SET nom = ?, prenom = ?, email = ?, telephone = ? 
                WHERE ' . $this->idTable . ' = ?';
            $data = array($nom, $prenom, $email, $telephone, $id_client);
        }
        
        return $this->con->request($statement, $id_client, $data);
    }

    

    public function delete($id_client) {
        $stmt = 'UPDATE ' . $this->tableName . ' SET statut_client = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($stmt, $id_client, array($id_client));
    }

    /**
     * Get the value of id_client
     */
    public function getIdClient()
    {
        return $this->id_client;
    }

    /**
     * Set the value of id_client
     */
    public function setIdClient($id_client): self
    {
        $this->id_client = $id_client;

        return $this;
    }

    /**
     * Get the value of nom
     */
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set the value of nom
     */
    public function setNom($nom): self
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get the value of prenom
     */
    public function getPrenom()
    {
        return $this->prenom;
    }

    /**
     * Set the value of prenom
     */
    public function setPrenom($prenom): self
    {
        $this->prenom = $prenom;

        return $this;
    }

    /**
     * Get the value of email
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set the value of email
     */
    public function setEmail($email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get the value of telephone
     */
    public function getTelephone()
    {
        return $this->telephone;
    }

    /**
     * Set the value of telephone
     */
    public function setTelephone($telephone): self
    {
        $this->telephone = $telephone;

        return $this;
    }

    /**
     * Get the value of mot_passe
     */
    public function getMotPasse()
    {
        return $this->mot_passe;
    }

    /**
     * Set the value of mot_passe
     */
    public function setMotPasse($mot_passe): self
    {
        $this->mot_passe = $mot_passe;

        return $this;
    }

    /**
     * Get the value of statut_client
     */
    public function getStatutClient()
    {
        return $this->statut_client;
    }

    /**
     * Set the value of statut_client
     */
    public function setStatutClient($statut_client): self
    {
        $this->statut_client = $statut_client;

        return $this;
    }

    /**
     * Get the value of con
     */
    public function getCon()
    {
        return $this->con;
    }

    /**
     * Set the value of con
     */
    public function setCon($con): self
    {
        $this->con = $con;

        return $this;
    }

    /**
     * Get the value of tableName
     */
    public function getTableName()
    {
        return $this->tableName;
    }

    /**
     * Set the value of tableName
     */
    public function setTableName($tableName): self
    {
        $this->tableName = $tableName;

        return $this;
    }

    /**
     * Get the value of idTable
     */
    public function getIdTable()
    {
        return $this->idTable;
    }

    /**
     * Set the value of idTable
     */
    public function setIdTable($idTable): self
    {
        $this->idTable = $idTable;

        return $this;
    }
}
?>