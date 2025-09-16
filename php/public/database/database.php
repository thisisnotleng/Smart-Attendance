<?php
class Database
{
    private $servername;
    private $username;
    private $password;
    private $dbname;
    public $conn = null;

    public function __construct() {
        $this->servername = getenv('MYSQL_HOST') ?: 'localhost';
        $this->username   = getenv('MYSQL_USER') ?: 'root';
        $this->password   = getenv('MYSQL_PASSWORD') ?: '';
        $this->dbname     = getenv('MYSQL_DATABASE') ?: 'wols_app';

        try {
            $this->conn = new PDO(
                "mysql:host={$this->servername};dbname={$this->dbname}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }
}
?>
