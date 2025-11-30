<?php
function myMax($x, $y) {
    return ($x > $y) ? $x : $y;
}

$z = null;

if (isset($_POST["a"]) && isset($_POST["b"])) {
    $a = floatval($_POST["a"]);
    $b = floatval($_POST["b"]);

    $max1 = myMax($a, 2 * $b);
    $max2 = myMax(2 * $a - $b, $b);

    $z = $max1 + $max2;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Расчет z = max(a,2b) + max(2a-b,b)</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            font-size: 16px;
            display: block;
            margin: 10px 0 5px;
            color: #444;
        }
        input[type="number"] {
            width: 100%;
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #45a049;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background: #e8ffe8;
            border-left: 4px solid #2e8b57;
            border-radius: 8px;
            font-size: 18px;
            color: #2e8b57;
        }
    </style>

</head>
<body>

<div class="container">
    <h2>Вычисление z = max(a,2b) + max(2a−b,b)</h2>

    <form method="post">
        <label for="a">Введите a:</label>
        <input type="number" step="any" name="a" required>

        <label for="b">Введите b:</label>
        <input type="number" step="any" name="b" required>

        <button type="submit">Рассчитать</button>
    </form>

    <?php if ($z !== null): ?>
        <div class="result">
            <b>Результат:</b> z = <?= $z ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
