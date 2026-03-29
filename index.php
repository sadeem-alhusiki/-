<?php 
session_start();
include 'config.php';
include 'header.php';
?>
<html>
<head>
  <style>
.hero {
    background: linear-gradient(to bottom, #fcf1bb, #fcf1bb);
    padding: 120px 20px;
    text-align: center;
    border-radius: 10px;
}

.hero h1 {
    color: #b48a2f;
    font-size: 36px;
}

.hero p {
    color: #333;
    font-size: 18px;
}

.btn {
    display: inline-block;
    background: #b8b7c8;
    color: #fff;
    padding: 12px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 18px;
    margin-top: 20px;
}
</style>
</head>
<body>
<section class="hero">
  <div class="hero-content">
    <h1>مرحباً بكِ في متجر عبايات سَرايا</h1>
    <p>أناقة فاخرة تليق بذوقكِ الرفيع</p>
    <a href="products.php" class="btn">تسوّقي الآن</a>
  </div>
</section>

<footer>
    <p> جميع الحقوق محفوظة لمتر عبايات سَرايا  2025</p>
</footer>
</body>
</html>