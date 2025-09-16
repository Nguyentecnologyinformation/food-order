<?php
class Router {
    public function run(): void {
        $controller = $_GET['controller'] ?? 'home';
        $action = $_GET['action'] ?? 'index';
        $id = $_GET['id'] ?? null; // ✅ Lấy id từ URL nếu có

        $controllerName = ucfirst($controller) . 'Controller';
        $controllerFile = __DIR__ . "/../controllers/$controllerName.php";

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controllerObject = new $controllerName();

            if (method_exists($controllerObject, $action)) {
                // ✅ Nếu có ID thì truyền ID vào method
                if ($id !== null) {
                    $controllerObject->$action($id);
                } else {
                    $controllerObject->$action();
                }
            } else {
                echo "❌ Action '$action' không tồn tại trong $controllerName.";
            }
        } else {
            echo "❌ Controller '$controllerName' không tồn tại.";
        }
    }
}

