<?php

class Titulares {
    private $nome;
    private $saldo;

    public function setNome($nome){
        if(!empty($nome)){
            $this->nome = $nome;
        }
    }

    public function setSaldo($saldo){
        if($saldo >= 0){
            $this->saldo = $saldo;
        }
        else{
        	echo "Saldo negativo! \n";
        }
    }

    public function getNome(){
        return $this->nome;
    }
    
    public function getSaldo(){
        return $this->saldo;
    }
}

$titular1 = new Titulares();

$titular1->setNome("Jão");

$titular1->setSaldo(1500);

echo "Nome: " . $titular1->getNome() . "\n";
echo "Saldo: " . $titular1->getSaldo() . "\n";