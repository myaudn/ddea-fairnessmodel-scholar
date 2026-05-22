<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="width: 60%; margin: 32px auto; padding: 12px; background-color: #244B61; border-radius: 8px;">
        <form action="predict.php" method="POST">
            <div>
            <label for="attendance_percentage">Persentase Kehadiran:</label><br>
            <input type="number" name="attendance_percentage" placeholder="kehadiran dalam %"><br><br>
            <label for="study_hours">Rata-rata jam belajar harian</label><br>
            <input type="number" name="study_hours"><br><br>
            <label for="internet_access">Akses Internet</label><br>
            <select name="internet_access" id="">
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select><br><br>
            <label for="travel_time">Jarak tempuh ke sekolah</label><br>
            <select name="travel_time" id="">
                <option value="1">Under 15 min</option>
                <option value="2">15-30 min</option>
                <option value="3">30-60 min</option>
                <option value="4">More than 60 min</option>
            </select><br><br>
            <label for="parent_education">Pendidikan orang tua</label><br>
            <select name="parent_education" id="">
                <option value="1">No formal</option>
                <option value="2">Graduate</option>
                <option value="3">Post graduate</option>
                <option value="4">High school</option>
                <option value="5">Diploma</option>
            </select><br><br>
            <label for="school_type">Jenis sekolah</label><br>
            <select name="school_type" id="">
                <option value="1">Private</option>
                <option value="0">Public</option>
            </select><br><br>
            <label for="extra_activities">Mengikuti Eskul?</label><br>
            <select name="extra_activities" id="">
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
            </div>
            <div>
            <label for="study_method">Metode Belajar</label><br>
            <select name="study_method" id="">
                <option value="1">Group study</option>
                <option value="2">Online videos</option>
                <option value="3">Notes</option>
                <option value="4">Textbook</option>
                <option value="5">Mixed</option>
            </select><br><br>
            <label for="math_score">Nilai Matematika</label><br>
            <input type="number" name="math_score" id=""><br><br>
            <label for="english_score">Nilai Bahasa Inggris</label><br>
            <input type="number" name="english_score" id=""><br><br>
            <label for="science_score">Nilai IPA</label><br>
            <input type="number" name="science_score" id=""><br><br>

            <button type="submit">Predict</button>
            </div>
        </form>
    </div>
</body>
</html>