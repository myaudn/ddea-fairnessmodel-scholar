<?php
require_once __DIR__ . '/database.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

chdir(__DIR__);

$fields = [
    'attendance_percentage',
    'study_hours',
    'internet_access',
    'travel_time',
    'parent_education',
    'school_type',
    'extra_activities',
    'study_method',
    'math_score',
    'english_score',
    'science_score',
];

$missing = [];
$args = [];
foreach ($fields as $field) {
    if (!isset($_POST[$field]) || $_POST[$field] === '') {
        $missing[] = $field;
        continue;
    }
    $args[] = escapeshellarg($_POST[$field]);
}

if (!empty($missing)) {
    echo 'Missing input: ' . implode(', ', $missing);
    exit;
}

putenv("PYTHONPATH=C:\\Users\\User\\AppData\\Roaming\\Python\\Python314\\site-packages");

$python = escapeshellarg('D:\\Program Files\\Python314\\python.exe');
$script = escapeshellarg(__DIR__ . DIRECTORY_SEPARATOR . 'model.py');
$command = "$python $script " . implode(' ', $args) . ' 2>&1';
$result = shell_exec($command);

$stmt = $db->prepare("
INSERT INTO prediction_logs (
    applicant_name, gender, age, attendance, study_hours, internet_access, travel_time,
    parent_education, school_type, extra_activities,
    study_method, math_score, english_score, science_score,
    result
) VALUES (
    ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?,
    ?, ?, ?, ?,
    ?
)
");

$stmt->execute([
$_POST['applicant_name'],
$_POST['gender'],
$_POST['age'],
$_POST['attendance_percentage'],
$_POST['study_hours'],
$_POST['internet_access'],
$_POST['travel_time'],
$_POST['parent_education'],
$_POST['school_type'],
$_POST['extra_activities'],
$_POST['study_method'],
$_POST['math_score'],
$_POST['english_score'],
$_POST['science_score'],
$result
]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="overflow: hidden; min-height: 100svh; display: grid; grid-template-columns: 5% 85% 10%">
    <div style="border-right: 2px solid #244B61"></div>
    <div style="width: 60%; margin: 32px auto; padding: 12px;" class="montserrat-400">
        <?php if (trim($result) == 'Not Eligible') : ?>
            <span>We appreciate your trial on this scholarship recommendation, but </span><br>
            <span>Unfortunately, you are more likely <span style="font-weight: 700;">NOT ELIGIBLE</span> for this scholarship registration.</span>
        <?php elseif (trim($result) == 'Eligible') : ?>
            <span>We are thankful for your trial on this scholarship recommendation, and </span><br>
            <span>We are glad to inform you that you are more likely <span style="font-weight: 700;">ELIGIBLE</span> for this scholarship registration.</span>
        <?php endif; ?>
        <br><br>
        <span>However, this result is just a prediction and would not be 100% correct. Other factors such as total applicant and acceptance rate may affect the eligibility status at the actual scholarship registration.</span>
        <br><br>
        <a href="index.php" style="text-decoration: underline;">Back to home</a>
    </div>
    <div style="background-color: #244B61; border-radius: 32px 0 0 32px;"></div>
</body>
</html>