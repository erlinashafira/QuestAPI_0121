<?php
include_once "koneksi.php";

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$nama = $data['nama'] ?? '';
$alamat = $data['alamat'] ?? '';
$telpon = $data['telpon'] ?? '';

if (empty($nama) || empty($alamat) || empty($telpon)) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Data tidak boleh kosong']);
    exit;
} else {
    $query = mysqli_query($koneksi, "INSERT INTO teman (nama, alamat, telpon) VALUES ('$nama', '$alamat', '$telpon')");

    if ($query && mysqli_affected_rows($koneksi) > 0) {
        echo json_encode(['message' => 'Data berhasil ditambahkan']);
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(['error' => 'Gagal menambahkan data']);
    }
}
?>