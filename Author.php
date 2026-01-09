<?php 
class Author {
protected ?int $idAuthor;
protected string $name;

 
public function __construct(
    ?int $idAuthor,
 string $name)
 {
 $this->idAuthor=$idAuthor;
 $this->name=$name;
 }
public function getidAuthor():?int{
   return $this->idAuthor;
}
public function getname():string{
   return $this->name;
}



public function setidAuthor(int $idAuthor):void{
    $this->idAuthor=$idAuthor;
}
public function setname(string $name):void{
    $this->name=$name;
}



}