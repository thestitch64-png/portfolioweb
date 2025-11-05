<?php
session_start();

if (!isset($_SESSION['formData'])) {
    header("Location: index.html");
    exit();
}

$data = $_SESSION['formData'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Submitted Details</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="container">
    <h2>Registration Successful ✅</h2>

    <div class="card">
      <p><strong>Name:</strong> <?= htmlspecialchars($data['name']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></p>
      <p><strong>Phone:</strong> <?= htmlspecialchars($data['phone']) ?></p>
      <p><strong>Course:</strong> <?= htmlspecialchars($data['course']) ?></p>
      <p><strong>Comments:</strong> <?= nl2br(htmlspecialchars($data['comments'])) ?></p>
    </div>

    <a href="index.html"><button style="margin-top:20px;">Go Back</button></a>
  </div>

</body>
</html>
