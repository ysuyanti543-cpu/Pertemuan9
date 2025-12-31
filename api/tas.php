<?php
require_once '../koneksi/connection.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        getTas();
        break;
    case 'POST':
        createTas();
        break;
    case 'PUT':
        updateTas();
        break;
    case 'DELETE':
        deleteTas();
        break;
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}

function getTas() {
    global $database_connection;
    $id = $_GET['id'] ?? null;

    try {
        if ($id) {
            $stmt = $database_connection->prepare("
                SELECT t.*, k.nama_kategori 
                FROM tas t 
                LEFT JOIN kategori_tas k ON t.kategori_id = k.id 
                WHERE t.id = ?
            ");
            $stmt->execute([$id]);
            $tas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $stmt = $database_connection->query("
                SELECT t.*, k.nama_kategori 
                FROM tas t 
                LEFT JOIN kategori_tas k ON t.kategori_id = k.id 
                ORDER BY t.created_at DESC
            ");
            $tas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        echo json_encode(['success' => true, 'data' => $tas]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error fetching data']);
    }
}

function createTas() {
    global $database_connection;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['nama_tas']) || !isset($data['harga']) || !isset($data['stok'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Required fields missing']);
        return;
    }
    
    try {
        $stmt = $database_connection->prepare("
            INSERT INTO tas (nama_tas, deskripsi, harga, stok, gambar, kategori_id) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['nama_tas'],
            $data['deskripsi'] ?? '',
            $data['harga'],
            $data['stok'],
            $data['gambar'] ?? '',
            $data['kategori_id'] ?? null
        ]);
        echo json_encode(['success' => true, 'message' => 'Tas created successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error creating tas']);
    }
}

function updateTas() {
    global $database_connection;
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    
    try {
        $stmt = $database_connection->prepare("
            UPDATE tas SET 
                nama_tas = ?, 
                deskripsi = ?, 
                harga = ?, 
                stok = ?, 
                gambar = ?, 
                kategori_id = ? 
            WHERE id = ?
        ");
        $stmt->execute([
            $data['nama_tas'],
            $data['deskripsi'] ?? '',
            $data['harga'],
            $data['stok'],
            $data['gambar'] ?? '',
            $data['kategori_id'] ?? null,
            $data['id']
        ]);
        echo json_encode(['success' => true, 'message' => 'Tas updated successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error updating tas']);
    }
}

function deleteTas() {
    global $database_connection;
    $id = $_GET['id'] ?? null;
    
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'ID required']);
        return;
    }
    
    try {
        $stmt = $database_connection->prepare("DELETE FROM tas WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true, 'message' => 'Tas deleted successfully']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error deleting tas']);
    }
}
?>
