<?php

require_once __DIR__ . '/app/Controllers/UsuariosController.php';

$controller = $_GET['controller'] ?? 'home';
$action     = $_GET['action']     ?? 'index';

if ($controller === 'usuarios') {

    $c = new UsuariosController();

    switch ($action) {
        case 'listar':    $c->listar();      break;
        case 'buscar':    $c->buscarPorId(); break;
        case 'criar':     $c->criar();       break;
        case 'atualizar': $c->atualizar();   break;
        case 'excluir':   $c->excluir();     break;
        default:
            echo 'Ação não encontrada.';
    }

} else {
    echo '<h1>AtendeLab</h1>';
    echo '<p>Use ?controller=usuarios&action=listar para testar.</p>';
}