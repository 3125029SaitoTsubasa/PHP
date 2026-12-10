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

if ($name == '') {
    print '会員名が入力されていません。<br>';
} else {
    print 'ようこそ ';
    print $name;
    print ' 様<br>';
}

if ($pass == '') {
    print 'パスワードが入力されていません。<br>';
} else {
    print 'パスワード：';
    print $pass;
    print '<br>';
}

if ($email == '') {
    print 'メールアドレスが入力されていません。<br>';
} else {
    print 'メールアドレス：';
    print $email;
    print '<br>';
}

if ($address == '') {
    print '住所が入力されていません。<br>';
} else {
    print '住所：';
    print $address;
    print '<br>';
}

if ($name == '' || $pass == '' || $email == '' || $address == '') {
    print '<form>';
    print '<input type="button" onclick="history.back()" value="戻る">';
    print '</form>';
} else {
    print '<form method="post" action="member_add_done.php">';
    print '<input name="name" type="hidden" value="' . $name . '">';
    print '<input name="pass" type="hidden" value="' . $pass . '">';
    print '<input name="email" type="hidden" value="' . $email . '">';
    print '<input name="address" type="hidden" value="' . $address . '">';
    print '<input type="button" onclick="history.back()" value="戻る">';
    print '<input type="submit" value="OK">';
    print '</form>';
}
?>

</body>
</html>