<?php
/**
 * Front Controller
 */

//start session
session_start();
//set time zone
date_default_timezone_set("Australia/Sydney");

//  get URI 
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// get routes
$routes = include __DIR__ . '/../routes.php';

if (!isset($routes[$uri])) {
    http_response_code(404);//set 404 header
    echo "404 Not Found";
    exit;
}

// parse controller@method
$handler = $routes[$uri];
list($controllerName, $method) = explode('@', $handler);

//get alongside controller and call method
require_once __DIR__ . '/../app/controllers/' . $controllerName . '.php';


// create service manually
include_once __DIR__ . '/../app/models/BookingService.php';
include_once __DIR__ . '/../app/models/UserService.php';
include_once __DIR__ . '/../config/inc_dbconnect.php';

$db = new Database();
$conn = $db->getConnection();

$userService = new UserService($conn);
$bookingService = new BookingService($conn);

// create controller and inject service manually
switch ($controllerName) {
    case 'LoginController':
        $controller = new LoginController($userService);
        break;
    
    case 'RegisterController':
        $controller = new RegisterController($userService);
        break;

    case 'BookController':
        $controller = new BookController($bookingService,$userService);
        break;

    case 'AdminController':
        $controller = new AdminController($bookingService,$userService);
        break;

    default:
        $controller = new $controllerName();
}

$controller->$method();
