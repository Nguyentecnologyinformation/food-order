<?php
require_once __DIR__ . "/app/core/Router.php";

$router = new Router();
$router->run();
// $controller = $_GET['controller'] ?? 'home';
// $action = $_GET['action'] ?? 'index';

// // Gọi controller tương ứng, sau đó gọi method tương ứng (như `index()`)
// // Format controller name: Ví dụ 'home' => 'HomeController'
// $controllerName = ucfirst(strtolower($controller)) . 'Controller';

// // Format file path: Ví dụ HomeController => app/controllers/HomeController.php
// $controllerFile = __DIR__ . "/app/controllers/$controllerName.php";

// // Kiểm tra file controller có tồn tại không
// if (file_exists($controllerFile)) {
//     require_once $controllerFile;

//     // Tạo đối tượng controller
//     $controllerObject = new $controllerName();

//     // Kiểm tra method (action) có tồn tại không
//     if (method_exists($controllerObject, $action)) {
//         // Gọi method
//         $controllerObject->$action();
//     } else {
//         echo "Method $action() không tồn tại trong controller $controllerName";
//     }
// } else {
//     echo "Controller $controllerName không tồn tại!";
// }


