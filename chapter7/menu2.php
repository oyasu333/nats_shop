<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">..</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="商品一覧">
          <a class="nav-link active" aria-current="page" href="product.php">Home</a>
        </li>
        <li class="お気に入り">
          <a class="nav-link active" aria-current="page" href="favorite-show.php">お気に入り</a>
        </li>
        <li class="購入履歴">
          <a class="nav-link active" aria-current="page" href="history.php">購入履歴</a>
        </li>
        <li class="カート">
          <a class="nav-link active" aria-current="page" href="cart-show.php">カート</a>
        </li>
        <li class="購入">
          <a class="nav-link active" aria-current="page" href="purchase-input.php">購入</a>
        </li>
        <li class="ログイン">
          <a class="nav-link active" aria-current="page" href="login-input.php">ログイン</a>
        </li>
        <li class="ログアウト">
          <a class="nav-link active" aria-current="page" href="logout-input.php">ログアウト</a>
        </li>
        <li class="会員登録">
          <a class="nav-link active" aria-current="page" href="customer-input.php">会員登録</a>
        </li>
      </ul>
      <form action="product.php" method="post">
        商品検索
        <input type="text" name="keyword">
        <input type="submit" value="検索">
      </form>
    </div>
  </div>
</nav>
