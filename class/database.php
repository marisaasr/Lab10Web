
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

    // Menjalankan query
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // Mengambil seluruh data user
    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan user
    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    // Menghapus user
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Menutup koneksi
    public function getConnection()
{
    return $this->conn;
}
    public function close()
    {
        $this->conn->close();
    }

    // Mengambil seluruh data artikel
public function getAllArtikel()
{
    $result = $this->conn->query(
        "SELECT * FROM artikel ORDER BY id DESC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}

// Menghapus artikel
public function deleteArtikel($id)
{
    $stmt = $this->conn->prepare(
        "DELETE FROM artikel WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    return $stmt->execute();
}
}

?>
