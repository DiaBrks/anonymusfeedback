<?php
// NO IP logging
// NO cookies
// NO user identifiers

$db = new SQLite3(__DIR__ . '/../private/feedback.db');

$db->exec("
CREATE TABLE IF NOT EXISTS feedback (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  category TEXT NOT NULL,
  message TEXT NOT NULL,
  created_at TEXT NOT NULL
)
");

$category = trim($_POST['category'] ?? '');
$message  = trim($_POST['message'] ?? '');

if (strlen($message) < 20) {
  exit("Message too short.");
}

$stmt = $db->prepare("
INSERT INTO feedback (category, message, created_at)
VALUES (:category, :message, datetime('now'))
");

$stmt->bindValue(':category', htmlspecialchars($category), SQLITE3_TEXT);
$stmt->bindValue(':message', htmlspecialchars($message), SQLITE3_TEXT);
$stmt->execute();

echo "<h2>Thanks for your feedback,
your AT Leader Team 🖤</h2>";
echo "<p>Your message has been submitted anonymously.</p>";
