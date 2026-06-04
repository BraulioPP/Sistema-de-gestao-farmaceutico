<?php
require_once 'conexao.php';

function verificarLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit();
    }
}

function verificarPermissao($perfil_necessario) {
    verificarLogin();
    
    $perfil_usuario = $_SESSION['usuario_perfil'];
    
    if ($perfil_necessario === 'admin' && $perfil_usuario !== 'super_admin' && $perfil_usuario !== 'admin') {
        header('Location: dashboard.php?erro=permissao');
        exit();
    }
    
    if ($perfil_necessario === 'super_admin' && $perfil_usuario !== 'super_admin') {
        header('Location: dashboard.php?erro=permissao');
        exit();
    }
}

function temPermissao($perfil_necessario) {
    $perfil_usuario = $_SESSION['usuario_perfil'];
    
    if ($perfil_necessario === 'admin') {
        return $perfil_usuario === 'super_admin' || $perfil_usuario === 'admin';
    }
    
    if ($perfil_necessario === 'super_admin') {
        return $perfil_usuario === 'super_admin';
    }
    
    return true;
}
?>