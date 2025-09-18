<?php session_start();
require '../header.php';
require 'menu.php';
require '../connect2.php';
// 新規会員登録と顧客情報変更の際にこのファイルを使いまわしている

// ログイン判定
if (isset($_SESSION['customer'])) {
  // してたら(顧客情報変更)
  $id=$_SESSION['customer']['id']; //顧客ID
  $query = 'SELECT * FROM customer WHERE id ! = ? AND login = ?';
  // idが違って、ログイン名が等しい(他人がいるか)
  $sql=$pdo->prepare($query);
  // ログイン名変更しようとした場合の処理
  $sql->execute([$id , $_REQUEST['login']]);

} else {
  // してなかったら
  $sql=$pdo->prepare('SELECT * FROM customer WHERE login = ?');
  // このアカウント名が使われているのかの判定
  $sql->execute([$_REQUEST['login']]);
}

// fetch はDBの戻り値を配列に変える関数
// 上のSQL文でカラならばtrue (login名はつかわれていない)
if (empty($sql->fetchAll())) {
  // ログイン判定 2
  if (isset($_SESSION['customer'])) {
    // してるので、更新
    $sql=$pdo->prepare(
      'UPDATE customer SET 
      name=? ,  
      address=? ,
      login=? ,
      password=? 
      where id=?'
      );
      // 上書き

    $sql->execute([
      $_REQUEST['name'] , 
      $_REQUEST['address'] , 
      $_REQUEST['login'] , 
      $_REQUEST['password'] , 
      $id]);
      // ↑更新が終わる
      // ↓更新された顧客情報をセッションに入れ直し
    $_SESSION['customer']=[
      'id'=>$id , 
      'name'=>$_REQUEST['name'] , 
      'address'=>$_REQUEST['address'] , 
      'login'=>$_REQUEST['login'] , 
      'password'=>$_REQUEST['password']
    ];
    echo 'お客様情報を更新しました。';

  } else {
    // ログインしてなければ
    $sql=$pdo->prepare('INSERT INTO customer VALUES(null , ? , ? , ? , ?)');

    $sql->execute([
      $_REQUEST['name'] , 
      $_REQUEST['address'] , 
      $_REQUEST['login'] , 
      $_REQUEST['password']]);
    echo 'お客様情報を登録しました。';
  }
} else {
  echo 'ログイン名がすでに使用されていますので、変更してください。';
}
require '../footer.php';