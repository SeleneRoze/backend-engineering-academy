<?php

declare(strict_types=1);

$title = '01-classes-and-objects/';



// 1. Declaración de la clase.

// 2. Creación de los objetos.

// 3. Asignación de propiedades.

// 4. Ejecución de los métodos.
   

  Class automovil 
 { 

 public String $color ;
 public String $marca ;
 public String $modelo;

 Public function mostrar () : string {
  Return " El Automóvil es color {$this -> color} marca  {$this->marca}  y  modelo es {$this -> modelo}.";
 }

 }

 //Objeto : 

 $automovil1 = new automovil();
 $automovil1 -> modelo = "Tsuru";
 $automovil1-> marca = "	Nissan";
 $automovil1-> color = "Rojo";

//Objeto : 
 $automovil2 = new automovil();
 $automovil2 -> modelo = "Mustang";
 $automovil2-> marca = "	Ford";
 $automovil2-> color = "Negro";


 $a=$automovil1;
 $a->color ="Rojo";
 $b= clone $a;
 $b->color ="Negro";
 $c=clone $a;
 $c->color = "verde";

 echo $a -> mostrar();
 echo $b-> mostrar();
 echo $c -> mostrar();
 echo $automovil1->mostrar();
 echo $automovil2->mostrar();

 echo spl_object_id($automovil1) . PHP_EOL;
 echo spl_object_id($automovil2) . PHP_EOL;
 echo spl_object_id($a) . PHP_EOL;
echo spl_object_id($b) . PHP_EOL;
echo spl_object_id($c) . PHP_EOL;




?>