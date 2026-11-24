<?php

class Produto{
	private $nome;
	
	
	public function setNome($nome){
		if(!empty($nome)){
			$this->nome = $nome;
		}
	}
	
	public function getNome(){
		return $this->nome;
	}
	
	
}


$produto1 = new Produto();

$produto1->setNome("Cadeira");

echo "Nome: " . $produto1->getNome();

?>
