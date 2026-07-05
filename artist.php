<?php 
session_start();
include 'db.php';

$artist_name = $_GET['name'];
$sql = "SELECT * FROM products WHERE artist = '" . $conn->real_escape_string($artist_name) . "'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>สินค้าของ <?php echo $artist_name; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-info shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">KPOP & TPOP Store</a>
    <a href="cart.php" class="btn btn-light">🛒 ตะกร้า</a>
  </div>
</nav>

<div class="container my-5">
  <h1 class="text-center mb-4">สินค้าของวง <?php echo $artist_name; ?></h1>
  <div class="row">
    <?php
    if ($result->num_rows > 0):
      while($row = $result->fetch_assoc()):
    ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
          <a href="product.php?id=<?php echo $row['id']; ?>" class="text-decoration-none text-dark">
            <img src="images/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>">
            <div class="card-body">
              <h5 class="card-title"><?php echo $row['name']; ?></h5>
              <p class="card-text text-danger">฿<?php echo number_format($row['price'], 2); ?></p>
            </div>
          </a>
        </div>
      </div>
    <?php
      endwhile;
    else:
    ?>
      <p class="text-center">ไม่พบสินค้าสำหรับศิลปินนี้</p>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>