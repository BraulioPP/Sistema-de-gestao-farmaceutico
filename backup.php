<?php
require_once 'auth.php';
verificarPermissao('super_admin');

header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'farmacia_db';
$username = 'root';
$password = '';
$timestamp = date('Y-m-d_His');
$backup_dir = 'backups';
$backup_file = $backup_dir . '/farmacia_' . $timestamp . '.sql';

if (!is_dir($backup_dir)) mkdir($backup_dir, 0755, true);

$cmd = "mysqldump -h $host -u $username --password=\"$password\" $dbname > \"$backup_file\"";
$output = null;
$status = null;
exec($cmd, $output, $status);

if ($status === 0) {
    echo json_encode(['success' => true, 'message' => 'Backup realizado com sucesso', 'file' => $backup_file]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao realizar backup']);
}
?>
