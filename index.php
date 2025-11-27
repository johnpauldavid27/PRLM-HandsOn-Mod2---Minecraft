
<?php
    $p1 = "Steve";
    $choice = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>if Statement</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
    include 'header.php';
?>
<h2>If Statement</h2>
<?php
if ($choice == 1) {
  echo "You are $p1, tasked with conquering the Overworld, Nether, and End.<br>Traverse the lands, explore ruins and monuments as you settle down in a village to prosper.";
}
?>

<?php
    include 'footer.php';
?>
</body>
</html>