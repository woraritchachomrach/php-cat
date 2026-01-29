<?php
require __DIR__ . "/config.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) { exit("Invalid id"); }

$stmt = $pdo->prepare("DELETE FROM CatBreeds WHERE id=:id");
$stmt->execute([":id" => $id]);

header("Location: index.php");
exit;
