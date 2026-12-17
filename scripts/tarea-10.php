<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload files</title>
</head>

<body>
  <?php
  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if
  } else { ?>
    <form method="post" enctype="multipart/form-data">
      <label for="files">Choose files:</label>
      <input type="file" id="files" name="files[]" multiple>
      <br>
      <button type="submit">Upload</button>
    </form>
  <?php } ?>
</body>

</html>
