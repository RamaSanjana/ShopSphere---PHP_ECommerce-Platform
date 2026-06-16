<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT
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

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;

foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <style>

        body{
            font-family:Arial;
            background:#f5f5f5;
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

        .item{
            display:flex;
            align-items:center;
            gap:20px;
            border-bottom:1px solid #ddd;
            padding:15px 0;
        }

        .item img{
            width:100px;
            height:100px;
            object-fit:cover;
        }

        .details{
            flex:1;
        }

        .total{
            text-align:right;
            font-size:24px;
            margin-top:20px;
        }

        .place-order{
            background:#27ae60;
            color:white;
            padding:12px 20px;
            border:none;
            border-radius:5px;
            font-size:18px;
            cursor:pointer;
        }

    </style>
</head>

<body>

<div class="container">

    <h1>Checkout</h1>

    <?php if(empty($items)): ?>

        <h3>Your cart is empty.</h3>

    <?php else: ?>

        <?php foreach($items as $item): ?>

            <div class="item">

                <img src="../images/<?php echo $item['image']; ?>">

                <div class="details">

                    <h3><?php echo $item['name']; ?></h3>

                    <p>
                        ₹<?php echo number_format($item['price'],2); ?>
                        ×
                        <?php echo $item['quantity']; ?>
                    </p>

                </div>

            </div>

        <?php endforeach; ?>

        <div class="total">
            <strong>Total: ₹<?php echo number_format($total,2); ?></strong>
        </div>

        <br>

        <form method="POST">

            <button
                type="submit"
                name="place_order"
                class="place-order">
                Place Order
            </button>

        </form>

    <?php endif; ?>

</div>

</body>
</html>

<?php

if(isset($_POST['place_order']))
{
    $stmt = $conn->prepare("
        DELETE FROM cart
        WHERE user_id = ?
    ");

    $stmt->execute([$user_id]);

    echo "
    <script>
        alert('Order Placed Successfully!');
        window.location='index.php';
    </script>
    ";
}
?>