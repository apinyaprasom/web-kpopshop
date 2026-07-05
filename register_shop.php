<?php
session_start();
include 'db.php';

$error = '';
$success = '';

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>สมัครสมาชิกร้านค้า</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;700&display=swap" rel="stylesheet">
<style>
  body {
    font-family: 'Sarabun', sans-serif;
  }
  .form-input-group {
    @apply relative flex items-center border rounded-xl p-3 bg-white shadow-sm;
  }
  .form-input-group i {
    @apply text-gray-400 mr-3;
  }
  .form-input-group input,
  .form-input-group textarea {
    @apply w-full bg-transparent outline-none focus:ring-2 focus:ring-blue-300 transition-all duration-200;
  }
  .btn-submit {
    @apply w-full bg-gradient-to-r from-blue-500 to-blue-700 text-white font-bold p-3 rounded-xl hover:from-blue-600 hover:to-blue-800 transition-all duration-300 shadow-lg transform hover:scale-105;
  }
</style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-white flex items-center justify-center min-h-screen p-4">

<div class="bg-white p-6 sm:p-10 rounded-2xl shadow-2xl w-full max-w-lg border-t-8 border-blue-500">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold mb-2 text-blue-600">สมัครสมาชิกร้านค้า</h2>
        <p class="text-gray-500">สร้างบัญชีผู้ใช้งานร้านค้าของคุณ</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo $error; ?></span>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo $success; ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="auth.php" class="space-y-6">
        
        <div class="form-input-group">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="fullname" placeholder="ชื่อ-สกุล" required class="flex-grow">
        </div>

        <div class="form-input-group">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" placeholder="อีเมล" required class="flex-grow">
        </div>

        <div class="form-input-group">
            <i class="fa-solid fa-phone"></i>
            <input type="text" name="phone" placeholder="เบอร์โทร" required class="flex-grow">
        </div>

        <div class="form-input-group items-start">
            <i class="fa-solid fa-location-dot mt-1"></i>
            <textarea name="address" placeholder="ที่อยู่" rows="3" required class="flex-grow"></textarea>
        </div>

        <div class="form-input-group">
            <i class="fa-solid fa-shop"></i>
            <input type="text" name="shop_name" placeholder="ชื่อร้านค้า" required class="flex-grow">
        </div>

        <div class="form-input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" placeholder="รหัสผ่าน" required class="flex-grow">
        </div>

        <button type="submit" name="register_shop" class="btn-submit">
            สมัครสมาชิก
        </button>
    </form>

    <p class="mt-6 text-center text-gray-500 text-sm">
        มีบัญชีแล้ว? <a href="login.php" class="text-blue-600 font-semibold hover:underline">เข้าสู่ระบบ</a>
    </p>
</div>

</body>
</html>