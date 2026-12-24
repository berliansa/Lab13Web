<?php
session_start();

require_once __DIR__. '/../class/Database.php';
require_once __DIR__. '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = new Database();

    // GET: mengambil seluruh artikel
    if ($method === 'GET') {
        $data = $db->getAllArtikel();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // POST, PUT, PATCH, DELETE wajib login
    if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        if (!Auth::check()) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);
            exit;
        }

        $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $csrfToken)
        ) {
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'Token CSRF tidak valid.'
            ]);
            exit;
        }
    }

    // POST: menambahkan artikel
    if ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi artikel wajib diisi.'
            ]);
            exit;
        }

        $berhasil = $db->insertArtikel(
            $judul,
            'Umum',
            'draft',
            '',
            $isi
        );

        if (!$berhasil) {
            throw new RuntimeException('Gagal menyimpan artikel.');
        }

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan.'
        ]);
        exit;
    }

    // PUT/PATCH: mengubah artikel
    if ($method === 'PUT' || $method === 'PATCH') {
        $input = json_decode(file_get_contents('php://input'), true);

        $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if (!$id || $id < 1 || $judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID, judul, dan isi artikel wajib valid.'
            ]);
            exit;
        }

        $berhasil = $db->updateArtikel(
            $judul,
            'Umum',
            'draft',
            '',
            $isi,
            $id
        );

        if (!$berhasil) {
            throw new RuntimeException('Gagal mengubah artikel.');
        }

        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil diubah.'
        ]);
        exit;
    }

    // DELETE: menghapus artikel
    if ($method === 'DELETE') {
        $input = json_decode(file_get_contents('php://input'), true);
        $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid.'
            ]);
            exit;
        }

        $berhasil = $db->deleteArtikel($id);

        if (!$berhasil) {
            throw new RuntimeException('Gagal menghapus artikel.');
        }

        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil dihapus.'
        ]);
        exit;
    }

    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan.'
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server.'
    ]);
}