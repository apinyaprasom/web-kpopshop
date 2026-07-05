<?php
session_start();
include 'db.php';

// Check if the connection to the database is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle login for both users and shops
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $is_shop = isset($_POST['is_shop']);
    
    // Determine which table to check
    $table = $is_shop ? 'shops' : 'users';

    $sql = "SELECT id, password FROM {$table} WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_type'] = $is_shop ? 'shop' : 'user'; // Store user type in session
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['error'] = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        $_SESSION['error'] = "ไม่พบอีเมลในระบบ";
    }
    
    header("Location: login.php");
    exit();
}

// Handle registration for general users
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['error'] = "อีเมลนี้ถูกใช้งานแล้ว";
        header("Location: login.php");
        exit();
    } else {
        $insert_sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            $_SESSION['success'] = "สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการสมัครสมาชิก กรุณาลองใหม่";
            header("Location: login.php");
            exit();
        }
    }
}

// Handle registration for shop owners
if (isset($_POST['register_shop'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $shop_name = $_POST['shop_name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists in the shops table
    $check_sql = "SELECT id FROM shops WHERE email = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['error'] = "อีเมลนี้ถูกใช้งานแล้วสำหรับร้านค้าอื่น";
        header("Location: register_shop.php");
        exit();
    } else {
        // Insert new shop owner data
        $insert_sql = "INSERT INTO shops (fullname, email, phone, address, shop_name, password) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ssssss", $fullname, $email, $phone, $address, $shop_name, $password);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "สมัครสมาชิกร้านค้าสำเร็จ! กรุณาเข้าสู่ระบบ";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการสมัครสมาชิก กรุณาลองใหม่";
            header("Location: register_shop.php");
            exit();
        }
    }
}
?>