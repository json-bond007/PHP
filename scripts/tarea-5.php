<?php

$grid = '';
$display = "none";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $width = $_POST["columnas"];
  $height = $_POST["filas"];
  $display = "table";
  for ($i = 0; $i < $height; $i++) {
    $grid .= "<tr>";
    for ($j = 0; $j < $width; $j++) {
      // formula: current_value[i][j]=row_offset(row * column_number(width)) + (column + 1)column_position;
      $result = $i * $width + $j + 1;
      $result = "$result";
      $grid .= "<td>$result</td>";
    }
    $grid .= "</tr>";
  }
}
?>
<style>
  body {
    background: #c0c0c0;
    color: #000;
    font-family: "Times New Roman", serif;
  }

  button {
    padding: 6px 12px;
    border: 3px outset #fff;
    background: #c0c0c0;
    color: #000;
    font-family: "Times New Roman", serif;
    font-size: 16px;
    cursor: pointer;
  }

  button:active {
    border-style: inset;
  }

  table {
    border: 5px outset #fff;
    border-spacing: 2px;
    background: #c0c0c0;
  }

  th {
    padding: 8px;
    border: 2px outset #fff;
    background: #000080;
    color: white;
  }

  td {
    padding: 8px;
    border: 2px inset #fff;
    background: #e0e0e0;
    text-align: center;
  }
</style>
<h1>Ejercicio - 1</h1>

<form method="post">
  <label for="filas">Filas:</label>
  <input type="number" id="filas" name="filas" value="7">

  <label for="columnas">Columnas:</label>
  <input type="number" id="columnas" name="columnas" value="4">

  <button type="submit">Crear tabla</button>
</form>
<table style="display: <?= $display ?>;">
  <?php echo $grid; ?>
</table>
