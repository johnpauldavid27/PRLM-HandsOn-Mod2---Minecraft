<?php
    $sleepVal = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>if else Statement</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
    include 'header.php';
?>
<h2>If Else Statement</h2>
<?php
    if ($sleepVal == 1) {
  echo "Steve went to bed. Sweet Dreams.";
} else {
  echo "You cannot sleep right now, there are monsters nearby.";
}
?>


<?php
    include 'footer.php';
?>
</body>
</html>