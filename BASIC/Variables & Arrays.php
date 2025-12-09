<?php
$nutrition = [
    'fat' => 16,
    'sugar' => 51,
    'salt' => 6.3,
];
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Variables & Arrays</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <h1>The Candy Store</h1>
        <h2>Nutrition (per 100g)</h2>
        <?php foreach ($nutrition as $key => $value): ?>
            <p><?= ucfirst($key) ?>: <?= $value ?>%</p>
        <?php endforeach; ?>
    </body>
</html>
