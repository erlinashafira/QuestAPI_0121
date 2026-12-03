<?php
header('Content-Type: application/json');
include_once "koneksi.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $inputData = json_decode(file_get_contents('php://input'), true);

    if ($inputData !== null) {
        $nama   = mysqli_real_escape_string($koneksi, $inputData['nama'] ?? '');
        $alamat = mysqli_real_escape_string($koneksi, $inputData['alamat'] ?? '');
        $telpon = mysqli_real_escape_string($koneksi, $inputData['telpon'] ?? '');

        $query = mysqli_query(
            $koneksi,
            "UPDATE teman SET nama = '$nama', alamat = '$alamat', telpon = '$telpon' WHERE id = $id"
        );

        if ($query) {
            echo json_encode(['message' => 'Data berhasil di-update']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Gagal meng-update data']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON data']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid ID']);
}
?>