
<?php
    $bestfood = ["Baked Potato", "Cooked Porkchop", "Golden Apple", "Golden Carrot"];
    $choice = "Golden Carrot";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>if elseif Statement</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
    include 'header.php';
?>
<h2>Best Food Source - If Elseif</h2>
- <?= $bestfood[0] ?><br>
- <?= $bestfood[1] ?><br>
- <?= $bestfood[2] ?><br>
- <?= $bestfood[3] ?><br>
<br>
<br>

<?php
if ($choice == $bestfood[0]) {
  echo "You chose Baked Potat!";
} elseif ($choice == $bestfood[1]) {
  echo "You chose da Porkchaps!";
} elseif ($choice == $bestfood[2]){
  echo "You chose Gapples, nice.";
} else{
    echo "You chose Gold'n Carrots!";
}
?>

<?php
    include 'footer.php';
?>
</body>
</html>