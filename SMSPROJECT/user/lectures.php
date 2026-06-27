<?php
include('includes/dbconnection.php');

$class = $_GET['class'] ?? '10th'; // default class

$sql = "SELECT * FROM tbllectures WHERE class_name = :class";
$query = $dbh->prepare($sql);
$query->bindParam(':class', $class, PDO::PARAM_STR);
$query->execute();
$lectures = $query->fetchAll(PDO::FETCH_OBJ);
?>

<h2><?php echo $class; ?> Class Lectures</h2>

<?php foreach ($lectures as $lec): ?>
    <div style="border:1px solid #ccc; padding:10px; margin:10px;">
        <h3><?php echo $lec->subject_name . " - " . $lec->chapter_name; ?></h3>
        <iframe width="560" height="315" 
            src="<?php echo $lec->video_url; ?>" 
            frameborder="0" allowfullscreen>
        </iframe>
    </div>
<?php endforeach; ?>
