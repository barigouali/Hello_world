<?php
require_once __DIR__ . '/connexion.php';

// ---------------------
// Add a new product
// ---------------------
function add($name, $price, $image, $description, $brand, $show_on_index = 0) {
    global $access;
    try {
        $req = $access->prepare("INSERT INTO products (name, price, image, description, brand, show_on_index) VALUES (?, ?, ?, ?, ?, ?)");
        $req->execute([$name, $price, $image, $description, $brand, $show_on_index]);
        $req->closeCursor();
    } catch (PDOException $e) {
        die("❌ Error adding product: " . $e->getMessage());
    }
}

// ---------------------
// Display all products
// ---------------------
function display() {
    global $access;
    try {
        $req = $access->prepare("SELECT * FROM products ORDER BY id DESC");
        $req->execute();
        $data = $req->fetchAll(PDO::FETCH_OBJ);
        $req->closeCursor();
        return $data;
    } catch (PDOException $e) {
        die("❌ Error fetching products: " . $e->getMessage());
    }
}

// ---------------------
// Display only homepage products
// ---------------------
function displayIndex() {
    global $access;
    try {
        $req = $access->prepare("SELECT * FROM products WHERE show_on_index = 1 ORDER BY id DESC");
        $req->execute();
        $data = $req->fetchAll(PDO::FETCH_OBJ);
        $req->closeCursor();
        return $data;
    } catch (PDOException $e) {
        die("❌ Error fetching homepage products: " . $e->getMessage());
    }
}

// ---------------------
// Delete a product by ID
// ---------------------
function deleteProduct($id) {
    global $access;
    try {
        $req = $access->prepare("DELETE FROM products WHERE id = ?");
        $req->execute([$id]);
        $req->closeCursor();
    } catch (PDOException $e) {
        die("❌ Error deleting product: " . $e->getMessage());
    }
}

// ---------------------
// Update a product
// ---------------------
function updateProduct($id, $name, $price, $image, $description, $brand, $show_on_index = 0) {
    global $access;
    try {
        $req = $access->prepare("UPDATE products SET name = ?, price = ?, image = ?, description = ?, brand = ?, show_on_index = ? WHERE id = ?");
        $req->execute([$name, $price, $image, $description, $brand, $show_on_index, $id]);
        $req->closeCursor();
    } catch (PDOException $e) {
        die("❌ Error updating product: " . $e->getMessage());
    }
}
?>
