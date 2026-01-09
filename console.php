<?php

     $LibraryService=new LibraryService();

    $books =$LibraryService->getAllBooks();

//     function display_books($books) {

//     foreach ($books as $book) {
//         echo "{$book['title']} by {$book['author']} - {$book['price']} (Stock: {$book['stock']})\n";
//     }
// }


