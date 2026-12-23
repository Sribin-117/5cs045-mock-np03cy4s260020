<?php
require __DIR__ . '/connect.php';

try {
  $conn = new PDO("mysql:dbname=$db", $user, $pass);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
  die("Could not connect. " . $e->getMessage());
}

try {
  $sql = "INSERT INTO exam_pets (petName,species) VALUES (?,?)";
  // Prepare the SQL query template
  $stmt = $conn->prepare($sql);
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$stmt = null;
$conn = null;
?>
<html>
<body>

<div>
<?php include 'index.php';?>
</div>
</body>
</html>