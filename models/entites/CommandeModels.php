<?php
require_once __DIR__ . '/../core/connexion.php';

class CommandeModels {
    private $id_commande;
    private $date_commande;
    private $statut;
    private $statut_commande;
    private $id_client;
    private $id_menu;

    private $con;
    private $tableName;
    private $idTable;
    private $tableName1;
    private $idTable1;
    private $nomTable1;
    private $tableName2;
        private $idTable2;
        private $nomTable2;

    public function __construct() {
        $this->con = new Connexion();
        $this->tableName = 'commande';
        $this->idTable = 'id_commande';
        $this->tableName1 = 'clients';
        $this->idTable1 = 'id_client';
        $this->nomTable1 = 'nom';
        $this->tableName2 = 'menu';
        $this->idTable2 = 'id_menu';
        $this->nomTable2 = 'nom';
    }

    public function getIdCommande() {
        return $this->id_commande;
    }

    public function getDateCommande() {
        return $this->date_commande;
    }

    public function getStatut() {
        return $this->statut;
    }

    public function getStatutCommande() {
        return $this->statut_commande;
    }

    public function getIdClient() {
        return $this->id_client;
    }

    public function getIdMenu() {
        return $this->id_menu;
    }

    public function setIdCommande($x) {
        $this->id_commande = $x;
    }

    public function setDateCommande($x) {
        $this->date_commande = $x;
    }

    public function setStatut($x) {
        $this->statut = $x;
    }

    public function setStatutCommande($x) {
        $this->statut_commande = $x;
    }

    public function setIdClient($x) {
        $this->id_client = $x;
    }

    public function setIdMenu($x) {
        $this->id_menu = $x;
    }

    public function create() {
         $statement = 'select '.$this->idTable1.' from ' .$this->tableName1. ' where ' .$this->nomTable1. '=?';
            $data = array(  
                $this->nomTable1
            );

            $resultId1 = $this->con->reponse($statement, true, $data);

            $statement = 'select '.$this->idTable2.' from ' .$this->tableName2. ' where ' .$this->nomTable2. '=?';
            $data = array(  
                $this->nomTable2
            );

            $resultId2 = $this->con->reponse($statement, true, $data);

        $statement = 'INSERT INTO ' . $this->tableName . ' (date_commande, statut, id_client, id_menu) VALUES (?, ?, ?, ?)';
        $data = array(
            $this->date_commande,
            $this->statut,
            $resultId1->id_client,
            $resultId2->id_menu
        );
        return $this->con->request($statement, null, $data);
    }

    public function find($id) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->idTable . ' = ?';
        return $this->con->reponse($statement, true, array($id));
    }

    public function findAll() {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE statut_commande = 1';
        return $this->con->reponse($statement, false);
    }

    public function findByClient($id_client) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_client = ? AND statut_commande = 1';
        return $this->con->reponse($statement, false, array($id_client));
    }

    public function findByMenu($id_menu) {
        $statement = 'SELECT * FROM ' . $this->tableName . ' WHERE id_menu = ? AND statut_commande = 1';
        return $this->con->reponse($statement, false, array($id_menu));
    }

    public function update($id_commande, $date_commande, $statut, $id_client, $id_menu) {
        $statement = 'UPDATE ' . $this->tableName . ' SET date_commande = ?, statut = ?, id_client = ?, id_menu = ? WHERE ' . $this->idTable . ' = ?';
        $data = array(
            $date_commande,
            $statut,
            $id_client,
            $id_menu,
            $id_commande
        );
        return $this->con->request($statement, $id_commande, $data);
    }

    public function delete($id_commande) {
        $statement = 'UPDATE ' . $this->tableName . ' SET statut_commande = 0 WHERE ' . $this->idTable . ' = ?';
        return $this->con->request($statement, $id_commande, array($id_commande));
    }
}
?>