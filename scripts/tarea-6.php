<?php
$result = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $result = "<p>Tu pokemon favorito es: ";
  $result .= $_POST["pokemon"] . "</p>";
}
?>
<form method="post">
  <label for="pokemon">Choose a Pokémon:</label>

  <select id="pokemon" name="pokemon">
    <option value="">-- Select one --</option>
    <option value="Pikachu">Pikachu</option>
    <option value="Bulbasaur">Bulbasaur</option>
    <option value="Charmander">Charmander</option>
    <option value="Squirtle">Squirtle</option>
    <option value="Eevee">Eevee</option>
  </select>

  <button type="submit">Submit</button>
</form>
<?php
echo $result;
?>
