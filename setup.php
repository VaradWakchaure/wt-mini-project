<?php
require 'database.php';

$host = "localhost";
$user = "root";
$pass = "";

$setup_conn = new mysqli($host, $user, $pass);

if ($setup_conn->connect_error) {
    die("Connection failed: " . $setup_conn->connect_error);
}

// Create DB
$sql_db = "CREATE DATABASE IF NOT EXISTS campus_bookhub";
if ($setup_conn->query($sql_db) === TRUE) {
    echo "Database created successfully or already exists.<br>";
} else {
    echo "Error creating database: " . $setup_conn->error . "<br>";
}

$setup_conn->select_db("campus_bookhub");

// Create table
$sql_table = "CREATE TABLE IF NOT EXISTS books (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    cover_image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($setup_conn->query($sql_table) === TRUE) {
    echo "Table 'books' created successfully.<br>";
} else {
    echo "Error creating table: " . $setup_conn->error . "<br>";
}

// Insert dummy data if table is empty
$check_empty = $setup_conn->query("SELECT * FROM books");
if ($check_empty->num_rows == 0) {
    $insert_dummy = "INSERT INTO books (title, author, price, description, cover_image_url) VALUES 
    ('The Art of Web Design', 'Alice Smith', 45.99, 'A comprehensive guide to modern web design principles, featuring glassmorphism and modern UI trends.', 'https://images.unsplash.com/photo-1547658719-da2b51169166?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'),
    ('Mastering JavaScript', 'John Doe', 55.50, 'Become a senior JS developer with advanced concepts and modern framework patterns.', 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'),
    ('PHP for the Real World', 'Jane Doe', 39.99, 'Practical PHP applications and dynamic web development with MySQL backend.', 'https://images.unsplash.com/photo-1599507593499-a3f7d1d08731?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80')";

    if ($setup_conn->query($insert_dummy) === TRUE) {
        echo "Dummy data inserted successfully.<br>";
    } else {
        echo "Error inserting dummy data: " . $setup_conn->error . "<br>";
    }
} else {
    echo "Dummy data already exists.<br>";
}

$setup_conn->close();

echo "<br><a href='index.php'>Go to BookHub</a>";
?>
