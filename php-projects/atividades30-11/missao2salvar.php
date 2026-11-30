<?php

include 'missao2config.php';

class Produtos{
    private $nome;
    private $preco;

    public function setNome($nome){
        $this->nome = $nome;
    }

    public function getNome(){
        return $this->nome;
    }

    public function setPreco($preco){
        $this->preco = $preco;
    }   
    public function getPreco(){
        return $this->preco;
    }

    $produto1 = new Produtos();
    $produto1->setNome(htmlspecialchars($_POST['nome']));
    $produto1->setPreco(htmlspecialchars($_POST['preco']));

    $sql = $conn->prepare("INSERT INTO produtos (nome, preco) VALUES (?, ?)");
    
    $sql->execute([
        $produto1->getNome(), 
        $produto1->getPreco()
    ]);
}

?>