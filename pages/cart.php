<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];
include '../includes/db.php';

$user_id = $_SESSION['user_id'];

/* =========================
   ADD TO CART
========================= */
if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("
        SELECT * FROM cart
        WHERE user_id = ? AND product_id = ?
    ");

    $stmt->execute([$user_id, $product_id]);

    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {

        $stmt = $conn->prepare("
            UPDATE cart
            SET quantity = quantity + 1
            WHERE user_id = ? AND product_id = ?
        ");

        $stmt->execute([$user_id, $product_id]);

    } else {

        $stmt = $conn->prepare("
            INSERT INTO cart(user_id, product_id, quantity)
            VALUES (?, ?, 1)
        ");

        $stmt->execute([$user_id, $product_id]);
    }
}



/* =========================
   UPDATE QUANTITY
========================= */
if (isset($_POST['update_quantity'])) {

    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity > 0) {
        $stmt = $conn->prepare("
            UPDATE cart
            SET quantity = ?
            WHERE user_id = ? AND product_id = ?
        ");
        $stmt->execute([$quantity, $user_id, $product_id]);
    }
}

/* =========================
   REMOVE ITEM
========================= */
if (isset($_POST['remove_from_cart'])) {

    $product_id = $_POST['product_id'];

    $stmt = $conn->prepare("
        DELETE FROM cart
        WHERE user_id = ? AND product_id = ?
    ");

    $stmt->execute([$user_id, $product_id]);
}

/* =========================
   FETCH CART ITEMS
========================= */
$stmt = $conn->prepare("
    SELECT
        products.id,
        products.name,
        products.price,
        products.image,
        cart.quantity
    FROM cart
    INNER JOIN products
    ON cart.product_id = products.id
    WHERE cart.user_id = ?
");

$stmt->execute([$user_id]);

$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_cost = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            margin:0;
            padding:20px;
        }

        .container{
            max-width:900px;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.1);
        }

        h1{
            text-align:center;
        }

        .cart-item{
            display:flex;
            align-items:center;
            gap:20px;
            border-bottom:1px solid #ddd;
            padding:15px 0;
        }

        .cart-item img{
            width:120px;
            height:120px;
            object-fit:cover;
            border-radius:8px;
        }

        .details{
            flex:1;
        }

        .price{
            color:green;
            font-weight:bold;
        }

        .actions{
            display:flex;
            gap:10px;
            align-items:center;
        }

        input[type=number]{
            width:60px;
            padding:5px;
        }

        button{
            padding:8px 12px;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        .update-btn{
            background:#3498db;
            color:white;
        }

        .remove-btn{
            background:#e74c3c;
            color:white;
        }

        .checkout-btn{
            background:#27ae60;
            color:white;
            font-size:18px;
            padding:12px 20px;
        }

        .total{
            text-align:right;
            font-size:22px;
            margin-top:20px;
        }

        .empty{
            text-align:center;
            font-size:20px;
        }

    </style>
</head>

<body>

<div class="container">

    <h1>Your Cart</h1>

    <?php if(empty($cart_items)): ?>

        <p class="empty">Cart is Empty</p>

    <?php else: ?>

        <?php foreach($cart_items as $item): ?>

            <?php
            $subtotal = $item['price'] * $item['quantity'];
            $total_cost += $subtotal;
            ?>

            <div class="cart-item">

                <img src="../images/<?php echo htmlspecialchars($item['image']); ?>">

                <div class="details">

                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>

                    <p class="price">
                        ₹<?php echo number_format($item['price'],2); ?>
                    </p>

                    <p>
                        Subtotal:
                        ₹<?php echo number_format($subtotal,2); ?>
                    </p>

                </div>

                <div class="actions">

                    <form method="POST">

                        <input type="hidden"
                               name="product_id"
                               value="<?php echo $item['id']; ?>">

                        <input type="number"
                               name="quantity"
                               value="<?php echo $item['quantity']; ?>"
                               min="1">

                        <button
                            class="update-btn"
                            type="submit"
                            name="update_quantity">
                            Update
                        </button>

                    </form>

                    <form method="POST">

                        <input type="hidden"
                               name="product_id"
                               value="<?php echo $item['id']; ?>">

                        <button
                            class="remove-btn"
                            type="submit"
                            name="remove_from_cart">
                            Remove
                        </button>

                    </form>

                </div>

            </div>

        <?php endforeach; ?>

        <div class="total">
            <strong>
                Total: ₹<?php echo number_format($total_cost,2); ?>
            </strong>
        </div>

        <br>

        <div style="text-align:right;">
            <a href="checkout.php">
                <button class="checkout-btn">
                    Proceed To Checkout
                </button>
            </a>
        </div>
        <div style="text-align:right; margin-top:10px;">

    <a href="../index.php">
        <button type="button"
                style="
                background:#3498db;
                color:white;
                padding:12px 20px;
                border:none;
                border-radius:5px;
                cursor:pointer;">
            Continue Shopping
        </button>
    </a>

</div>

    <?php endif; ?>

</div>

</body>
</html>