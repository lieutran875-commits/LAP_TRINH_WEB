
<?php
// Hàm tính điểm tổng kết
function tinhDiem( float $a11, float $a12,float  $a2) {
    return $a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4;
}

// Hàm phân loại
function phanLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Không đạt";
    }
}

// Mảng 5 sinh viên
$sinhvien = [
    ["name" => "Nguyễn Văn A", "class" => "CNTT1", "a11" => 8.8, "a12" => 9.0, "a2" => 8.2],
    ["name" => "Trần Thị B", "class" => "CNTT2", "a11" => 7.5, "a12" => 8.1, "a2" => 7.0],
    ["name" => "Lê Văn C", "class" => "CNTT1", "a11" => 6.0, "a12" => 7.8, "a2" => 6.6],
    ["name" => "Phạm Thị D", "class" => "CNTT3", "a11" => 5.5, "a12" => 6.4, "a2" => 5.7],
    ["name" => "Hoàng Văn E", "class" => "CNTT2", "a11" => 4.4, "a12" => 5.6, "a2" => 4.2]
];

echo "<h3>Danh sách 5 sinh viên</h3>";

foreach ($sinhvien as $sv) {
    $diem = tinhDiem($sv["a11"], $sv["a12"], $sv["a2"]);

    echo "Tên: " . $sv["name"] . "<br>";
    echo "Lớp: " . $sv["class"] . "<br>";
    echo "A11: " . $sv["a11"] . "<br>";
    echo "A12: " . $sv["a12"] . "<br>";
    echo "A2: " . $sv["a2"] . "<br>";
    echo "Điểm tổng kết: " . round($diem, 2) . "<br>";
    echo "Xếp loại: " . phanLoai($diem) . "<br><br>";
}

// Form nhập sinh viên
?>

<h3>Nhập thông tin sinh viên</h3>

<form method="post">
    Tên: <input type="text" name="name" required><br><br>
    Lớp: <input type="text" name="class" required><br><br>
    Điểm A11: <input type="number" name="a11" min="0" max="10" step="0.1" required><br><br>
    Điểm A12: <input type="number" name="a12" min="0" max="10" step="0.1" required><br><br>
    Điểm A2: <input type="number" name="a2" min="0" max="10" step="0.1" required><br><br>
    <input type="submit" name="submit" value="Tính điểm">
</form>

<?php
// Kiểm tra dữ liệu nhập vào
if (isset($_POST["submit"])) {
    $name = trim($_POST["name"]);
    $class = trim($_POST["class"]);
    $a11 = $_POST["a11"];
    $a12 = $_POST["a12"];
    $a2 = $_POST["a2"];

    if ($name == "" || $class == "") {
        echo "Tên và lớp không được để trống!";
    } elseif (!is_numeric($a11) || !is_numeric($a12) || !is_numeric($a2)
        || $a11 < 0 || $a11 > 10
        || $a12 < 0 || $a12 > 10
        || $a2 < 0 || $a2 > 10) {
        echo "Điểm phải là số từ 0 đến 10!";
    } else {
        $diem = tinhDiem($a11, $a12, $a2);

        echo "<h3>Kết quả</h3>";
        echo "Tên sinh viên: " . htmlspecialchars($name) . "<br>";
        echo "Điểm tổng kết: " . round($diem, 2) . "<br>";
        echo "Xếp loại: " . phanLoai($diem);
    }
}
?>
