<?php
include 'includes/header.php';


function formatName($name) {
return ucwords(strtolower(trim($name)));
}


function validateEmail($email) {
return filter_var($email, FILTER_VALIDATE_EMAIL);
}


function cleanSkills($string) {
$skills = explode(',', $string);
return array_map('trim', $skills);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
try {
$name = formatName($_POST['name']);
$email = $_POST['email'];
$skillsString = $_POST['skills'];


if (empty($name) || empty($email) || empty($skillsString)) {
throw new Exception('All fields are required');
}


if (!validateEmail($email)) {
throw new Exception('Invalid email format');
}


$skillsArray = cleanSkills($skillsString);
$skills = implode('|', $skillsArray);


$data = "$name,$email,$skills\n";


if (!file_put_contents('students.txt', $data, FILE_APPEND)) {
throw new Exception('Failed to save student data');
}


echo "<p style='color:green;'>Student added successfully!</p>";
} catch (Exception $e) {
echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
}
?>


<form method="post">
Name: <input type="text" name="name"><br><br>
Email: <input type="text" name="email"><br><br>
Skills (comma-separated): <input type="text" name="skills"><br><br>
<button type="submit">Add Student</button>
</form>


<?php include 'includes/footer.php'; ?>