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
        $stmt=$this->pdo->query("select * from books");
        $books=[];
        
        while($row=$stmt->fetch())
        {
            $Book=new Book($row['idBook'],$row['title'],$row['author'],$row['price'],$row['stock']);
            $Book->setId($row['idBook']);
            $books[]=$Book;

        }
        return $books;
    }

    public function findBookByTitle(string $title){
        $stmt=$this->pdo->prepare("select * from books where title=:tilte");
        $stmt->execute(['title'=>$title]);
        $row=$stmt->fetch();

        if($row)
        {
            return    $Book=new Book($row['idBook'],$row['title'],$row['author_id'],$row['price'],$row['stock']);
            $Book->setId($row['idBook']);
        }
        else {
            return null;
        }
    }

    
function display_books($books) {
    foreach ($books as $book) {
        echo "{$book['title']} by {$book['author']} - {$book['price']} (Stock: {$book['stock']})\n";
    }
}




     public function saveBook(Book $book){
    $stmt=$this->pdo->prepare("insert into books(title,author_id,price,stock)
    values(:title,:author_id,:price,:stock)");
    $stmt->execute([
                    'title'=>$book->gettitle(),
                    'author_id'=>$book->getauthor_id(),
                    'price' => $book->getprice(),
                    'stock' => $book->getstock()
                    ]);                 
}

public function updateBook(Book $book):bool{
    $stmt=$this->pdo->prepare("update books set title=:title,author_id=:author_id,price=:price,stock=:stock where idBook=:idBook");
    return $stmt->execute([
                    'title'=>$book->gettitle(),
                    'author_id'=>$book->getidAuthor(),
                    'price' => $book->getprice(),
                    'stock' => $book->getstock()
                    ]);                 
}

public function deleteBook($idBook):bool{
$stmt=$this->pdo->prepare("delete from books where idBook=:idBook");
return $stmt->execute(['idBook'=>$idBook]);
}

}