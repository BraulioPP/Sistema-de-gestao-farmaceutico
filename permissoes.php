<?php
// Permission helper functions

function temPermissao($perfil_necessario) {
    if (!isset($_SESSION['usuario_perfil'])) {
        return false;
    }
    
    $perfil_usuario = $_SESSION['usuario_perfil'];
    
    // Super admin has all permissions
    if ($perfil_usuario === 'super_admin') {
        return true;
    }
    
    // Admin permissions
    if ($perfil_necessario === 'admin' && $perfil_usuario === 'admin') {
        return true;
    }
    
    // Atendente permissions
    if ($perfil_necessario === 'atendente' && $perfil_usuario === 'atendente') {
        return true;
    }
    
    // Check specific permissions
    if ($perfil_necessario === 'vendas' && ($perfil_usuario === 'admin' || $perfil_usuario === 'atendente')) {
        return true;
    }
    
    if ($perfil_necessario === 'consultar' && ($perfil_usuario === 'admin' || $perfil_usuario === 'atendente')) {
        return true;
    }
    
    return false;
}

function getPermissoesUsuario($perfil) {
    $permissoes = [
        'super_admin' => [
            'usuarios' => ['criar', 'editar', 'excluir', 'visualizar'],
            'medicamentos' => ['criar', 'editar', 'excluir', 'visualizar'],
            'categorias' => ['criar', 'editar', 'excluir', 'visualizar'],
            'clientes' => ['criar', 'editar', 'excluir', 'visualizar'],
            'fornecedores' => ['criar', 'editar', 'excluir', 'visualizar'],
            'vendas' => ['criar', 'editar', 'excluir', 'visualizar', 'cancelar'],
            'estoque' => ['criar', 'editar', 'excluir', 'visualizar'],
            'relatorios' => ['visualizar', 'exportar'],
            'configuracoes' => ['editar']
        ],
        'admin' => [
            'medicamentos' => ['criar', 'editar', 'excluir', 'visualizar'],
            'categorias' => ['criar', 'editar', 'excluir', 'visualizar'],
            'clientes' => ['criar', 'editar', 'excluir', 'visualizar'],
            'fornecedores' => ['criar', 'editar', 'excluir', 'visualizar'],
            'vendas' => ['criar', 'visualizar', 'cancelar'],
            'estoque' => ['criar', 'editar', 'visualizar'],
            'relatorios' => ['visualizar', 'exportar']
        ],
        'atendente' => [
            'clientes' => ['criar', 'editar', 'visualizar'],
            'vendas' => ['criar', 'visualizar'],
            'medicamentos' => ['visualizar'],
            'estoque' => ['visualizar']
        ]
    ];
    
    return isset($permissoes[$perfil]) ? $permissoes[$perfil] : [];
}

function verificarAcesso($modulo, $acao) {
    $permissoes = getPermissoesUsuario($_SESSION['usuario_perfil']);
    
    if (!isset($permissoes[$modulo])) {
        return false;
    }
    
    return in_array($acao, $permissoes[$modulo]);
}
?>