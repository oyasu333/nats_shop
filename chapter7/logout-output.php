<?php session_start();
require '../header.php';
require 'menu.php';
if (isset($_SESSION['customer'])) {
  unset($_SESSION['customer']);
  echo 'ログアウトしました。';
  echo '<meta http-equiv="refresh" content="2;URL=product.php">'; 
} else {
  echo 'すでにログアウトしています。';
}
require '../footer.php';