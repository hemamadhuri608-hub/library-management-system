<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit;
}

$userId = $_SESSION['user_id'];
$successMessage = '';
$errorMessage = '';

$bookName = $_GET['bookName'] ?? '';
$originalIssueDate = $_GET['issueDate'] ?? '';
$originalDueDate = $_GET['dueDate'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookName = $_POST['bookName'] ?? '';
    $newIssueDate = $_POST['issueDate'] ?? '';
    $newDueDate = $_POST['dueDate'] ?? '';

    if ($bookName && $newIssueDate && $newDueDate) {
        $stmt = $conn->prepare("UPDATE Borrow_books SET issue_date = ?, due_date = ? WHERE book_name = ? AND issue_date = ? AND due_date = ? AND borrowed_by = ?");
        $stmt->bind_param("sssssi", $newIssueDate, $newDueDate, $bookName, $originalIssueDate, $originalDueDate, $userId);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Due date successfully extended.";
            header("Location: user_account.php");
            exit;
        } else {
            $errorMessage = "Error updating due date: " . $stmt->error;
        }
    } else {
        $errorMessage = "All fields are required.";
    }
}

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
  <title>Extend Due Date - LMS</title>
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
    .form-container {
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
      <div class="form-container col-12 col-md-6 col-lg-4">
        <h2 class="text-center text-primary mb-4">Extend Due Date</h2>

        <?php if (!empty($errorMessage)): ?>
          <div class="alert alert-danger text-center"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <form method="post" onsubmit="return validateExtendForm()">
          <div class="mb-3">
            <label for="bookName" class="form-label">Book Name</label>
            <input type="text" id="bookName" name="bookName" value="<?= htmlspecialchars($bookName) ?>" class="form-control" readonly required />
            <div class="error-message" id="bookNameError"></div>
          </div>
          <div class="mb-3">
            <label for="issueDate" class="form-label">Extended Issue Date</label>
            <input type="date" id="issueDate" name="issueDate" value="<?= htmlspecialchars($originalIssueDate) ?>" class="form-control" readonly required />
            <div class="error-message" id="issueDateError"></div>
          </div>
          <div class="mb-3">
            <label for="dueDate" class="form-label">New Due Date</label>
            <input type="date" id="dueDate" name="dueDate" value="<?= htmlspecialchars($originalDueDate) ?>" class="form-control" required />
            <div class="error-message" id="dueDateError"></div>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <button type="submit" class="btn btn-primary text-white">Confirm Extend Date</button>
            <a href="user_account.php" class="btn btn-secondary">Back to Account</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>

<script>
  function validateExtendForm() {
    document.getElementById('bookNameError').textContent = '';
    document.getElementById('issueDateError').textContent = '';
    document.getElementById('dueDateError').textContent = '';

    var bookName = document.getElementById('bookName').value.trim();
    var issueDateValue = document.getElementById('issueDate').value;
    var dueDateValue = document.getElementById('dueDate').value;
    var formIsValid = true;

    if (bookName === '') {  // Validate book name
      document.getElementById('bookNameError').textContent = 'Please enter the Book Name.';
      formIsValid = false;
    }
    if (issueDateValue === '') {   // Validate issue date
      document.getElementById('issueDateError').textContent = 'Please enter the Extended Issue Date.';
      formIsValid = false;
    }
    if (dueDateValue === '') {  // Validate due date
      document.getElementById('dueDateError').textContent = 'Please enter the Due Date.';
      formIsValid = false;
    }
    if (formIsValid) {
      var issueDate = new Date(issueDateValue);
      var dueDate = new Date(dueDateValue);
      if (dueDate < issueDate) {
        document.getElementById('dueDateError').textContent = 'Due Date cannot be earlier than Extended Issue Date.';
        formIsValid = false;
      }
    }
    return formIsValid;
  }
</script>
</body>
<?php include 'footer.php'; ?>
</html>
