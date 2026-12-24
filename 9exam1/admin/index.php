<?php

$config = require $_SERVER['DOCUMENT_ROOT'] . '/9exam1/config.php';

$db = $config['db'];

$conn = new mysqli(
    $db['host'],
    $db['user'],
    $db['pass'],
    $db['name']
);

if ($conn->connect_error) {
    die('Database connection failed');
}

$conn->set_charset($db['charset']);

$result = $conn->query("SELECT * FROM exam_orders");

if (!$result) {
    die('Query Error: ' . htmlspecialchars($conn->error));
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>اطلاعات سفارش‌ها</title>
    <style>
        body {
            font-family: Tahoma, sans-serif;
            padding: 20px;
            direction: rtl;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #eee;
        }
    </style>
</head>
<body>

<h2>اطلاعات جدول exam_orders</h2>

<table>
    <tr>
        <?php
        while ($field = $result->fetch_field()) {
            echo '<th>' . htmlspecialchars($field->name) . '</th>';
        }
        ?>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <?php foreach ($row as $value): ?>
                <td><?= htmlspecialchars((string)$value) ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>