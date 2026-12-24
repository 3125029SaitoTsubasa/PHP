$sql='SELECT * FROM anketo';
$stmt=$dbh->prepare($sql);
$stmt->execute();