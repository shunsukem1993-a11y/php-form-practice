<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録-入力</title>
</head>
<body>
    <h1>ユーザー登録（1/3）入力</h1>
<!-- ユーザー情報を送信する -->
    <form action="confirm.php" method="post">
<!-- ユーザー情報の入力 -->
    <p>
            <label for="name">お名前：</label>
            <input type="text" id="name" name="name" required>
        </p>
        <p>
            <label for="email">メールアドレス：</label>
            <input type="email" id="email" name="email" required>
        </p>
        <p>
            <label for="age">年齢：</label>
            <input type="number" id="age" name="age" required>
        </p>
        <input type="submit" value="確認画面へ">
    </form>
</body>
</html>