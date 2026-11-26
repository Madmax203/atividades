<?php

class Alunos{
    private $nome;

    private $matricula;

    private $nota1;

    private $nota2;

    private $nota3;

    private $nota4;

    public function setNome($nome){
		if(!empty($nome)){
			$this->nome = $nome;
		}
	}

    public function getNome(){
        return $this->nome;
    }

    public function setMatricula($matricula){
        if(!empty($matricula)){
            $this->matricula = $matricula;
        }
    }

    public function getMatricula(){
        return $this->matricula;
    }

    public function setNotas($nota1, $nota2, $nota3, $nota4){
        if(!empty($nota1) && !empty($nota2) && !empty($nota3) && !empty($nota4)){
            $this->nota1 = $nota1;
            $this->nota2 = $nota2;
            $this->nota3 = $nota3;
            $this->nota4 = $nota4;
        }
    }

    public function calcularMedia(){
        return ($this->nota1 + $this->nota2 + $this->nota3 + $this->nota4) / 4;
    }

    public function getNotas(){
        return array($this->nota1, $this->nota2, $this->nota3, $this->nota4);
    }

}

$aluno1 = new Alunos();
$aluno1->setNome("Marcos");
$aluno1->setMatricula("423562");
$aluno1->setNotas(6, 7, 9, 6);
$media1 = $aluno1->calcularMedia();

echo "Nome: " . $aluno1->getNome() . "\n";
echo "Matricula: " . $aluno1->getMatricula() . "\n";
echo "Notas: " . implode(", ", $aluno1->getNotas()) . "\n";
echo "Média: " . $aluno1->calcularMedia() . "\n";



?>