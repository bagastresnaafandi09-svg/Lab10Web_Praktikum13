<?php
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $conn = $db->conn;
    $keyword = trim($_GET['q'] ?? '');

    $pageInput = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page = ($pageInput !== false && $pageInput !== null && $pageInput > 0)
        ? $pageInput : 1;

    $perPage = 10;
    $like = '%' . $keyword . '%';

    $countStmt = $conn->prepare(
        "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?"
    );
    $countStmt->bind_param("s", $like);
    $countStmt->execute();
    $total = (int) $countStmt->get_result()->fetch_assoc()['total'];
    $countStmt->close();

    $totalPages = (int) ceil($total / $perPage);
    $page = $totalPages > 0 ? min($page, $totalPages) : 1;
    $offset = ($page - 1) * $perPage;

    $dataStmt = $conn->prepare(
        "SELECT id, judul, isi
         FROM artikel
         WHERE judul LIKE ?
         ORDER BY id DESC
         LIMIT ? OFFSET ?"
    );
    $dataStmt->bind_param("sii", $like, $perPage, $offset);
    $dataStmt->execute();

    $items = [];
    $result = $dataStmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    $dataStmt->close();

    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ], JSON_UNESCAPED_UNICODE);
}
