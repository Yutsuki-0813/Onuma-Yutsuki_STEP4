<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>問い合わせフォーム</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>フォーム入力</h1>
    <form action="conform.php" method = "post">
        <label for="name">名前：</label>
        <input type="text" id = "name" name = "name" >

        <label for="age">年齢：</label>
        <input type="text" id = "age" name = "age" >

        <label for="phonenumber">電話番号：</label>
        <input type="text" id = "phonenumber" name = "phonenumber" >

        <label for="mail">メールアドレス：</label>
        <input type="text" id = "mail" name = "mail" >

        <label for="adress">住所：</label>
        <input type="text" id = "adress" name = "adress" >

        <label for="question">質問：</label>
        <input type="text" id = "question" name = "question">

        <label for="gender">性別：</label>
        <select name="gender" id="gender">
            <option value="male">男性</option>
            <option value="female">女性</option>
            <option value="other">その他</option>
        </select><br>

        <button type = "submit">送信</button>
    </form>
</body>
</html>