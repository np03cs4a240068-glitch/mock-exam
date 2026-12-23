<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST["delete"])) {
    $stmt = $conn->prepare("DELETE FROM exam_movies WHERE Movieid=?");
    $stmt->bind_param("i", $_POST["delete"]);
  } elseif (!empty($_POST["id"])) {
    $stmt = $conn->prepare("UPDATE exam_movies SET movieID=?, Title=?, Rating=? WHERE Movieid=?");
    $stmt->bind_param("sisi", $_POST["Movie id"], $_POST["Title"], $_POST["Rating"], $_POST["id"]);
  } else {
    $stmt = $conn->prepare("INSERT INTO Students (movieID, Title, Rating) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $_POST["Movie id"], $_POST["Ttile"], $_POST["Rating"]);
  }
  $stmt->execute();
  header("Location: index.php");
  exit;
}
$edit = ["Movieid" => "", "movieID" => "", "Title" => "", "Rating" => ""];                                                                                   
if (isset($_GET["edit"])) {
  $stmt = $conn->prepare("SELECT * FROM exam_movies WHERE Movieid=?");
  $stmt->bind_param("i", $_GET["edit"]);
  $stmt->execute();
  $edit = $stmt->get_result()->fetch_assoc() ?: $edit;
}
$result = $conn->query("SELECT * FROM Students");
function h($text) { return htmlspecialchars($text); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Exam Movies</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Exam Movies</h1>
<form method="post" action="index.php">
  <input type="hidden" name="id" value="<?= h($edit["movieID"]) ?>">
  <label>movieID<input name="movieID	" value="<?= h($edit["movieID	"]) ?>" required></label>
  <label>Title <input name="Title" type="number" min="1" value="<?= h($edit["Title"]) ?>" required></label>
  <label>Rating <input name="Rating" value="<?= h($edit["Rating"]) ?>" required></label>
  <button><?= $edit["movieID"] ? "Save changes" : "Add movie" ?></button>
</form>
<table>
  <tr><th>movieID</th><th>Title</th><th>Rating</th><th>Actions</th></tr>
  <?php while ($row = $result->fetch_assoc()) { ?>
  <tr>
    <td><?= h($row["movieID	"]) ?></td>
    <td><?= h($row["Title"]) ?></td>
    <td><?= h($row["Rating"]) ?></td>
    <td>
      <a href="index.php?edit=<?= $row["movieID"] ?>">Edit</a>
      <form method="post"><button name="delete" value="<?= $row["movieID"] ?>">Delete</button></form>
    </td>
  </tr>
  <?php } ?>
</table>
</body>
</html>