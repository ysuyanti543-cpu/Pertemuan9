<?php
require_once '../koneksi/connection.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        getKategori();
        break;
    case 'POST':
        createKategori();
        break;
    case 'PUT':
        updateKategori();
        break;
    case 'DELETE':
        deleteKategori();
        break;
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

function getKategori() {
    global $database_connection;
    try {
        $stmt = $database_connection->query("SELECT * FROM kategori_tas ORDER BY nama_kategori");
        $kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => $kategori]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error fetching data']);
    }
}

function createKategori() {
    global $database_connection;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nama_kategori'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Nama kategori required']);
        return;
    }
    
    try {
        $stmt = $database_connection->prepare("INSERT INTO kategori_tas (nama_kategori, deskripsi) VALUES (?, ?)");
        $stmt->execute([$data['nama_kategori'], $data['deskripsi'] ?? '']);
        echo json_encode(['success' => true, 'message' => 'Kategori created successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error creating kategori']);
    }
}

function updateKategori() {
    global $database_connection;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    
    try {
        $stmt = $database_connection->prepare("UPDATE kategori_tas SET nama_kategori = ?, deskripsi = ? WHERE id = ?");
        $stmt->execute([$data['nama_kategori'], $data['deskripsi'] ?? '', $data['id']]);
        echo json_encode(['success' => true, 'message' => 'Kategori updated successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error updating kategori']);
    }
}

function deleteKategori() {
    global $database_connection;
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    
    try {
        $stmt = $database_connection->prepare("DELETE FROM kategori_tas WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true, 'message' => 'Kategori deleted successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error deleting kategori']);
    }
}
?>
