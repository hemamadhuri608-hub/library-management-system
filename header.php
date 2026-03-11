<header class="d-flex justify-content-between align-items-center p-3 border-bottom bg-info">
  <img src="img/LMS.png" alt="LMS Logo" class="img-fluid" style="height: 60px;" />
  <?php
    if (isset($nav)) {
        echo $nav;
    } else {
        echo '<nav class="d-flex gap-3">
                <a href="index.php" class="text-decoration-none text-dark fw-bold">Home</a>
                <a href="browse_books.php" class="text-decoration-none text-dark fw-bold">Browse</a>
                <a href="login.php" class="text-decoration-none text-dark fw-bold">Login</a>
              </nav>';
    }
  ?>
</header>