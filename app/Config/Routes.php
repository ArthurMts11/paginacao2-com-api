<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('produtos', 'ProdutoController::index');

// Rotas de autenticação
$routes->get('cadastrar', 'UsuarioController::cadastrar');
$routes->post('salvar_usuario', 'UsuarioController::salvarUsuario');
$routes->get('login', 'UsuarioController::login');
$routes->post('login', 'UsuarioController::autenticar');
$routes->get('logout', 'UsuarioController::logout');

// Rota de teste de e-mail
$routes->get('email/teste', 'EmailController::enviar');

// Rotas de recuperação de senha
$routes->get('recuperar-senha', 'UsuarioController::recuperarSenha');
$routes->post('recuperar-senha', 'UsuarioController::enviarLinkRecuperacao');
$routes->get('redefinir-senha/(:any)', 'UsuarioController::redefinirSenha/$1');
$routes->post('redefinir-senha', 'UsuarioController::salvarNovaSenha');

// Página de acesso não autorizado
$routes->get('nao-autorizado', 'ErroController::naoAutorizado');

// Rotas exclusivas para admin
$routes->group('admin', ['filter' => 'admin:admin'], function ($routes) {
    $routes->get('produtos/novo', 'ProdutoController::novo');
    $routes->post('produtos/salvar', 'ProdutoController::salvar');
    $routes->get('produtos/editar/(:num)', 'ProdutoController::editar/$1');
    $routes->post('produtos/atualizar/(:num)', 'ProdutoController::atualizar/$1');
    $routes->get('produtos/excluir/(:num)', 'ProdutoController::excluir/$1');
});

//Estoques 
//retorna todos os produtos e seus estoques 

$routes->get('estoque', 'EstoqueController::index');

//retornar o fumulario para adicionar estoque para o Pruduto x
//o :num é o id do produto 
$routes->get('estoque/adicionar/(:num)', 'EstoqueController::adicionar/$1');

//retorna o fumulario para remover estoque do produto x 
$routes->get('estoque/remover/(:num)', 'EstoqueController::remover/$1');

//salvar o estoque do produto x 
$routes->post('estoque/salvar', 'EstoqueController::salvar');

//retornar o historico de movimentacoes de estoque do produto x 
$routes->get('estoque/historico/(:num)', 'EstoqueController::historico/$1');

//Rotas de api
$routes->get('api/status', 'Api\ApiController::api_status');
$routes->get('api/produtos', 'Api\ApiController::get_produtos');
$routes->post('api/checkout', 'Api\ApiController::checkout');
