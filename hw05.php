<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>โปรแกรมแยกส่วนของชื่อ สกุล</title>
<style>
    body {
        font-family: Tahoma, sans-serif;
        background: #f5f5f5;
    }
    .box {
        width: 700px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
    }
    label {
        display: inline-block;
        width: 120px;
        margin-top: 15px;
    }
    input[type=text] {
        width: 400px;
        padding: 6px;
        font-size: 16px;
    }
    button {
        margin-left: 10px;
        padding: 8px 15px;
        font-size: 16px;
        cursor: pointer;
    }
</style>
</head>

<body>
<div class="box">
<h2>โปรแกรมแยกส่วนของชื่อ สกุล</h2>

<form method="post">
    <label>ชื่อสกุลแบบเต็ม</label>
    <input type="text" name="fullname" required>
    <button type="submit">แยกชื่อ-สกุล</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);

    $titles = [
        "นาย", "นาง", "นางสาว", "เด็กชาย", "เด็กหญิง",
        "นาย.", "น.ส.", "ด.ช.", "ด.ญ.", "ดร.", "ผศ.", "รศ.", "ศ."
    ];

    $title = "";
    $name = "";
    $surname = "";

    foreach ($titles as $t) {
        if (mb_strpos($fullname, $t) === 0) {
            $title = $t;
            $fullname = trim(mb_substr($fullname, mb_strlen($t)));
            break;
        }
    }

    $parts = preg_split('/\s+/', $fullname);

    if (count($parts) == 1) {
        $name = $parts[0];
    } else {
        $name = $parts[0];
        $surname = $parts[1];
    }
?>
<hr>

<label>คำนำหน้า</label>
<input type="text" value="<?= $title ?>" readonly><br>

<label>ชื่อ</label>
<input type="text" value="<?= $name ?>" readonly><br>

<label>สกุล</label>
<input type="text" value="<?= $surname ?>" readonly>

<?php } ?>

</div>
</body>
</html>
