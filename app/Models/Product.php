
<?php

require_once __DIR__ . '/../../core/Database.php';

class Product
{
    private $db;

    public function __construct()
    {
        $this->db = DatabaseConnection::getConnection();
    }

    // Mengambil semua produk aktif untuk pelanggan
    public function getAllActive()
    {
        $query = "SELECT
                    id,
                    name,
                    diamond_amount,
                    price,
                    description,
                    image
                  FROM products
                  WHERE is_active = TRUE
                  ORDER BY diamond_amount ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu produk aktif berdasarkan ID
    public function getById($id)
    {
        $query = "SELECT
                    id,
                    name,
                    diamond_amount,
                    price,
                    description,
                    image
                  FROM products
                  WHERE id = :id
                  AND is_active = TRUE";

        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengambil semua produk untuk halaman admin
    public function getAll()
    {
        $query = "SELECT
                    p.id,
                    p.category_id,
                    p.name,
                    p.diamond_amount,
                    p.price,
                    p.description,
                    p.image,
                    p.is_active,
                    c.name AS category_name
                  FROM products p
                  LEFT JOIN categories c ON c.id = p.category_id
                  ORDER BY p.created_at DESC, p.id DESC";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil semua kategori
    public function getCategories()
    {
        $query = "SELECT id, name
                  FROM categories
                  ORDER BY name ASC";

        return $this->db->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menambahkan produk
    public function create($data)
    {
        $query = "INSERT INTO products
                    (category_id, name, diamond_amount, price,
                     description, image, is_active)
                  VALUES
                    (:category_id, :name, :diamond_amount, :price,
                     :description, :image, :is_active)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':diamond_amount' => $data['diamond_amount'],
            ':price' => $data['price'],
            ':description' => $data['description'],
            ':image' => $data['image'],
            ':is_active' => $data['is_active'] ? 'true' : 'false'
        ]);
    }

    // Mengedit produk
    public function update($id, $data)
    {
        $query = "UPDATE products
                  SET category_id = :category_id,
                      name = :name,
                      diamond_amount = :diamond_amount,
                      price = :price,
                      description = :description,
                      image = :image,
                      is_active = CAST(:is_active AS BOOLEAN)
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':category_id' => $data['category_id'],
            ':name' => $data['name'],
            ':diamond_amount' => $data['diamond_amount'],
            ':price' => $data['price'],
            ':description' => $data['description'],
            ':image' => $data['image'],
            ':is_active' => $data['is_active'] ? 'true' : 'false',
            ':id' => $id
        ]);
    }

    // Mengubah status aktif produk
    public function setActive($id, $status)
    {
        $query = "UPDATE products
                  SET is_active = CAST(:status AS BOOLEAN)
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':status' => $status ? 'true' : 'false',
            ':id' => $id
        ]);
    }
}
