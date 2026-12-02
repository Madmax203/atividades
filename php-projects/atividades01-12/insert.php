<?php

require_once 'connect.php';


class Usuario {
    private $nome;
    private $email;
    private $senha;

    public function setNome($nome) {
        if (!empty($nome)) {
            $this->nome = $nome;
        }
    }

    public function getNome() {
        return $this->nome;
    }

    public function setEmail($email) {
        if (!empty($email)) {
            $this->email = $email;
        }
    }

    public function getEmail() {
        return $this->email;
    }

    public function setSenha($senha) {
        if (!empty($senha)) {
            $this->senha = password_hash($senha, PASSWORD_DEFAULT);
        }
    }

    public function getSenha() {
        return $this->senha;
    }
}

  
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('Token CSRF inválido');
}

$usuario1 = new Usuario();
$usuario1->setNome($_POST['nome']);
$usuario1->setEmail($_POST['email']);
$usuario1->setSenha($_POST['senha']);

$sql = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");

$sql->execute([
    $usuario1->getNome(),
    $usuario1->getEmail(),
    $usuario1->getSenha()
]);

header("Location: list.php");

?>