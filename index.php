<?php
$value = $_POST['value'] ?? '';
$usdRate = 76.75;
$euroRate = 90.28;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Converter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <form action="index.php" method="post">
        <label for="value">Введите сумму в рублях</label>
        <p>
            <input type="number" name="value" id="value">
            <button type="submit">Перевести в $ и €</button>
        </p>
    </form>
    <?php if (! empty($value)) { ?>
        <p><?= $value ?>₽ = <?= round($value / $usdRate, 3) ?>$</p>
        <p><?= $value ?>₽ = <?= round($value / $euroRate, 3) ?>€</p>
    <?php } ?>
</body>
</html>