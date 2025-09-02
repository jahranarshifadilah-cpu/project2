<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 align="center">SOAL KE 5</h1>
    <?php
$siswa = [
    "fadlan"  => 80,
    "satmul"  => 65,
    "jahran" => 90,
    "gojin"  => 70,
    "iqbal"   => 75,
];

echo "<h2>Daftar Kelulusan Siswa</h2>";

foreach ($siswa as $nama => $nilai) {
    if ($nilai >= 75) {
        echo "$nama: Lulus (Nilai: $nilai)<br>";
    } else {
        echo "$nama: Tidak Lulus (Nilai: $nilai)<br>";
    }
}
?>
</body>
</html>