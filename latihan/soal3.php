<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 align="center">SOAL KE 3</h1>
    <h2>WHILE</h2>
    <?php

$nyawa = 3;

while ($nyawa > 0) {
    echo "Game masih berjalan (Nyawa: $nyawa)<br>";
    $nyawa--;
}

echo "Game over";
?>
    <h2>DO WHILE</h2>
    <?php

$nyawa = 3;

do {
    echo "Game masih berjalan (Nyawa: $nyawa)<br>";
    $nyawa--;
} while ($nyawa > 0);

echo "Game over";
?>

</body>
</html>