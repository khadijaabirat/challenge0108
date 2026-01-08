<?php 
class Book {
protected ?int $idBook;
protected string $title;
protected Author $author_id;
protected float $price;
protected int $stock;
 
public function __construct(
 string $title,
 Author $author_id,
 float $price,
 int $stock)
 {

 $this->title=$title;
 $this->author_id=$author_id;
 $this->price=$price;
 $this->stock=$stock;
 }
public function getidBook():int{
   return $this->idBook;
}
public function gettitle():string{
   return $this->title;
}
public function getauthor_id():Author{
   return $this->author_id;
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
public function setauthor_id($author_id):void{
    $this->author_id=$author_id;
}
public function setprice($price):void{
    $this->price=$price;
}
public function setstock($stock):void{
    $this->stock=$stock;
}




}