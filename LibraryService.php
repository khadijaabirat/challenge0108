<?php

class LibraryService{
    private BookRepository $bookrepo;
     public function __construct(){
        $this->bookrepo= new BookRepository();
     }
     public function getAllBooks():array{
        return $this->bookrepo->getAllBooks();
     }
     public function addBook(Book $book){
        if(emty($book->gettitle()) && $book->getprice()>=0 && $book->getstock()>=0){
              throw new exception("le titre est obligatoire")
          
        } else {
           
           return $this->bookrepo->saveBook($book);

        }
     }
     public function updateBook(Book $book){
        if(emty($book->gettitle()) $book->getprice()>=0 && $book->getstock()>=0){
            return $this->bookrepo->updateBook($book);
        } else {
            return false;
        }
     }
     public function deleteBook(string $title){
        
       $book= $this->bookrepo->findBookByTitle($title);
          if($book)
          {
         $this->bookrepo->deleteBook($book->gettitle());
          }
         else {
            return false;
        }
     }


}