<?php
require_once "db.php";

$message = "";

// عند الضغط على زر الحفظ
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name_user"] ?? "");
    $age = filter_input(INPUT_POST, "age", FILTER_VALIDATE_INT);
    $date = $_POST["created_at"] ?? "";
    $imageName = "";

    if ($name === "" || $age === false || $age === null || $age < 0 || $date === "") {
        $message = "يرجى إدخال الاسم والعمر والتاريخ بصورة صحيحة.";
    } elseif (!isset($_FILES["image_user"]) || $_FILES["image_user"]["error"] !== UPLOAD_ERR_OK) {
        $message = "يرجى اختيار صورة صالحة.";
    } else {
        // التأكد من أن الملف صورة فعلًا
        $allowedTypes = [
            "image/jpeg" => "jpg",
            "image/png"  => "png",
            "image/gif"  => "gif",
            "image/webp" => "webp"
        ];

        $tmpPath = $_FILES["image_user"]["tmp_name"];
        $mimeType = mime_content_type($tmpPath);

        if (!isset($allowedTypes[$mimeType])) {
            $message = "نوع الصورة غير مسموح. اختر JPG أو PNG أو GIF أو WEBP.";
        } elseif ($_FILES["image_user"]["size"] > 5 * 1024 * 1024) {
            $message = "حجم الصورة يجب ألا يتجاوز 5 ميجابايت.";
        } else {
            // إنشاء اسم فريد للصورة حتى لا تستبدل صورة قديمة
            $imageName = bin2hex(random_bytes(12)) . "." . $allowedTypes[$mimeType];
            $uploadDir = __DIR__ . "/uploads/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            if (!move_uploaded_file($tmpPath, $uploadDir . $imageName)) {
                $message = "تعذر رفع الصورة. تأكد من صلاحيات مجلد uploads.";
            } else {
                // الحقل created_at في جدولك من النوع INT؛ لذلك نخزن التاريخ كطابع زمني
                $timestamp = strtotime($date);

                if ($timestamp === false) {
                    $message = "التاريخ المدخل غير صحيح.";
                    @unlink($uploadDir . $imageName);
                } else {
                    $stmt = $conn->prepare(
                        "INSERT INTO employees (image_user, name_user, age, created_at)
                         VALUES (?, ?, ?, ?)"
                    );

                    $stmt->bind_param("ssii", $imageName, $name, $age, $timestamp);

                    if ($stmt->execute()) {
                        $message = "تم حفظ البيانات والصورة بنجاح.";
                    } else {
                        $message = "حدث خطأ أثناء الحفظ: " . $stmt->error;
                        @unlink($uploadDir . $imageName);
                    }
                    $stmt->close();
                }
            }
        }
    }
}

// استرجاع جميع السجلات المحفوظة لعرضها أسفل النموذج
$result = $conn->query(
    "SELECT id, image_user, name_user, age, created_at
     FROM employees
     ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة بيانات المستخدمين</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 25px;
            font-family: Tahoma, Arial, sans-serif;
            background: #f2f5f9;
            color: #243247;
        }
        .container { max-width: 900px; margin: auto; }
        .box {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.07);
        }
        h1, h2 { text-align: center; color: #174a7e; }
        label { display: block; margin: 15px 0 7px; font-weight: bold; }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd5df;
            border-radius: 8px;
            font-size: 16px;
        }
        button {
            width: 100%;
            margin-top: 20px;
            padding: 13px;
            border: 0;
            border-radius: 8px;
            background: #1769aa;
            color: white;
            font-size: 17px;
            cursor: pointer;
        }
        button:hover { background: #105487; }
        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #e8f5e9;
            color: #21632a;
            text-align: center;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }
        .card {
            border: 1px solid #e0e6ed;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            background: #fff;
        }
        .card img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            background: #eef1f4;
        }
        .card p { margin: 9px 0; }
        .empty { text-align: center; color: #687789; }
    </style>
</head>
<body>
<div class="container">
    <div class="box">
        <h1>إدخال بيانات المستخدم</h1>

        <?php if ($message !== ""): ?>
            <div class="message"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label for="image_user">اختر صورة المستخدم:</label>
            <input type="file" id="image_user" name="image_user"
                   accept="image/jpeg,image/png,image/gif,image/webp" required>

            <label for="name_user">اسم المستخدم:</label>
            <input type="text" id="name_user" name="name_user" required>

            <label for="age">العمر:</label>
            <input type="number" id="age" name="age" min="0" required>

            <label for="created_at">التاريخ:</label>
            <input type="date" id="created_at" name="created_at" required>

            <button type="submit">حفظ البيانات وعرضها</button>
        </form>
    </div>

    <div class="box">
        <h2>البيانات المحفوظة في قاعدة البيانات</h2>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="cards">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <img
                            src="uploads/<?= htmlspecialchars($row["image_user"], ENT_QUOTES, "UTF-8") ?>"
                            alt="صورة المستخدم"
                        >
                        <p><strong>الاسم:</strong>
                            <?= htmlspecialchars($row["name_user"], ENT_QUOTES, "UTF-8") ?>
                        </p>
                        <p><strong>العمر:</strong>
                            <?= (int)$row["age"] ?>
                        </p>
                        <p><strong>التاريخ:</strong>
                            <?= date("Y-m-d", (int)$row["created_at"]) ?>
                        </p>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="empty">لا توجد بيانات محفوظة حتى الآن.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
<?php
$conn->close();
?>
