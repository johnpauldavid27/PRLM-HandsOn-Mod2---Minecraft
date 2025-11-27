<?php
    $serverShutdown = 10;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Do While Loop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
    include 'header.php';
?>
<h2>Server Shutdown - Do While Loop</h2>
<?php
    do {
  echo "Server is shutting down in $serverShutdown second/s, game progress is automatically saved.<br>";
  $serverShutdown--;
} while ($serverShutdown > 0);
?>  

<?php
    include 'footer.php';
?>
</body>
</html>
