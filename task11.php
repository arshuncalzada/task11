<?php
class Book {
    public $title;
    public $author;
    public $year;
    public $isAvailable;
    public function __construct($title, $author, $year, $isAvailable = true) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->isAvailable = $isAvailable;
    }

    public function borrowBook() {
        if ($this->isAvailable) {
            $this->isAvailable = false;
            echo "You have borrowed '{$this->title}'.<br>";
        } else {
            echo "Sorry, '{$this->title}' is currently not available.<br>";
        }
    }

    public function returnBook() {
        $this->isAvailable = true;
        echo "You have returned '{$this->title}'.<br>";
    }

    public function displayBookInfo() {
        echo "Title: " . $this->title . "<br>";
        echo "Author: " . $this->author . "<br>";
        echo "Year: " . $this->year . "<br>";
        echo "Availability: " . ($this->isAvailable ? "Available" : "Not Available") . "<br><br>";
    }
}
$book1 = new Book("El Filibusterismo", "Dr. José Rizal", 1891);
$book1->displayBookInfo();
$book1->borrowBook();
$book1->displayBookInfo();
$book1->returnBook();
$book1->displayBookInfo();
?>