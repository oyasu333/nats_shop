<?php require '../header.php';
$pdo=new PDO('mysql:host=localhost;dbname=shop;charset=utf8' , 'staff' , 'password');
foreach ($pdo -> query ('select * from product') as $row ) {
  echo '<p>';
  echo $row['id'] , ':';
  echo $row['name'] , ':';
  echo $row['price'];
  echo '</p>';
}
require '../footer.php'; ?>