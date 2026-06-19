<?php

class Connexion{
    private $user;
    private $password;
    private $dns;
    private $pdo=null;


    public function __construct(){
        $this->dns= "mysql:host=localhost;dbname=hotelcam;charset=utf8";
        $this->user="root";
        $this->password="";
    }

    public function connexion(){
        try{
            $this->pdo = new PDO($this->dns, $this->user, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->pdo;
        }catch(PDOException $e){
            die('Erreur de connexion : ' .$e->getMessage().'<br>');
        }
    }


    public function request($statement,$etat,$data = null){
        $pdo = $this->connexion();
        $query=$pdo->prepare($statement);

        $result = false;
        if($data == null){
            $result= $query->execute();
        }else{
            $result=$query->execute($data);
        }
        $id=0;
        if($etat==null){

            if($result== true){

                $id=$pdo->lastInsertId();
            }
        }else{

        if($result == true){
            $id = $etat;
        }

        }
        return $id;
    }

    public function reponse($statement,$once=true,$data=null){
        $pdo = $this->connexion();
        $query=$pdo->prepare($statement);
        if($data==null){
            $query->execute();
        }else{
            
            $query->execute($data);
        }
        $query->setFetchMode(PDO::FETCH_OBJ);
        if($once==true){
            //  var_dump('ici');
            //  var_dump($query->fetch());
            // die('stop');
            return $query->fetch();
        }else{
             
            return $query->fetchAll();
        }
    }
}

?>