<?php session_start(); ?>
<?php include 'db.php'; ?>

<?php
if(isset($_POST['add'])){
  $id = $_POST['id'];
  $qty = $_POST['qty'];
  $_SESSION['cart'][$id] = $qty;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ตะกร้าสินค้า</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-4">
  <h2>ตะกร้าสินค้า</h2>
  <table class="table">
    <thead>
      <tr>
        <th>สินค้า</th>
        <th>จำนวน</th>
        <th>ราคา</th>
        <th>รวม</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $total = 0;
      if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $id => $qty){
          $sql = "SELECT * FROM products WHERE id=$id";
          $product = $conn->query($sql)->fetch_assoc();
          $sum = $product['price'] * $qty;
          $total += $sum;
          echo "<tr>
                  <td>{$product['name']}</td>
                  <td>$qty</td>
                  <td>฿{$product['price']}</td>
                  <td>฿$sum</td>
                </tr>";
        }
      }
      ?>
    </tbody>
  </table>
  <h4 class="text-end">รวมทั้งหมด: ฿<?php echo $total; ?></h4>
  <a href="checkout.php" class="btn btn-primary">ชำระเงิน</a>
</div>

</body>
</html>
