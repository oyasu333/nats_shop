<?php require '../header.php';
require 'menu.php';
require '../connect2.php'; ?>

<div class="container">
<form action="product.php" method="post">
  商品検索
  <input type="text" name="keyword">
  <input type="submit" value="検索">
</form>
<hr>

<?php
// 上の方に書く。テーブルを出すよりも先
$limit = 5;
if (!empty($_REQUEST['page'])) {
  // ページ番号がカラじゃなかったら1ひいて5をかける
  $offset = ($_REQUEST['page'] -1) * $limit;
} else {
  // カラなら0にする
  $offset = 0;
}

echo '<div class="row">';


if (isset($_REQUEST['keyword'])){
  $sql=$pdo->prepare('SELECT * FROM product WHERE NAME LIKE ?');
  $sql->execute(['%'.$_REQUEST['keyword'].'%']);
} else {
  $sql = $pdo->query('SELECT * FROM product');     
}	
  /*$sql = "SELECT * FROM product WHERE NAME LIKE ?";
  $dbh = $pdo->prepare($sql);
  $dbh->execute(['%'.$_REQUEST['keyword'].'%']);*/

foreach ($sql as $row) {
  $id = $row['id'];
  echo '<div class="col-6 col-md-4 col-lg-3">';
  echo "<p><img src='image/$id.jpg'></p>";
  echo '<p>商品番号:' ,  $id , '</p>';
  echo '<p>商品名';
  echo '<a href="detail.php?id=' , $id , '">' , 
  $row['name'] , '</a>';
  echo '</p>';
  echo '<p>価格:' , $row['price'] , '</p>';
  echo '</div>';
}
echo '</div></div>';


// table が終わってから書く
$query = "select count(*) as count from product";
$sql = $pdo->query($query);

$item_count = $sql->fetch()['count'];
//var_dump($item_count); int(12)

$page_count = ceil($item_count / $limit);
//var_dump($page_count); int(3)

for($i = 1; $i <= $page_count; $i++ ){
  echo "<a href='?page=$i'> $i </a>";
}

/* 3を計算で出すには
SELECT COUNT(*) ... → 12
12を5で割って2.4 → 切り上げ 3

for (0から3未満までループ){
	echo "<a href='?page=1'>1</a>"
}

1  →  0
2  →  5
3  → 10 になる行列の式を作る */

require '../footer.php'; ?>