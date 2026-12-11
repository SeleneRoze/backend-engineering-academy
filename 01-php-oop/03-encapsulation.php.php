<?php

$title = '02-object-identit';

//Propiedades Public, Private y protected.

 Class automovil
{ 
//el atributo público  : public, podemos acceder a él desde cualquier lugar .
// dentro de clases que hereden esta clase o fuera de la clase 

public String $marca ;
public String $modelo;

//protected: podemos acceder desde la clase que los define y desde clases
//que hereden esta clase

//private: unicamente se puede acceder desde esta clase.

private string $color = 'blanco';    


public function getColor(): string
{
    return $this->color;
}
    




public function setColor(string $nuevoColor): void
{
    $coloresPermitidos = ['blanco', 'negro', 'rojo'];

    // Si el color está permitido:
    if (in_array(strtolower($nuevoColor), $coloresPermitidos, true)) {
        // Actualizar la propiedad color.
        $this->color = strtolower($nuevoColor);
    } else {
        // De lo contrario: Comunicar el error y conservar el color anterior.
        throw new \InvalidArgumentException("Error: El color '$nuevoColor' no está permitido.");
    }

}

Public function mostrar () : string {
 Return " El Automóvil es color {$this -> color} marca  {$this->marca}  y  modelo es {$this -> modelo}.";
}


}

 //Objeto : 

 $automovil1 = new automovil();
 $automovil1 -> modelo = "Tsuru";
 $automovil1-> marca = "	Nissan";
 $automovil1->setColor("Rojo");
 echo $automovil1->getColor() . PHP_EOL;


//Objeto : 
 $automovil2 = new automovil();
 $automovil2 -> modelo = "Mustang";
 $automovil2-> marca = "	Ford";
 $automovil1->setColor("Verde");
 echo $automovil1->getColor() . PHP_EOL;

 echo $automovil1->mostrar();
 echo $automovil2->mostrar();

?>