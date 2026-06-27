<?php
session_start();
include('includes/dbconnection.php'); // PDO connection $dbh

// Handle form submission
if (isset($_POST['upload_lecture'])) {
    $class_id = $_POST['class_id'] ?? '';
    $subject_name = $_POST['subject_name'] ?? '';
    $chapter_name = $_POST['chapter_name'] ?? '';
    $video_url = $_POST['video_url'] ?? '';

    if (empty($class_id) || empty($subject_name) || empty($chapter_name) || empty($video_url)) {
        echo "<script>alert('All fields are required!');</script>";
    } else {
        $sql = "INSERT INTO tbllectures (class_id, subject_name, chapter_name, video_url)
                VALUES (:class_id, :subject_name, :chapter_name, :video_url)";
        $stmt = $dbh->prepare($sql);
        $stmt->bindParam(':class_id', $class_id);
        $stmt->bindParam(':subject_name', $subject_name);
        $stmt->bindParam(':chapter_name', $chapter_name);
        $stmt->bindParam(':video_url', $video_url);

        if ($stmt->execute()) {
            echo "<script>alert('Lecture uploaded successfully!'); window.location='admin-upload-lecture.php';</script>";
        } else {
            echo "<script>alert('Failed to upload lecture. Try again.');</script>";
        }
    }
}

// Fetch classes for the dropdown
$classes = $dbh->query("SELECT id, class_id FROM classes")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Upload Lecture</h2>
<form method="post" action="" enctype="multipart/form-data">
    <label for="class_id">Select Class:</label>
    <select name="class_id" id="class_id" required>
        <option value="">--Select Class--</option>
        <?php foreach($classes as $class): ?>
            <option value="<?= $class['id'] ?>"><?= htmlspecialchars($class['class_id']) ?></option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <label for="subject_name">Subject Name:</label>
    <input type="text" name="subject_name" id="subject_name" required>
    <br><br>

    <label for="chapter_name">Chapter Name:</label>
    <input type="text" name="chapter_name" id="chapter_name" required>
    <br><br>

    <label for="video_url">Video URL:</label>
    <input type="url" name="video_url" id="video_url" required>
    <br><br>

    <input type="submit" name="upload_lecture" value="Upload Lecture">
</form>
