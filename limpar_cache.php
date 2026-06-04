<?php
require_once 'auth.php';
verificarPermissao('super_admin');

header('Content-Type: application/json');

$cache_dir = sys_get_temp_dir();
$session_dir = session_save_path();

try {
    if (is_dir($session_dir)) {
        $files = glob($session_dir . '/*');
        foreach ($files as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
    
    if (function_exists('opcache_reset')) {
        opcache_reset();
    }
    
    echo json_encode(['success' => true, 'message' => 'Cache limpo com sucesso']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro ao limpar cache: ' . $e->getMessage()]);
}
?>
