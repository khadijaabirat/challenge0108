<?php 
class Book {
protected ?int $idBook;
protected string $title;
protected Author $author;
protected float $price;
protected int $stock;
 
public function __construct(
    ?int $idBook,
 string $title,
 Author $author,
 float $price,
 int $stock)
 {
$this->idBook=$idBook;
 $this->title=$title;
 $this->author=$author;
 $this->price=$price;
 $this->stock=$stock;
 }
public function getidBook():?int{
   return $this->idBook;
}
public function gettitle():string{
   return $this->title;
}
public function getauthor():Author{
   return $this->author;
}
public function getprice():float{
   return $this->price;
}
public function getstock():int{
   return $this->stock;
}



public function setidBook($idBook):void{
    $this->idBook=$idBook;
}
public function settitle($title):void {
    $this->title=$title;
}
public function setauthor($author):void{
    $this->author=$author;
}
public function setprice($price):void{
    $this->price=$price;
}
public function setstock($stock):void{
    $this->stock=$stock;
}




}