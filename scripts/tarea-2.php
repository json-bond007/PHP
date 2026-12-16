<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $tabla = $_POST["Tabla"];
  $result = "<table border='5' cellpadding='8' cellspacing='2' bgcolor='#c0c0c0'>
    <tr bgcolor='#000080'>
        <th><font color='white'>Multiplier</font></th>
        <th><font color='white'>Result</font></th>
    </tr>";
  for ($i = 0; $i <= 10; $i++) {
    $total = $i * $tabla;
    $result .= "<tr><td>$i x $tabla</td><td>$total</td></tr>";
  }
  $result .= "</tr></table>";
  echo $result;
} else {
?>
  <form method="post">
    <input type="number" name="Tabla" placeholder="Tabla de multiplicar" required>
    <br>
    <button type="submit">submit</button>
  </form>
<?php
}
?>
