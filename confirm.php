<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$name = $_POST['name'] ?? '';
$companyName = $_POST['companyName'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';
$message = $_POST['message'] ?? '';

$error = [];

if ($name === '') $error[] = 'お名前を入力してください';
if ($companyName === '') $error[] = '会社名を入力してください';
if ($email === '') $error[] = 'メールアドレスを入力してください';
if ($age === '') $error[] = '年齢を入力してください';
if ($message === '') $error[] = 'お問い合わせ内容を入力してください';

if (!empty($error)) {
    foreach ($error as $msg) {
        echo '<p style="color:red;">' . $msg . '</p>';
    }
    echo '<a href="javascript:history.back()">戻る</a>';
    exit;
}
?>


<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>お問い合わせフォーム-確認画面</title>


<style>
body{
    width:900px;
    margin:0 auto;
    font-family:sans-serif;
}

header{
    background:pink;
    text-align:center;
    padding:20px;
}

aside{
    width:220px;
    height:300px;
    background:aquamarine;
    float:left;
    padding:20px;
}

aside ul{
    padding-left:20px;
    
}

aside li{
    margin-bottom:5px;
    white-space:nowrap;
}

form{
    margin-left:260px;
    background:#fffacd;
    height:300px;
    padding:20px;
    position:relative;
}

table{
    border-collapse:collapse;
    border:3px double black;
    width:450px;
    margin:40px auto;
}

th,
td{
    border:3px double black;
    padding:6px;
    font-size:16px;
}

th{
    width:120px;
}

td{
    width:180px;
}

.button-area{
    position:absolute;
    right:10px;
    top:280px;
}

.button-area input{
    display:block;
    width:40px;
    margin-bottom:8px;
}

footer{
    clear:both;
    height:60px;
    background:lightgray;
}
</style>
</head>
<body>


<header>
    <h2>お問い合わせフォーム - 確認画面</h2>
</header>

<aside>
    <ul>
        <li><a href="#">トップページ</a></li>
        <li><a href="#">人気投稿</a></li>
        <li><a href="#">エンジニアおすすめ商品</a></li>
        <li><a href="#">エンジニアおすすめ記事</a></li>
        <li><a href="#">投稿ページ</a></li>
    </ul>
</aside>

<form action="send.php" method="post">

    <table>
        <tr>
            <th>お名前</th>
            <td><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>

        <tr>
            <th>会社名</th>
            <td><?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>

        <tr>
            <th>メールアドレス</th>
            <td><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>

        <tr>
            <th>年齢</th>
            <td><?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>

        <tr>
            <th>お問い合わせ内容</th>
            <td><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
    </table>

    <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="companyName" value="<?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="message" value="<?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>">

    <br>

    <div class="button-area">
        <input type="button" value="戻る" onclick="history.back()">
        <input type="submit" name="submit" value="送信">
    </div>

</form>

<footer></footer>

</body>
</html>
