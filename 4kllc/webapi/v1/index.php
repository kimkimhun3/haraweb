<?php
use function FastRoute\simpleDispatcher;

require_once(dirname(__FILE__) . "/../config/settingdata.php");
require_once(dirname(__FILE__) . "/model/exception.php");
require_once(dirname(__FILE__) ."/../vendor/autoload.php");
set_error_handler("customErrorHandler");

// routes.phpを読み込む
$routeDefinition = require dirname(__FILE__) .'/../config/routes.php';

if (file_exists("C:/xampp/htdocs/debug.txt")) { //debug
  $lockFile = fopen("request.lock", "w");
}else{
  $key = ftok(__FILE__, 'a');
  $sem = sem_get($key, 1, 0666, 1);
}

try {
  $dispatcher = simpleDispatcher($routeDefinition["routes"]);
  $json_required_routes = $config['json_required_routes'] ?? [];
  $httpMethod = $_SERVER['REQUEST_METHOD'];
  $uri = $_SERVER['REQUEST_URI'];
  // クエリ文字列を除外
  if (false !== $pos = strpos($uri, '?')) {
    $uri = substr($uri, 0, $pos);
  }
  $uri = rawurldecode($uri);
  $routeInfo = $dispatcher->dispatch($httpMethod, $uri);
  // ルート情報に基づいて処理を実行
  switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:
      throw new Exception("", 404);
      break;
    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
      throw new Exception("", 405);
      break;
    case FastRoute\Dispatcher::FOUND:
      //check the request body
      if (isJsonRequired($httpMethod, $uri, $routeDefinition['json_required_routes'])) {
        $body = file_get_contents('php://input');
        $json = json_decode($body, true);
        if (empty($body) || json_last_error() !== JSON_ERROR_NONE) {
          throw new llcException(400, "InvalidRequestBody", "Invalid or missing JSON body");
        }
      }
      $uriParts = explode('/', trim($uri, '/')); // URIを'/'で分割
      $module = $uriParts[2];
      if($module === "login"){
        $controller = $uriParts[2];
        $controllerPath = dirname(__FILE__) . "/controllers/{$controller}.php";
      }else{
        $controller = $uriParts[3];
        $controllerPath = dirname(__FILE__) . "/controllers/{$module}/{$controller}.php";
      }
      if (!file_exists($controllerPath)) {
        throw new Exception("", 500);
      }
      //check mode type
      if ($obj["mode"] == "Enc") {
        if ($controller == "instreams" || $controller == "output") {
          throw new Exception("", 403);
        }
      } else if ($obj["mode"] == "Dec") {
        if ($controller == "outstreams" || $controller == "input") {
          throw new Exception("", 403);
        }
      }

      $handler = $routeInfo[1];
      $vars = $routeInfo[2];
      list($controllerClass, $method) = explode('@', $handler);

      require_once $controllerPath;
      // クラスが定義されているかチェック
      if (!class_exists($controllerClass)) {
        throw new Exception("", 500);
      }
      // コントローラーのインスタンスを作成
      $controllerInstance = new $controllerClass();
      if (!method_exists($controllerInstance, $method)) {
        throw new Exception("Method {$method} not found in controller " . get_class($controllerInstance));
      }
      //排他制御開始
      if (file_exists("C:/xampp/htdocs/debug.txt")) { //debug
        if (!flock($lockFile, LOCK_EX | LOCK_NB)) {
          $lockFile = fopen("request.lock", "w");
        }
      }else{
        if (!sem_acquire($sem, true)) {
          throw new Exception("", 429);
        }
        // スクリプトがどんな理由で終了してもセマフォを解放
        register_shutdown_function(function() use ($sem) {
          sem_release($sem);
        });
      }
      //if (file_exists("C:/xampp/htdocs/debug.txt")) { //debug
      //}else{
        if (!file_exists(dirname(__FILE__) . "/../../../../.notoken")) {
          if (strtolower($controller) !== 'login') {
            $headers = apache_request_headers();
            $headers = array_change_key_case($headers, CASE_LOWER);
            if (!array_key_exists("authorization", $headers) || empty($headers["authorization"])) {
              throw new llcException(400, "Unauthorized", "authorization header is missing.");
            }
            $token = $headers['authorization'];
            include(dirname(__FILE__) . "/model/login.php");
            $login = new Login();
            $jwt = $login->checkAccount($token);
            if (!$jwt) {
              LogOut("DEBUG","JWT is invalid");
              throw new llcException(400, "Unauthorized", "Invalid JWT.");
            }
          }
        }
      //}

    $response = json_encode((new ReflectionMethod($controllerInstance, $method))->invokeArgs($controllerInstance, $vars));
    $response_code = property_exists($controllerInstance, 'code') ? $controllerInstance->code : 200;
    break;
  }
} catch (InvalidParamException | llcException $e) {
  if ($e->code < 400) {
    $response_code = 200;
  } else {
    $response_code = $e->code;
  }
  if (count((array)$e->invalid_params) > 0) {
    foreach ((array)$e->invalid_params as $key => $params) {
      if (array_values($params) === $params) {
        $e->invalid_params[$key] = ["name" => $params[0], "reason" => $params[1]];
      }
    }
  }
  $response = json_encode($e->getResult());
  LogOut("ERROR", "[response_code:" . $response_code . "] " . json_encode($response));
} catch (Exception $e) {
  $response = "null";
  $code = $e->getCode();
  $response_code = 500;
  if ($code > 0) {
    $response_code = $code;
    LogOut("ERROR", "[response_code:" . $response_code . "] " . $matches[1]);
  } else {
    LogOut("FATAL", $e->getFile());
    LogOut("FATAL", $e->getLine());
    LogOut("FATAL", $e->getMessage());
  }
} finally {
  if (file_exists("C:/xampp/htdocs/debug.txt")) { //debug
    if (is_resource($lockFile)) {
      if (flock($lockFile, LOCK_UN)) {
        fclose($lockFile);  // ハンドルを閉じる
      }
    }
  }else{
    if (sem_acquire($sem, true)) {
      sem_release($sem);
    }
  }
  if(!isset($response_code)){
    header("Content-Type: application/json; charset=utf-8", true, 500);
  }else{
    header("Content-Type: application/json; charset=utf-8", true, $response_code);
    if (isset($response) && $response != "null") {
      echo $response;
    }
  }
}