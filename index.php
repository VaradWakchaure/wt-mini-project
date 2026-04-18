<?php
require 'database.php';

// Initialize setup if tables don't exist
try {
    $check_table = $conn->query("SHOW TABLES LIKE 'books'");
    if (!$check_table || $check_table->num_rows == 0) {
        header("Location: setup.php");
        exit();
    }
} catch (mysqli_sql_exception $e) {
    // Database or tables don't exist
    header("Location: setup.php");
    exit();
}

$sql = "SELECT * FROM books ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus BookHub | E-Commerce</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Campus BookHub</h1>
        <button class="theme-toggle" id="themeToggle" aria-label="Toggle Dark Mode">
            🌙
        </button>
    </header>

    <div class="controls">
        <input type="text" id="searchInput" class="search-bar" placeholder="Search for books by title or author...">
        <button class="btn" id="openModalBtn">Add New Book</button>
    </div>

    <div class="books-grid" id="booksGrid">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $cover = !empty($row['cover_image_url']) ? htmlspecialchars($row['cover_image_url']) : 'https://via.placeholder.com/600x400?text=No+Cover';
                echo '<div class="book-card" data-title="'.strtolower(htmlspecialchars($row['title'])).'" data-author="'.strtolower(htmlspecialchars($row['author'])).'">';
                echo '  <img src="'.$cover.'" alt="Cover" class="book-image">';
                echo '  <div class="book-content">';
                echo '      <h3 class="book-title">'.htmlspecialchars($row['title']).'</h3>';
                echo '      <div class="book-author">by '.htmlspecialchars($row['author']).'</div>';
                echo '      <div class="book-description">'.htmlspecialchars(substr($row['description'], 0, 100)).'...</div>';
                echo '      <div class="book-footer">';
                echo '          <div class="book-price">$'.number_format($row['price'], 2).'</div>';
                echo '          <a href="process.php?delete='.$row['id'].'" class="btn" style="background-color: #ef4444; padding: 0.5rem 1rem; font-size: 0.875rem;" onclick="return confirm(\'Are you sure you want to delete this book?\')">Delete</a>';
                echo '      </div>';
                echo '  </div>';
                echo '</div>';
            }
        } else {
            echo "<p>No books available. Be the first to add one!</p>";
        }
        ?>
    </div>
</div>

<!-- Add Book Modal -->
<div class="modal-overlay" id="addBookModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Book</h2>
            <button class="close-modal" id="closeModalBtn">&times;</button>
        </div>
        <form id="addBookForm" action="process.php" method="POST">
            <div class="form-group">
                <label for="title">Book Title</label>
                <input type="text" id="title" name="title" class="form-control">
                <div class="error-message" id="titleError">Title is required.</div>
            </div>
            
            <div class="form-group">
                <label for="author">Author</label>
                <input type="text" id="author" name="author" class="form-control">
                <div class="error-message" id="authorError">Author is required.</div>
            </div>
            
            <div class="form-group">
                <label for="price">Price ($)</label>
                <input type="number" id="price" name="price" step="0.01" class="form-control">
                <div class="error-message" id="priceError">Please enter a valid price.</div>
            </div>
            
            <div class="form-group">
                <label for="cover_url">Cover Image URL (Optional)</label>
                <input type="url" id="cover_url" name="cover_url" class="form-control">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control"></textarea>
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                <button type="submit" class="btn">Save Book</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Theme Toggle Logic
    const themeToggle = document.getElementById('themeToggle');
    const body = document.body;
    
    // Check local storage for theme preference
    const currentTheme = localStorage.getItem('theme');
    if (currentTheme === 'dark') {
        body.classList.add('dark-mode');
        themeToggle.textContent = '☀️';
    }
    
    themeToggle.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
            themeToggle.textContent = '☀️';
        } else {
            localStorage.setItem('theme', 'light');
            themeToggle.textContent = '🌙';
        }
    });

    // Real-time Search Filter
    const searchInput = document.getElementById('searchInput');
    const bookCards = document.querySelectorAll('.book-card');

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        
        bookCards.forEach(card => {
            const title = card.getAttribute('data-title');
            const author = card.getAttribute('data-author');
            
            if (title.includes(query) || author.includes(query)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Modal Logic
    const modal = document.getElementById('addBookModal');
    const openBtn = document.getElementById('openModalBtn');
    const closeBtn = document.getElementById('closeModalBtn');
    const cancelBtn = document.getElementById('cancelBtn');

    function openModal() {
        modal.classList.add('active');
    }

    function closeModal() {
        modal.classList.remove('active');
        document.getElementById('addBookForm').reset();
        // Clear errors
        document.querySelectorAll('.form-group').forEach(g => g.classList.remove('has-error'));
    }

    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);

    // Form Validation (Client-Side)
    const form = document.getElementById('addBookForm');
    
    form.addEventListener('submit', (e) => {
        let isValid = true;
        
        const title = document.getElementById('title');
        const author = document.getElementById('author');
        const price = document.getElementById('price');
        
        // Validate Title
        if (title.value.trim() === '') {
            title.parentElement.classList.add('has-error');
            isValid = false;
        } else {
            title.parentElement.classList.remove('has-error');
        }
        
        // Validate Author
        if (author.value.trim() === '') {
            author.parentElement.classList.add('has-error');
            isValid = false;
        } else {
            author.parentElement.classList.remove('has-error');
        }
        
        // Validate Price
        if (price.value.trim() === '' || isNaN(price.value) || Number(price.value) <= 0) {
            price.parentElement.classList.add('has-error');
            isValid = false;
        } else {
            price.parentElement.classList.remove('has-error');
        }
        
        if (!isValid) {
            e.preventDefault(); // Prevent form submission
        }
    });

    // Remove error class on input
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('input', function() {
            this.parentElement.classList.remove('has-error');
        });
    });
</script>

</body>
</html>
