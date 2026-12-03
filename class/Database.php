<?php
/**
 * Class library Database (MySQLi)
 * Semua operasi yang menerima input memakai prepared statement
 * agar terhindar dari SQL injection.
 */
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        // Error ditangani manual lewat nilai kembalian, bukan exception bawaan mysqli
        mysqli_report(MYSQLI_REPORT_OFF);

        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"],
            $config["port"] ?? 3306
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /**
     * Helper: menyiapkan dan menjalankan prepared statement.
     * Mengembalikan object statement jika berhasil, false jika gagal.
     */
    private function run($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log($this->conn->error);
            return false;
        }
        if ($types !== "") {
            $stmt->bind_param($types, ...$params);
        }
        if (!$stmt->execute()) {
            error_log($stmt->error);
            return false;
        }
        return $stmt;
    }

    private function fetchAll($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        return $stmt ? $stmt->get_result()->fetch_all(MYSQLI_ASSOC) : [];
    }

    private function fetchOne($sql, $types = "", $params = [])
    {
        $stmt = $this->run($sql, $types, $params);
        return $stmt ? $stmt->get_result()->fetch_assoc() : null;
    }

    /* ======================= USERS (Latihan 3 & bagian 6) ======================= */

    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email FROM users ORDER BY id DESC");
    }

    public function insertUser($nama, $email)
    {
        return (bool)$this->run(
            "INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]
        );
    }

    public function deleteUser($id)
    {
        $stmt = $this->run("DELETE FROM users WHERE id = ?", "i", [$id]);
        return $stmt && $stmt->affected_rows > 0;
    }

    /* ======================= ARTIKEL (Tugas integrasi CRUD) ======================= */

    public function getAllArtikel()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
             FROM artikel a LEFT JOIN kategori k ON a.kategori_id = k.id
             ORDER BY a.id DESC"
        );
    }

    public function getArtikel($id)
    {
        return $this->fetchOne("SELECT * FROM artikel WHERE id = ?", "i", [$id]);
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        return (bool)$this->run(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId, $status, $tag, $isi]
        );
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        return (bool)$this->run(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sisssi", [$judul, $kategoriId, $status, $tag, $isi, $id]
        );
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->run("DELETE FROM artikel WHERE id = ?", "i", [$id]);
        return $stmt && $stmt->affected_rows > 0;
    }

    /* ======================= KATEGORI (Pengayaan D) ======================= */

    public function getAllKategori()
    {
        return $this->fetchAll("SELECT id, nama, deskripsi FROM kategori ORDER BY nama");
    }

    public function getKategori($id)
    {
        return $this->fetchOne("SELECT * FROM kategori WHERE id = ?", "i", [$id]);
    }

    public function insertKategori($nama, $deskripsi)
    {
        return (bool)$this->run(
            "INSERT INTO kategori (nama, deskripsi) VALUES (?, ?)", "ss", [$nama, $deskripsi]
        );
    }

    public function updateKategori($id, $nama, $deskripsi)
    {
        return (bool)$this->run(
            "UPDATE kategori SET nama = ?, deskripsi = ? WHERE id = ?", "ssi", [$nama, $deskripsi, $id]
        );
    }

    public function deleteKategori($id)
    {
        $stmt = $this->run("DELETE FROM kategori WHERE id = ?", "i", [$id]);
        return $stmt && $stmt->affected_rows > 0;
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
