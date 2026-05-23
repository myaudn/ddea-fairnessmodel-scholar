<?php
require_once __DIR__ . '/database.php';

$result = $db->query("SELECT * FROM prediction_logs ORDER BY timestamp DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
    <tr>
        <th>Time</th>
        <th>Result</th>
        <th>Internet</th>
        <th>Study Hours</th>
        <th>Attendance</th>
    </tr>

    <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    } ?>

    </table>
</body>
</html>
