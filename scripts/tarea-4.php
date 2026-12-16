<?php
$result = 0;
if ($_SERVER["REQUEST_METHOD"] === "GET") {
  $numero[] = $_GET["N0"];
  $numero[] = $_GET["N1"];
  $operation = $_GET["operation"] ?? '';
  foreach ($numero as $i) {
    if (1 <= $i && $i <= 100) {
      $x = true;
    } else {
      $x = false;
      break;
    }
  }
  if ($x) {
    switch ($operation) {
      case 'add':
        $result = $numero[0] + $numero[1];
        break;

      case 'subtract':
        $result = $numero[0] - $numero[1];
        break;
      case 'multiply':
        $result = $numero[0] * $numero[1];
        break;
      case 'divide':
        $result = $numero[0] / $numero[1];
        break;
      case 'modulus':
        $result = $numero[0] % $numero[1];
        break;
      default:
        $result = null;
        break;
    }
  } else {
    echo "<p> Invalid range, valid=1-100";
  }
}
?>
<form method="get">
  <input type="number" name="N0" step="any" placeholder="First number">
  <input type="number" name="N1" step="any" placeholder="Second number">
  <br>
  <label for="result">Result:</label>
  <input type="text" id="result" name="result" value="<?= htmlspecialchars(($result)) ?>" readonly>
  <div class="operations">
    <button type="submit" name="operation" value="add">+</button>
    <button type="submit" name="operation" value="subtract">−</button>
    <button type="submit" name="operation" value="multiply">×</button>
    <button type="submit" name="operation" value="divide">÷</button>
    <button type="submit" name="operation" value="modulus">%</button>
  </div>
</form>

<style>
  .operations {
    display: grid;
    grid-template-columns: repeat(2, 120px);
    gap: 6px;
    margin-top: 8px;
  }

  .operations button {
    width: 100%;
    padding: 8px;
  }
</style>
