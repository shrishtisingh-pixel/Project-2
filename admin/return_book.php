<?php
require_once '../includes/db.php';
require_once '../includes/header.php';

if (isset($_GET['return_id'])) {
    $issue_id = (int)$_GET['return_id'];
    
    // Get the issue record
    $check = $conn->prepare("SELECT book_id, status FROM issued_books WHERE id = ?");
    $check->bind_param("i", $issue_id);
    $check->execute();
    $res = $check->get_result();
    $issue_data = $res->fetch_assoc();
    
    if ($issue_data && $issue_data['status'] == 'issued') {
        $book_id = $issue_data['book_id'];
        
        $conn->begin_transaction();
        try {
            // Mark as returned
            $stmt1 = $conn->prepare("UPDATE issued_books SET status = 'returned' WHERE id = ?");
            $stmt1->bind_param("i", $issue_id);
            $stmt1->execute();

            // Increase available quantity
            $stmt2 = $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?");
            $stmt2->bind_param("i", $book_id);
            $stmt2->execute();

            $conn->commit();
            $success_msg = "Book returned successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $error_msg = "Error returning book: " . $e->getMessage();
        }
    } else {
        $error_msg = "Invalid record or book already returned.";
    }
    $check->close();
}

$search = $_GET['search'] ?? '';
$query = "SELECT i.id, b.title, b.isbn, s.name as student_name, i.issue_date, i.return_date, i.status 
          FROM issued_books i
          JOIN books b ON i.book_id = b.id
          JOIN students s ON i.student_id = s.id
          WHERE i.status = 'issued'";

if (!empty($search)) {
    $query .= " AND (b.title LIKE '%" . $conn->real_escape_string($search) . "%' 
                OR s.name LIKE '%" . $conn->real_escape_string($search) . "%'
                OR b.isbn LIKE '%" . $conn->real_escape_string($search) . "%')";
}
$query .= " ORDER BY i.id DESC";
$result = $conn->query($query);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Return Book</h1>
</div>

<?php if(isset($success_msg)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $success_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if(isset($error_msg)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <form action="" method="GET" class="row g-3 mb-3">
            <div class="col-md-8">
                <input type="text" name="search" class="form-control" placeholder="Search by Book Title, ISBN, or Student Name" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-secondary w-100">Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Issue ID</th>
                        <th>Book Details</th>
                        <th>Student Name</th>
                        <th>Issue Date</th>
                        <th>Expected Return</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $today = date('Y-m-d');
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $is_overdue = ($row['return_date'] < $today) && ($row['status'] == 'issued');
                            $row_class = $is_overdue ? 'table-danger' : '';
                            
                            echo "<tr class='{$row_class}'>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['title']) . " <br><small class='text-muted'>ISBN: " . htmlspecialchars($row['isbn']) . "</small></td>";
                            echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
                            echo "<td>" . date('M d, Y', strtotime($row['issue_date'])) . "</td>";
                            echo "<td>" . date('M d, Y', strtotime($row['return_date'])) . ($is_overdue ? " <span class='badge bg-danger'>Overdue</span>" : "") . "</td>";
                            echo "<td>
                                    <a href='return_book.php?return_id=" . $row['id'] . "' class='btn btn-sm btn-success' onclick='return confirm(\"Mark this book as returned?\")'><i class='bi bi-check2-circle'></i> Mark Returned</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-4'>No issued books found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
