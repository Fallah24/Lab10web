<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("312510476", "Fernando Dermawan", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510001", "Andi Pratama", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510002", "Budi Santoso", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Class Mahasiswa</title></head>
<body>
<h2>Latihan 1 - Class dan Object</h2>

<h3>Data awal</h3>
<?php
$mhs1->tampilkanData(); echo "<br>";
$mhs2->tampilkanData(); echo "<br>";
$mhs3->tampilkanData();

// Membuktikan object independen: hanya $mhs2 yang diubah
$mhs2->ubahProgramStudi("Teknik Informatika");
?>

<h3>Setelah program studi mahasiswa ke-2 diubah</h3>
<?php
$mhs1->tampilkanData(); echo "<br>";
$mhs2->tampilkanData(); echo "<br>";
$mhs3->tampilkanData();
?>
<p><em>Hanya object $mhs2 yang berubah, object lain tetap (independen).</em></p>
</body>
</html>
