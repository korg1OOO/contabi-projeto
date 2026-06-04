<?php

require_once __DIR__ . '/../app/core/Autoload.php';
require_once __DIR__ . '/../app/config/Config.php';

use app\core\Router;

$router = new Router();

// Raiz
$router->get('/', 'AutenticacaoController@login');

// Autenticação
$router->get('/login',   'AutenticacaoController@login');
$router->post('/logar',  'AutenticacaoController@logar');
$router->get('/logout',  'AutenticacaoController@logout');

// Propriedades Intelectuais
$router->get('/propriedades',           'PropriedadeIntelectualController@index');
$router->get('/propriedades/ver',       'PropriedadeIntelectualController@ver');
$router->get('/propriedades/cadastrar', 'PropriedadeIntelectualController@cadastrar');
$router->post('/propriedades/salvar',   'PropriedadeIntelectualController@salvar');
$router->get('/propriedades/editar',    'PropriedadeIntelectualController@editar');
$router->post('/propriedades/atualizar','PropriedadeIntelectualController@atualizar');
$router->get('/propriedades/excluir',   'PropriedadeIntelectualController@excluir');

// Despachos
$router->get('/despachos/cadastrar',  'DespachoController@cadastrar');
$router->post('/despachos/salvar',    'DespachoController@salvar');
$router->get('/despachos/excluir',    'DespachoController@excluir');

// Clientes
$router->get('/clientes',            'ClienteController@index');
$router->get('/clientes/cadastrar',  'ClienteController@cadastrar');
$router->post('/clientes/salvar',    'ClienteController@salvar');
$router->get('/clientes/editar',     'ClienteController@editar');
$router->post('/clientes/atualizar', 'ClienteController@atualizar');
$router->get('/clientes/excluir',    'ClienteController@excluir');

// Usuários
$router->get('/usuarios',            'UsuarioController@index');
$router->get('/usuarios/cadastrar',  'UsuarioController@cadastrar');
$router->post('/usuarios/salvar',    'UsuarioController@salvar');
$router->get('/usuarios/editar',     'UsuarioController@editar');
$router->post('/usuarios/atualizar', 'UsuarioController@atualizar');
$router->get('/usuarios/excluir',    'UsuarioController@excluir');

$router->run();
