<?php
session_start();
include 'database.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit;
}

$successMessage = '';
$errorMessage = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookName = $_POST['bookName'] ?? '';
    $issueDate = $_POST['issueDate'] ?? '';
    $dueDate = $_POST['dueDate'] ?? '';
    $userId = $_SESSION['user_id'];

    if ($bookName && $issueDate && $dueDate) {
        $delete = $conn->prepare("DELETE FROM Borrow_books WHERE book_name = ? AND issue_date = ? AND due_date = ? AND borrowed_by = ?");
        $delete->bind_param("sssi", $bookName, $issueDate, $dueDate, $userId);
        if ($delete->execute()) {
            // Update Books 
            $update = $conn->prepare("UPDATE Books SET number_of_copies = number_of_copies + 1 WHERE book_name = ?");
            $update->bind_param("s", $bookName);
            if ($update->execute()) {
                $_SESSION['success_message'] = "Book returned successfully.";
                header("Location: user_account.php");
                exit;
            } else {
                $errorMessage = "Error updating book copies: " . $update->error;
            }
        } else {
            $errorMessage = "Error removing borrow record: " . $delete->error;
        }
    } else {
        $errorMessage = "All fields are required.";
    }
}


$bookName = $_GET['bookName'] ?? '';
$issueDate = $_GET['issueDate'] ?? '';
$dueDate = $_GET['dueDate'] ?? '';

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
  <title>Return Book - LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-image: url('img/Library.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      color: #000;
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1;
    }
    .form-container {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .error-message {
      color: red;
      font-size: 14px;
      margin-top: 5px;
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>
<main class="d-flex justify-content-center align-items-center" style="height: calc(100vh - 100px);">
  <div class="container">
    <div class="row justify-content-center w-100">
      <div class="col-md-6 col-lg-4">
        <div class="form-container">
          <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert alert-success text-center fw-bold">
              <?= htmlspecialchars($_SESSION['success_message']) ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
          <?php endif; ?>

          <h2 class="mb-4 text-primary text-center">Return Book</h2>

          <?php if (!empty($errorMessage)): ?>
            <div class="alert alert-danger text-center">
              <?= htmlspecialchars($errorMessage) ?>
            </div>
          <?php endif; ?>

          <form method="post" novalidate onsubmit="return validateReturnBookForm()">
            <div class="mb-3">
              <label for="bookName" class="form-label">Book Name</label>
              <input type="text" id="bookName" name="bookName" value="<?= htmlspecialchars($bookName) ?>" readonly required class="form-control" />
              <div class="error-message" id="bookNameError"></div>
            </div>
            <div class="mb-3">
              <label for="issueDate" class="form-label">Issue Date</label>
              <input type="date" id="issueDate" name="issueDate" value="<?= htmlspecialchars($issueDate) ?>" readonly required class="form-control" />
              <div class="error-message" id="issueDateError"></div>
            </div>
            <div class="mb-3">
              <label for="dueDate" class="form-label">Due Date</label>
              <input type="date" id="dueDate" name="dueDate" value="<?= htmlspecialchars($dueDate) ?>" readonly required class="form-control" />
              <div class="error-message" id="dueDateError"></div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <button type="submit" class="btn btn-primary">Confirm Return</button>
              <a href="extend_duedate.php?bookName=<?= urlencode($bookName) ?>&issueDate=<?= urlencode($issueDate) ?>&dueDate=<?= urlencode($dueDate) ?>" class="btn btn-secondary">Extend Due Date</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  function validateReturnBookForm() {
    document.getElementById('bookNameError').textContent = '';
    document.getElementById('issueDateError').textContent = '';
    document.getElementById('dueDateError').textContent = '';

    var bookName = document.getElementById('bookName').value.trim();
    var issueDateValue = document.getElementById('issueDate').value;
    var dueDateValue = document.getElementById('dueDate').value;
    var isValid = true;

    if (bookName === '') {
      document.getElementById('bookNameError').textContent = 'Please enter the book name.';
      isValid = false;
    }
    if (issueDateValue === '') {
      document.getElementById('issueDateError').textContent = 'Please enter the issue date.';
      isValid = false;
    }
    if (dueDateValue === '') {
      document.getElementById('dueDateError').textContent = 'Please enter the due date.';
      isValid = false;
    }

    if (isValid) {
      var issueDate = new Date(issueDateValue);
      var dueDate = new Date(dueDateValue);
      if (dueDate < issueDate) {
        document.getElementById('dueDateError').textContent = 'Due date cannot be earlier than issue date.';
        isValid = false;
      }
    }

    return isValid;
  }
</script>
</body>
<?php include 'footer.php'; ?>
</html>
