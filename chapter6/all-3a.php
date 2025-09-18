<?php require '../header.php';
$pdo=new PDO('mysql:host=localhost;dbname=shop;charset=utf8' , 'staff' , 'password');
foreach ($pdo -> query ('select * from product') as $row ) {
  echo "<p>$row[id] : $row[name] : $row[price]</p>";
}
require '../footer.php'; ?>