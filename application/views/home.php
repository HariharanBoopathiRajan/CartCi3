<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Products</title>
    <style>
        /* Base Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            padding: 20px;
        }

        /* Logout Link */
        a.logout {
            display: inline-block;
            margin-bottom: 20px;
            color: #fff;
            background-color: #dc3545;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.2s;
        }

        a.logout:hover {
            background-color: #b02a37;
        }

        /* Header */
        header {
            text-align: center;
            margin-bottom: 40px;
        }

        header h1 {
            color: #333;
            font-size: 2.5em;
        }

        /* Product Section */
        .product-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        /* Product Card */
        .product-card {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .product-card img {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .product-card h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .product-card p {
            margin-bottom: 15px;
            font-weight: bold;
            color: #555;
        }

        .product-card a.add-cart {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .product-card a.add-cart:hover {
            background-color: #0056b3;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body>
    <a href="<?= base_url('user/logout') ?>" class="logout">Logout</a>
    <header>
        <h1>Our Products</h1>
    </header>

    <section class="product-section">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="<?= $product->image ?>" alt="<?= $product->name ?>">
                <h3><?= $product->name ?></h3>
                <p>$<?= $product->price ?></p>
                <a href="<?= base_url('user/add_to_cart/' . $product->id) ?>" class="add-cart">Add to Cart</a>
            </div>
        <?php endforeach; ?>
    </section>
</body>

</html>