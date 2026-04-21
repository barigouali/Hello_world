<?php
session_start();
require("../config/connexion.php");
require("../config/orders.php");

// BASE URL
define('BASE_URL', '/TEST_L/');

// --- Check admin login ---
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// --- Brands list ---
$brands = ["DOCKER", "SYM", "REEF", "ATLAS", "PHOENIX"];

// --- Fetch product by ID ---
if (!isset($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];
$product = null;

try {
    $stmt = $access->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("❌ Error fetching product: " . $e->getMessage());
}

if (!$product) {
    die("❌ Product not found.");
}

// --- Handle update ---
$message = "";

if (isset($_POST['update'])) {
    $name  = htmlspecialchars($_POST['name']);
    $price = htmlspecialchars($_POST['price']);
    $desc  = htmlspecialchars($_POST['desc']);
    $brand = htmlspecialchars($_POST['brand']);
    $show_index    = isset($_POST['show_index']) ? 1 : 0;
    $show_products = isset($_POST['show_products']) ? 1 : 0;
    $imagePath = $product->image; // default

    // If new image uploaded
    if (!empty($_FILES['image']['name'])) {
        $dir = "../config/photos/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $target   = $dir . $fileName;
        $ext      = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        $allowed  = ['jpg','jpeg','png','gif','webp'];

        if (!in_array($ext, $allowed)) {
            $message = "<div class='alert alert-danger text-center'>❌ Invalid image type</div>";
        } elseif (!move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
            $message = "<div class='alert alert-danger text-center'>❌ Upload failed</div>";
        } else {
            $imagePath = "config/photos/" . $fileName;
        }
    }

    if (empty($message)) {
        updateProduct($id, $name, $price, $imagePath, $desc, $brand, $show_index, $show_products);
        $message = "<div class='alert alert-success text-center'>✅ Product updated</div>";

        // Refresh product info from DB
        $stmt = $access->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_OBJ);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>.card-img-top{height:180px;object-fit:cover}</style>
</head>
<body class="bg-light">

<div class="container py-5">
<h2 class="text-center mb-4">✏️ Edit Product</h2>

<div class="text-end mb-3">
    <a href="login.php" class="btn btn-success">Back to Dashboard</a>
    <a href="?logout=1" class="btn btn-outline-danger">Logout</a>
</div>

<?= $message ?>

<div class="card mb-4">
<div class="card-header bg-dark text-white">Edit Product</div>
<div class="card-body">
<form method="post" enctype="multipart/form-data">
<input class="form-control mb-2" name="name" value="<?= htmlspecialchars($product->name) ?>" placeholder="Name" required>
<input class="form-control mb-2" name="price" type="number" value="<?= htmlspecialchars($product->price) ?>" placeholder="Price" required>
<textarea class="form-control mb-2" name="desc" placeholder="Description" required><?= htmlspecialchars($product->description) ?></textarea>

<select class="form-select mb-2" name="brand" required>
    <option value="">Select Brand</option>
    <?php foreach($brands as $b): ?>
    <option value="<?= $b ?>" <?= $product->brand === $b ? 'selected' : '' ?>><?= $b ?></option>
    <?php endforeach; ?>
</select>

<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="show_index" id="show_index" <?= $product->show_on_index ? 'checked' : '' ?>>
    <label class="form-check-label" for="show_index">Show on Index Page</label>
</div>
<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="show_products" id="show_products" <?= $product->show_on_products ? 'checked' : '' ?>>
    <label class="form-check-label" for="show_products">Show on Products Page</label>
</div>

<img src="<?= BASE_URL . $product->image ?>" class="card-img-top mb-2" alt="<?= htmlspecialchars($product->name) ?>">
<input class="form-control mb-2" type="file" name="image">
<button class="btn btn-primary w-100" name="update">Update Product</button>
</form>
</div>
</div>

</div>
</body>
</html>
