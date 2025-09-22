<?php
// array_siswa.php
// Array asosiatif: nama => nilai
$siswa = [
    "Ridea" => 85,
    "Sindi"  => 70,
    "Alfin"  => 90,
    "Tio"    => 75,
    "Mira"   => 80
];

// Looping dengan foreach
foreach ($siswa as $nama => $nilai) {
    // Tentukan keterangan lulus/tidak (nilai di atas 75 Lulus, 75 atau kurang = Tidak Lulus)
    if ($nilai > 75) {
        $keterangan = "Lulus";
    } else {
        $keterangan = "Tidak Lulus";
    }

    echo "Nama: $nama, Nilai: $nilai, Keterangan: $keterangan" . PHP_EOL;

}
?>
