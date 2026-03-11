<?php
session_start();
$successMessage = '';
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

include 'database.php';
$nav = '
<nav class="d-flex gap-3">
  <a href="index.php" class="me-3 text-decoration-none text-dark fw-bold">Home</a>
  <a href="browse_books.php" class="me-3 text-decoration-none text-dark fw-bold">Browse</a>
  '.(isset($_SESSION['user_id'])
      ? '<a href="logout.php" class="text-decoration-none text-dark fw-bold">Logout</a>'
      : '<a href="login.php" class="text-decoration-none text-dark fw-bold">Login</a>').'
  <a href="user_account.php" class="text-decoration-none text-dark fw-bold">Account</a>
</nav>
';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Browse Books - LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    @media (min-width: 992px) {
      .col-lg-20 {
        flex: 0 0 20%;
        max-width: 20%;
      }
    }

    .card-img-top {
      width: 100%;
      height: auto;
      object-fit: contain;
      max-height: 160px;
      background-color: #f8f9fa;
      padding-top: 5px;
    }
  </style>
</head>
<body>

<!-- Header -->
<?php include 'header.php'; ?>

<!-- Main -->
<main class="d-flex justify-content-center align-items-center"
  style="min-height: 88vh; background-image: url('img/Library.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; color: white;">
  <section class="container py-5">

    <?php if (!isset($_SESSION['user_id'])): ?>
      <p class="text-center fw-bold fs-3 text-warning p-2 rounded">
        Please login to borrow books.
      </p>
    <?php endif; ?>

    <?php if (!empty($successMessage)): ?>
      <p class="text-center fw-bold fs-3 text-light bg-success bg-opacity-75 p-2 rounded">
        <?= htmlspecialchars($successMessage) ?>
      </p>
    <?php endif; ?>

    <h1 class="text-center mb-5 text-primary">Browse Books</h1>

    <div class="row g-4 justify-content-center">
      <?php
      $query = "SELECT * FROM Books";
      $result = $conn->query($query);

      if ($result && $result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
      ?>
      <div class="col-6 col-md-4 col-lg-20">
        <div class="card h-100 shadow-sm">
          <img src="img/<?= htmlspecialchars($row['book_image']); ?>" alt="<?= htmlspecialchars($row['book_name']); ?> Cover" class="card-img-top">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title text-primary"><?= htmlspecialchars($row['book_type']); ?></h5>
            <p class="card-text"><strong>Author:</strong> <?= htmlspecialchars($row['author_name']); ?></p>
            <p class="card-text"><?= htmlspecialchars($row['book_description']); ?></p>
            <p class="card-text"><strong>Available Copies:</strong> <?= htmlspecialchars($row['number_of_copies']); ?></p>
            <?php if (isset($_SESSION['user_id'])): ?>
            <div class="mt-auto d-flex justify-content-between gap-2">
              <button class="btn btn-secondary btn-sm" onclick="showDescription('<?= htmlspecialchars($row['book_type']); ?>')">Browse</button>
              <a href="borrow_books.php?book=<?= urlencode($row['book_name']); ?>" class="btn btn-primary btn-sm">Borrow</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php
        endwhile;
      else:
        echo "<p class='text-center text-light bg-dark bg-opacity-75 p-3 rounded'>No books available.</p>";
      endif;
      ?>
    </div>
  </section>
</main>
<!-- Modal -->
<div class="modal fade" id="browseModal" tabindex="-1" aria-labelledby="browseModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-dark">
      <div class="modal-header">
        <h5 class="modal-title" id="browseModalLabel">Book Description</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="browseModalBody">
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const bookDescriptionsArray = [
  {
    type: "Fictional book",
    description: "Explore imaginative stories and captivating plots. Dive into worlds filled with drama, love, and suspense."
  },
  {
    type: "Non-Fictional Books",
    description: "Gain insights from real-world stories, biographies, and facts with our enriching non-fiction collection."
  },
  {
    type: "Science book",
    description: "Discover scientific wonders, experiments, and theories that unlock the secrets of our universe."
  },
  {
    type: "Kids Books",
    description: "Fun-filled and educational tales perfect for young readers to grow, learn, and imagine big adventures!"
  },
  {
    type: "Dictionary",
    description: "It is a dictionary type where all types of dictionaries are available."
  }
];


function showDescription(bookType) {
  const modalBody = document.getElementById("browseModalBody");
  const bookData = bookDescriptionsArray.find(
    (item) => item.type.toLowerCase() === bookType.toLowerCase()
  );
  const description = bookData
    ? bookData.description.substring(0, 100)
    : "Description not available for this category.";
  modalBody.textContent = description;
  const browseModal = new bootstrap.Modal(document.getElementById("browseModal"));
  browseModal.show();
}

</script>

</body>
<?php include 'footer.php'; ?>
</html>
