<?php
require __DIR__ . "/config.php";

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
            throw new RuntimeException("กรุณากรอกข้อมูลที่จำเป็น (ชื่อ และรายละเอียด) ให้ครบถ้วน");
        }

        $image_url = trim($_POST["image_url"] ?? "");
        $image_url = $image_url !== "" ? $image_url : null;

        $sql = "INSERT INTO CatBreeds (name_th, name_en, description, characteristics, care_instructions, image_url, is_visible)
            VALUES (:name_th, :name_en, :description, :characteristics, :care_instructions, :image_url, :is_visible)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":name_th" => $name_th,
            ":name_en" => $name_en,
            ":description" => $description,
            ":characteristics" => $characteristics !== "" ? $characteristics : null,
            ":care_instructions" => $care_instructions !== "" ? $care_instructions : null,
            ":image_url" => $image_url,
            ":is_visible" => $is_visible,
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
    <title>เพิ่มสายพันธุ์แมวใหม่ | Admin Dashboard</title>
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
            --success-green: #4ade80;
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
            font-size: 0.9rem;
        }

        .back-link:hover {
            color: var(--primary-purple);
        }

        .form-card {
            background: var(--bg-card);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        h2 {
            margin: 0 0 30px 0;
            font-size: 1.6rem;
            color: var(--primary-purple);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: var(--text-gray);
            font-weight: 500;
            font-size: 0.9rem;
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            padding: 14px 16px;
            background: var(--input-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-white);
            font-family: 'Sarabun', sans-serif;
            box-sizing: border-box;
            transition: all 0.2s;
            font-size: 1rem;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.1);
        }

        .checkbox-wrapper {
            background: rgba(255, 255, 255, 0.03);
            padding: 15px;
            border-radius: 12px;
            border: 1px dashed var(--border-color);
            display: inline-block;
            cursor: pointer;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: var(--text-white);
        }

        .btn-save {
            background: var(--primary-purple);
            color: #0f172a;
            border: none;
            padding: 16px 32px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(129, 140, 248, 0.3);
        }

        .required-mark {
            color: #f87171;
            margin-left: 4px;
        }

        ::placeholder {
            color: #475569;
        }
    </style>
</head>

<body>

    <div class="container">
        <a href="index.php" class="back-link">← กลับไปยังหน้ารายการทั้งหมด</a>

        <div class="form-card">
            <h2>➕ เพิ่มสายพันธุ์แมวใหม่</h2>

            <?php if ($error): ?>
                <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label>ชื่อสายพันธุ์ (ภาษาไทย) <span class="required-mark">*</span></label>
                    <input type="text" name="name_th" placeholder="ตัวอย่าง: วิเชียรมาศ" required>
                </div>

                <div class="form-group">
                    <label>ชื่อสายพันธุ์ (ภาษาอังกฤษ) <span class="required-mark">*</span></label>
                    <input type="text" name="name_en" placeholder="ตัวอย่าง: Siamese" required>
                </div>

                <div class="form-group">
                    <label>คำอธิบายสายพันธุ์ <span class="required-mark">*</span></label>
                    <textarea name="description" rows="5" placeholder="อธิบายภาพรวมของสายพันธุ์นี้..." required></textarea>
                </div>

                <div class="form-group">
                    <label>ลักษณะเด่น</label>
                    <textarea name="characteristics" rows="4" placeholder="เช่น รูปร่าง สีขน แต้มสีบนใบหน้า..."></textarea>
                </div>

                <div class="form-group">
                    <label>การดูแลรักษา</label>
                    <textarea name="care_instructions" rows="4" placeholder="วิธีเลี้ยงดู อาหาร หรือโรคที่ต้องระวัง..."></textarea>
                </div>

                <div class="form-group">
                    <label>เลือกรูปภาพประกอบ</label>

                    <select name="image_url" id="imageSelect">
                        <option value="">-- ยังไม่เลือกรูปในตอนนี้ --</option>
                        <?php foreach ($images as $path):
                            $rel = "uploads/" . basename($path);
                        ?>
                            <option value="<?= htmlspecialchars($rel, ENT_QUOTES, 'UTF-8') ?>">
                                📂 <?= htmlspecialchars(basename($path), ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <div class="preview-wrap" style="margin-top:12px;">
                        <img id="imagePreview"
                            src=""
                            alt="preview"
                            style="
                                    display:none;
                                    max-width:220px;
                                    width:100%;
                                    border-radius:14px;
                                    border:1px solid var(--border-color);
                                    box-shadow:0 10px 24px rgba(0,0,0,0.25);
                                    ">
                        <div id="previewHint" style="display:none; color:var(--text-gray); margin-top:8px; font-size:0.9rem;">
                            ตัวอย่างรูปที่เลือก
                        </div>
                    </div>

                    <small style="color: var(--text-gray); display: block; margin-top: 10px;">
                        * รูปภาพจะถูกดึงมาจากโฟลเดอร์ <code>/uploads</code>
                    </small>
                </div>
        </div>

        <div class="form-group">
            <div class="checkbox-wrapper">
                <label class="checkbox-container" style="margin-bottom: 0;">
                    <input type="checkbox" name="is_visible" checked style="width: 18px; height: 18px; cursor: pointer;">
                    <span>เปิดการแสดงผลบนหน้าเว็บไซต์ทันที</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn-save">บันทึกข้อมูลสายพันธุ์</button>
        </form>
    </div>
    </div>


    <script>
        const selectEl = document.getElementById('imageSelect');
        const previewEl = document.getElementById('imagePreview');
        const hintEl = document.getElementById('previewHint');

        function updatePreview() {
            const val = selectEl.value;

            if (val) {
                previewEl.src = val;
                previewEl.style.display = 'block';
                hintEl.style.display = 'block';
            } else {
                previewEl.src = '';
                previewEl.style.display = 'none';
                hintEl.style.display = 'none';
            }
        }

        selectEl.addEventListener('change', updatePreview);

        // เผื่อบาง browser จำค่าเดิม/มี autofill
        updatePreview();
    </script>


</body>

</html>