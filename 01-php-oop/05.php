<?php 

Class automovil 
 { 

 public String $color ;
 public String $marca ;
 public String $modelo;

 Public function mostrar () : string {
  Return " El Automóvil es color {$this -> color} marca  {$this->marca}  y  modelo es {$this -> modelo}.";
 }


$a = new Automovil();
$a->color = "Rojo";

$b = clone $a;
$c = $b;

$c->color = "Azul";

echo $a->color . PHP_EOL;
echo $b->color . PHP_EOL;
echo $c->color . PHP_EOL;

echo spl_object_id($a) . PHP_EOL;
echo spl_object_id($b) . PHP_EOL;
echo spl_object_id($c) . PHP_EOL;
?>