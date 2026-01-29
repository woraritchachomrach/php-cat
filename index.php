<?php
require __DIR__ . "/config.php";
$stmt = $pdo->query("SELECT * FROM CatBreeds ORDER BY id ASC");
$cats = $stmt->fetchAll();
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CatBreeds Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --primary: #818cf8;
            --border: #334155;
            --text-gray: #94a3b8;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background: var(--bg-body);
            color: #f8fafc;
            padding: 40px 20px;
            margin: 0;
        }

        .main-card {
            max-width: 1100px;
            margin: 0 auto;
            background: var(--bg-card);
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        /* ปรับ Header ให้สมดุลเป็นเส้นตรงเดียวกัน */
        .header-bar {
            padding: 25px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.02);
            border-bottom: 1px solid var(--border);
        }

        .header-actions { display: flex; gap: 15px; align-items: center; }

        .btn-backend {
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .btn-backend:hover { color: var(--primary); }

        .btn-create {
            background: var(--primary);
            color: #0f172a;
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        /* ตารางที่ดูเป็นระเบียบ */
        table { width: 100%; border-collapse: collapse; }
        th { 
            padding: 18px 25px; 
            text-align: left; 
            font-size: 0.75rem; 
            color: var(--text-gray); 
            text-transform: uppercase; 
            background: rgba(0,0,0,0.1);
        }
        td { padding: 15px 25px; border-bottom: 1px solid var(--border); }

        .img-frame { width: 55px; height: 55px; border-radius: 12px; object-fit: cover; border: 1px solid var(--border); }
        
        .cat-name-th { font-weight: 600; color: #fff; }
        .cat-name-en { font-size: 0.8rem; color: var(--primary); }

        /* ควบคุม Description ไม่ให้ดึงตารางจนโย้ */
        .description-text {
            color: var(--text-gray);
            font-size: 0.85rem;
            max-width: 350px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; /* ตัดคำเป็น ... ในบรรทัดเดียวเพื่อให้ตารางเท่ากัน */
        }

        .status-badge {
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 15px;
            background: rgba(255,255,255,0.05);
        }

        .action-links a {
            text-decoration: none;
            font-size: 0.85rem;
            margin-right: 15px;
            font-weight: 600;
        }
        .edit-link { color: var(--primary); }
        .delete-link { color: #f87171; }
    </style>
</head>
<body>
    <div class="main-card">
        <div class="header-bar">
            <h2 style="margin:0; font-size:1.5rem; color:var(--primary);">🐱 Cat Breed Dashboard</h2>
            <div class="header-actions">
                <a href="home.php" class="btn-backend">ไปหน้า Front-end</a>
                <a href="create.php" class="btn-create">+ เพิ่มพันธุ์แมวใหม่</a>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th width="8%">ID</th>
                    <th width="12%">รูปภาพ</th>
                    <th width="25%">สายพันธุ์</th>
                    <th width="35%">รายละเอียด</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cats as $c): ?>
                <tr>
                    <td>#<?= $c['id'] ?></td>
                    <td><img src="<?= $c['image_url'] ?>" class="img-frame"></td>
                    <td>
                        <div class="cat-name-th"><?= $c['name_th'] ?></div>
                        <div class="cat-name-en"><?= $c['name_en'] ?></div>
                    </td>
                    <td><div class="description-text"><?= $c['description'] ?></div></td>
                    <td class="action-links">
                        <a href="edit.php?id=<?= $c['id'] ?>" class="edit-link">แก้ไข</a>
                        <a href="delete.php?id=<?= $c['id'] ?>" class="delete-link" onclick="return confirm('ลบไหม?')">ลบออก</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>