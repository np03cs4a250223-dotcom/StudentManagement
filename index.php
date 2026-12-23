<?php
require_once 'connect1.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students (name, email, course)
            VALUES (:name, :email, :course)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':course' => $course
    ]);

    echo "Student Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Registration</h1>

    <form method = "POST">

        <label>Name:</label>
        <input type = "Name" name = "name">

        <br><br>a

        <label>Email:</label>
        <input type = "Email" name = "email">

        <br><br>
        
        <label>Gender:</label>
        <select name = "gender">
            <option>Female</option>
            <option>Male</option>
        </select>

        <br><br>

        <label>Course:</label>
        <select name = "course">
            <option>Java</option>
            <option>Maths</option>
            <option>Python</option>
        </select>

        <br><br>

        <lable>Phone number:</lable>
        <input type = "tel" name = "phone">

        <br><br>

        <button type = "submit">Submit</button>
    </form>

    <h2>Student Card</h2>

    <div class = "Card">
        <h3>Monalisa</h3>
        <p>Email:blahh</p>
        <p>Course:blahh</p>
        <button>view details</button>
    </div>

    <h2>Student Table</h2>

    <table>

        <tr>
            <td>1</td>
            <td>Lisa</td>
            <td>Lisa123@gmail.com</td>
            <td>Python</td>
        </tr>

        <tr>
            <td>2</td>
            <td>Ram</td>
            <td>Ram08@gmail.com</td>
            <td>Java</td>
        </tr>

</body>
</html>


