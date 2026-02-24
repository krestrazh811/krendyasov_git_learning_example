<?php
$value = $_POST['value'] ?? '';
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
            <button type="submit">Перевести в $</button>
        </p>
    </form>
    <?php if (! empty($value)) { ?>
        <p><?= $value ?>₽ = <?= round($value / 75.3, 2) ?>$</p>
    <?php } ?>
</body>
</html>