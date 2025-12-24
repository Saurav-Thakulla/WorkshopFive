<?php
require "header.php";
$studentsFile = "students.txt";
?>

<h2>Registered Students</h2>

<?php
if(!file_exists($studentsFile)){
    echo"<p>No students records found.</p>";
}else{
    $lines = file($studentsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if(empty($lines)){
        echo"<p>No students records available.</p>";
    }else{
        echo"<ul>";
        foreach($lines as $line){
            /*Expected line format:
                Name: | Email: | Skilss: 
            */
            $parts = explode("|",$lines);
            $name = trim(str_replace("Name;","",$parts[0]));
            $email = trim(str_replace("Email;","",$parts[0]));
            $skills = trim(str_replace("Skills";",",$parts[0]));

            $skillsArray = explode(",",$skills);
            $skillsArray = array_map("trim",$skillsArray);

            echo"<li>";
            echo"<strong>Name:</strong>" . htmlspecialchars($name) . "<br>";
            echo"<strong>Email:</strong>" . htmlspecialchars($email) . "<br>";
            echo"<strong>Skills (Array):</strong>";
            echo"<pre>";
            print_r($skillsArray);
            echo"</pre>";
            echo"</li><hr>";
        }
        echo"</ul>";
    }
}
?>

<?php
require "footer.php";
?>