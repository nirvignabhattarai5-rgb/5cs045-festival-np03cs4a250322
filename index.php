<?php
require __DIR__ . '/connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $festival_name = $_POST['festival_name'];
    $days = $_POST['days'];
    $city_id = $_POST['city_id'];
    $sql = "INSERT INTO exam_cities (festival_name,days,city__id)
            VALUES (:festival_name,:days,:city_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':festival_name' => $festival_name,
        ':days' => $days,
        ':city_id' => $city_id
	]);
        header("Location: index.php");
    exit;
}
// Read all books
$sql = "SELECT * FROM exam_cities";
$stmt = $pdo->query($sql);
$festivals = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
    

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>FESTIVALS</title>
	<link rel="stylesheet" href="style.css">
</head>
<h1> Festivals <h1>
<body>
	<form method="POST" action="/index.php" >
  <label for="fname">festival_name:</label><br>
  <input type="text" id="fname" name="fname"><br>
  <label for="lname">days:</label><br>
  <input type="number" id="days" name="days" ><br><br>
  <label for="lname">city_id</label><br>
  <input type="number" id="city_id" name="city_id" ><br><br>
  <input type="submit" value="add">

</form>
 <div class="container">
        <?php foreach ($festivals as $festival): ?>
            <div class="card">
                <p>
                    festival_name:
                    <?php echo htmlspecialchars($festival['festival_name']); ?>
                </p>
                <p>
                    days:
                    <?php echo htmlspecialchars($festival['days']); ?>
                </p>
                <p>
                   city_id:
                   <?php echo htmlspecialchars($festival['city_id']); ?>
                </p>
            </div>
        <?php endforeach; ?>

    </div>

</body>
</html>