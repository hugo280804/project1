<?php
include "backend.php";

$backend = new Backend();

// Xử lý ô tìm kiếm
$keyword = isset($_GET['search']) ? $_GET['search'] : "";

// Lấy danh sách sản phẩm từ backend
$products = $backend->getProducts($keyword);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Shop Mini</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<style>
    body {
    font-family: Arial;
    background: #f4f4f4;
    margin: 0;
}

header {
    background: #3498db;
    color: white;
    padding: 15px;
    font-size: 22px;
    text-align: center;
}

.container {
    width: 900px;
    margin: auto;
    padding: 20px;
}

.search-box {
    margin-bottom: 20px;
}

input[type=text] {
    padding: 10px;
    width: 300px;
    border-radius: 5px;
    border: 1px solid #aaa;
}

input[type=submit] {
    padding: 10px 20px;
    background: #3498db;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

.product {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 0 5px #aaa;
    width: 250px;
    margin: 10px;
    float: left;
    text-align: center;
}

.product img {
    width: 140px;
    height: 140px;
    object-fit: contain;
}

.product-name {
    font-size: 20px;
    margin: 10px 0;
}

.price {
    color: #e74c3c;
    font-size: 18px;
}

footer {
    clear: both;
    text-align: center;
    margin-top: 40px;
    padding: 15px;
    color: #888;
}

</style>

<header>Shop Mini – Trang bán hàng</header>

<div class="container">

    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Tìm sản phẩm..." value="<?= $keyword ?>">
        <input type="submit" value="Tìm">
    </form>

    <?php
    if ($products->num_rows == 0) {
        echo "<p>Không tìm thấy sản phẩm!</p>";
    }

    while ($row = $products->fetch_assoc()) {
        echo "
            <div class='product'>
                <img src='{$row['image']}' alt=''>
                <div class='product-name'>{$row['name']}</div>
                <div class='price'>Giá: {$row['price']}đ</div>
            </div>
        ";
    }
    ?>

</div>

<footer>© 2025 – Shop Mini</footer>

</body>
</html>
