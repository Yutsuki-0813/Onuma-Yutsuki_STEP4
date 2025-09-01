<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>

</head>
<body>
    <h1>入力内容確認</h1>
    <?php
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_POST["name"];
    $age = $_POST["age"];
    $phonenumber = $_POST["phonenumber"];
    $mail = $_POST["mail"];
    $adress = $_POST["adress"];
    $question = $_POST["question"];
    $gender = $_POST["gender"];

    $errors = [];

    if (empty($name)) {
        $errors[] = "お名前を入力してください。";
    } elseif (!preg_match("/^[\p{Hiragana}\p{Katakana}\p{Han}a-zA-Z]+$/u", $name)) {
        $errors[] = "お名前は日本語（ひらがな、カタカナ、漢字）または英字で入力してください。";
    }

    if (empty($age)) {
        $errors[] = "年齢を入力してください。";
    } elseif (!is_numeric($age) || $age < 1 || $age > 150) {
        $errors[] = "年齢は1〜150歳の間で入力してください。";
    }

    if (empty($phonenumber)) {
        $errors[] = "電話番号を入力してください。";
    } elseif (!preg_match("/^[0-9\-]+$/", $phonenumber)) {
        $errors[] = "電話番号は半角数字とハイフンで入力してください。";
    }

    if (empty($mail)) {
        $errors[] = "メールアドレスを入力してください。";
    } elseif (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "メールアドレスの形式が正しくありません。";
    }
    

    if (empty($adress)) {
        $errors[] = "住所を入力してください。";
    } elseif (!preg_match("/^[\p{Hiragana}\p{Katakana}\p{Han}a-zA-Z]+$/u", $adress)) {
        $errors[] = "住所は日本語（ひらがな、カタカナ、漢字）または英字で入力してください。";
    }

    $gender_labels = [
        "male" => "男性",
        "female" => "女性",
        "other" => "その他"
    ];

    if (empty($errors)) {
        echo "<p>名前：" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>年齢：" . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>電話番号：" . htmlspecialchars($phonenumber, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>メールアドレス：" . htmlspecialchars($mail, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>住所：" . htmlspecialchars($adress, ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p>質問：" . nl2br(htmlspecialchars($question, ENT_QUOTES, 'UTF-8')) . "</p>";
        $gender_jp = $gender_labels[$gender] ?? "未選択";
        echo "<p>性別：" . htmlspecialchars($gender_jp, ENT_QUOTES, 'UTF-8') . "</p>";
    } else {
        echo "<h2>エラーがあります</h2>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . "</li>";
        }
        echo "</ul>";
    }
}
?>

</body>
</html>
