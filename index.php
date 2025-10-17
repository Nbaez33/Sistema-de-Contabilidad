<?php
require_once 'config/Database.php';
require_once 'controllers/CuentaController.php';
require_once 'controllers/AsientoController.php';
require_once 'controllers/DetalleAsientoController.php';
require_once 'controllers/UsuarioController.php';

$path = $_GET['p'] ?? 'home';

switch($path){
    case 'cuentas':
        (new CuentaController())->listar();
        break;
    case 'cuentas_crear':
        (new CuentaController())->crear();
        break;
    case 'cuentas_editar':
        (new CuentaController())->editar();
        break;
    case 'cuentas_eliminar':
        (new CuentaController())->eliminar();
        break;
    case 'asientos':
        (new AsientoController())->listar();
        break;
    case 'asientos_crear':
        (new AsientoController())->crear();
        break;
    case 'diario':
        (new AsientoController())->diario();
        break;
    case 'mayor':
        (new AsientoController())->mayor();
        break;
    case 'balance':
        (new AsientoController())->balance();
        break;
    default:
        include 'views/layout.php';
}
