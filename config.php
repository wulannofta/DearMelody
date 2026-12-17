<?php
class Database
{
    private $db;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "dear_melody";
    private $port = "3306";

    // Koneksi database
    public function __construct()
    {
        try {

            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->db->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {

            die("Koneksi Database DearMelody Gagal: " . $e->getMessage());

        }
    }

    // Menampilkan semua data
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM `$tabel`");
        $query->execute();

        return $query->fetchAll();
    }

    // Mengambil banyak data berdasarkan kondisi
    public function getWhere($tabel, $where)
    {
        $sql = "SELECT * FROM `$tabel` WHERE ";
        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql .= implode(" AND ", $conditions);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetchAll();
    }

    // Mengambil satu data berdasarkan kondisi
    public function get($tabel, $where)
    {
        $sql = "SELECT * FROM `$tabel` WHERE ";
        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql .= implode(" AND ", $conditions) . " LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetch();
    }

    // Menghitung jumlah data
    public function countWhere($tabel, $where)
    {
        $sql = "SELECT COUNT(*) FROM `$tabel` WHERE ";
        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql .= implode(" AND ", $conditions);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetchColumn();
    }

    // Menghapus data
    public function del($tabel, $where)
    {
        $sql = "DELETE FROM `$tabel` WHERE ";
        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql .= implode(" AND ", $conditions);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->rowCount();
    }

    // Menambahkan data
    public function insert($tabel, $data = [])
    {
        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), "?");

        $sql = "INSERT INTO `$tabel` (`" .
            implode("`, `", $columns) .
            "`) VALUES (" .
            implode(", ", $placeholders) .
            ")";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($data));

        return $query->rowCount();
    }

    // Mengubah data
    public function save($tabel, $setvals = [], $condition = [])
    {
        $set = [];
        $where = [];
        $values = [];

        foreach ($setvals as $key => $value) {
            $set[] = "`$key` = ?";
            $values[] = $value;
        }

        foreach ($condition as $key => $value) {
            $where[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "UPDATE `$tabel` SET " .
            implode(", ", $set) .
            " WHERE " .
            implode(" AND ", $where);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->rowCount();
    }

    // Menjalankan query SQL
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}

?>
