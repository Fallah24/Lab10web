<?php
// Halaman penerima POST dari form_input.php (data ditampilkan dengan escaping HTML)
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

$nama   = trim($_POST["nama"] ?? "");
$email  = trim($_POST["email"] ?? "");
$tgl    = $_POST["tgl_lahir"] ?? "";
$jk     = $_POST["jenis_kelamin"] ?? "";
$agama  = $_POST["agama"] ?? "";
$hobi   = is_array($_POST["hobi"] ?? null) ? $_POST["hobi"] : [];
$alamat = trim($_POST["alamat"] ?? "");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>
<table border="1" cellpadding="6">
    <tr><th>Nama</th><td><?= e($nama) ?></td></tr>
    <tr><th>Email</th><td><?= e($email) ?></td></tr>
    <tr><th>Password</th><td>(tidak ditampilkan)</td></tr>
    <tr><th>Tanggal Lahir</th><td><?= e($tgl) ?></td></tr>
    <tr><th>Jenis Kelamin</th><td><?= e($jk === "L" ? "Laki-laki" : ($jk === "P" ? "Perempuan" : "-")) ?></td></tr>
    <tr><th>Agama</th><td><?= e($agama) ?></td></tr>
    <tr><th>Hobi</th><td><?= e($hobi ? implode(", ", $hobi) : "-") ?></td></tr>
    <tr><th>Alamat</th><td><?= nl2br(e($alamat)) ?></td></tr>
</table>
<p><a href="form_input.php">Kembali</a></p>
</body>
</html>
