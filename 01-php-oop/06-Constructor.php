<?php

declare(strict_types=1);

$title = 'Construct';



// 1. Declaración de la clase.

// 2. Creación de los objetos.

// 3. Asignación de propiedades.

// 4. Ejecución de los métodos.
   

  Class automovil 
 { 

 public String $color ;
 public String $marca ;
 public String $modelo;

 public function __construct($color, $marca , $modelo)
 {
            $this->color =$color;
            $this->marca =$marca;
            $this->modelo =$modelo;
 }


 }

 //Objeto : 

 $automovil1 = new automovil("amarillo", "mustang","nissan",);


//Objeto : 
 $automovil2 = new automovil("Rosa", "mustang","nissan",);

//El constructor no se encarga propiamente de crear el objeto. Su propósito principal es inicializar su estado al momento de la instanciación.
var_dump($automovil1);

//Un constructor es un método especial de una clase que se ejecuta automáticamente al crear una instancia mediante new. Su propósito es inicializar el estado del objeto, asignar valores a sus propiedades y, cuando corresponde, validar las condiciones necesarias para su inicialización.
var_dump($automovil2);





?>