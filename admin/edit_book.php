<?php
require_once '../includes/db.php';
require_once '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$book = null;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $book = $result->fetch_assoc();
    } else {
        die("Book not found.");
    }
    $stmt->close();
} else {
    die("Invalid request.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $isbn = trim($_POST['isbn']);
    $quantity = (int)$_POST['quantity'];

    if (empty($title) || empty($author) || empty($category) || empty($isbn) || $quantity <= 0) {
        $error = "Please fill all required fields correctly.";
    } else {
        // Calculate new available quantity based on change in total quantity
        $qty_diff = $quantity - $book['quantity'];
        $new_available = $book['available_quantity'] + $qty_diff;

        if ($new_available < 0) {
            $error = "Cannot reduce quantity. Some books are already issued.";
        } else {
            $stmt = $conn->prepare("UPDATE books SET title=?, author=?, category=?, isbn=?, quantity=?, available_quantity=? WHERE id=?");
            $stmt->bind_param("ssssiii", $title, $author, $category, $isbn, $quantity, $new_available, $id);
            
            if ($stmt->execute()) {
                $success = "Book updated successfully!";
                // Refresh book data
                $book['title'] = $title;
                $book['author'] = $author;
                $book['category'] = $category;
                $book['isbn'] = $isbn;
                $book['quantity'] = $quantity;
                $book['available_quantity'] = $new_available;
            } else {
                $error = "Error updating book: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Book</h1>
    <a href="manage_books.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to Books</a>
</div>

<div class="row">
    <div class="col-md-8 col-lg-6 mx-auto">
        <div class="card">
            <div class="card-body p-4">
                <?php if(!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if(!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="edit_book.php?id=<?php echo $id; ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Book Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author Name <span class="text-danger">*</span></label>
                        <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($book['category']); ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ISBN <span class="text-danger">*</span></label>
                            <input type="text" name="isbn" class="form-control" value="<?php echo htmlspecialchars($book['isbn']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Total Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" class="form-control" min="1" value="<?php echo $book['quantity']; ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Available Quantity: <?php echo $book['available_quantity']; ?></small>
                    </div>
                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary">Update Book</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
