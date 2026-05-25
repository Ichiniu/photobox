<?php
$db = new mysqli('127.0.0.1', 'photobox', 'ghWxC4fRU7XpCPp6', 'photobox');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
$res = $db->query("SELECT * FROM frames");
while ($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . " | Path: " . $row['image_path'] . " | Total Slots: " . $row['total_slots'] . " | Status: " . $row['status'] . "\n";
}
$db->close();
