<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>会員登録</title>
</head>
<body>

<?php
$name = $_POST['name'];
$pass = $_POST['pass'];
$email = $_POST['email'];
$address = $_POST['address'];

$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$pass = htmlspecialchars($pass, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$address = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');

print '下記内容で登録しました。<br>';
print '氏名：' . $name . '<br>';
print 'パスワード：' . $pass . '<br>';
print 'メールアドレス：' . $email . '<br>';
print '住所：' . $address . '<br>';
?>

</body>
</html>