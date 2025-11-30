<?php
require_once "matrixlib.php";

$n = $m = null;
$A = [];
$minCol = null;
$sumNeg = null;
$generated = false;

if (!empty($_POST['n']) && !empty($_POST['m'])) {
    $n = intval($_POST['n']);
    $m = intval($_POST['m']);

    $A = buildMatrix($n, $m);
    $minCol = columnWithMinAbsSum($A);

    $vector = [];
    for ($i = 1; $i <= $n; $i++) {
        $vector[] = $A[$i][$minCol];
    }

    $sumNeg = sumSquaresOfNegatives($vector);
    $generated = true;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вычисление матрицы</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .container {
            width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.2);
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="number"] {
            padding: 8px;
            font-size: 16px;
            width: 80px;
            margin-right: 10px;
            border-radius: 6px;
            border: 1px solid #aaa;
        }

        button {
            padding: 10px 20px;
            font-size: 16px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #004999;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #888;
            padding: 8px;
            text-align: center;
        }

        th {
            background: #e0e0e0;
        }

        .highlight {
            background: #fffd9e;
        }

        .result-block {
            margin-top: 20px;
            padding: 15px;
            background: #eef7ff;
            border-left: 4px solid #3388ff;
            border-radius: 6px;
            font-size: 18px;
        }
    </style>

</head>
<body>

<div class="container">
    <h1>Генерация матрицы по формуле</h1>

    <form method="POST">
        <label>n: <input type="number" name="n" required></label>
        <label>m: <input type="number" name="m" required></label>
        <button type="submit">Построить матрицу</button>
    </form>

    <?php if ($generated): ?>

        <h2>Матрица A (<?php echo $n . "×" . $m; ?>)</h2>

        <table>
            <?php for ($i = 1; $i <= $n; $i++): ?>
                <tr>
                    <?php for ($j = 1; $j <= $m; $j++): ?>
                        <td class="<?php echo ($j == $minCol ? 'highlight' : ''); ?>">
                            <?php printf("%.4f", $A[$i][$j]); ?>
                        </td>
                    <?php endfor; ?>
                </tr>
            <?php endfor; ?>
        </table>

        <div class="result-block">
            <strong>Столбец с минимальной суммой модулей элементов:</strong> <?php echo $minCol; ?><br>
            <strong>Сумма квадратов отрицательных элементов этого столбца:</strong> <?php echo $sumNeg; ?>
        </div>

    <?php endif; ?>

</div>

</body>
</html>