<?php
$db = new PDO('sqlite:' . __DIR__ . '/app.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("
CREATE TABLE IF NOT EXISTS prediction_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    applicant_name TEXT,
    gender TEXT,
    age REAL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    attendance REAL,
    study_hours REAL,
    internet_access INTEGER,
    travel_time REAL,
    parent_education REAL,
    school_type INTEGER,
    extra_activities INTEGER,
    study_method INTEGER,
    math_score REAL,
    english_score REAL,
    science_score REAL,
    result TEXT
);
");
?>