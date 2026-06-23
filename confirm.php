<?php
// input.phpから送信されたデータを受け取る
$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];
if (isset($_POST['register'])) {
$encode_name = urlencode($name);
$encode_email = urlencode($email);
$encode_age = urlencode($age);
header("Location: complete.php?name=$encode_name&email=$encode_email&age=$encode_age");
exit();
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録-確認</title>
</head>
<body>
    <h1>ユーザー登録（2/3）確認</h1>
    <p>以下の内容で登録します。よろしいですか？</p>
<!-- フォームから送信されたデータを表示する -->
    <p>お名前: <?php echo htmlspecialchars($name); ?></p>
    <p>メールアドレス: <?php echo htmlspecialchars($email); ?></p>
    <p>年齢: <?php echo htmlspecialchars($age); ?></p>
 <!-- 戻るボタンと登録ボタン -->
    <form method="post">
        <input type="hidden" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <input type="hidden" name="age" value="<?php echo htmlspecialchars($age); ?>">  
    <button type="button" onclick="history.back()">戻る</button>
    <button type="submit" name="register">登録する</button>
    </form>
</body>
</html>