<?php

session_start();

if(!isset($_SESSION["auth"]))
{
    header("Location: login.php");
    exit;
}

require_once "data.php";

if(!isset($_SESSION["orders"]))
{
    $_SESSION["orders"]=[];
}

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $_SESSION["orders"][]=[
        "sku"=>$_POST["sku"],
        "qty"=>$_POST["qty"]
    ];
}

$total=0;

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Dashboard</title>

</head>

<body>

<h2>Xin chào

<?php

echo htmlspecialchars($_SESSION["username"]);

?>

</h2>

<a href="logout.php">Logout</a>

<table border="1">

<tr>

<th>SKU</th>

<th>Tên</th>

<th>Danh mục</th>

<th>Giá</th>

<th>SL</th>

<th>Tồn</th>

<th>Thành tiền</th>

</tr>

<?php

foreach($productObjects as $p)
{

$line=$p->lineTotal();

$total+=$line;

?>

<tr>

<td><?=htmlspecialchars($p->sku)?></td>

<td><?=htmlspecialchars($p->name)?></td>

<td><?=$categoryMap[$p->categoryId]?></td>

<td><?=$p->price?></td>

<td><?=$p->qty?></td>

<td><?=$p->stockLevel()?></td>

<td><?=$line?></td>

</tr>

<?php

}

?>

</table>

<h3>Tổng kho:

<?=$total?>

</h3>

<hr>

<h3>Đặt thử sản phẩm</h3>

<form method="post">

<select name="sku">

<?php

foreach($productObjects as $p)
{
echo "<option>".$p->sku."</option>";
}

?>

</select>

<input type="number" name="qty">

<button>Thêm</button>

</form>

<h3>Order Session</h3>

<ul>

<?php

foreach($_SESSION["orders"] as $o)
{
echo "<li>".$o["sku"]." - ".$o["qty"]."</li>";
}

?>

</ul>

</body>

</html>