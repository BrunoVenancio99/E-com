<?php

class ProductRepository {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getProducts() {
        $sql = "
        SELECT 
            p.id_product,
            pl.name,
            pl.description_short,
            p.price,
            i.id_image,
            m.name as brand
        FROM ps_product p
        LEFT JOIN ps_product_lang pl ON p.id_product = pl.id_product
        LEFT JOIN ps_image i ON p.id_product = i.id_product AND i.cover = 1
        LEFT JOIN ps_manufacturer m ON p.id_manufacturer = m.id_manufacturer
        WHERE p.active = 1
        GROUP BY p.id_product
        ";

        return $this->conn->query($sql);
    }
}
