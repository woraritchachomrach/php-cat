<?php
require __DIR__ . "/config.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) {
  http_response_code(400);
  exit("Invalid id");
}

// ดึงเฉพาะรายการที่แสดงผลเท่านั้น
$stmt = $pdo->prepare("
  SELECT id, name_th, name_en, description, characteristics, care_instructions, image_url
  FROM CatBreeds
  WHERE id = :id AND is_visible = 1
  LIMIT 1
");
$stmt->execute([":id" => $id]);
$cat = $stmt->fetch();

if (!$cat) {
  http_response_code(404);
  exit("Not found");
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($cat["name_th"]) ?> | รายละเอียด</title>
  <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#0b1220;
      --card:#111b2f;
      --border:#22304a;
      --text:#e6edf7;
      --muted:#94a3b8;
      --accent:#818cf8;
    }
    body{font-family:'Sarabun',sans-serif;background:var(--bg);color:var(--text);margin:0;padding:28px}
    .container{max-width:960px;margin:0 auto}
    a{color:inherit;text-decoration:none}
    .back{display:inline-flex;gap:8px;align-items:center;color:var(--muted);margin-bottom:16px}
    .back:hover{color:var(--accent)}
    .wrap{display:grid;grid-template-columns: 1.1fr .9fr;gap:18px}
    @media (max-width: 860px){.wrap{grid-template-columns:1fr}}
    .panel{background:var(--card);border:1px solid var(--border);border-radius:18px;overflow:hidden}
    .img{width:100%;height:420px;object-fit:cover;background:#0b1220;display:block}
    .pad{padding:18px}
    h1{margin:0 0 6px 0;color:var(--accent);font-size:1.7rem}
    .en{margin:0 0 14px 0;color:var(--muted);font-weight:600;letter-spacing:.6px}
    .section{margin-top:14px}
    .label{color:var(--muted);font-size:.95rem;margin:0 0 6px 0}
    .text{margin:0;line-height:1.55}
  </style>
</head>
<body>
  <div class="container">
    <a class="back" href="home.php">← กลับหน้ารายการ</a>

    <div class="wrap">
      <div class="panel">
        <?php if (!empty($cat["image_url"])): ?>
          <img class="img" src="<?= htmlspecialchars($cat["image_url"]) ?>" alt="">
        <?php else: ?>
          <div class="img" style="display:flex;align-items:center;justify-content:center;color:var(--muted);">
            ไม่มีรูป
          </div>
        <?php endif; ?>
      </div>

      <div class="panel">
        <div class="pad">
          <h1><?= htmlspecialchars($cat["name_th"]) ?></h1>
          <p class="en"><?= htmlspecialchars($cat["name_en"]) ?></p>

          <div class="section">
            <p class="label">รายละเอียด</p>
            <p class="text"><?= nl2br(htmlspecialchars($cat["description"])) ?></p>
          </div>

          <?php if (!empty($cat["characteristics"])): ?>
            <div class="section">
              <p class="label">ลักษณะเด่น</p>
              <p class="text"><?= nl2br(htmlspecialchars($cat["characteristics"])) ?></p>
            </div>
          <?php endif; ?>

          <?php if (!empty($cat["care_instructions"])): ?>
            <div class="section">
              <p class="label">การดูแล</p>
              <p class="text"><?= nl2br(htmlspecialchars($cat["care_instructions"])) ?></p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
