<?php

class Aluno{
    private $nome;
    private $curso;

    public function setNome($nome){
        if(!empty($nome)){
            $this->nome = $nome;
        }
    }

    public function setCurso($curso){
        if(!empty($curso)){
            $this->curso = $curso;
        }
    }

    public function getNome(){
        return $this->nome;
    }

    public function getCurso(){
        return $this->curso;
    }
}

$aluno1 = new Aluno();

$aluno1->setNome("Marcos");

$aluno1->setCurso("Historia");

echo "Nome: " . $aluno1->getNome() . "\n";
echo "Curso: " . $aluno1->getCurso() . "\n";


?>