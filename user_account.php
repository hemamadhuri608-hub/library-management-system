<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit;
}

$userId = $_SESSION['user_id'];

$query = "SELECT book_name, issue_date, due_date FROM Borrow_books WHERE borrowed_by = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$nav = '
<nav class="d-flex gap-3">
  <a href="index.php" class="text-decoration-none text-dark fw-bold">Home</a>
  <a href="browse_books.php" class="text-decoration-none text-dark fw-bold">Browse</a>
  <a href="user_account.php" class="text-decoration-none text-dark fw-bold">Account</a>
  <a href="logout.php" class="text-decoration-none text-dark fw-bold">Logout</a>
</nav>
';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Account - LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-image: url('img/Library.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      min-height: 100vh;
      color: #000;
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1;
    }
    .content-container {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      margin-top: 2rem;
      margin-bottom: 2rem;
    }
    .action-link {
      color: #0d6efd;
      text-decoration: none;
    }
    .action-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>
<main class="d-flex justify-content-center">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8">
        <div class="content-container">
          <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert alert-primary text-center fw-bold fs-5">
              <?= htmlspecialchars($_SESSION['success_message']) ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
          <?php endif; ?>

          <h2 class="mb-4 text-primary text-center">Borrowed Book History</h2>

          <div class="table-responsive">
            <table class="table table-bordered align-middle">
              <thead class="table-light">
                <tr>
                  <th scope="col">Book Name</th>
                  <th scope="col">Issue Date</th>
                  <th scope="col">Due Date</th>
                  <th scope="col">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if ($result->num_rows > 0): ?>
                  <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                      <td><?= htmlspecialchars($row['book_name']) ?></td>
                      <td><?= htmlspecialchars($row['issue_date']) ?></td>
                      <td><?= htmlspecialchars($row['due_date']) ?></td>
                      <td>
                        <button type="button" class="btn btn-primary btn-sm" onclick="location.href='return_book.php?bookName=<?= urlencode($row['book_name']) ?>&issueDate=<?= urlencode($row['issue_date']) ?>&dueDate=<?= urlencode($row['due_date']) ?>'">Return</button>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" class="text-center">No borrowed books found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
