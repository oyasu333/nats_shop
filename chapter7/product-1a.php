<?php require '../header.php';
require 'menu.php';
require '../connect2.php'; ?>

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

echo '<table>';
echo '<tr><th>商品番号</th><th>商品名</th><th>価格</th>';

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
  echo '<tr>';
  echo '<td>' , $id , '</td>';
  echo '<td>';
  echo '<a href="detail.php?id=' , $id , '">' , 
  $row['name'] , '</a>';
  echo '</td>';
  echo '<td>' , $row['price'] , '</td>';
  echo '</tr>';
}
echo '</table>';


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