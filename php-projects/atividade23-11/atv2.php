<?php

class cadastro {
    public $nome;
    public $pai;
    public $nota;

    public function ExibirPai() {
        return "Olá $this->nome, o nome do seu pai é $this->pai";
    }
}


$aluno1 = new cadastro();
$aluno1->nome = "Jão";
$aluno1->pai = "Severino";
$aluno1->nota = 7.0;


$aluno2 = new cadastro();
$aluno2->nome = "Maria";
$aluno2->pai = "Antônio";
$aluno2->nota = 9.5;


$aluno3 = new cadastro();
$aluno3->nome = "Pedro";
$aluno3->pai = "Carlos";
$aluno3->nota = 6.5;


$aluno4 = new cadastro();
$aluno4->nome = "Ana";
$aluno4->pai = "José";
$aluno4->nota = 8.0;


$aluno5 = new cadastro();
$aluno5->nome = "Lucas";
$aluno5->pai = "Marcos";
$aluno5->nota = 7.5;


echo $aluno1->ExibirPai() . "\n";
echo $aluno2->ExibirPai() . "\n";
echo $aluno3->ExibirPai() . "\n";
echo $aluno4->ExibirPai() . "\n";
echo $aluno5->ExibirPai() . "\n";

?>

