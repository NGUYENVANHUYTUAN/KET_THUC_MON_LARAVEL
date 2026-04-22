<?php
$conn = new mysqli("127.0.0.1", "root", "", "db_banhang", 3306);
$conn->query("ALTER TABLE users ADD COLUMN level INT DEFAULT 3 COMMENT '1: admin, 2: ky thuat, 3: khach hang'");

$pass = password_hash("123456", PASSWORD_BCRYPT);
$sql = "INSERT INTO users (full_name, email, password, level, phone, address) VALUES ('Admin Trng', 'admin@example.com', '$pass', 1, '123456', 'Vietnam')";
if ($conn->query($sql) === TRUE) {
    echo "SUCCESS";
} else {
    echo "ERROR: " . $conn->error;
}
