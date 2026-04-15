<!DOCTYPE html>
<html>
<head>
    <title>Feedback Submitted</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="header">
    <h1>Student Feedback Management System</h1>
</div>
<div class="main">
<?php
$student_name = $_POST['student_name'];
$roll_number = $_POST['roll_number'];
$subject = $_POST['subject'];
$rating = $_POST['rating'];
$comments = $_POST['comments'];
$date = date("d-m-Y");
$xml_file = "feedbacks.xml";
if (file_exists($xml_file)) {
    $xml = simplexml_load_file($xml_file);
} else {
    $xml = new SimpleXMLElement('<feedbacks></feedbacks>');
}
$new_feedback = $xml->addChild('feedback');
$new_feedback->addChild('student_name', $student_name);
$new_feedback->addChild('roll_number', $roll_number);
$new_feedback->addChild('subject', $subject);
$new_feedback->addChild('rating', $rating);
$new_feedback->addChild('comments', $comments);
$new_feedback->addChild('date', $date);
$xml->asXML($xml_file);
echo '<div class="success">';
echo '<h2>Feedback Submitted Successfully!</h2>';
echo '<p><b>Name:</b>'. $student_name.'</p>';
echo '<p><b>Roll Number:</b>'.$roll_number.'</p>';
echo '<p><b>Subject:</b>'.$subject.'</p>';
echo '<p><b>Rating:</b>'.$rating.'/ 5</p>';
echo '<p><b>Comments:</b>'.$comments.'</p>';
echo '</div>';
?>
    <br>
    <a href="feedback_form.html"><button class="btn">Submit Another Feedback</button></a>
    <a href="view_feedback.php"><button class="btn">View All Feedbacks</button></a>
    <a href="index.html"><button class="btn">Go to Home</button></a>
</div>
<div class="footer">
    <p>Student Feedback System</p>
</div>
</body>
</html>