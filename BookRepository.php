<?php

require_once '/Database.php';
require_once '/Book.php';
require_once '/Author.php';

class BookRepository{
  private PDO $pdo;
public function __construct(){
$this->pdo = Database::getConnection();

}
    public function getAllBooks():array{
        $stmt=$this->pdo->query("select * from books  inner join authors where author_id=idAuthor ");
        $books=[];
        
        while($row=$stmt->fetch())
        {   $author = new Author($row['idAuthor'],$row['name']);  
            $Book=new Book($row['idBook'],$row['title'],$author,$row['price'],$row['stock']);
            $Book->setId($row['idBook']);
            $books[]=$Book;

        }
        return $books;
    }

    public function findBookByTitle(string $title){
        $stmt=$this->pdo->prepare("select * from books  inner join authors where author_id=idAuthor where title=:title");
        $stmt->execute(['title'=>$title]);
        $row=$stmt->fetch();

        if($row)
        {
            
            $author = new Author($row['idAuthor'],$row['name']); 
            $Book=new Book($row['idBook'],$row['title'],$author,$row['price'],$row['stock']);
            return $Book;
        }
        else {
            return null;
        }
    }

    public function saveBook(Book $book){
    $stmt=$this->pdo->prepare("insert into books(title,author_id,price,stock)
    values(:title,:author_id,:price,:stock)");
    $stmt->execute([
                    'title'=>$book->gettitle(),
                    'author_id'=>$book->getauthor()->getidAuthor(),
                    'price' => $book->getprice(),
                    'stock' => $book->getstock()
                    ]);                 
}

public function updateBook(Book $book):bool{
    $stmt=$this->pdo->prepare("update books set title=:title,author_id=:author_id,price=:price,stock=:stock where idBook=:idBook");
    return $stmt->execute([
                    'title'=>$book->gettitle(),
                    'author_id'=>$book->getauthor()->getidAuthor(),
                    'price' => $book->getprice(),
                    'stock' => $book->getstock()
                    ]);                 
}

public function deleteBook($titleBook):bool{
$stmt=$this->pdo->prepare("delete from books where title=:title");
return $stmt->execute(['title'=>$title]);
}

}