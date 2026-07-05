<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>KPOP & TPOP Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-info shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">KPOP & TPOP Store</a>
    <form class="d-flex mx-auto" action="index.php" method="get">
      <input class="form-control" name="q" type="search" placeholder="ค้นหาสินค้า...">
    </form>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php" class="btn btn-warning me-2">👋 ออกจากระบบ</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-warning me-2">เข้าสู่ระบบ / สมัครสมาชิก</a>
    <?php endif; ?>
    <a href="cart.php" class="btn btn-light">🛒 ตะกร้า</a>
  </div>
</nav>

<div class="container my-5">
  <h1 class="text-center mb-4">เลือกกลุ่มศิลปินที่คุณชื่นชอบ</h1>
  <div class="row row-cols-2 row-cols-md-4 g-4">
    <?php
    // แก้ไขโค้ดส่วนนี้ให้ดึงข้อมูลจากตาราง artists
    $sql = "SELECT * FROM artists ORDER BY name ASC";
    $result = $conn->query($sql);
    while($row = $result->fetch_assoc()):
    ?>
      <div class="col">
        <div class="card h-100 text-center shadow-sm">
          <a href="artist.php?name=<?php echo urlencode($row['name']); ?>" class="text-decoration-none text-dark">
            <img src="images/<?php echo $row['image']; ?>" class="card-img-top p-3" alt="<?php echo $row['name']; ?>">
            <div class="card-body">
              <h5 class="card-title"><?php echo $row['name']; ?></h5>
              <p class="card-text"><span class="badge bg-secondary"><?php echo $row['category']; ?></span></p>
            </div>
          </a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>