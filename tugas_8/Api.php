<?php
$dataFile = "data.json";
$method = $_SERVER['REQUEST_METHOD'];
header("Content-Type: application/json");

// Ambil data dari file JSON
$data = json_decode(file_get_contents($dataFile), true);

// GET: Ambil semua data
if ($method === 'GET') {
    echo json_encode($data, JSON_PRETTY_PRINT);
}

// POST: Tambah data baru
elseif ($method === 'POST') {
    $name = $_POST['name'] ?? null;
    $age = $_POST['age'] ?? null;
    $email = $_POST['email'] ?? null;

    if ($name && $age && $email) {
        foreach ($data as $item) {
            if ($item['email'] === $email) {
                http_response_code(400);
                echo json_encode(["message" => "Email sudah digunakan."]);
                exit;
            }
        }

        $newData = [
            "name" => $name,
            "age" => (int)$age,
            "email" => $email
        ];

        $data[] = $newData;
        file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
        echo json_encode(["message" => "Data berhasil ditambahkan."]);
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Data tidak lengkap."]);
    }
}

// PUT: Update data berdasarkan email
elseif ($method === 'PUT') {
    parse_str(file_get_contents("php://input"), $_PUT);

    $email = $_PUT['email'] ?? null;
    $name = $_PUT['name'] ?? null;
    $age = $_PUT['age'] ?? null;

    $found = false;

    foreach ($data as &$item) {
        if ($item['email'] === $email) {
            if ($name !== null) $item['name'] = $name;
            if ($age !== null) $item['age'] = (int)$age;
            $found = true;
            break;
        }
    }

    if ($found) {
        file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
        echo json_encode(["message" => "Data berhasil diupdate."]);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Email tidak ditemukan."]);
    }
}

// DELETE: Hapus data berdasarkan email
elseif ($method === 'DELETE') {
    parse_str(file_get_contents("php://input"), $_DELETE);
    $email = $_DELETE['email'] ?? null;

    if ($email) {
        $index = -1;
        foreach ($data as $key => $item) {
            if ($item['email'] === $email) {
                $index = $key;
                break;
            }
        }

        if ($index !== -1) {
            array_splice($data, $index, 1);
            file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
            echo json_encode(["message" => "Data berhasil dihapus."]);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Email tidak ditemukan."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["message" => "Email harus disertakan."]);
    }
}

// Jika metode tidak didukung
else {
    http_response_code(405);
    echo json_encode(["message" => "Metode tidak didukung."]);
}
?>
