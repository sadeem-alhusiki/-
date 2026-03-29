<?php
include 'config.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['pass'];

    
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<p style='color:red; text-align:center;'>الإيميل مستخدم من قبل!</p>";
    } else {

       
        $query = "INSERT INTO users (name, email, pass) VALUES ('$username', '$email', '$password')";
        mysqli_query($conn, $query);

        echo "<p style='color:green; text-align:center;'>تم إنشاء الحساب بنجاح! <a href='login.php'>تسجيل الدخول</a></p>";
    }
}
?>

<h2 style="text-align:center;">إنشاء حساب جديد</h2>

<form method="POST" class="form">
  <p><input type="text" name="name" placeholder="اسم المستخدم" required></p>
  <p><input type="email" name="email" placeholder="البريد الإلكتروني" required></p>
  <p><input type="password" name="pass" placeholder="كلمة المرور" required></p>
  <button type="submit">تسجيل</button>
</form>

<footer>
    <p>جميع الحقوق محفوظة لمتجر عبايات سَرايا 2025</p>
</footer>

</body>
</html>