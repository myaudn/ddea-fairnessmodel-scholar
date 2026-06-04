<?php
require_once __DIR__ . '/database.php';

$result = $db->query("SELECT * FROM prediction_logs ORDER BY timestamp");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Special+Gothic+Expanded+One&display=swap" rel="stylesheet">
</head>
<body style="overflow: hidden; min-height: 100svh; display: grid; grid-template-columns: 5% 85% 10%">
    <div style="border-right: 2px solid #244B61"></div>
    <div>
    <table style="border-spacing: 16px;">
    <tr>
        <th>User ID</th>
        <th>Applicant Name</th>
        <th>Attendance</th>
        <th>Study Hours</th>
        <th>Internet Access</th>
        <th>Math Score</th>
        <th>English Score</th>
        <th>Science Score</th>
        <th>Result</th>
    </tr>

    <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)) : ?>
    <tr>
        <td><?=$row['id']?></td>
        <td><?=$row['applicant_name']?></td>
        <td><?=$row['attendance']?></td>
        <td><?=$row['study_hours']?></td>
        <td><?=$row['internet_access']?></td>
        <td><?=$row['math_score']?></td>
        <td><?=$row['english_score']?></td>
        <td><?=$row['science_score']?></td>
        <td><?=$row['result']?></td>
    </tr>
    <?php endwhile; ?>

    </table>
    </div>
    <div style="background-color: #244B61; border-radius: 32px 0 0 32px;"></div>
</body>
</html>
