<?php
require "config.php";


class Funcionarios{
    private $nome;
    private $matricula;
    private $cpf;
    private $nascimento;
    private $cargo;
    private $funcao;
    private $admissao;

    public function setNome($nome) {
        if (!empty($nome)) {
            $this->nome = $nome;
        }
    }

    public function getNome() {
        return $this->nome;
    }

    public function setMatricula($matricula) {
        if (!empty($matricula)) {
            $this->matricula = $matricula;
        }
    }

    public function getMatricula() {
        return $this->matricula;
    }

    public function setCpf($cpf) {
        if (!empty($cpf)) {
            $this->cpf = $cpf;
        }
    }

    public function getCpf() {
        return $this->cpf;
    }

    public function setNascimento($nascimento) {
        if (!empty($nascimento)) {
            $this->nascimento = $nascimento;
        }
    }

    public function getNascimento() {
        return $this->nascimento;
    }

    public function setCargo($cargo) {
        if (!empty($cargo)) {
            $this->cargo = $cargo;
        }
    }

    public function getCargo() {
        return $this->cargo;
    }

    public function setFuncao($funcao) {
        if (!empty($funcao)) {
            $this->funcao = $funcao;
        }
    }

    public function getFuncao() {
        return $this->funcao;
    }

    public function setAdmissao($admissao) {
        if (!empty($admissao)) {
            $this->admissao = $admissao;
        }
    }

    public function getAdmissao() {
        return $this->admissao;
    }

}

$funcionario1 = new Funcionarios();
$funcionario1->setNome(htmlspecialchars($_POST["nome"]));
$funcionario1->setMatricula(htmlspecialchars($_POST["matricula"]));
$funcionario1->setCpf(htmlspecialchars($_POST["cpf"]));
$funcionario1->setNascimento(htmlspecialchars($_POST["nascimento"]));
$funcionario1->setCargo(htmlspecialchars($_POST["cargo"]));
$funcionario1->setFuncao(htmlspecialchars($_POST["funcao"]));
$funcionario1->setAdmissao(htmlspecialchars($_POST["admissao"]));

$sql = $conn->prepare(
    "INSERT INTO colaboradores (nome, matricula, cpf, nascimento, cargo, funcao, admissao) VALUES (?, ?, ?, ?, ?, ?, ?)"
);

$sql->execute([
    $funcionario1->getNome(),
    $funcionario1->getMatricula(),
    $funcionario1->getCpf(),
    $funcionario1->getNascimento(),
    $funcionario1->getCargo(),
    $funcionario1->getFuncao(),
    $funcionario1->getAdmissao()
]);

header("Location: list.php");
exit;
?>