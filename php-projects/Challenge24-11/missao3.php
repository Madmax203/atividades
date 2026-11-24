<?php

class Alunos {
    private $nome;
    private $nota;

    public function setNome($nome){
        if(!empty($nome)){
            $this->nome = $nome;
        }
    }

    public function setNota($nota){
        if($nota >= 0 && $nota <= 10){
            $this->nota = $nota;
        }
    }

    public function getNome(){
        return $this->nome;
    }
    
    public function getNota(){
        return $this->nota;
    }
}

$aluno1 = new Alunos();

$aluno1->setNome("Jão");

$aluno1->setNota(6.9);

echo "Nome: " . $aluno1->getNome() . "\n";
echo "Nota: " . $aluno1->getNota() . "\n";