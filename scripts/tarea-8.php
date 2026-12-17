<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verificar Fecha</title>
  <style>
    body {
      margin: 0;
      padding: 8px 48px;
      background-color: #008080;
      color: #fff;
      font-family: "Times New Roman", serif;
    }

    p {
      margin: 0 0 20px;
    }

    .result {
      width: fit-content;
      padding: 8px 12px;
      background: #c0c0c0;
      color: #2c2b3c;
      border: 2px outset #c0c0c0;
    }

    input {
      box-sizing: border-box;
      width: 80px;
      padding: 1px 3px;
      border: 2px inset #c0c0c0;
      border-radius: 0;
    }

    #year {
      width: 212px;
    }

    button {
      padding: 2px 10px;
      background: #c0c0c0;
      color: #000;
      border: 2px outset #c0c0c0;
      border-radius: 0;
      font: 16px "Times New Roman", serif;
    }

    button:active {
      border-style: inset;
    }
  </style>
</head>

<body>
  <?php
  $date = '';
  $isvalid = 'invalid';
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date_year =  $_POST["year"];
    $date_month = $_POST["month"];
    $date_day = $_POST["day"];
    $date_year = (int) $date_year;
    $date_month = (int) $date_month;
    $date_day = (int) $date_day;
    if (isset($date_year, $date_month, $date_month)) {
      function is_leap_year(int $year)
      {
        if (($year % 4 === 0 && $year % 100 !== 0) || ($year % 400 === 0)) {
          return true;
        }
      }
      function chck_date(int $year, int $month, int $day)
      {
        if ($year < 1 || $year > 4000) return false;
        if ($month < 1 || $month > 12) return false;
        if ($month === 2) {
          if (is_leap_year($year)) {
            // Eval, if leap cant be bigger than 29
            return ($day <= 29);
          } else {
            // Eval, if not leap cant be bigger than 28
            return ($day <= 28);
          }
        }
        if (in_array($month, [4, 6, 9, 11])) {
          return ($day <= 30);
        }
        if ($day < 1 || $day > 31) {
          return false;
        }
        return true;
      }
    }
    // The fun part
    if (chck_date($date_year, $date_month, $date_day)) {
      $isvalid = "valid";
    }
    $date = "";
    $date .= (string) $date_year;
    $date .= "-";
    $date .= (string) $date_month;
    $date .= "-";
    $date .= (string) $date_day;

    echo "<p class='result'> date: $date, is $isvalid";
  } else { ?>
    <form method="post">
      <p>
        <label for="day">Día:</label><br>
        <input type="number" id="day" name="day" min="1" max="31" required>
      </p>
      <p>
        <label for="month">Mes:</label><br>
        <input type="number" id="month" name="month" min="1" max="12" required>
      </p>
      <p>
        <label for="year">Año:</label><br>
        <input type="number" id="year" name="year" min="1" max="4000" required>
      </p>
      <button type="submit">Verificar Fecha</button>
    </form>
  <?php
  }
  ?>
</body>

</html>
