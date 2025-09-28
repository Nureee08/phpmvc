<?php

class Mahasiswa_model{
     
    private $dbh;
    private $stmt;


public function __construct()
{
    // data source nama
    $dsn ='mysql:host=localhost;dbnama=phpmvc';

    try{
        $this->dbh = new PDO($dsn, 'root', 'root');

    }catch(PDOException $e){
        die($e->getMessage());

    }
}
public function getAllMahasiswa()
{
    $this->stmt=$this->dbh->prepare('SELECT * FROM mahasiswa');
$this->stmt->execute();
return $this->stmt->fethALL(PDO::FETCH_ASSOC);
}
}