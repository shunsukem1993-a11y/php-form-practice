<?php
// confirm.phpから送信されたデータを受け取る
$name = $_GET['name'];
$email = $_GET['email'];
$age = $_GET['age'];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録-完了</title>
</head>
<body>
<!-- 登録完了のメッセージを表示する -->
    <h1>ユーザー登録（3/3）完了</h1>
    <p><?php echo htmlspecialchars($name); ?>さん、ユーザー登録が完了しました！</p>
    <p>確認メールを<?php echo htmlspecialchars($email); ?>に送信しました。</p>
<!-- 最初に戻るリンクを表示する -->
    <a href="input.php">最初に戻る</a>
</body>
</html>