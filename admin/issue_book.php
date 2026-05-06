<?php
require_once '../includes/db.php';
require_once '../includes/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = (int)$_POST['student_id'];
    $book_id = (int)$_POST['book_id'];
    $return_date = trim($_POST['return_date']);
    $issue_date = date('Y-m-d');

    if (empty($student_id) || empty($book_id) || empty($return_date)) {
        $error = "Please fill all fields.";
    } elseif (strtotime($return_date) < strtotime($issue_date)) {
        $error = "Return date must be in the future.";
    } else {
        // Check if book is available
        $check_book = $conn->prepare("SELECT available_quantity FROM books WHERE id = ?");
        $check_book->bind_param("i", $book_id);
        $check_book->execute();
        $res = $check_book->get_result();
        $book_data = $res->fetch_assoc();
        
        if (!$book_data || $book_data['available_quantity'] <= 0) {
            $error = "Selected book is currently out of stock.";
        } else {
            // Check if student already has this book issued and not returned
            $check_issue = $conn->prepare("SELECT id FROM issued_books WHERE student_id = ? AND book_id = ? AND status = 'issued'");
            $check_issue->bind_param("ii", $student_id, $book_id);
            $check_issue->execute();
            if ($check_issue->get_result()->num_rows > 0) {
                $error = "This student already has an active issue for this book.";
            } else {
                // Issue the book
                $conn->begin_transaction();
                try {
                    $stmt1 = $conn->prepare("INSERT INTO issued_books (book_id, student_id, issue_date, return_date, status) VALUES (?, ?, ?, ?, 'issued')");
                    $stmt1->bind_param("iiss", $book_id, $student_id, $issue_date, $return_date);
                    $stmt1->execute();

                    $stmt2 = $conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?");
                    $stmt2->bind_param("i", $book_id);
                    $stmt2->execute();

                    $conn->commit();
                    $success = "Book issued successfully!";
                } catch (Exception $e) {
                    $conn->rollback();
                    $error = "Error issuing book: " . $e->getMessage();
                }
            }
            $check_issue->close();
        }
        $check_book->close();
    }
}

// Fetch lists for dropdowns
$students = $conn->query("SELECT id, name, email FROM students ORDER BY name ASC");
$books = $conn->query("SELECT id, title, author, available_quantity FROM books WHERE available_quantity > 0 ORDER BY title ASC");
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Issue Book</h1>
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

                <form action="issue_book.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Select Student <span class="text-danger">*</span></label>
                        <select name="student_id" class="form-select" required>
                            <option value="">-- Choose Student --</option>
                            <?php while($s = $students->fetch_assoc()): ?>
                                <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']) . ' (' . htmlspecialchars($s['email']) . ')'; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Select Book <span class="text-danger">*</span></label>
                        <select name="book_id" class="form-select" required>
                            <option value="">-- Choose Book --</option>
                            <?php while($b = $books->fetch_assoc()): ?>
                                <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['title']) . ' by ' . htmlspecialchars($b['author']) . ' [Avail: ' . $b['available_quantity'] . ']'; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expected Return Date <span class="text-danger">*</span></label>
                        <input type="date" name="return_date" class="form-control" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary">Issue Book</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
