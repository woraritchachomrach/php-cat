<?php
require __DIR__ . "/config.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) {
    exit("Invalid id");
}

$stmt = $pdo->prepare("SELECT * FROM CatBreeds WHERE id = :id");
$stmt->execute([":id" => $id]);
$cat = $stmt->fetch();
if (!$cat) {
    exit("Not found");
}

$error = null;
$images = glob(__DIR__ . "/uploads/*.{jpg,jpeg,png,webp}", GLOB_BRACE);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $name_th = trim($_POST["name_th"] ?? "");
        $name_en = trim($_POST["name_en"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $characteristics = trim($_POST["characteristics"] ?? "");
        $care_instructions = trim($_POST["care_instructions"] ?? "");
        $is_visible = isset($_POST["is_visible"]) ? 1 : 0;

        if ($name_th === "" || $name_en === "" || $description === "") {
            throw new RuntimeException("กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน");
        }

        $chosen = trim($_POST["image_url"] ?? "");
        $image_url = ($chosen !== "") ? $chosen : ($cat["image_url"] ?? null);

        $sql = "UPDATE CatBreeds SET
              name_th=:name_th,
              name_en=:name_en,
              description=:description,
              characteristics=:characteristics,
              care_instructions=:care_instructions,
              image_url=:image_url,
              is_visible=:is_visible
            WHERE id=:id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":name_th" => $name_th,
            ":name_en" => $name_en,
            ":description" => $description,
            ":characteristics" => $characteristics !== "" ? $characteristics : null,
            ":care_instructions" => $care_instructions !== "" ? $care_instructions : null,
            ":image_url" => $image_url,
            ":is_visible" => $is_visible,
            ":id" => $id,
        ]);

        header("Location: index.php");
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="th">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>แก้ไขข้อมูลแมว #<?= $id ?> | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --primary-purple: #818cf8;
            --text-white: #f8fafc;
            --text-gray: #94a3b8;
            --border-color: #334155;
            --input-bg: #0f172a;
            --danger: #ef4444;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-white);
            margin: 0;
            padding: 40px 15px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: var(--text-gray);
            text-decoration: none;
            margin-bottom: 20px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--primary-purple);
        }

        .form-card {
            background: var(--bg-card);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        h2 {
            margin: 0 0 30px 0;
            font-size: 1.5rem;
            color: var(--primary-purple);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid var(--danger);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-gray);
            font-weight: 500;
            font-size: 0.9rem;
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            background: var(--input-bg);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-white);
            font-family: 'Sarabun', sans-serif;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--primary-purple);
        }

        .img-preview {
            margin: 10px 0;
            background: var(--bg-body);
            padding: 10px;
            border-radius: 12px;
            display: inline-block;
            border: 1px solid var(--border-color);
        }

        .img-preview img {
            max-width: 200px;
            border-radius: 8px;
            display: block;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            user-select: none;
        }

        .btn-submit {
            background: var(--primary-purple);
            color: #0f172a;
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: transform 0.2s, filter 0.2s;
        }

        .btn-submit:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        .required {
            color: var(--danger);
        }
    </style>
</head>

<body>

    <div class="container">
        <a href="index.php" class="back-link">← กลับหน้ารายการ</a>

        <div class="form-card">
            <h2>แก้ไขข้อมูลแมว #<?= (int)$cat["id"] ?></h2>

            <?php if ($error): ?>
                <div class="error-msg"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label>ชื่อไทย <span class="required">*</span></label>
                    <input type="text" name="name_th" required value="<?= htmlspecialchars($cat["name_th"]) ?>">
                </div>

                <div class="form-group">
                    <label>ชื่ออังกฤษ <span class="required">*</span></label>
                    <input type="text" name="name_en" required value="<?= htmlspecialchars($cat["name_en"]) ?>">
                </div>

                <div class="form-group">
                    <label>คำอธิบาย <span class="required">*</span></label>
                    <textarea name="description" rows="4" required><?= htmlspecialchars($cat["description"]) ?></textarea>
                </div>

                <div class="form-group">
                    <label>ลักษณะเด่น</label>
                    <textarea name="characteristics" rows="3"><?= htmlspecialchars($cat["characteristics"] ?? "") ?></textarea>
                </div>

                <div class="form-group">
                    <label>การดูแล</label>
                    <textarea name="care_instructions" rows="3"><?= htmlspecialchars($cat["care_instructions"] ?? "") ?></textarea>
                </div>

                <div class="form-group">
                    <label>รูปปัจจุบัน</label>

                    <div class="preview-wrap" style="margin-bottom:12px;">
                        <img id="imagePreview"
                            src="<?= htmlspecialchars($cat['image_url'] ?? '') ?>"
                            alt="preview"
                            style="
                                max-width:220px;
                                width:100%;
                                border-radius:14px;
                                border:1px solid var(--border-color);
                                box-shadow:0 10px 24px rgba(0,0,0,0.25);
                                <?= empty($cat['image_url']) ? 'display:none;' : '' ?>
                            ">
                    </div>

                    <label style="margin-top:10px;">เลือกรูปจากโฟลเดอร์ uploads (เปลี่ยนรูป)</label>

                    <select name="image_url" id="imageSelect">
                        <option value="">-- ไม่เปลี่ยนรูป --</option>
                        <?php foreach ($images as $path):
                            $rel = "uploads/" . basename($path);
                            $selected = ($rel === ($cat['image_url'] ?? '')) ? 'selected' : '';
                        ?>
                            <option value="<?= htmlspecialchars($rel) ?>" <?= $selected ?>>
                                📂 <?= htmlspecialchars(basename($path)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>


                <div class="form-group">
                    <label class="checkbox-container">
                        <input type="checkbox" name="is_visible" <?= ((int)$cat["is_visible"] === 1) ? "checked" : "" ?>>
                        <span>แสดงผลข้อมูลนี้บนหน้าเว็บไซต์</span>
                    </label>
                </div>

                <button type="submit" class="btn-submit">อัปเดตข้อมูลสายพันธุ์</button>
            </form>
        </div>
    </div>


    <script>
        const selectEl = document.getElementById('imageSelect');
        const previewEl = document.getElementById('imagePreview');

        const originalImage = previewEl.src; // เก็บรูปเดิมไว้

        function updatePreview() {
            const val = selectEl.value;

            if (val) {
                previewEl.src = val;
                previewEl.style.display = 'block';
            } else {
                // ถ้าไม่เลือก → กลับเป็นรูปเดิม
                if (originalImage) {
                    previewEl.src = originalImage;
                    previewEl.style.display = 'block';
                } else {
                    previewEl.src = '';
                    previewEl.style.display = 'none';
                }
            }
        }

        selectEl.addEventListener('change', updatePreview);
    </script>


</body>

</html>