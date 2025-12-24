<?php
require "header.php";

$errors = [];
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        if (!isset($_FILES["portfolio"]) || $_FILES["portfolio"]["error"] !== 0) {
            throw new Exception("No file uploaded or upload error occurred.");
        }

        $file = $_FILES["portfolio"];

        $fileName = $file["name"];
        $fileSize = $file["size"];
        $fileTmp  = $file["tmp_name"];

        $allowedExtensions = ["pdf", "jpg", "jpeg", "png"];

        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedExtensions)) {
            throw new Exception("Invalid file type. Only PDF, JPG, PNG allowed.");
        }

        if ($fileSize > 2 * 1024 * 1024) {
            throw new Exception("File size exceeds 2MB limit.");
        }

        $uploadDir = "uploads/";

        if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
            throw new Exception("Upload directory does not exist or is not writable.");
        }

        $newFileName = "portfolio_" . time() . "." . $fileExt;
        $destination = $uploadDir . $newFileName;

        if (!move_uploaded_file($fileTmp, $destination)) {
            throw new Exception("Failed to move uploaded file.");
        }

        $successMessage = "File uploaded successfully as $newFileName";

    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
}
?>

<h2>Upload Portfolio File</h2>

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

<form method="post" enctype="multipart/form-data">
    <label>Select Portfolio File:</label><br><br>
    <input type="file" name="portfolio" required><br><br>
    <button type="submit">Upload File</button>
</form>

<?php
require "footer.php";
?>
