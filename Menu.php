<?php 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sweet Scoop Ice Cream Shop - Promos</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: #FFFDF5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #FFF2C6;
            padding: 15px;
            color: #ABE0F0;
            text-align: center;
        }

        nav a {
            color: #ABE0F0;
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            padding: 20px;
            max-width: 800px;
            margin: auto;
        }

        h3 {
            color: #ABE0F0;
            margin-top: 20px;
        }

        p {
            margin: 5px 0;
        }

        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #ccc;
        }

        footer {
            background: #FFF2C6;
            color: #ABE0F0;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<header>
    <h1>Ice Cream Shop</h1>
    <nav>
        <a href="Menu.php">Menu</a>
        <a href="Order.php">Order</a>
    </nav>
</header>

<main>
<?php
    // PROMOS LIST USING VARIABLES
    $promos = [
        "Buy 3 scoops, get 1 free topping!",
        "Student Discount: Show ID and get 10% off.",
        "Avocado Mondays: All avocado scoops for 50 pesos every Monday.",
        "Family Pack: Order 6 scoops, get 1 additional scoop free.",
        "Birthday Special: Free chocolate scoop for your birthday."
    ];

    echo "<h3>Current Ice Cream Promos</h3>";

    // CONDITION: if there are promos
    if(count($promos) > 0) {
        echo "<ul>";
        $i = 0;

        // LOOP: while loop to display promos
        while($i < count($promos)) {
            echo "<li>$promos[$i]</li>";
            $i++;
        }

        echo "</ul>";
    } else {
        echo "<p>No promos available at the moment. Check back later!</p>";
    }
?>

<hr>

<h3>Special Featured Promo</h3>
<?php
    $featuredPromo = "Buy 5 and get 2 free scoops!";
    $isActive = true;

    // IF...ELSE
    if($isActive) {
        echo "<p>Featured Promo: $featuredPromo</p>";
    } else {
        echo "<p>No featured promo currently.</p>";
    }
?>

<hr>

<h3>Selling Flavors</h3>
<?php
    $topFlavors = ["Chocolate", "Vanilla", "Strawberry", "Avocado"];

    // FOR LOOP to display top flavors
    for($i = 0; $i < count($topFlavors); $i++) {
        echo "<p>• $topFlavors[$i]</p>";
    }
?>
</main>

<footer>
    <p>Created by: <b>Garin, Lauren A. WD-201 11-29-25</b></p>
</footer>

</body>
</html>
