<?php

include_once "products.class.php";

try{

$pizza_jamon=new Product(11,"Jamón y Morrón",19000,"img/Pizza_con_pimiento.jpg",100);

echo "Descripción de la pizza: ". $pizza_jamon->getDescription() . "<br>";

echo "El precio de la pizza: ". $pizza_jamon->getPrice() . "<br>";

echo "El stock es de: ". $pizza_jamon->getStock(). "<br>";
$pizza_jamon->setStock(130);
echo "El nuevo stock es: ".$pizza_jamon->getStock()."<br>";
$pizza_jamon->reduceStock(10);
echo "El nuevo stock es de:".$pizza_jamon->getStock();


}catch(Exception $e){
echo "Error en el Producto...";

}
?>