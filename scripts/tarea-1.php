<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = $_POST["name"];
  $surname = $_POST["surname"];
  $email = $_POST["email"];
  $salario = $_POST["salario"];
  $pagas = $_POST["pagas"];
  $paga_mensual = $salario / $pagas;
  $paga_mensual = round($paga_mensual, 2);
  $result = "<p>";
  $result .= $name . "" . $surname . "Tu sueldo es:" . $paga_mensual;
  $result .= "</p>";
  echo $result;
} else {
?>

  <form method="post">
    <input type="text" name="name" placeholder="Name">
    <br>
    <input type="text" name="surname" placeholder="Surname">
    <br>
    <input type="email" name="email" placeholder="Email">
    <br>
    <input type="number" name="salario" placeholder="salario">
    <br>
    <select id="pagas" name="pagas" required>
      <option value="">Distribución pagas</option>
      <option value="12">12 pagas</option>
      <option value="14">14 pagas</option>
    </select>
    <br>
    <button type="submit">Submit</button>
  </form>
<?php
}
?>
