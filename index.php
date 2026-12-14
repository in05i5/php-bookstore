
<?php
$conn = new mysqli(
    "users-db",
    "root",
    "123456",
    "bookstore_vn",
    3306
);

if ($conn->connect_error) {
    die("Loi ket noi MySQL: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$sql = "SELECT masach, tensach, mota, gia FROM sach";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bookstore</title>
</head>
<body>
    <h1>QUAN LY NHA SACH</h1>

    <table border="1" cellpadding="10">
        <tr>
            <th>Ma sach</th>
            <th>Ten sach</th>
            <th>Mo ta</th>
            <th>Gia</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($row['masach']) ?></td>
            <td><?= htmlspecialchars($row['tensach']) ?></td>
            <td><?= htmlspecialchars($row['mota']) ?></td>
            <td><?= number_format($row['gia']) ?> VND</td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>
