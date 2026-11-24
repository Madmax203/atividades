<?php

class carros{
	public $modelo;
	public $cor;
	public $portas;
	
	public function ligar(){
		echo "O $this->modelo está ligado";
	}
	
	public function andar(){
		echo "O carro está andando";
	}
	
}
$corsa = new carros();

$corsa->modelo = "corsa";
$corsa->cor = "vermelho";
$corsa->portas = 4;


$corsa->ligar();



?>;

