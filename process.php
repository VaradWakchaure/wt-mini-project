<?php
require 'database.php';

// Handle Add Book
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string(trim($_POST['title']));
    $author = $conn->real_escape_string(trim($_POST['author']));
    $price = (float)$_POST['price'];
    $description = $conn->real_escape_string(trim($_POST['description']));
    $cover_url = $conn->real_escape_string(trim($_POST['cover_url']));

    $sql = "INSERT INTO books (title, author, price, description, cover_image_url) 
            VALUES ('$title', '$author', '$price', '$description', '$cover_url')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?success=added");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle Delete Book
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $sql = "DELETE FROM books WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?success=deleted");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();
?>
