<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

include '../config/database.php';

$limit = 4;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Prepare search condition
$searchCondition = "";
if (!empty($search)) {
    $searchCondition = "WHERE name LIKE ? OR mobile LIKE ?";
}

// Get total records
if (!empty($searchCondition)) {
    $stmt = $conn->prepare("SELECT COUNT(id) AS total FROM users $searchCondition");
    $likeSearch = "%$search%";
    $stmt->bind_param("ss", $likeSearch, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
    $totalRows = $result->fetch_assoc()['total'];
    $stmt->close();
} else {
    $result = $conn->query("SELECT COUNT(id) AS total FROM users");
    $totalRows = $result->fetch_assoc()['total'];
}

$totalPages = ceil($totalRows / $limit);

// Get paginated results
if (!empty($searchCondition)) {
    $stmt = $conn->prepare("SELECT * FROM users $searchCondition LIMIT ?, ?");
    $stmt->bind_param("ssii", $likeSearch, $likeSearch, $start, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $stmt = $conn->prepare("SELECT * FROM users LIMIT ?, ?");
    $stmt->bind_param("ii", $start, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
}

?>

<div class="d-flex">
    <!-- Sidebar -->
    <?php include '../includes/header.php'; ?>

    <!-- Main Content -->
    <div id="content" class="p-4 w-100">
        <button class="btn btn-dark d-md-none mb-3" id="toggleSidebar">☰ Menu</button>
        <h2 class="text-center mb-4">User Management Panel</h2>

        <!-- Search Form -->
        <div class="mb-4 d-flex ">

            <form method="GET" class="mb-4 d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search by name or mobile"
                    value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="index.php" class="btn btn-secondary">Reset</a>
            </form>
        </div>

        <!-- User Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['mobile']) ?></td>
                            <td>
                                <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination justify-content-center">
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">Previous</a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<?php include '../includes/footer.php'; ?>