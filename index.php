<?php
require_once 'connect.php';

// INSERT exam_players
if (isset($_POST['add'])) {

    $player_name = $_POST['player_name'];
    $age = $_POST['age'];
    $city_id = $_POST['city_id'];

    $sql = "INSERT INTO exam_players (player_name, age, city_id)
            VALUES (:player_name, :age, :city_id)";

    $stmt = $conn->prepare($sql);

// execute with values
$stmt->execute([
    ':title' => $title,
    ':rating' => $rating
]);

header("Location: index.php");
exit;
}

// UPDATE MOVIE
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $title = $_POST['title'];
    $rating = $_POST['rating'];

    $sql = "UPDATE exam_players
            SET player_name = :player_name, age = :age
            WHERE city_id = :city_id";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':player_name' => $player_name,
        ':age' => $age,
        ':city_id' => $city_id
    ]);

    header("Location: index.php");
    exit;
}


// DISPLAY ALL MOVIES
$sql = "SELECT * FROM exam_players";

$stmt = $conn->query($sql);

$players = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <link rel = "stylesheet" href = "style.css">
</head>

<body>

<h1>Players</h1>

<!-- ADD FORM -->

<form method="POST">

    <form action="/action_page.php">
    <label>Player_name:</label>
    <input type="value" name="Player_name" required>
     <br><br>
     <label>Age:</label>
    <input type="value" name="Age" required>
    <br><br>
    <label>City_id:</label>
    <input type="value" name="City_id" required>
     <br><br>
  <input type="submit" value="Submit">

</form>

<h2>HTML TABLE</h2>

<table>
  <tr>
    <th>player_name</th>
    <th>age</th>
    <th>city_name</th>
  </tr>
  <tr>
    <td>Mona</td>
    <td>10</td>
    <td>Kathmandu</td>
  </tr>
  <tr>
     <td>Lisa</td>
    <td>12</td>
    <td>Pokhara</td>
  </tr>
  <tr>
    <td>Monalisa</td>
    <td>14</td>
    <td>Chitwan</td>
  </tr>
  <tr>
    <td>Alisha</td>
    <td>16</td>
    <td>Dharan</td>
  </tr>
  <tr>
    <td>Elvisha</td>
    <td>18</td>
    <td>Butwal</td>
  </tr>
</table>

        <!-- UPDATE FORM -->
        <form method="POST">

            <input type="hidden" name="id"
                   value="<?= htmlspecialchars((string)$players['player_name']) ?>">

            <input type="text" name="title"
                   value="<?= htmlspecialchars($players['city_name']) ?>"
                   required>

            <select name="age">

                <?php for ($i = 1; $i <= 5; $i++): ?>

                    <option value="<?= $i ?>"
                        <?= ($players['age'] == $i) ? 'selected' : '' ?>>
                        <?= $i ?>
                    </option>

                <?php endfor; ?>

            </select>

            <button type="submit" name="update">Update</button>

        </form>

    </div>

</div>

</body>
</html>
