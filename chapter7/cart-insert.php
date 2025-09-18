<?php session_start();
require '../header.php';
require 'menu.php';

/*カートには一つずつしか入れられない*/
$id = $_REQUEST['id']; // 選んだ商品のid
/* if (!isset($_SESSION['product'])) {
   $_SESSION['product']=[];
} ここは削除しても構わない */

$count=0;
if (isset($_SESSION['product'][$id])) {
  // すでにカートに同じ商品が入っていれば $count に代入
  $count=$_SESSION['product'][$id]['count'];
}

// カートを更新
/* 3次元配列 'product' , $id (2次元目のキー) , 'name' (3次元目のキー)
商品IDをキーにした値が3つ入っている構造 */
// ここの 'name' は商品名 
$_SESSION['product'][$id]=[
  'name'=>$_REQUEST['name'] , 
  // name というキーで商品名を代入(上書き)
  'price'=>$_REQUEST['price'] ,
  // 値段を 〃
  'count'=>$count+$_REQUEST['count']
  // 数量だけは元の数量に加算
];

echo '<p>カートに商品を追加しました。</p>';
echo '<hr>';
require 'cart.php'; //カートの表示
require '../footer.php'; ?>