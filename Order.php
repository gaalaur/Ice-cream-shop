<!DOCTYPE html>
<html>
<head>
    <title>Ice Cream Menu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header, footer {
            background-color: #FFF2C6;
            padding: 15px;
            text-align: center;
            color: #ABE0F0;
        }
        nav a {
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
            color: #ABE0F0;
        }
        nav a:hover {
            color: #ABE0F0;
        }

        .container {
            width: 60%;
            margin: 40px auto;
            padding: 30px;
            text-align: center;
            font-size: 20px;
        }

        select, input[type="number"], input[type="text"] {
            width: 60%;
            padding: 12px;
            font-size: 18px;
            margin-top: 10px;
        }

        button {
            padding: 12px 25px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 8px;
        }

        footer {
            margin-top: auto;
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

<div class="container">
    <h2>Ice Cream Order Form</h2>

    <form action="processorder.php" method="POST">
        <label>Select Flavor:</label><br>
        <select name="flavor" required>
            <option value="chocolate">Chocolate - 50 pesos</option>
            <option value="vanilla">Vanilla - 50 pesos</option>
            <option value="strawberry">Strawberry - 60 pesos</option>
            <option value="avocado">Avocado - 60 pesos</option>
        </select>

        <br><br>

        <label>Number of Scoops:</label><br>
        <input type="number" name="scoops" min="1" required>

        <br><br>

        <label>Promo Code:</label><br>
        <input type="text" name="promo">

        <br><br>

        <button type="submit">Submit Order</button>
    </form>
</div>

<footer>
    <p>Created by: <b>Garin, Lauren A. WD-201 11-29-25</b></p>
</footer>

</body>
</html>
