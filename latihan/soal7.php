<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 align="center">SOAL KE 7</h1>
    <?php
$film = [
    ["judul" => "lion king", "rating" => 8.8],
    ["judul" => "drakor", "rating" => 3.7],
    ["judul" => "one piece", "rating" => 8.6],
    ["judul" => "Avengers: Endgame", "rating" => 8.4],
    ["judul" => "Cats", "rating" => 2.7],
    ["judul" => "avatar", "rating" => 8.6],
];

echo "Daftar Film dengan Rating 8 ke Atas:<br>";

foreach ($film as $f) {
    if ($f["rating"] >= 8) {
        echo "- " . $f["judul"] . " (Rating: " . $f["rating"] . ")<br>";
    }
}
    ?>
</body>
</html>