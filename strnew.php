<?php

$rows = 7;
$cols = 8;
$array = [];

for ($i = 0; $i < $rows; $i++) {
    for ($j = 0; $j < $cols; $j++) {
        $array[$i][$j] = rand(1, 99);
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Двухмерный массив 7×8</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f8;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            border-collapse: collapse;
            margin: 20px auto;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px 15px;
            text-align: center;
            font-size: 18px;
        }

        th {
            background: #3498db;
            color: white;
        }

        .odd {
            background: #fce4ec;
            color: #c2185b;
            font-weight: bold;
        }

        .result-box {
            width: 400px;
            margin: 25px auto;
            padding: 15px;
            background: white;
            border-radius: 6px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            font-size: 18px;
            line-height: 1.6;
        }

        .result-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
    </style>

</head>
<body>

<h1>Двухмерный массив 7×8<br>и количество нечётных элементов в столбцах</h1>


<table>
    <tr>
        <?php for ($c = 0; $c < $cols; $c++): ?>
            <th>Столбец <?= $c + 1 ?></th>
        <?php endfor; ?>
    </tr>

    <?php for ($i = 0; $i < $rows; $i++): ?>
        <tr>
            <?php for ($j = 0; $j < $cols; $j++): ?>
                <td class="<?= ($array[$i][$j] % 2 != 0) ? 'odd' : '' ?>">
                    <?= $array[$i][$j] ?>
                </td>
            <?php endfor; ?>
        </tr>
    <?php endfor; ?>
</table>

<div class="result-box">
    <div class="result-title">Количество нечётных значений в каждом столбце:</div>

    <?php
    for ($col = 0; $col < $cols; $col++) {
        $count = 0;
        for ($row = 0; $row < $rows; $row++) {
            if ($array[$row][$col] % 2 != 0) {
                $count++;
            }
        }
        echo "<b>Столбец " . ($col + 1) . ":</b> $count<br>";
    }
    ?>
</div>

</body>
</html>
