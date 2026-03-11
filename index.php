<?php session_start();
   $nav = '
  <nav class="d-flex gap-3">
    <a href="#" class="text-decoration-none text-dark fw-bold">Home</a>
    <a href="browse_books.php" class="text-decoration-none text-dark fw-bold">Browse</a>
    '.(isset($_SESSION['role']) && $_SESSION['role'] === 'NORMAL_USER' 
        ? '<a href="user_account.php" class="text-decoration-none text-dark fw-bold">Account</a>' 
        : '').'
    '.(isset($_SESSION['user_id']) 
        ? '<a href="logout.php" class="text-decoration-none text-dark fw-bold">Logout</a>' 
        : '<a href="login.php" class="text-decoration-none text-dark fw-bold">Login</a>').'
  </nav>
'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Welcome to LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-image: url('img/Library.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      color: white;
      height: 100vh;
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1;
    }
    .welcome-text {
      font-size: 2rem;
      font-weight: 600;
      text-align: center;
      margin-top: 100px;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.7);
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>
<main class="container d-flex justify-content-center align-items-center" style="height: calc(100vh - 100px);">
  <div class="col-12 col-md-8 col-lg-6">
    <div class="welcome-text">
      Welcome To Library Management System
    </div>
  </div>
</main>
</body>
<?php include 'footer.php'; ?>
</html>
