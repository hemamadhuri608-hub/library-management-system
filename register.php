<?php
include 'database.php';

$error = '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $firstname = $_POST['firstName'];
  $lastname = $_POST['lastName'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
  $role = 'NORMAL_USER';

  try {
    $sql = $conn->prepare('INSERT INTO Users (firstname, lastname, email, password, role) VALUES (?, ?, ?, ?, ?)');
    $sql->bind_param('sssss', $firstname, $lastname, $email, $password, $role);
    $sql->execute();

    header('Location: login.php');
    exit();
  } catch (mysqli_sql_exception $e) {
    if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
      $error = "An account with that email already exists.";
    } else {
      $error = "Registration failed: " . $e->getMessage();
    }
  }
}

$nav = '
<nav class="d-flex gap-3">
  <a href="index.php" class="text-decoration-none text-dark fw-bold">Home</a>
  <a href="browse_books.php" class="text-decoration-none text-dark fw-bold">Browse</a>
  <a href="login.php" class="text-decoration-none text-dark fw-bold">Login</a>
</nav>
';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign Up - LMS</title>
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
          <h2 class="text-center mb-4 text-primary">Sign Up</h2>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form id="signUpForm" method="post" action="register.php" onsubmit="return validateSignupForm()">
            <div class="mb-3">
              <label for="firstName" class="form-label">First Name</label>
              <input
                type="text"
                id="firstName"
                name="firstName"
                placeholder="John"
                class="form-control"
              />
              <div class="error-message" id="firstNameError"></div>
            </div>
            <div class="mb-3">
              <label for="lastName" class="form-label">Last Name</label>
              <input
                type="text"
                id="lastName"
                name="lastName"
                placeholder="Doe"
                class="form-control"
              />
              <div class="error-message" id="lastNameError"></div>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input
                type="email"
                id="email"
                name="email"
                placeholder="you@example.com"
                class="form-control"
              />
              <div class="error-message" id="emailError"></div>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input
                type="password"
                id="password"
                name="password"
                placeholder="Create a password"
                class="form-control"
              />
              <div class="error-message" id="passwordError"></div>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Register</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  function validateSignupForm() {
    document.getElementById('firstNameError').textContent = '';
    document.getElementById('lastNameError').textContent = '';
    document.getElementById('emailError').textContent = '';
    document.getElementById('passwordError').textContent = '';

    var firstName = document.getElementById('firstName').value.trim();
    var lastName = document.getElementById('lastName').value.trim();
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value.trim();
    var isValid = true;

    if (firstName === '') {
      document.getElementById('firstNameError').textContent = 'Please enter your first name.';
      isValid = false;
    }
    if (lastName === '') {
      document.getElementById('lastNameError').textContent = 'Please enter your last name.';
      isValid = false;
    }
    if (email === '') {
      document.getElementById('emailError').textContent = 'Please enter your email.';
      isValid = false;
    } else {
      var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(email)) {
        document.getElementById('emailError').textContent = 'Please enter a valid email address.';
        isValid = false;
      }
    }
    if (password === '') {
      document.getElementById('passwordError').textContent = 'Please enter a password.';
      isValid = false;
    }

    return isValid;
  }
</script>
</body>
<?php include 'footer.php'; ?>
</html>
