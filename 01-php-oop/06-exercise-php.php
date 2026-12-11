<?php
declare(strict_types=1);

$title = 'Exercise';

Class coffeShop{

private String $nombre;

private float $precio;

private int $stock;



public function __construct(string $nombre, float $precio, int $stock)
{
           $this->nombre=$nombre;
           $this->setPrecio($precio);
           $this->stock=$stock;

}


public function getstock ():int
{
          return $this->stock;
}


public function getprecio ():float
{
          return $this->precio;
}

public function getnombre ():string
{
          return $this->nombre;
}


public function setPrecio(float $precio): void
{
    if ($precio < 0) {
        throw new \InvalidArgumentException("El precio no puede ser negativo.");
    }

    $this->precio = $precio;
}

   
}

 $coffe = new coffeShop("café",10,20);
  $coffe->setPrecio(10);
 echo $coffe->getnombre();
 echo $coffe->getprecio();
echo  $coffe->getstock();

 $tea =new coffeShop("té",5,5); 
  $tea->setPrecio(5);
echo $tea->getnombre();
echo $tea->getprecio();
echo  $tea->getstock();




















?>