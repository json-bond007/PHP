<?php
$list = '';
$total_matches = 0;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  if (isset($_POST["find"]) && $_POST["find"] !== "") {
    $string = $_POST["text"];
    $needle = $_POST["find"];
    $pattern = "/" . preg_quote($needle, "/") . "/";
    $result = preg_match_all("$pattern", "$string", $matches, PREG_OFFSET_CAPTURE);
    if ($result > 0) {
      $list = "<ol>";
      foreach ($matches[0] as [$match_string, $pos]) {
        $list .= "<li>Cadena:$match_string en la pos:$pos</li>";
      }
      $list .= "</ol>";
      $total_matches = count($matches[0]);
    } elseif ($result == false) {
      $list = '';
    }
  }
}
?>

<style>
  body {
    background: #202020;
    color: #eee;
    font-family: "Times New Roman", serif;
  }

  input {
    background: #333;
    color: #fff;
    border: 2px inset #666;
  }

  button {
    background: #444;
    color: #fff;
    border: 3px outset #777;
    font-family: inherit;
  }
</style>

<form method="post">
  <label for="text">Texto principal:</label><br>
  <input type="text" id="text" name="text" value="Hola caracola">
  <br><br>

  <label for="buscar">Texto a buscar:</label><br>
  <input type="text" id="find" name="find" value="ol">
  <br><br>

  <button type="submit">Contar</button>
</form>
<?php echo $list . "<br> <p> total_matches: $total_matches" ?>
