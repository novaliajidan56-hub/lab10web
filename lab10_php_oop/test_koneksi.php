<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "<h3>Koneksi database berhasil.</h3>";
    $users = $db->getAllUsers();
    echo "<p>Jumlah data users saat ini: " . count($users) . "</p>";
} catch (RuntimeException $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}
