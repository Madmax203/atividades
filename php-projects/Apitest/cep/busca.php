<?php

$cep = $_POST['cep'];

$url = "https://viacep.com.br/ws/$cep/json/";

$resposta = file_get_contents($url);

$dados = json_decode($resposta, true);


echo "Rua: " . $dados['logradouro'] . "<br>";
echo "Cidade: " . $dados['localidade'] . "<br>";    
echo "Estado: " . $dados['uf'] . "<br>";



?>