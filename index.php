<?php

$servername = "127.0.0.1;port=3307";
$username = "np03cs4a250058";
$password = "ioSuZrpHApMJ4X";
$dbname = "np03cs4a250058";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("Could not connect. " . $e->getMessage());
}

try {
  $sql = "INSERT INTO exam_snacks  (ScnackID , snackName , price )
  VALUES (1, 'Samosa', '10')";
  $conn->exec($sql);
  echo "New record created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="style.css">
	<title>Mock Exam</title>
</head>
<body>
	<h1>Mock Exam</h1>
		<div class="Main-card">
			
			<form>
  <label for="SnackName">Snack Name:</label><br>
  <input type="text" id="SnackName" name="SnackName"><br>
  <label for="Price" step="0.01">Price:</label><br>
  <input type="number" id="Price" name="Price"><br>
  <button class="Crude-Buttons"  > Add </button>
 
</form>
	</div>
	<div>

	</div>

</body>
</html>