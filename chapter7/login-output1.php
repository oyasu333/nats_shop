<?php session_start();
require '../header.php';
require 'menu.php';

unset($_SESSION['customer']);
require '../connect2.php';
$sql=$pdo->prepare('select count(*) from customer where login=? and password=?');
// SELECT COUNT(*) FROM～ にする 0件か1件
$sql->execute([$_REQUEST['login'] , $_REQUEST['password']]);

/* int(0)
PDOはデフォルトで、一つの結果を2種類のキーで返してくる →フィールド名と列番号
array(2){
[count"]=> int(0) , 
[0]=> int(0)
}
※一つの結果に対して fetch は一回しかできない！
*/

$row_count = $sql->fetch()["count"];
var_dump($sql->fetch()["count"]);
foreach ($sql as $row) {
  $_SESSION['customer']=[
    'id'=>$row['id'] , 'name'=>$row['name'] , 'address'=>$row['address'] , 'login'=>$row['login'] , 'password'=>$row['password']];
}

if(!empty($sql->fetch())){
  echo 'いらっしゃいませ、' , $_SESSION['customer']['name'] , 'さん。';
  
} else {
  if (empty($sql->fetch()["count"]))
  echo 'ログイン名またはパスワードが違います。';
  //exit(); 処理の中断
}
require '../footer.php';