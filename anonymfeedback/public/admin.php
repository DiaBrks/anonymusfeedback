<?php
$db = new SQLite3(__DIR__ . '/../private/feedback.db');
$results = $db->query("SELECT * FROM feedback ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin – Feedback</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Admin Panel</h1>

<?php while ($row = $results->fetchArray(SQLITE3_ASSOC)) : ?>
  <div style="margin-bottom:2rem;">
    <strong><?= $row['category'] ?></strong><br>
    <?= nl2br($row['message']) ?><br>
    <small><?= $row['created_at'] ?></small>
    <hr>
  </div>
<?php endwhile; ?>

</body>
</html>
