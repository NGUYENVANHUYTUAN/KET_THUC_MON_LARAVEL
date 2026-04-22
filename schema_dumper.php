<?php
$conn = new mysqli("127.0.0.1", "root", "", "db_banhang", 3306);
$tables = ['type_products', 'products', 'users', 'bills', 'bill_detail'];
$schema = [];
foreach($tables as $table) {
    if ($result = $conn->query("SHOW COLUMNS FROM $table")) {
        while($row = $result->fetch_assoc()) {
            $schema[$table][] = $row['Field'];
        }
    }
}
file_put_contents("d:/xampp/htdocs/laravelproject/schema_dump.json", json_encode($schema, JSON_PRETTY_PRINT));
