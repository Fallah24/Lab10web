<?php
// Konfigurasi koneksi database & aplikasi
// Sesuaikan dengan database lokal. Jangan upload kredensial produksi ke repository publik.
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop",
    // Folder aplikasi pada docroot (tanpa slash di akhir). Samakan dengan RewriteBase di .htaccess
    "base_url" => "/lab10_php_oop"
];
?>
