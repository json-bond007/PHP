<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Conversor</title>
  <style>
    body {
      margin: 0;
      padding: 8px 48px;
      background: #008080;
      color: #fff;
      font-family: "Times New Roman", serif;
    }

    p {
      margin: 0 0 20px;
    }

    input,
    select,
    button {
      box-sizing: border-box;
      border-radius: 0;
      font: 16px "Times New Roman", serif;
    }

    input {
      width: 212px;
      padding: 1px 3px;
      border: 2px inset #c0c0c0;
    }

    button {
      padding: 2px 10px;
      background: #c0c0c0;
      color: #000;
      border: 2px outset #c0c0c0;
    }

    button:active {
      border-style: inset;
    }
  </style>
</head>
<?php
$result = 0;
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $digit = $_POST["number"];
  $base = $_POST["base"];
  $base = explode("-", $base);
  $from_base = $base[0];
  $to_base = $base[1];
  $from_base = (int) $from_base;
  $to_base = (int) $to_base;
  function chck_base(string $digit, int $base)
  {
    // Valid Bases 2,10,16
    if ($base > 16) return false;

    if ($base <= 10) {
      for ($i = 0; $i < strlen($digit); $i++) {
        if (!($digit[$i] >= '0' && $digit[$i] < ('0' + $base))) {
          return false;
        }
      }
    } else {
      for ($i = 0; $i < strlen($digit); $i++) {
        if (
          !(
            (
              $digit[$i] >= '0' && $digit[$i] < ('0' + $base)
            ) ||
            (
              $digit[$i] >= 'A' && $digit[$i] < ('A' + $base - 10)
            )
          )
        ) {
          return false;
        }
      }
    }

    return true;
  }

?>

  <body>
    <form method="post">
      <p>
        <label for="number">Número:</label><br>
        <input type="text" id="number" name="number" required>
      </p>
      <p>
        <select name="base">
          <option value="2-10">Binario → Decimal</option>
          <option value="10-2">Decimal → Binario</option>
          <option value="2-16">Binario → Hexadecimal</option>
          <option value="16-2">Hexadecimal → Binario</option>
          <option value="10-16">Decimal → Hexadecimal</option>
          <option value="16-10">Hexadecimal → Decimal</option>
          <option value="10-8">Decimal → Octal</option>
          <option value="8-10">Octal → Decimal</option>
        </select>
        <button type="submit">Convertir</button>
      </p>
    </form>
  <?php }
echo $result;
  ?>
  </body>

</html>
