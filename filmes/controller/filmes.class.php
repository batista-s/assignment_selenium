<?php

require_once "../model/filme.class.php";

class Filmes{
    private $filme;

    public function __construct(){
        $this->filme = new Filme();
    }

    public function getAll(){
        return $this->filme->getAll();
    }

    public function show(){}

    public function create($titulo, $diretor, $ano_lancamento, $genero){
        $dt = $this->filme->insert($titulo, $diretor, $ano_lancamento, $genero);
        return ($dt ? true : false);
    }

    public function update(){}
    public function destroy(){} 
    
}

?>