<?php
session_start();
include 'database.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit;
}
$errorMessage = '';
$bookName = isset($_GET['book']) ? htmlspecialchars($_GET['book']) : '';
$today = date('Y-m-d');
$dueDate = date('Y-m-d', strtotime('+10 days'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookName = $_POST['bookName'];
    $issueDate = $_POST['issueDate'];
    $dueDate = $_POST['dueDate'];
    $borrowedBy = $_SESSION['user_id'];

    try {
        $stmt = $conn->prepare("INSERT INTO Borrow_books (book_name, issue_date, due_date, borrowed_by) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $bookName, $issueDate, $dueDate, $borrowedBy);
        $stmt->execute();

        $update = $conn->prepare("UPDATE Books SET number_of_copies = number_of_copies - 1 WHERE book_name = ? AND number_of_copies > 0");
        $update->bind_param("s", $bookName);
        $update->execute();

        $_SESSION['success_message'] = "Book has been borrowed successfully!";
        header("Location: browse_books.php");
        exit;
    } catch (mysqli_sql_exception $e) {
        $errorMessage = "Same book has been borrowed already.";
    }
}
$nav = '
<nav class="d-flex gap-3">
  <a href="index.php" class="text-decoration-none text-dark fw-bold">Home</a>
  <a href="browse_books.php" class="text-decoration-none text-dark fw-bold">Browse</a>
  <a href="custom_page.php" class="text-decoration-none text-dark fw-bold">Custom Page</a>
  <a href="user_account.php" class="text-decoration-none text-dark fw-bold">Account</a>
  '.(isset($_SESSION['user_id']) ? '<a href="logout.php" class="text-decoration-none text-dark fw-bold">Logout</a>' : '').'
</nav>
';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Borrow Book - LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url('img/Library.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      color: white;
      height: 100vh;
    }
    .form-wrapper {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      padding: 30px;
      color: #000;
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
<main class="d-flex align-items-center justify-content-center" style="height: calc(100vh - 100px);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-4">
        <div class="form-wrapper">
          <h2 class="text-center text-primary mb-4">Borrow a Book</h2>
          <form method="POST" onsubmit="return validateBorrowForm()">
            <div class="mb-3">
              <label for="bookName" class="form-label">Book Name</label>
              <input type="text" id="bookName" name="bookName" value="<?= $bookName ?>" class="form-control" readonly>
              <div id="bookNameError" class="error-message"></div>
            </div>
            <div class="mb-3">
              <label for="issueDate" class="form-label">Issue Date</label>
              <input type="date" id="issueDate" name="issueDate" value="<?= $today ?>" class="form-control" readonly>
              <div id="issueDateError" class="error-message"></div>
            </div>
            <div class="mb-3">
              <label for="dueDate" class="form-label">Due Date</label>
              <input type="date" id="dueDate" name="dueDate" value="<?= $dueDate ?>" class="form-control" readonly>
              <div id="dueDateError" class="error-message"></div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <button type="submit" class="btn btn-primary">Confirm</button>
              <a href="browse_books.php" class="btn btn-secondary">Back to Browse</a>
            </div>
            <?php if (!empty($errorMessage)): ?>
              <div class="alert alert-danger mt-3 text-center"><?= $errorMessage ?></div>
            <?php endif; ?>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
function validateBorrowForm() {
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
    document.getElementById('issueDateError').textContent = 'Please enter Issue Date.';
    isValid = false;
  }
  if (dueDateValue === '') {
    document.getElementById('dueDateError').textContent = 'Please enter Due Date.';
    isValid = false;
  }

  if (isValid) {
    var issueDate = new Date(issueDateValue);
    var dueDate = new Date(dueDateValue);
    if (dueDate < issueDate) {
      document.getElementById('dueDateError').textContent = 'Due Date cannot be earlier than Issue Date.';
      isValid = false;
    }
  }

  return isValid;
}
</script>
</body>
<?php include 'footer.php'; ?>
</html>
