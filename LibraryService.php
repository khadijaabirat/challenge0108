<?php

class LibraryService{
    private BookRepository $bookrepo;
     public function __construct(){
        $this->bookrepo= new BookRepository();
     }
     public function addBook(Book $book){
        if($book->gettitle() && $book->getprice()>=0 && $book->gettstock()>=0){
            return $bookrepo->saveBook(Book $book);

        } else {
            return false;
        }
     }
     public function updateBook(Book $book){
        if($book->gettitle() && $book->getprice()>=0 && $book->gettstock()>=0){
            return $bookrepo->updateBook(Book $book);
        } else {
            return false;
        }
     }
     public function deleteBook(string $title){
        
        $bookrepo->findBookByTitle(string $title);
          if($bookrepo)
          {
$bookrepo->deleteBook($bookrepo);
          }
 else {
            return false;
        }
     }
     

}