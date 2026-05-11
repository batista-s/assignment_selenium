<?php

require_once "../_config/connection.class.php";

class Filme{
    private $_db;
    private $sql;

    public function __construct(){
        $this->_db = ConnectionDB::getInstance();
    }

    protected function setSql($sql_query){
        return isset($sql_query) ? $this->sql = $sql_query : false;
    }

    public function getAll($orderBy="id",$order="asc"){
        $this->setSql("SELECT * FROM filme ORDER BY ".$orderBy." ".$order);
        $query = $this->_db->prepare($this->sql);
        try{
            $query->execute();

            return $query->fetchall(PDO::FETCH_OBJ);
        }catch(PDOException $e){
            print($e->getMessage());
        }
    }

    public function insert($titulo, $diretor, $ano_lancamento, $genero) {
        // titulo, diretor, ano_lancamento, genero
        $this->setSql("INSERT INTO filme(titulo, diretor, ano_lancamento, genero) values (?,?,?,?)");
        $query  = $this->_db->prepare($this->sql);
        $query->bindValue(1,$titulo);
        $query->bindValue(2,$diretor);
        $query->bindValue(3,$ano_lancamento);
        $query->bindValue(4,$genero);

        try{
            $query->execute() or die(var_dump($query));
            return true;
        }catch(PDOException $e){
            die($e->getMessage());
        }
    }
}

?>