<?php


session_start();
require("../config/connexion.php");
require("../config/orders.php");

// -----------------------------
// BASE URL
// -----------------------------
define('BASE_URL', '/TEST_L/');

// --- AUTO-CREATE FIRST ADMIN ---
try {
    $stmt = $access->query("SELECT COUNT(*) AS count FROM admins");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row['count'] == 0) {
        $stmt = $access->prepare(
            "INSERT INTO admins (username, password) VALUES (?, ?)"
        );
        $stmt->execute([
            "admin",
            password_hash("12345", PASSWORD_DEFAULT)
        ]);
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// --- LOGOUT ---
if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    setcookie('admin_remember', '', time() - 3600, "/");
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Logged out</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
    <div class="container py-5 text-center">
        <div class="alert alert-success">✅ Logged out successfully</div>
        <a href="login.php" class="btn btn-primary m-2">Login again</a>
        <a href="<?= BASE_URL ?>index.php" class="btn btn-success">Go to Shop</a>
    </div>
    </body>
    </html>
    <?php
    exit();
}

// --- LOGIN ---
$login_message = "";

if (!isset($_SESSION['admin']) && isset($_COOKIE['admin_remember'])) {
    $username = $_COOKIE['admin_remember'];
    $stmt = $access->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() > 0) {
        $_SESSION['admin'] = true;
        header("Location: login.php");
        exit();
    }
}

if (!isset($_SESSION['admin'])) {
    if (isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $remember = isset($_POST['remember']);
        $stmt = $access->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = true;
            if ($remember) {
                setcookie('admin_remember', $username, time() + (30*24*60*60), "/"); 
            }
            header("Location: login.php");
            exit();
        } else {
            $login_message = "<div class='alert alert-danger text-center'>❌ Invalid credentials</div>";
        }
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Admin Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
    <div class="container py-5">
        <div class="card mx-auto shadow" style="max-width:400px;">
            <div class="card-header bg-dark text-white text-center">Admin Login</div>
            <div class="card-body">
                <?= $login_message ?>
                <form method="post">
                    <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                    <div class="input-group mb-3">
                        <input type="password" id="pwd" name="password" class="form-control" placeholder="Password" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">👁️</button>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <button name="login" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function togglePassword() {
        const p = document.getElementById("pwd");
        p.type = p.type === "password" ? "text" : "password";
    }
    </script>
    </body>
    </html>
    <?php
    exit();
}

// --- ADD PRODUCT ---
$message = "";
$admin_message = "";
$brands = ["DOCKER", "SYM", "REEF", "ATLAS", "PHOENIX" ,"ITALO","ITALIKA"]; //ADD BRANDS AT THE ADMIN PAGE

if (isset($_POST['valid'])) {
    if (!empty($_POST['name']) && !empty($_POST['price']) && !empty($_POST['desc']) && !empty($_FILES['image']['name']) && !empty($_POST['brand'])) {
        $name  = htmlspecialchars($_POST['name']);
        $price = htmlspecialchars($_POST['price']);
        $desc  = htmlspecialchars($_POST['desc']);
        $brand = htmlspecialchars($_POST['brand']);
        $show_on_index = isset($_POST['show_on_index']) ? 1 : 0;
        $dir = "../config/photos/";
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $target   = $dir . $fileName;
        $ext      = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext, $allowed)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                $imagePath = "config/photos/" . $fileName;
                add($name, $price, $imagePath, $desc, $brand, $show_on_index);
                $message = "<div class='alert alert-success text-center'>✅ Product added</div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>❌ Upload failed</div>";
            }
        } else {
            $message = "<div class='alert alert-danger text-center'>❌ Invalid image type</div>";
        }
    } else {
        $message = "<div class='alert alert-warning text-center'>⚠️ Fill all fields</div>";
    }
}

// --- DELETE PRODUCT ---
if (isset($_GET['delete'])) {
    deleteProduct((int)$_GET['delete']);
    header("Location: login.php?deleted=1");
    exit();
}

if (isset($_GET['deleted'])) {
    $message = "<div class='alert alert-success text-center'>🗑️ Product deleted</div>";
}

// --- ADD ADMIN ---
if (isset($_POST['add_admin'])) {
    if (!empty($_POST['admin_username']) && !empty($_POST['admin_password'])) {
        $u = htmlspecialchars($_POST['admin_username']);
        $p = password_hash($_POST['admin_password'], PASSWORD_DEFAULT);
        $check = $access->prepare("SELECT id FROM admins WHERE username = ?");
        $check->execute([$u]);
        if ($check->rowCount()) {
            $admin_message = "<div class='alert alert-warning text-center'>⚠️ Username exists</div>";
        } else {
            $access->prepare(
                "INSERT INTO admins (username, password) VALUES (?, ?)"
            )->execute([$u, $p]);
            $admin_message = "<div class='alert alert-success text-center'>✅ Admin added</div>";
        }
    }
}

// --- FETCH PRODUCTS ---
$products = display();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card-img-top{height:180px;object-fit:cover}
</style>
</head>
<body class="bg-light">

<div class="container py-5">
<h2 class="text-center mb-4">🛠️ Admin Dashboard</h2>

<div class="text-end mb-3">
    <a href="?logout=1" class="btn btn-outline-danger">Logout</a>
    <a href="../index.php" class="btn btn-success">Go to Shop</a>
</div>

<?= $message ?>

<!-- ADD PRODUCT -->
<div class="card mb-4">
<div class="card-header bg-dark text-white">Add Product</div>
<div class="card-body">
<form method="post" enctype="multipart/form-data">
<input class="form-control mb-2" name="name" placeholder="Name" required>
<input class="form-control mb-2" name="price" type="number" placeholder="Price" required>
<textarea class="form-control mb-2" name="desc" placeholder="Description" required></textarea>

<select class="form-select mb-2" name="brand" required>
    <option value="">Select Brand</option>
    <?php foreach($brands as $b): ?>
        <option value="<?= $b ?>"><?= $b ?></option>
    <?php endforeach; ?>
</select>

<div class="form-check mb-2">
  <input class="form-check-input" type="checkbox" name="show_on_index" id="show_on_index">
  <label class="form-check-label" for="show_on_index">Show on Home page</label>
</div>

<input class="form-control mb-2" type="file" name="image" required>
<button class="btn btn-primary w-100" name="valid">Add</button>
</form>
</div>
</div>

<!-- ADD ADMIN -->
<div class="card mb-4">
<div class="card-header bg-secondary text-white">Add Admin</div>
<div class="card-body">
<?= $admin_message ?>
<form method="post">
<input class="form-control mb-2" name="admin_username" placeholder="Username" required>
<input class="form-control mb-2" name="admin_password" type="password" placeholder="Password" required>
<button class="btn btn-success w-100" name="add_admin">Add Admin</button>
</form>
</div>
</div>

<!-- PRODUCTS -->
<div class="card">
<div class="card-header bg-dark text-white">Products</div>
<div class="card-body">
<table class="table table-bordered text-center align-middle">
<tr class="table-dark">
<th>ID</th><th>Image</th><th>Name</th><th>Brand</th><th>Price</th><th>Description</th><th>Show on Index</th><th>Action</th>
</tr>
<?php foreach ($products as $p): ?>
<tr>
<td><?= $p->id ?></td>
<td><img src="<?= BASE_URL . $p->image ?>" width="80"></td>
<td><strong><?= htmlspecialchars($p->name) ?></strong></td>
<td><?= htmlspecialchars($p->brand) ?></td>
<td><?= htmlspecialchars($p->price) ?></td>
<td><?= htmlspecialchars($p->description) ?></td>
<td><?= $p->show_on_index ? "✅" : "❌" ?></td>
<td>
    <a class="btn btn-warning btn-sm" href="edit_product.php?id=<?= $p->id ?>">Modify</a>
    <a class="btn btn-danger btn-sm" href="?delete=<?= $p->id ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php endforeach ?>
</table>
</div>
</div>

</div>
</body>
</html>
