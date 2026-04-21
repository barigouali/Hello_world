<?php
session_start();
require("config/orders.php");

$message = "";

// Add to cart
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity
        ];
    }
    header("Location: cart.php");
    exit();
}

// Remove from cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shopping Cart</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
<h2 class="mb-4">🛒 Your Cart</h2>

<?php if (!empty($_SESSION['cart'])): ?>
<table class="table table-bordered align-middle text-center">
    <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($_SESSION['cart'] as $id => $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= $item['price'] ?> MAD</td>
            <td><?= $item['quantity'] ?></td>
            <td><?= $item['price'] * $item['quantity'] ?> MAD</td>
            <td>
                <a href="cart.php?remove=<?= $id ?>" class="btn btn-danger btn-sm">Remove</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3"><strong>Total</strong></td>
            <td colspan="2"><strong><?= $total ?> MAD</strong></td>
        </tr>
    </tbody>
</table>

<?php
// WhatsApp order link
$wa_number = "212661117309"; // your WhatsApp number
$order_text = "New order:\n";
foreach ($_SESSION['cart'] as $item) {
    $order_text .= $item['name'] . " x " . $item['quantity'] . " = " . ($item['price'] * $item['quantity']) . " MAD\n";
}
$order_text .= "Total: $total MAD";

$wa_link = "https://wa.me/$wa_number?text=" . urlencode($order_text);
?>

<a href="<?= $wa_link ?>" target="_blank" class="btn btn-success btn-lg mt-3">Place Order via WhatsApp</a>

<?php else: ?>
<p class="text-center text-muted">Your cart is empty.</p>
<?php endif; ?>

<div class="mt-4">
    <a href="products.php" class="btn btn-secondary">← Continue Shopping</a>
    <a href="index.php" class="btn btn-secondary">← Home Page</a>

</div>
</div>
</body>
</html>
