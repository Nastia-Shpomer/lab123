<?php
$result = "";
$m = "";
$n = "";

if (isset($_POST['calc'])) {
    $m = (int)$_POST['m'];
    $n = (int)$_POST['n'];

    if ($m > $n) {
        $temp = $m;
        $m = $n;
        $n = $temp;
    }

    $product = 1;
    $i = $m;

    while ($i <= $n) {
        if ($i % 2 == 0) {
            $product *= ($i * $i);
        }
        $i++;
    }

    $result = "Произведение квадратов чётных чисел = <b>$product</b>";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Произведение квадратов чётных чисел</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 520px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }

        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            font-size: 17px;
            border: none;
            border-radius: 6px;
            background: #4CAF50;
            color: white;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #45a049;
        }

        .result {
            margin-top: 25px;
            padding: 15px;
            background: #e8ffe8;
            border-left: 5px solid #3cb371;
            border-radius: 6px;
            font-size: 18px;
        }
    </style>

</head>
<body>

<div class="container">
    <h2>Произведение квадратов чётных чисел</h2>

    <form method="post">
        <label>Введите m:</label>
        <input type="number" name="m" required value="<?= htmlspecialchars($m) ?>">

        <label>Введите n:</label>
        <input type="number" name="n" required value="<?= htmlspecialchars($n) ?>">

        <button type="submit" name="calc">Вычислить</button>
    </form>

    <?php if ($result): ?>
        <div class="result"><?= $result ?></div>
    <?php endif; ?>
</div>

</body>
</html>
