<?php
$db = new mysqli('127.0.0.1', 'photobox', 'ghWxC4fRU7XpCPp6', 'photobox');
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}
// Update total_slots for frame ID 6 to 8
$db->query("UPDATE frames SET total_slots = 8 WHERE id = 6");
echo "Affected rows: " . $db->affected_rows . "\n";
$db->close();
