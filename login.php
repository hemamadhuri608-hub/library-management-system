<?php
include 'database.php';
session_start();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    try {
        $sql = $conn->prepare("SELECT email, password, id, role FROM users WHERE email=?");
        $sql->bind_param('s', $email);
        $sql->execute();
        $result = $sql->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = $row['role'];

                if ($row['role'] === 'ADMIN') {
                    header("Location: admin/admin_index.php");
                } else {
                    header("Location: browse_books.php");
                }
                exit;
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "User not found. Please sign up.";
        }
    } catch (Exception $e) {
        $error = "Something went wrong. Please try again later.";
    }
}
$nav = '
  <nav class="d-flex gap-3">
    <a href="index.php" class="text-decoration-none text-dark fw-bold">Home</a>
    <a href="browse_books.php" class="text-decoration-none text-dark fw-bold">Browse</a>
    '.(isset($_SESSION['user_id']) 
        ? '<a href="logout.php" class="text-decoration-none text-dark fw-bold">Logout</a>' 
        : '<a href="login.php" class="text-decoration-none text-dark fw-bold">Login</a>
           <a href="register.php" class="text-decoration-none text-dark fw-bold">Sign Up</a>').'
  </nav>
';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login - LMS</title>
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
          <h2 class="text-center mb-4 text-primary">Login</h2>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="post" action="" id="loginForm" onsubmit="return validateLoginForm()">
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
                placeholder="Your password"
                class="form-control"
              />
              <div class="error-message" id="passwordError"></div>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <button type="submit" class="btn btn-primary">Login</button>
              <a href="register.php" class="btn btn-link">Sign Up</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  function validateLoginForm() {
    document.getElementById('emailError').textContent = '';
    document.getElementById('passwordError').textContent = '';

    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value.trim();

    var formIsValid = true;

    if (email === '') {
      document.getElementById('emailError').textContent = 'Please enter your email.';
      formIsValid = false;
    } else {
      if (email.indexOf('@') === -1 || email.indexOf('.') === -1) {
        document.getElementById('emailError').textContent = 'Please enter a valid email address.';
        formIsValid = false;
      }
    }
    if (password === '') {
      document.getElementById('passwordError').textContent = 'Please enter your password.';
      formIsValid = false;
    }
    return formIsValid;
  }
</script>
</body>
<?php include 'footer.php'; ?>
</html>
