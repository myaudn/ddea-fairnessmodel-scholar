<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DDEA Scholarship Form</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Special+Gothic+Expanded+One&display=swap" rel="stylesheet">
</head>
<body style="overflow: hidden; min-height: 100svh; display: grid; grid-template-columns: 5% 85% 10%">
    <div style="border-right: 2px solid #244B61"></div>
    <div style="margin: 32px;">
        <div class="special-gothic-expanded-one-regular" style="font-weight: 700; font-size: 32px;"><a href="index.php"><</a> RECOMMENDATION FORM</div>
        <form action="predict.php" method="POST" class="montserrat-600" autocomplete="off">
            <div>
            <label>Full Name</label>
            <input type="text" name="applicant_name" required><br><br>
            <label>Gender</label><br>
            <select name="gender" id="">
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="others">Others</option>
            </select><br><br>
            <label>Age</label><br>
            <input type="number" name="age" required><br><br>
            <label>Attendance Percentage</label><br>
            <input type="number" name="attendance_percentage" required><br><br>
            <label>Average daily study hours</label><br>
            <input type="number" name="study_hours" required><br><br>
            </div>
            <div>
            <label>Internet Access</label><br>
            <select name="internet_access" id="">
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select><br><br>
            <label>Time Took to Go to School</label><br>
            <select name="travel_time" id="">
                <option value="1">Under 15 min</option>
                <option value="2">15-30 min</option>
                <option value="3">30-60 min</option>
                <option value="4">More than 60 min</option>
            </select><br><br>
            <label>Parent Education</label><br>
            <select name="parent_education" id="">
                <option value="1">No formal</option>
                <option value="2">Graduate</option>
                <option value="3">Post graduate</option>
                <option value="4">High school</option>
                <option value="5">Diploma</option>
            </select><br><br>
            <label>School Type</label><br>
            <select name="school_type" id="">
                <option value="1">Private</option>
                <option value="0">Public</option>
            </select><br><br>
            <label>Joining Extracurricular?</label><br>
            <select name="extra_activities" id="">
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select><br><br>
            <label>Study Method</label><br>
            <select name="study_method" id="">
                <option value="1">Group study</option>
                <option value="2">Online videos</option>
                <option value="3">Notes</option>
                <option value="4">Textbook</option>
                <option value="5">Mixed</option>
            </select><br><br>
            </div>
            <div>
            <label>Math Score</label><br>
            <input type="number" name="math_score" id="" required><br><br>
            <label>English Score</label><br>
            <input type="number" name="english_score" id="" required><br><br>
            <label>Science Score</label><br>
            <input type="number" name="science_score" id="" required><br><br>

            <button type="submit">Predict</button>
            </div>
            <div></div>
        </form>
    </div>
    <div style="background-color: #244B61; border-radius: 32px 0 0 32px;"></div>
</body>
</html>