<?php
header("Content-Type: application/json");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "web_renata";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Koneksi Gagal"]));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {

    $sql = "SELECT * FROM boneka WHERE 1=1";

    // 1. Berdasarkan ID
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql .= " AND id = '$id'";
    }

    // 2. Berdasarkan Kategori
    if (isset($_GET['kategori'])) {
        $kategori = $_GET['kategori'];
        $sql .= " AND kategori = '$kategori'";
    }

    // 3. Cari berdasarkan Nama Boneka
    if (isset($_GET['nama'])) {
        $nama = $_GET['nama'];
        $sql .= " AND nama_boneka LIKE '%$nama%'";
    }

    // 4. Berdasarkan Brand
    if (isset($_GET['brand'])) {
        $brand = $_GET['brand'];
        $sql .= " AND brand LIKE '%$brand%'";
    }

    // 5. Berdasarkan Minimal Stok
    if (isset($_GET['stok_min'])) {
        $stok_min = $_GET['stok_min'];
        $sql .= " AND stok >= '$stok_min'";
    }

    $result = $conn->query($sql);
    $data = array();

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode([
            "status" => "success",
            "total" => count($data),
            "data" => $data
        ]);

    } else {
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Boneka tidak ditemukan 🧸"
        ]);
    }
}

$conn->close();
?>