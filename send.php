<?php
// ① POST以外は contact.php に戻す
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php");
    exit;
}

// ② フォームデータ受け取り
$name = $_POST["name"] ?? "";
$companyName = $_POST["companyName"] ?? "";
$email = $_POST["email"] ?? "";
$age = $_POST["age"] ?? "";
$messageText = $_POST["message"] ?? "";

// ③ メール内容作成
$to = "a@gmail.com"; 
$subject = "お問い合わせフォームより";

$body  = "名前: " . $name . "\n";
$body .= "会社名: " . $companyName . "\n";
$body .= "メール: " . $email . "\n";
$body .= "年齢: " . $age . "\n";
$body .= "内容: " . $messageText . "\n";

// ④ ヘッダー
$headers = "From: " . $email;

// ⑤ メール送信
$result = mail($to, $subject, $body, $headers);

// ⑥ メッセージ分岐
if ($result) {
    $message = "お問い合わせが送信されました。ありがとうございます！";
} else {
    $message = "送信に失敗しました。もう一度お試しください。";
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム - 送信完了画面</title>
</head>
<body>

    <h1>お問い合わせフォーム - 送信完了画面</h1>

    <p><?php echo $message; ?></p>

    <a href="contact.php">お問い合わせフォームに戻る</a>

</body>
</html>