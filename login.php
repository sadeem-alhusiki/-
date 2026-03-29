<?php
session_start();
include 'config.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = $_POST['pass'];

   
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND pass='$password'");

    if (mysqli_num_rows($query) == 1) {

        $user = mysqli_fetch_assoc($query);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['name'];

        echo "<script>alert('تم تسجيل الدخول بنجاح'); window.location='index.php';</script>";

    } else {
        echo "<p style='color:red; text-align:center;'>البريد أو كلمة المرور غير صحيحة</p>";
    }
}
?>

<h2 style="text-align:center;">تسجيل الدخول</h2>

<form method="POST" class="form">
   <p><input type="email" name="email" placeholder="البريد الإلكتروني" required></p>
   <p><input type="password" name="pass" placeholder="كلمة المرور" required></p>
   <p><button type="submit">دخول</button></p>
   <p>ليس لديك حساب؟ <a href="register.php">إنشاء حساب</a></p>
</form>

<footer>
    <p>جميع الحقوق محفوظة لمتجر عبايات سَرايا 2025</p>
</footer>
</body>
</html>