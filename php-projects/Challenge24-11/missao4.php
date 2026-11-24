<?php

class Funcionarios {
    private $nome;
    private $cargo;
    private $salario;

    public function setNome($nome){
        if(!empty($nome)){
            $this->nome = $nome;
        }
    }

    public function setCargo($cargo){
        if(!empty($cargo)){
            $this->cargo = $cargo;
        }
    }

    public function setSalario($salario){
        if(!empty($salario)){
            $this->salario = $salario;
        }
    }
    
    public function getNome(){
        return $this->nome;
    }

    public function getCargo(){
        return $this->cargo;
    }

    public function getSalario(){
        return $this->salario;
    }
}

$funcionario1 = new Funcionarios();

$funcionario1->setNome("Romário");

$funcionario1->setCargo("dev pleno");

$funcionario1->setSalario(3000);

echo "Nome: " . $funcionario1->getNome() . "\n";
echo "Cargo: " . $funcionario1->getCargo() . "\n";
echo "Salário: " . $funcionario1->getSalario();