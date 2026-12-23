<?php
require __DIR__ . '/connect.php';
?>
<!DOCTYPE html>
<html>
<head>
<title>Mock Exam</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Pets</h1>

<form>
Pet Name: <input type="text" name="pet_name"><br>
<label>Species:</label>
<select id="species" name="species">
  <option>Dog</option>
  <option>Cat</option>
  <option>Other</option>
</select><br>
<input type="submit">
</form>

</body>
</html>