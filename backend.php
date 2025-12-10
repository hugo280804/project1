<?php

class Backend {

    private $conn;

    // Kết nối DB
    function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "test");

        if ($this->conn->connect_error) {
            die("Không thể kết nối Database: " . $this->conn->connect_error);
        }
    }

    // Lấy danh sách sản phẩm
    function getProducts($keyword = "") {
        if ($keyword != "") {
            $keyword = $this->conn->real_escape_string($keyword);
            $sql = "SELECT * FROM products WHERE name LIKE '%$keyword%'";
        } else {
            $sql = "SELECT * FROM products";
        }
        return $this->conn->query($sql);
    }

}

?>
