<?php
include 'includes/header.php';


if (file_exists('students.txt')) {
$lines = file('students.txt');


foreach ($lines as $line) {
list($name, $email, $skills) = explode(',', trim($line));
$skillsArray = explode('|', $skills);


echo "<h3>$name</h3>";
echo "Email: $email<br>";
echo "Skills: <ul>";
foreach ($skillsArray as $skill) {
echo "<li>$skill</li>";
}
echo "</ul><hr>";
}
} else {
echo "No student data found.";
}


include 'includes/footer.php';
?>