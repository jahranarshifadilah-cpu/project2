<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 align="center">soal ke 6</h1>
    <?php
$barang = [
    ["nama" => "Pensil", "stok" => 10],
    ["nama" => "Pulpen", "stok" => 3],
    ["nama" => "Buku Tulis", "stok" => 15],
    ["nama" => "Penghapus", "stok" => 2],
    ["nama" => "Spidol", "stok" => 4],
];

echo "Daftar Barang Hampir Habis:<br>";

foreach ($barang as $item) {
    if ($item["stok"] < 5) {
        echo "- " . $item["nama"] . " (Stok: " . $item["stok"] . ")<br>";
    }
}
?>
</body>
</html>