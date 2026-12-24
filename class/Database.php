<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getAllBarang()
    {
        $sql = "SELECT * FROM data_barang ORDER BY id_barang DESC";
        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (nama, kategori, harga_jual, harga_beli, stok, gambar)
            VALUES (?, ?, ?, ?, ?, NULL)"
        );

        $stmt->bind_param(
            "ssddi",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok
        );

        return $stmt->execute();
    }

    public function updateBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $id)
    {
    $stmt = $this->conn->prepare(
        "UPDATE data_barang
        SET nama = ?, kategori = ?, harga_jual = ?,
            harga_beli = ?, stok = ?
        WHERE id_barang = ?"
    );

    $stmt->bind_param(
        "ssddii",
        $nama,
        $kategori,
        $harga_jual,
        $harga_beli,
        $stok,
        $id
    );

    return $stmt->execute();
}

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllArtikel()
    {
    $sql = "SELECT * FROM artikel ORDER BY id_artikel DESC";
    $result = $this->conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
    $stmt = $this->conn->prepare(
        "INSERT INTO artikel (judul, kategori, status, tag, isi)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
    return $stmt->execute();
    }
    
    public function updateArtikel($judul, $kategori, $status, $tag, $isi, $id)
    {
    $stmt = $this->conn->prepare(
        "UPDATE artikel SET judul=?, kategori=?, status=?, tag=?, isi=?
         WHERE id_artikel=?"
    );

    $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
    return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
    $stmt = $this->conn->prepare(
        "DELETE FROM artikel WHERE id_artikel=?"
    );

    $stmt->bind_param("i", $id);
    return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }

    public function getAllKategori()
    {
    $result = $this->conn->query(
        "SELECT * FROM kategori ORDER BY id_kategori DESC"
    );

    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    public function getKategoriById($id)
    {
    $stmt = $this->conn->prepare(
        "SELECT * FROM kategori WHERE id_kategori=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
    }
    
    public function insertKategori($nama)
    {
    $stmt = $this->conn->prepare(
        "INSERT INTO kategori (nama_kategori) VALUES (?)"
    );

    $stmt->bind_param("s", $nama);
    return $stmt->execute();
    }
    
    public function updateKategori($nama, $id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE kategori SET nama_kategori=? WHERE id_kategori=?"
        );

        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    // Mencari pengguna berdasarkan email
    public function findUserByEmail($email)
    {
    $stmt = $this->conn->prepare(
        "SELECT id, nama, email, password_hash, role
         FROM users WHERE email = ? LIMIT 1"
    );

    if (!$stmt) {
        throw new RuntimeException(
            "SELECT gagal: " . $this->conn->error
        );
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    return $result->fetch_assoc() ?: null;
}

    // Mendaftarkan pengguna baru
    public function registerUser($nama, $email, $passwordHash)
    {
    $role = "user";

    $stmt = $this->conn->prepare(
        "INSERT INTO users (nama, email, password_hash, role)
         VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {
        throw new RuntimeException(
            "INSERT gagal: " . $this->conn->error
        );
    }

    $stmt->bind_param(
        "ssss",
        $nama,
        $email,
        $passwordHash,
        $role
    );

    return $stmt->execute();
}
}
?>