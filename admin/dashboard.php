<?php
require_once '../includes/db.php';
require_once '../includes/header.php';

// Fetch statistics
// Total Books
$res = $conn->query("SELECT SUM(quantity) as total_books, SUM(available_quantity) as total_available FROM books");
$books_data = $res->fetch_assoc();
$total_books = $books_data['total_books'] ?? 0;
$total_available = $books_data['total_available'] ?? 0;

// Total Students
$res = $conn->query("SELECT COUNT(*) as total FROM students");
$total_students = $res->fetch_assoc()['total'];

// Issued Books
$res = $conn->query("SELECT COUNT(*) as total FROM issued_books WHERE status = 'issued'");
$issued_books = $res->fetch_assoc()['total'];

// Returned Books
$res = $conn->query("SELECT COUNT(*) as total FROM issued_books WHERE status = 'returned'");
$returned_books = $res->fetch_assoc()['total'];
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 mb-4">
    <div class="col">
        <div class="card h-100 bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Books</h6>
                        <h2 class="mt-2 mb-0"><?php echo $total_books; ?></h2>
                    </div>
                    <i class="bi bi-book fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col">
        <div class="card h-100 bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Available Books</h6>
                        <h2 class="mt-2 mb-0"><?php echo $total_available; ?></h2>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100 bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Total Students</h6>
                        <h2 class="mt-2 mb-0"><?php echo $total_students; ?></h2>
                    </div>
                    <i class="bi bi-people fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100 bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Issued Books</h6>
                        <h2 class="mt-2 mb-0"><?php echo $issued_books; ?></h2>
                    </div>
                    <i class="bi bi-journal-arrow-up fs-1 text-dark-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col">
        <div class="card h-100 bg-secondary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Returned Books</h6>
                        <h2 class="mt-2 mb-0"><?php echo $returned_books; ?></h2>
                    </div>
                    <i class="bi bi-journal-arrow-down fs-1 text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Issues</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Book Title</th>
                                <th>Student Name</th>
                                <th>Issue Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT b.title, s.name, i.issue_date, i.status 
                                      FROM issued_books i 
                                      JOIN books b ON i.book_id = b.id 
                                      JOIN students s ON i.student_id = s.id 
                                      ORDER BY i.id DESC LIMIT 5";
                            $result = $conn->query($query);
                            
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    $badge_class = $row['status'] == 'issued' ? 'bg-warning text-dark' : 'bg-success';
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                    echo "<td>" . date('M d, Y', strtotime($row['issue_date'])) . "</td>";
                                    echo "<td><span class='badge {$badge_class}'>" . ucfirst($row['status']) . "</span></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center py-3'>No recent issues found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
