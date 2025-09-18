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
$limit = 6;
if (!empty($_REQUEST['page'])) {
  // ページ番号がカラじゃなかったら1ひいて5をかける
  $offset = ($_REQUEST['page'] -1) * $limit;
} else {
  // カラなら0にする
  $offset = 0;
}

echo '<div class="row">';


if (isset($_REQUEST['keyword'])){
  $query = "SELECT * FROM product WHERE NAME LIKE ? LIMIT $limit OFFSET $offset";
  $sql = $pdo->prepare($query);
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
  echo '<p>商品番号: ' ,  $id , '</p>';
  echo '<p>';
  echo '<a href="detail.php?id=' , $id , '">商品名: ' , 
  $row['name'] , '</a>';
  echo '</p>';
  echo '<p>価格: ' , $row['price'] , '</p>';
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



/* 3を計算で出すには
SELECT COUNT(*) ... → 12
12を5で割って2.4 → 切り上げ 3

for (0から3未満までループ){
	echo "<a href='?page=1'>1</a>"
}

1  →  0
2  →  5
3  → 10 になる行列の式を作る */

//現在のページを取得 三項演算子でfalse判定なら"1"を代入
$active_page = isset($_GET['page']) ? $_GET['page'] : "1";

// htmlを書き溜める用の変数
$link_html = '';

for($i = 1; $i <= $page_count; $i++){

  if ($active_page == $i) { 
    //今アクティブなページ
    $link_html .= "<li class='page-item active'>
      <span class='page-link'>
        $i
      </span>
    </li>";
    $current = $i; //今のページ番号

} else { //非アクティブなページ
  
  $link_html .= "<li class='page-item'>
      <a class='page-link' href='?page=$i'>
        $i
      </a>
    </li>";
  }
} ?>

<nav aria-label="Page navigation example">
  <ul class="pagination justify-content-center">
    <li class="page-item <?= $current==1 ?'disabled':'' ?>">
      <a class="page-link" href="?page=<?=$current-1?>">Previous</a>
    </li>
    <?= $link_html ?>
    <li class="page-item <?=$page_count == $current ? 'disabled':''?>">
      <a class="page-link" href="?page=<?=$current+1?>">Next</a>
    </li>
  </ul>
</nav>

<?php require '../footer.php'; ?>