<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>MATERI FOREACH</h1>
    <h1 align="center">FOREACH</h1>
    <?php
    $buah = ["Apel", "Jeruk", "Mangga", "Pisang"];

    foreach ($buah as $b) {
        echo "Buah: $b <br>";
}
?>

<h1 align="center">array 2d</h1>
<?php

    $siswa = [
        ["nama" => "Andi", "kelas" => "XI RPL"],
        ["nama" => "Budi", "kelas" => "X TKJ"],
        ["nama" => "Citra", "kelas" => "XI MM"],
    ];

    foreach ($siswa as $data) {
        echo "Nama: " . $data["nama"] . " - Kelas: " . $data["kelas"] . "<br>";
}
?> 

<h1 align="center">array 3d</h1>

<?php

    $nilai = [
        ["nama"=> "Andi", "mapel" => ["Matematika" => 80, "IPA" => 90, "Bahasa" => 85]],
        ["nama"=> "Budi", "mapel" => ["Matematika" => 75, "IPA" => 88, "Bahasa" => 79]],
        ["nama"=> "Citra", "mapel"=> ["Matematika" => 92, "IPA" => 81, "Bahasa" => 87]],
    ];

    foreach ($nilai as $data) {
        echo "Nilai" . $data["nama"] . ":<br>";
        foreach ($data["mapel"] as $pelajaran => $nilai) {
            echo "- $pelajaran: $nilai <br>";
        }
        echo "<br>";
}

?>
</body>
</html>