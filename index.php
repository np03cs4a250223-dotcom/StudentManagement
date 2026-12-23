<?php
require_once 'connect1.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['movieID'];
    $email = $_POST['title'];
    $course = $_POST['rating'];

    $sql = "INSERT INTO exam_movie (movieID, title, rating)
            VALUES (:movieID, :title, :rating)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':movieID' => $movieID,
        ':title' => $title,
        ':rating' => $rating
    ]);

    echo "Movie Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Movies</h1>

    <form method = "POST">

        <label>Title:</label>
        <input type = "text" name = "title">

        <br><br>

        <label>Rating:</label>
        <select name = "course">
            <option>RRR</option>
            <option>Cinderella</option>
            <option>Gangubai</option>
            <option>Singham</option>
            <option>MunaMadan</option>
        </select>

        <br><br>

        <button type = "submit">Submit</button>
    </form>

    <h2>Movie Card</h2>

    <div class = "Card">
        <h3>RRR</h3>
        <p>Title:RRR</p>
        <p>Rating:5</p>
        <button>view details</button>
    </div>

</html>
</body>


