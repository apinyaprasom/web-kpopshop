<?php
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>สมัครสมาชิก / เข้าสู่ระบบ</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-500 via-blue-300 to-blue-100 min-h-screen flex items-center justify-center font-sans">

<div class="bg-white/90 backdrop-blur-sm shadow-2xl rounded-3xl w-full max-w-md p-10">
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo $_SESSION['success']; ?></span>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?php echo $_SESSION['error']; ?></span>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <h2 class="text-3xl font-extrabold text-center text-blue-700">สมัครสมาชิก</h2>
    <p class="text-center text-gray-500 mt-2 text-sm">
      หากคุณเป็นสมาชิกอยู่แล้ว 
      <a href="#" id="showLogin" class="text-blue-500 font-medium hover:underline">เข้าสู่ระบบ</a>
      <br>
      หรือ <a href="register_shop.php" class="text-blue-500 font-medium hover:underline">สมัครสมาชิกร้านค้า</a>
    </p>

    <div class="flex items-center gap-4 my-6">
      <hr class="flex-1 border-gray-300" />
      <span class="text-gray-400 text-sm">หรือ</span>
      <hr class="flex-1 border-gray-300" />
    </div>

    <form id="registerForm" action="auth.php" method="post" class="flex flex-col gap-5">
      <input type="hidden" name="register" value="1">
      <input type="text" name="name" placeholder="ชื่อ-นามสกุล" required
        class="w-full px-5 py-3 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
      <input type="email" name="email" placeholder="อีเมล" required
        class="w-full px-5 py-3 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
      <input type="password" name="password" placeholder="รหัสผ่าน" required
        class="w-full px-5 py-3 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
      <button type="submit" class="w-full bg-gradient-to-r from-blue-400 to-blue-600 text-white rounded-xl py-3 font-semibold hover:shadow-lg hover:scale-[1.02] transition-transform duration-300">
        สมัครสมาชิกด้วยอีเมล
      </button>
    </form>
    
    <div id="loginFormContainer" class="hidden">
      <h2 class="text-3xl font-extrabold text-center text-blue-700 mt-8">เข้าสู่ระบบ</h2>
      <p class="text-center text-gray-500 mt-2 text-sm">
        หากยังไม่มีบัญชี 
        <a href="#" id="showRegister" class="text-blue-500 font-medium hover:underline">สมัครสมาชิก</a>
      </p>

      <form id="loginForm" action="auth.php" method="post" class="flex flex-col gap-5 mt-6">
        <input type="hidden" name="login" value="1">
        <input type="email" name="email" placeholder="อีเมล" required
          class="w-full px-5 py-3 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
        <input type="password" name="password" placeholder="รหัสผ่าน" required
          class="w-full px-5 py-3 border rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
        <button type="submit" class="w-full bg-gradient-to-r from-blue-400 to-blue-600 text-white rounded-xl py-3 font-semibold hover:shadow-lg hover:scale-[1.02] transition-transform duration-300">
          เข้าสู่ระบบ
        </button>
      </form>
    </div>
</div>

<script>
  const showLogin = document.getElementById('showLogin');
  const showRegister = document.getElementById('showRegister');
  const registerForm = document.getElementById('registerForm');
  const loginFormContainer = document.getElementById('loginFormContainer');

  showLogin.addEventListener('click', (e) => {
    e.preventDefault();
    registerForm.classList.add('hidden');
    loginFormContainer.classList.remove('hidden');
  });

  showRegister.addEventListener('click', (e) => {
    e.preventDefault();
    registerForm.classList.remove('hidden');
    loginFormContainer.classList.add('hidden');
  });
</script>
</body>
</html>