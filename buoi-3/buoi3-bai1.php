
<?php
$hoten = "";
$email = "";
$chude = "";
$noidung = "";
$thongbao = "";
$loi = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoten = trim($_POST["hoten"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $chude = $_POST["chude"] ?? "";
    $noidung = trim($_POST["noidung"] ?? "");

    if ($hoten == "" || $noidung == "") {
        $loi = "Họ tên và nội dung không được để trống!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loi = "Email không đúng định dạng!";
    } elseif (strlen($noidung) < 10 || strlen($noidung) > 500) {
        $loi = "Nội dung phải từ 10 đến 500 ký tự!";
    } else {
        $thongbao = "Gửi liên hệ thành công!";
        $hoten = "";
        $email = "";
        $chude = "";
        $noidung = "";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Form liên hệ</title>
<style>
body {
    font-family: Arial;
    background: #f5f5f5;
}

.container {
    width: 400px;
    margin: 30px auto;
    padding: 25px;
    background: white;
    border-radius: 10px;
}

h2 {
    text-align: center;
    color: #245477;
}

label {
    display: block;
    margin-top: 15px;
}

input, select, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    box-sizing: border-box;
}

textarea {
    height: 100px;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #2879b5;
    color: white;
    border: none;
    cursor: pointer;
}

.error {
    color: red;
    text-align: center;
}

.success {
    color: green;
    text-align: center;
}
</style>
</head>

<body>

<div class="container">
    <h2>Liên hệ</h2>

    <p style="text-align:center">
        Vui lòng nhập đầy đủ thông tin bên dưới.
    </p>

    <?php if ($loi != ""): ?>
        <p class="error"><?= htmlspecialchars($loi) ?></p>
    <?php endif; ?>

    <?php if ($thongbao != ""): ?>
        <p class="success"><?= htmlspecialchars($thongbao) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Họ tên</label>
        <input type="text" name="hoten"
        value="<?= htmlspecialchars($hoten) ?>">

        <label>Email</label>
        <input type="text" name="email"
        value="<?= htmlspecialchars($email) ?>">

        <label>Chủ đề</label>
        <select name="chude">
            <option value="Hỗ trợ kỹ thuật"
            <?= $chude == "Hỗ trợ kỹ thuật" ? "selected" : "" ?>>
                Hỗ trợ kỹ thuật
            </option>

            <option value="Tư vấn"
            <?= $chude == "Tư vấn" ? "selected" : "" ?>>
                Tư vấn
            </option>

            <option value="Góp ý"
            <?= $chude == "Góp ý" ? "selected" : "" ?>>
                Góp ý
            </option>
        </select>

        <label>Nội dung</label>
        <textarea name="noidung"><?= htmlspecialchars($noidung) ?></textarea>

        <button type="submit">Gửi liên hệ</button>

    </form>
</div>

</body>
</html>
