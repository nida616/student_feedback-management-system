<!DOCTYPE html>
<html>
<head>
    <title>View All Feedbacks</title>

    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
<div class="header">
    <h1>Student Feedback Management System</h1>
</div>
<div class="main">
    <h2>All Submitted Feedbacks</h2>
<?php
$xml_file = "feedbacks.xml";

if (file_exists($xml_file)) {
    $xml = simplexml_load_file($xml_file);
    $count = count($xml->feedback);

    if ($count == 0) {
        echo "<p>No feedbacks submitted yet.</p>";
    } else {
        echo "<p>Total Feedbacks:<b>".$count."</b></p>";
        echo '<table>';
        echo '<tr>';
        echo '<th>No.</th>';
        echo '<th>Student Name</th>';
        echo '<th>Roll Number</th>';
        echo '<th>Subject</th>';
        echo '<th>Rating</th>';
        echo '<th>Comments</th>';
        echo '<th>Date</th>';
        echo '</tr>';
        $i = 1;

        foreach ($xml->feedback as $feedback) {
            echo '<tr>';
            echo '<td>'.$i.'</td>';
            echo '<td>'.$feedback->student_name.'</td>';
            echo '<td>'.$feedback->roll_number.'</td>';
            echo '<td>'.$feedback->subject.'</td>';
            echo '<td>'.$feedback->rating.'/5</td>';
            echo '<td>'.$feedback->comments.'</td>';
            echo '<td>'.$feedback->date.'</td>';
            echo '</tr>';
            $i++;
        }

        echo '</table>';
    }
} else {
    echo "<p>No feedbacks submitted yet. Please submit feedback first.</p>";
}
?>

    <br>
    <a href="feedback_form.html"><button class="btn">Submit New Feedback</button></a>
    <a href="index.html"><button class="btn">Go to Home</button></a>
</div>
<div class="footer">
    <p>Student Feedback System</p>
</div>
</body>
</html>