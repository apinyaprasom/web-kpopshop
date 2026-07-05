
<?php include 'db.php'; ?>
<?php
$id = $_GET['id'];
$sql = "SELECT * FROM products WHERE id=$id";
$product = $conn->query($sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title><?php echo $product['name']; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-4">
  <div class="row">
    <div class="col-md-6">
      <img src="images/<?php echo $product['image']; ?>" class="img-fluid">
    </div>
    <div class="col-md-6">
      <h2><?php echo $product['name']; ?></h2>
      <p class="price text-danger fs-4">฿<?php echo $product['price']; ?></p>
      <form method="post" action="cart.php">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        <div class="d-flex mb-3">
          <input type="number" name="qty" value="1" min="1" class="form-control w-25 me-2">
          <button type="submit" name="add" class="btn btn-success">เพิ่มลงตะกร้า</button>
        </div>
      </form>
      <p><?php echo $product['description']; ?></p>
    </div>
  </div>
</div>

</body>
</html>
