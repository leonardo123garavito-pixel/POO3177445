<?php

require_once 'carro.php';

// $carro1 = new carro();

$carro1 = new Coche("Amarillo","Ferrari","Gallardo",500,200,2);
$carro2 = new Coche("Lila","Lamborginni","Alpha",1500,200,2);
$carro3 = new Coche("Negro","Audi","A5",1200,200,4);
$carro4 = new Coche("Rosa","Mercedes","Clase a",500,200,2);

var_dump($carro1);
var_dump($carro2);
var_dump($carro3);
var_dump($carro4);