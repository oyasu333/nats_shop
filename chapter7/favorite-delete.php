<?php session_start();
require '../header.php';
require 'menu.php';
require '../connect2.php';

if (isset($_SESSION['customer'])) {
  $sql=$pdo->prepare(
    'DELETE FROM favorite WHERE customer_id = ? AND product_id = ?');
  $sql->execute([$_SESSION['customer']['id'] , $_REQUEST['id']]);
  echo 'お気に入りから商品を削除しました。';
  echo '<hr>';
} else {
  echo 'お気に入りから商品を削除するには、ログインしてください。';
}
require 'favorite.php';
require '../footer.php'; ?>