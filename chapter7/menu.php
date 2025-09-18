<?php
@session_start();
/* ↑ これを書かないとセッションが使えない
  2回書くとエラーが出る
  出ないように @で消してる
*/
// $_SESSION['customer'] = [
//   'id' => 2,
//   'email' => 'asdf@asdf.saf',
//   'address' => 'ASDF',
//   'login' => 'kumaki',
// ];

if (!empty($_SESSION['customer'])) {
  $logdin = true; // bool
}else{
  $logdin = false;
}
?>
<link rel="stylesheet" href="font/bootstrap-icons.css">

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="nav-brand active" aria-current="page" href="product.php">Home</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link <?= $logdin ? '' : 'hidden' ?>" href="favorite-show.php">お気に入り</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $logdin ? '' : 'hidden' ?>" href="history.php">購入履歴</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $logdin ? 'hidden' : '' ?>" href="cart-show.php">カート</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $logdin ? 'hidden' : '' ?>" href="purchase-input.php">購入</a>
        </li>
        <li class="nav-item <?= $logdin ? 'hidden' : '' ?>">
          <a class="nav-link" href="login-input.php">ログイン</a>
        </li>
        <li class="nav-item <?= $logdin ? 'hidden' : '' ?>">
          <a class="nav-link" href="customer-input.php">会員登録</a>
        </li>
      </ul>
      <form class="d-flex" role="search" action="product.php" method="get">
        <input class="form-control me-2" type="search" name="keyword" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
      <!-- ドロップダウン -->
      <div
        class="<?=$logdin ? '' : 'hidden' ?> ms-4 entry-content wp-block-post-content is-layout-flow wp-block-post-content-is-layout-flow">
        <div class="dropdown justify-content-end row">
            <a class="border-dark btn dropdown-toggle h-50p rounded-circle w-50p" href="#" role="button"
                id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false" style="
              width: 2.5rem;
              height: 2.5rem;
          "><img decoding="async" src="https://lkj.sakura.ne.jp/sk/wp-content/uploads/2024/05/icon_r1_c3.png" alt="" style="
              width: 100%;
          "></a>
            <ul class="dropdown-menu w-25" aria-labelledby="dropdownMenuLink" style="">
                <li><a class="dropdown-item" href="logout-input.php">ログアウト</a> </li>
                <li><a class="dropdown-item" href="customer-input.php">会員情報更新</a></li>
            </ul>
        </div>
      </div>
    
  </div>
</div>


</nav>


<!-- 三項演算子 
 1項目が条件 ? 2項目が真のときの値  : 3項目は偽のときの値  
-->
