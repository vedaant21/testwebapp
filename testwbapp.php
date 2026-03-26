<!DOCTYPE html>
<html>
<body>

<form method="post">
  Enter your name: <input type="text" name="username">
  <input type="submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['username'];
    echo "Welcome " . $name;
}
?>

</body>
</html>
