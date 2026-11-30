<?php

class Aluno{
    private $nome;
    private $nota1;
    private $nota2;
    private $nota3;
    private $nota4;

    public function setNome($nome){
        $this->nome = $nome;
    }

    public function getNome(){
        return $this->nome;
    }
    public function setNota1($nota1){
        $this->nota1 = $nota1;
    }

    public function setNota2($nota2){
        $this->nota2 = $nota2;
    }

    public function setNota3($nota3){
        $this->nota3 = $nota3;
    }

    public function setNota4($nota4){
        $this->nota4 = $nota4;
    }

    public function calcularMedia(){
        $media = ($this->nota1 + $this->nota2 + $this->nota3 + $this->nota4) / 4;
        echo "média: " . $media . "\n";
        if ($media >= 7) {
            return "Aprovado";
        } else {
            return "Reprovado";
        }
    }

    

}

$aluno1 = new Aluno();
$aluno1->setNome(htmlspecialchars("joão"));
$aluno1->setNota1(htmlspecialchars(8));
$aluno1->setNota2(htmlspecialchars(7));
$aluno1->setNota3(htmlspecialchars(9));
$aluno1->setNota4(htmlspecialchars(8));

echo "Nome do aluno: " . $aluno1->getNome() . "\n";
echo "Média do aluno: " . $aluno1->calcularMedia() . "\n";
