<?php
// Latihan 3 - Uji koneksi dan operasi class Database
require_once __DIR__ . '/class/Database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Uji Database</title></head>
<body>
<h2>Uji Class Database</h2>
<?php
try {
    $db = new Database();
    echo "<p>Koneksi database berhasil.</p>";

    // Uji insert (input dengan tanda kutip tetap aman karena prepared statement)
    $email = "uji" . time() . "@example.com";
    echo $db->insertUser("O'Brien \"Uji\"", $email)
        ? "<p>Insert berhasil.</p>" : "<p>Insert gagal.</p>";

    $users = $db->getAllUsers();
    echo "<h3>Data Users</h3><table border='1' cellpadding='6'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Email</th></tr>";
    foreach ($users as $u) {
        echo "<tr><td>" . (int)$u["id"] . "</td><td>" . htmlspecialchars($u["nama"])
            . "</td><td>" . htmlspecialchars($u["email"]) . "</td></tr>";
    }
    echo "</table>";

    // Uji delete data uji yang baru dibuat
    $terakhir = end($users);
    if ($terakhir && $terakhir["email"] === $email) {
        echo $db->deleteUser($terakhir["id"])
            ? "<p>Delete data uji berhasil.</p>" : "<p>Delete gagal.</p>";
    }
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<p>Koneksi/operasi database gagal. Periksa config.php dan service MySQL.</p>";
}
?>
</body>
</html>
