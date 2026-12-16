<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $numero[] = $_POST["N0"];
  $numero[] = $_POST["N1"];
  $numero[] = $_POST["N2"];
  foreach ($numero as $i) {
    if (1 <= $i && $i <= 10) {
      $x = true;
    } else {
      $x = false;
      break;
    }
  }
  if ($x) {
    rsort($numero);
    echo  "El orden de mayor a menor:<br>" . implode("<br> ", $numero);
  } else {
    echo "not valid range, 1-10 only";
  }
} else {
?>
  <form method="post">
    <input type="number" name="N0" placeholder="n1" required>
    <br>
    <input type="number" name="N1" placeholder="n1" required>
    <br>
    <input type="number" name="N2" placeholder="n1" required>
    <br>
    <button type="submit">submit</button>
  </form>
<?php
}
?>
