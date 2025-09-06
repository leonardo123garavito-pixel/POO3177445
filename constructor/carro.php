<?php
class Coche{
    public $color;
    public $marca;
    public $modelo;
    public $velocidad;
    public $caballaje;
    public $puestos;


    
    public function __construct($color,$marca,$modelo,$velocidad,$caballaje,$puestos)
    {
        $this ->color =$color;
        $this ->marca =$marca;
        $this ->marca =$modelo;
        $this ->velocidad =$velocidad;
        $this ->caballaje =$caballaje;
        $this ->puestos =$puestos;
    }
}