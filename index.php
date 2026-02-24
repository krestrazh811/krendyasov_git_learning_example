<?php
$value = $_POST['value'] ?? '';
$usdRate = 76.75;
$euroRate = 90.28;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
</head>
<body>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Converter</title>
    <form action="index.php" method="post">
        <label for="">Введите сумму в рублях</label>
        <p>
            <input type="number" name="value">
            <button type="submit">Перевести в $ и €</button>
        </p>
    </form>
    <?php if (! empty($value)) { ?>
        <p><?= $value ?>₽ = <?= round($value / $usdRate, 3) ?>$</p>
        <p><?= $value ?>₽ = <?= round($value / $euroRate, 3) ?>€</p>
    <?php } ?>
</body>
</html>