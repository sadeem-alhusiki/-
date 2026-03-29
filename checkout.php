<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'header.php';
if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id");
    $product = mysqli_fetch_assoc($result);
}
?>

<h2 style="text-align:center;">إتمام الدفع</h2>

<?php if (isset($product)): ?>

<style>
.card-wrap {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.card {
    width: 180px;
    border: 2px solid #ddd;
    border-radius: 12px;
    padding: 10px;
    text-align: center;
    cursor: pointer;
    transition: .2s;
}

.card:hover {
    transform: scale(1.05);
}

.card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
}

.selected {
    border-color: gold !important;
    box-shadow: 0 0 10px gold;
}

.box {
    max-width:420px; 
    margin:20px auto; 
    background:#fff; 
    border-radius:12px; 
    padding:20px; 
    box-shadow:0 0 12px rgba(0,0,0,0.1);
}
</style>

<div class="box">
    <h3 style="text-align:center;">المنتج: <?= $product['name']; ?></h3>
    <p style="text-align:center;">السعر: <?= $product['price']; ?> ريال</p>

<form method="POST">

    <h3 style="text-align:center;">اختري نوع التغليف</h3>

    <input type="hidden" name="wrap" id="wrapInput" required>

    <div class="card-wrap">

        <div class="card" onclick="selectWrap('بدون تغليف', this)">
            <img src="images/wrap.png">
            <h4>بدون تغليف</h4>
            <p>0 ريال</p>
        </div>

        <div class="card" onclick="selectWrap('تغليف بوكس فاخر', this)">
            <img src="images/box.png">
            <h4>تغليف بوكس فاخر</h4>
            <p>20 ريال</p>
        </div>

        <div class="card" onclick="selectWrap('تغليف كيس فاخر', this)">
            <img src="images/bag.png">
            <h4>تغليف كيس فاخر</h4>
            <p>15 ريال</p>
        </div>

    </div>

    <br><hr><br>
    <h3 style="text-align:center;">اختري طريقة الدفع</h3>

    <label style="display:flex; gap:10px; margin-bottom:10px;">
        <input type="radio" name="pay_method" value="cash" required>
        الدفع عند الاستلام
    </label>

    <label style="display:flex; gap:10px; margin-bottom:10px;">
        <input type="radio" name="pay_method" value="بطاقة مدى">
        الدفع ببطاقة مدى
    </label>

    <label style="display:flex; gap:10px; margin-bottom:10px;">
        <input type="radio" name="pay_method" value="بطاقة ائتمانية">
        الدفع بالبطاقة الائتمانية (Visa / MasterCard)
    </label>
    <div id="card-info" style="display:none; margin-top:15px;">
        <h4>بيانات البطاقة</h4>
        <input type="text" name="card_number" placeholder="رقم البطاقة" style="width:100%; padding:10px; margin-bottom:10px;">
        <input type="text" name="card_name" placeholder="اسم حامل البطاقة" style="width:100%; padding:10px; margin-bottom:10px;">
        <input type="text" name="exp" placeholder="MM/YY" style="width:48%; padding:10px; margin-bottom:10px;">
        <input type="text" name="cvv" placeholder="CVV" style="width:48%; padding:10px; margin-bottom:10px;">
    </div>

    <br>
    <button type="submit" name="pay">تأكيد الدفع</button>

</form>
</div>

<script>
function selectWrap(value, cardElement) {
    document.getElementById("wrapInput").value = value;

    document.querySelectorAll('.card').forEach(c => c.classList.remove('selected'));
    cardElement.classList.add('selected');
}
document.querySelectorAll('input[name="pay_method"]').forEach((input)=>{
    input.addEventListener('change', function(){
        if (this.value === "بطاقة مدى" || this.value === "بطاقة ائتمانية") {
            document.getElementById("card-info").style.display = "block";
        } else {
            document.getElementById("card-info").style.display = "none";
        }
    });
});
</script>

<?php endif; ?>

<?php
if (isset($_POST['pay'])) {

    $user_id = $_SESSION['user_id'];
    $base_price = $product['price'];
    $wrap = $_POST['wrap'];
    $pay_method=$_POST['pay_method'];

    $wrap_price = 0;
    if ($wrap == "تغليف بوكس فاخر") $wrap_price = 20;
    if ($wrap == "تغليف كيس فاخر") $wrap_price = 15;

    $total = $base_price + $wrap_price;
    mysqli_query($conn, "INSERT INTO orders (user_id, total, pay_method) 
                         VALUES ($user_id, $total,'$pay_method')");

    echo "<div style='text-align:center; margin-top:25px; font-size:20px;'>";

    echo "<p>السعر الأساسي: $base_price ريال</p>";
    echo "<p>التغليف: $wrap ( +$wrap_price ريال )</p>";
    echo "<p><strong>الإجمالي: $total ريال</strong></p>";
    if ($pay_method == "cash") {
        echo "<p style='color:orange; font-size:22px; margin-top:10px;'>تم استلام طلبك! سيتم التجهيز خلال الساعات القادمة 🤎</p>";
    } else {
        echo "<p style='color:green; font-size:22px; margin-top:10px;'>تم الدفع بنجاح! شكراً لتسوقك 💖</p>";
    }

    echo "</div>";
}
?>

<footer>
    <p style="text-align:center;">جميع الحقوق محفوظة لمتجر عبايات سرايا 2025</p>
</footer>
</body>
</html>