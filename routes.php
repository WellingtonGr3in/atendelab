<?php

require_once __DIR__ . '/app/Controllers/UsuariosController.php';
require_once __DIR__ . '/app/Controllers/PessoasController.php';
require_once __DIR__ . '/app/Controllers/TiposAtendimentosController.php';
require_once __DIR__ . '/app/Controllers/AtendimentosController.php';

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
        default: echo 'Ação não encontrada.';
    }

} elseif ($controller === 'pessoas') {

    $c = new PessoasController();
    switch ($action) {
        case 'listar':    $c->listar();      break;
        case 'buscar':    $c->buscarPorId(); break;
        case 'criar':     $c->criar();       break;
        case 'atualizar': $c->atualizar();   break;
        case 'excluir':   $c->excluir();     break;
        default: echo 'Ação não encontrada.';
    }

} elseif ($controller === 'tipos_atendimentos') {

    $c = new TiposAtendimentosController();
    switch ($action) {
        case 'listar':    $c->listar();      break;
        case 'buscar':    $c->buscarPorId(); break;
        case 'criar':     $c->criar();       break;
        case 'atualizar': $c->atualizar();   break;
        case 'excluir':   $c->excluir();     break;
        default: echo 'Ação não encontrada.';
    }

} elseif ($controller === 'atendimentos') {

    $c = new AtendimentosController();
    switch ($action) {
        case 'listar':           $c->listar();          break;
        case 'buscar':           $c->buscarPorId();     break;
        case 'criar':            $c->criar();           break;
        case 'atualizar_status': $c->atualizarStatus(); break;
        default: echo 'Ação não encontrada.';
    }

} else {
    echo '<h1>AtendeLab</h1>';
    echo '<p>Use ?controller=usuarios&action=listar para testar.</p>';
}