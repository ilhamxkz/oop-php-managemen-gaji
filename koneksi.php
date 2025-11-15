<?php
// koneksi.php
class Database
{
    private $connection;

    public function __construct()
    {
        $this->connection = new mysqli( "localhost", "root", "", "kantor");
        if ($this->connection->connect_error) {
            die("Koneksi gagal: " . $this->connection->connect_error);
        }
    }

    public function getConnection()
    {
        return $this->connection;
    }
}
?>

