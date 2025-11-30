<?php
$result = "";
$avg = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Получение массива из строки
    $input = trim($_POST["numbers"]);
    $arr = array_map("intval", explode(",", $input));

    if (count($arr) !== 11) {
        $result = "<span style='color:red;'>Ошибка: должно быть ровно 11 чисел.</span>";
    } else {
        $sum = array_sum($arr);
        $avg = $sum / count($arr);

        $count = 0;
        foreach ($arr as $v) {
            if (abs($v) > $avg) {
                $count++;
            }
        }

        $result = "
            <div class='result'>
                Среднее арифметическое: <b>$avg</b><br>
                Количество элементов, |x| > avg: <b>$count</b>
            </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обработка массива из 11 элементов</title>

    <style>
        body {
            background: #f0f2f5;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            background: white;
            margin: 50px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        textarea {
            width: 100%;
            height: 80px;
            border-radius: 8px;
            border: 1px solid #999;
            padding: 10px;
            font-size: 16px;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            background: #4CAF50;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 18px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #45a049;
        }

        .result {
            background: #e8f5e9;
            border-left: 5px solid #4CAF50;
            padding: 15px;
            margin-top: 20px;
            border-radius: 6px;
            font-size: 17px;
        }
    </style>

</head>
<body>

<div class="container">
    <h2>Обработка массива из 11 целых чисел</h2>

    <form method="post">
        <label>Введите 11 чисел через запятую:</label>
        <textarea name="numbers" placeholder="Например: 5, -12, 3, 8, -7, 14, -2, 9, 1, -4, 6"><?php
            if (!empty($_POST["numbers"])) echo htmlspecialchars($_POST["numbers"]);
            ?></textarea>

        <button type="submit">Вычислить</button>
    </form>

    <?php
    if ($result) echo $result;
    ?>
</div>

</body>
</html>