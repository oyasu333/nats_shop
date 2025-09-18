<?php session_start();
require '../header.php';
require 'menu.php';
require '../connect2.php';

$sql=$pdo->prepare('select * from product where id=?');
$sql->execute([$_REQUEST['id']]);

foreach ($sql as $row) {
	echo '<p><img alt="image" src="image/', $row['id'], '.jpg"></p>';
	echo '<form action="cart-insert.php" method="post">';
	echo '<p>商品番号：', $row['id'], '</p>';
	echo '<p>商品名：', $row['name'], '</p>';
	echo '<p>価格：', $row['price'], '</p>';
	echo '<p>個数：<select name="count">';
	for ($i=1; $i<=10; $i++) {
		echo '<option value="', $i, '">', $i, '</option>';
	}
	echo '</select></p>';
	echo '<input type="hidden" name="id" value="', $row['id'], '">';
	echo '<input type="hidden" name="name" value="', $row['name'], '">';
	echo '<input type="hidden" name="price" value="', $row['price'], '">';
	echo '<p><input type="submit" value="カートに追加"></p>';
	echo '</form>';

 /* 主キーの重複エラーが出ないように直す
  1.お客さんが気がつく方法
  2.確実なロジック (確実に判定できる)
  3.コードが簡単 */

	//ログイン判定
	if (isset($_SESSION['customer'])) {
		//ログインしている
		//登録済み判定 真の場合
		$query = 'SELECT COUNT(*) AS count FROM favorite WHERE customer_id = ? 
		AND product_id = ?';

    $sql = $pdo->prepare($query);
    $sql->execute([$_SESSION['customer']['id'] , $_REQUEST['id']]);
		$registered = $sql->fetch()['count'];
    /*var_dump($registered); 0か1*/

		if ($registered) {
			 //登録している 真の場合
			 echo '<p>この商品はすでにお気に入りへ登録されています</p>';
		} else {
			//登録していない 偽の場合
			echo '<p><a href="favorite-insert.php?id=' , $row['id'] , 
		   '">お気に入りに追加</a></p>';
		}

	} else {
		//ログインしていない 偽の場合
		echo '<p>お気に入り登録するにはログインしてください</p>';
	}	

}
require '../footer.php';