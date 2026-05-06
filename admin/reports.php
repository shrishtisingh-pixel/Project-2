<?php
require_once '../includes/db.php';
require_once '../includes/header.php';

$filter = $_GET['filter'] ?? 'all';

$query = "SELECT i.id, b.title, b.isbn, s.name as student_name, i.issue_date, i.return_date, i.status 
          FROM issued_books i
          JOIN books b ON i.book_id = b.id
          JOIN students s ON i.student_id = s.id";

$today = date('Y-m-d');
if ($filter == 'issued') {
    $query .= " WHERE i.status = 'issued'";
} elseif ($filter == 'returned') {
    $query .= " WHERE i.status = 'returned'";
} elseif ($filter == 'overdue') {
    $query .= " WHERE i.status = 'issued' AND i.return_date < '$today'";
}

$query .= " ORDER BY i.id DESC";
$result = $conn->query($query);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Reports</h1>
</div>

<div class="card mb-4">
    <div class="card-body">
        <ul class="nav nav-pills mb-4">
            <li class="nav-item">
                <a class="nav-link <?php echo $filter == 'all' ? 'active' : ''; ?>" href="reports.php?filter=all">All Records</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter == 'issued' ? 'active' : ''; ?>" href="reports.php?filter=issued">Currently Issued</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter == 'returned' ? 'active' : ''; ?>" href="reports.php?filter=returned">Returned</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo $filter == 'overdue' ? 'active bg-danger' : 'text-danger'; ?>" href="reports.php?filter=overdue">Overdue</a>
            </li>
        </ul>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Book Details</th>
                        <th>Student Name</th>
                        <th>Issue Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $is_overdue = ($row['return_date'] < $today) && ($row['status'] == 'issued');
                            $row_class = $is_overdue ? 'table-danger' : '';
                            
                            echo "<tr class='{$row_class}'>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['title']) . " <br><small class='text-muted'>ISBN: " . htmlspecialchars($row['isbn']) . "</small></td>";
                            echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
                            echo "<td>" . date('M d, Y', strtotime($row['issue_date'])) . "</td>";
                            echo "<td>" . date('M d, Y', strtotime($row['return_date'])) . "</td>";
                            
                            if ($row['status'] == 'returned') {
                                echo "<td><span class='badge bg-success'>Returned</span></td>";
                            } elseif ($is_overdue) {
                                echo "<td><span class='badge bg-danger'>Overdue</span></td>";
                            } else {
                                echo "<td><span class='badge bg-warning text-dark'>Issued</span></td>";
                            }
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-4'>No records found for the selected filter.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
