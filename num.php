<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Проверка четвертой четверти</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .result {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Проверка четвертой четверти</h1>
    <form method="post">
        <label for="x">Введите координату x:</label>
        <input type="text" id="x" name="x" required>
        <label for="y">Введите координату y:</label>
        <input type="text" id="y" name="y" required>
        <input type="submit" value="Проверить">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $x = $_POST['x'];
        $y = $_POST['y'];


        if (is_numeric($x) && is_numeric($y)) {
            $x = (float)$x;
            $y = (float)$y;

            if ($x > 0 && $y < 0) {
                echo '<div class="result">Точка лежит в четвертой четверти.</div>';
            } else {
                echo '<div class="result">Точка не лежит в четвертой четверти.</div>';
            }
        } else {
            echo '<div class="result error">Пожалуйста, введите действительные числа для координат.</div>';
        }
    }
    ?>
</div>
</body>
</html>

