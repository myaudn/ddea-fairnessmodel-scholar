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
    applicant_name, attendance, study_hours, internet_access, travel_time,
    parent_education, school_type, extra_activities,
    study_method, math_score, english_score, science_score,
    result
) VALUES (
    ?, ?, ?, ?, ?,
    ?, ?, ?,
    ?, ?, ?, ?,
    ?
)
");

$stmt->execute([
$_POST['applicant_name'],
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
<body>
    <div style="width: 60%; margin: 32px auto; padding: 12px; background-color: #244B61;">
        <span style="font-weight: 600; color: #FCFBF0; border-radius: 8px;"><?php echo nl2br(htmlspecialchars($result)); ?></span>
    </div>
</body>
</html>