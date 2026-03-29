<?php
session_start();
include 'config.php';
include 'header.php';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>منتجاتنا - سرايا</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <h2 style="text-align:center; margin-top:30px;">منتجاتنا</h2>

  <div class="products">
    <?php
    $sql = "SELECT * FROM products";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        echo "
        <div class='product'>
          <img src='images/{$row['image']}' alt='{$row['name']}'>
          <h3>{$row['name']}</h3>
          <p>{$row['description']}</p>
          <p><strong>{$row['price']} ر.س</strong></p>
          <a href='checkout.php?product_id={$row['id']}' class='btn'>اشتري الآن</a>
        </div>
        ";
    }
    ?>
  </div>

  <footer>
    <p>© 2025 جميع الحقوق محفوظة لمتجر عبايات سرايا</p>
  </footer>

</body>
</html>