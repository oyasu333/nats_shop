<?php session_start();
require '../header.php';
require 'menu.php';
require '../connect2.php';

/* 主キーの重複エラーが出ないように直す
 ※detail.phpを修正
 1.お客さんが気がつく方法
 2.確実なロジック (確実に判定できる)
 3.コードが簡単
*/

if (isset($_SESSION['customer'])){
  $sql=$pdo->prepare('INSERT INTO favorite VALUES(? , ?)');
  $sql->execute([$_SESSION['customer']['id'] , $_REQUEST['id']]);
  echo 'お気に入りに商品を追加しました。';
  echo '<hr>';
  require 'favorite.php';
} else {
  echo 'お気に入りに商品を追加するには、ログインしてください。';
}
require '../footer.php'; ?>
