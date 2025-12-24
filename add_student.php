<?php
require "header.php";

$name = $email = $skills = "";
$errors = [];
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $name   = trim($_POST["name"]);
        $email  = trim($_POST["email"]);
        $skills = trim($_POST["skills"]);

        if (empty($name)) {
            $errors[] = "Name is required.";
        }
        if (empty($email)) {
            $errors[] = "A valid email is required.";
        }
        if (empty($skills)) {
            $errors[] = "Skills are required.";
        }

        if (empty($errors)) {
            $skillsArray = explode(",", $skills);
            $skillsArray = array_map("trim", $skillsArray);

            $studentArray = "Name:$name | Email:$email | Skills:" .
                            implode(", ", $skillsArray) . PHP_EOL;

            if (!file_put_contents("students.txt", $studentArray, FILE_APPEND)) {
                throw new Exception("Failed to write file.");
            }

            $successMessage = "Student information saved successfully!";
            $name = $email = $skills = "";
        }
    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
}
?>

<h2>Add Student Info</h2>

<?php
if (!empty($errors)) {
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li style='color:red;'>$error</li>";
    }
    echo "</ul>";
}
if ($successMessage) {
    echo "<p style='color:green;'>$successMessage</p>";
}
?>

<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>"><br><br>

    <label>Email:</label><br>
    <input type="text" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>

    <label>Skills:</label><br>
    <input type="text" name="skills" value="<?= htmlspecialchars($skills) ?>"><br><br>

    <button type="submit">Save Student</button>
</form>

<?php require "footer.php"; ?>
