<?php
require '../vendor/autoload.php';

use Bramus\Router\Router;
use App\Controllers\{CUsuario,
    CSession,
    CCajero,
    CProducto,
    CCategoria,
    CCliente,
    CFactura,
    COrdenCocina,
    CPedido,
    CPedidoProducto,
    CCaja
};

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: application/x-www-form-urlencoded, multipart/form-data, text/html, application/json');


CSession::getInstance()->start();
if (array_key_exists('usuario', $_SESSION)) {
    $router = new Router();

    $router->get('/', function () {
        $content = '../templates/layouts/blanck.html';
        include '../templates/layouts/base.html';
    });

    $router->mount('/cajero', function () use ($router) {
        $router->get('/', function () {
            $controller = new CCajero();
            $controller->showForm();
        });

        $router->post('/', function () {
            $controller = new CCajero();
            $controller->store($_POST);
        });
    });
    $router->mount('/categoria', function () use ($router) {
        $router->get('/', function () {
            $controller = new CCategoria();
            $controller->showForm();
        });

        $router->get('/(\d+)', '\App\Controllers\CCategoria@showForm');

        $router->post('/', function () {
            $controller = new CCategoria();
            $controller->store($_POST);
        });
    });
    $router->mount('/caja', function () use ($router) {
        $router->get('/', function () {
            $controller = new CCaja();
            $controller->showForm();
        });
        $router->get('/(\d+)', '\App\Controllers\CCaja@showForm');
        $router->post('/', function () {
            $controller = new CCaja();
            $controller->store($_POST);
        });
    });

    $router->mount('/producto', function () use ($router) {
        $router->get('/', function () {
            $controller = new CProducto();
            $controller->showForm();
        });
        $router->get('/(\d+)', '\App\Controllers\CProducto@showForm');
        $router->post('/', function () {
            $controller = new CProducto();
            $controller->store($_POST);
        });
    });

    $router->mount('/cliente', function () use ($router) {
        $router->get('/', function () {
            $controller = new CCliente();
            $controller->showForm();
        });

        $router->get('/(\d+)', '\App\Controllers\CCliente@showForm');

        $router->post('/', function () {
            $controller = new CCliente();
            $controller->store($_POST);
        });
    });

    $router->mount('/pedido', function () use ($router) {
        $router->get('/', function () {
            $controller = new CPedido();
            $controller->showList();
        });

        $router->get('/productos', '\App\Controllers\CPedido@showForm');
        $router->get('/productos/(\d+)', '\App\Controllers\CPedido@showFormPedido');

        $router->post('/productos', function () {
            $controller = new CPedido();
            $controller->storeProducto($_POST);
        });
    });

    $router->mount('/factura', function () use ($router) {
        $router->get('/', function () {
            $controller = new CFactura();
            $controller->showForm();
        });

        $router->post('/', function () {
            //        var_dump($_POST);
            $controller = new CFactura();
            $controller->store($_POST);
        });
    });
    $router->mount('/orden_cocina', function () use ($router) {
        $router->get('/', function () {
            $controller = new COrdenCocina();
            $controller->showForm();
        });

        $router->post('/', function () {
            //        var_dump($_POST);
            $controller = new COrdenCocina();
            $controller->store($_POST);
        });
    });

    $router->mount('/pedido_producto', function () use ($router) {
        $router->get('/', function () {
            $controller = new CPedidoProducto();
            $controller->showForm();
        });

        $router->post('/', function () {
            //        var_dump($_POST);
            $controller = new CPedidoProducto();
            $controller->store($_POST);
        });
    });

    $router->get('/logout', function () {
        $controller = new CUsuario();
        $controller->logout();
    });

    $router->set404(function () {
        header('Location: /');
    });

    $router->run();
} else {
    $pathUrl = $_SERVER['REQUEST_URI'] ?? '';
    $requestMethod = $_SERVER['REQUEST_METHOD'] ?? '';
    $controllerAuth = new CUsuario();

    $routes = [
        '/' => [
            'GET' => fn() => $controllerAuth->login(),
        ],
        '' => [
            'GET' => fn() => $controllerAuth->login(),
        ],
        '/login' => [
            'GET' => fn() => $controllerAuth->login(),
            'POST' => fn() => $controllerAuth->authenticate([...$_POST]),
        ],
        '/usuario' => [
            'GET' => fn() => $controllerAuth->userRegister(),
            'POST' => fn() => $controllerAuth->createUser([...$_POST]),
        ]
    ];

    if (isset($routes[$pathUrl][$requestMethod])) {
        $routes[$pathUrl][$requestMethod]();
    } else {
        http_response_code(404);
        echo "Ruta no encontrada.";
    }
}
