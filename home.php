<?php
require __DIR__ . "/config.php";

$q = trim($_GET["q"] ?? "");

$sql = "SELECT id, name_th, name_en, description, image_url
        FROM CatBreeds
        WHERE is_visible = 1";

$params = [];
if ($q !== "") {
    $sql .= " AND (name_th LIKE :q1 OR name_en LIKE :q2 OR description LIKE :q3)";
    $like = "%{$q}%";
    $params = [
        ":q1" => $like,
        ":q2" => $like,
        ":q3" => $like,
    ];
}

$sql .= " ORDER BY id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cats = $stmt->fetchAll();
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>สำรวจสายพันธุ์แมว | Cat Breeds Explorer</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #0f172a;
            --card: #1e293b;
            --border: #334155;
            --text: #f1f5f9;
            --muted: #94a3b8;
            --accent: #818cf8;
            --accent-hover: #6366f1;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            padding: 40px 20px;
        }

        .container { max-width: 1200px; margin: 0 auto; }

        /* Header */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            gap: 20px;
        }

        .brand h1 {
            margin: 0;
            font-size: 1.8rem;
            color: var(--accent);
            white-space: nowrap;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-backend {
            color: var(--text);
            text-decoration: none;
            font-size: 0.85rem;
            padding: 10px 18px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-backend:hover {
            background: rgba(129, 140, 248, 0.1);
            border-color: var(--accent);
            color: var(--accent);
        }

        /* Search */
        .search-form {
            display: flex;
            gap: 8px;
            background: var(--card);
            padding: 5px;
            border-radius: 14px;
            border: 1px solid var(--border);
            align-items: center;
        }

        input[type="text"] {
            width: 250px;
            padding: 8px 12px;
            border: none;
            background: transparent;
            color: var(--text);
            outline: none;
        }

        button[type="submit"] {
            padding: 8px 18px;
            border-radius: 10px;
            border: 0;
            background: var(--accent);
            color: #0f172a;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        button[type="submit"]:hover { background: var(--accent-hover); }

        .clear-btn {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.8rem;
            padding: 0 6px;
        }

        /* Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        /* Card link */
        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            transition: 0.35s;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-6px);
            border-color: var(--accent);
            box-shadow: 0 18px 40px rgba(0,0,0,.35);
        }

        .thumb-wrapper { height: 240px; overflow: hidden; background: #0b1220; }
        .thumb { width: 100%; height: 100%; object-fit: cover; transition: 0.6s; }
        .card:hover .thumb { transform: scale(1.08); }

        .content { padding: 22px; }
        .title { font-weight: 600; font-size: 1.25rem; margin: 0; }
        .sub {
            color: var(--accent);
            margin: 4px 0 12px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .desc {
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            border: 2px dashed var(--border);
            border-radius: 24px;
            color: var(--muted);
        }

        @media (max-width: 900px) {
            .topbar { flex-direction: column; align-items: flex-start; }
            .header-actions { width: 100%; flex-direction: column-reverse; align-items: stretch; }
            input[type="text"] { width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    <header class="topbar">
        <div class="brand">
            <h1>🐱 Cat Breeds Explorer</h1>
        </div>

        <div class="header-actions">
            <a href="index.php" class="btn-backend">ไปหน้า Back-end</a>

            <form class="search-form" method="get">
                <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="ค้นหาสายพันธุ์...">
                <?php if ($q !== ""): ?>
                    <a class="clear-btn" href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">ล้าง</a>
                <?php endif; ?>
                <button type="submit">ค้นหา</button>
            </form>
        </div>
    </header>

    <?php if (!$cats): ?>
        <div class="empty-state">
            <p>ไม่พบข้อมูลสายพันธุ์แมวที่คุณค้นหา</p>
            <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" style="color: var(--accent);">ล้างการค้นหา</a>
        </div>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($cats as $c): ?>
                <a class="card-link" href="detail.php?id=<?= (int)$c['id'] ?>">
                    <article class="card">
                        <div class="thumb-wrapper">
                            <?php if (!empty($c["image_url"])): ?>
                                <img class="thumb" src="<?= htmlspecialchars($c["image_url"]) ?>" alt="" loading="lazy">
                            <?php else: ?>
                                <div style="height:100%;display:flex;align-items:center;justify-content:center;color:var(--muted);">
                                    ไม่มีรูป
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="content">
                            <h2 class="title"><?= htmlspecialchars($c["name_th"]) ?></h2>
                            <p class="sub"><?= htmlspecialchars($c["name_en"]) ?></p>
                            <p class="desc"><?= htmlspecialchars($c["description"]) ?></p>
                        </div>
                    </article>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
