
<?php
    $overworldMob = ["Zombie", "Skeleton", "Creeper", "Enderman", "Witch", "Spider"]
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Structure</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
    include 'header.php';
?>
<h2>Overworld Mobs - Foreach Loop</h2>
<?php
foreach ($overworldMob as $x) {
  echo "--> $x <br>";
}
?>
<?php
    include 'footer.php';
?>
</body>
</html>