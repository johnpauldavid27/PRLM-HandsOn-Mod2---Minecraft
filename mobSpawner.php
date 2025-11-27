<?php
    $playerDistance = 20;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>While Loop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
    include 'header.php';
?>
<h2>Mob Spawner - While Loop</h2>
<?php
    while ($playerDistance <= 24) {
        echo "Player distance from spawner is $playerDistance block - within 24 blocks, !SPAWNER ACTIVE!<br>";
        $playerDistance++;
    }
?>

<?php
    include 'footer.php';
?>
</body>
</html>
