<?php require '../header.php'; ?>
<?php

if (is_uploaded_file($_FILES['file']['tmp_name'])) {
	// なければフォルダを作る
	if (!file_exists('upload')) mkdir('upload');
	
	$base=basename($_FILES['file']['name']); //元の名前
	$file='upload/'.$base;
	// MIMEタイプを調べなければなりません
	// "image/jpeg","image/png"
	// var_dump($_FILES['file']['type']);
	
	if ($_FILES['file']['type']!="image/jpeg" 
	&& $_FILES['file']['type']!="image/png") {
		echo '対応していないファイル形式です。';
		
	} else if (move_uploaded_file($_FILES['file']['tmp_name'], $file)) {
		echo $file, 'のアップロードに成功しました。';
		echo '<p><img alt="image" src="', $file, '"></p>';
	} else {
		echo 'アップロードに失敗しました。';
	}

} else {
	echo 'ファイルを選択してください。';
}
?>
<?php require '../footer.php'; ?>
