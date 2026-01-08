<?php 
class Author {
protected ?int $idAuthor;
protected string $name;

 
public function __construct(
 string $name)
 {

 $this->name=$name;
 }
public function getidAuthor():int{
   return $this->idAuthor;
}
public function getname():string{
   return $this->name;
}



public function setidAuthor($idAuthor):void{
    $this->idAuthor=$idAuthor;
}
public function settitle($name):void{
    $this->name=$name;
}



}