<?php
require_once(dirname(__FILE__) . "/../model/FirebaseJWT.php");
require_once(dirname(__FILE__) . "/../../config/settingdata.php");
session_start();
use Firebase\JWT\JWT;

class LoginController
{
  public $code = 200;
  public $url;
  public $request_body;

  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function post()
  {
    global $arrLang_en,$tokenFile;
    LogOut("INFO", "Login Start");
    $post = $this->request_body;
    $invalid_params = [];
    if(!isset($post["username"]) || $post["username"] === ""){
      $invalid_params[] = array("username","required");
    }
    if(!isset($post["password"]) || $post["password"] === ""){
      $invalid_params[] = array("password","required");
    }
    if (count($invalid_params) > 0) {
      throw new InvalidParamException($invalid_params);
    }
    $username = $post['username'];
    $password = $post['password'];
    if (isAccount($username, $password)) {
      if (!$this->checkLoginUserTotal()) {
        throw new llcException(400, "LoginAcountOver", "Number of logged-in accounts exceeds the limit.");
      }
      $firebase_jwt = new FirebaseJWT();
      $jwt = $firebase_jwt->createToken($username);
      $rtn = array(
        "result" => 0,
        "data" => array(
          "token" => $jwt
        )
      );
      // 新しいトークンをファイルに追加
      file_put_contents($tokenFile, time() . ",$jwt\n", FILE_APPEND);
    } else {
      throw new llcException(400, "Login Error", $arrLang_en["message"]["no_account"]);
    }

    LogOut("INFO", "Login End");
    if (isset($rtn)) {
      return $rtn;
    }
  }

  public function checkAccount($token)
  {
    $firebase_jwt = new FirebaseJWT();
    $jwt = $firebase_jwt->checkToken($token);
    return $jwt;
  }

  private function checkLoginUserTotal()
  {
    global $maxTokens;
    $validTokens = $this->getValidTokens();
    if (count($validTokens) >= $maxTokens) {
      return false;
    }
    return true;
  }

  // ファイルから有効なトークンを取得（期限切れを削除）
  function getValidTokens() {
    global $tokenFile, $tokenLifetime;
    $dir = dirname($tokenFile);
    if (!is_writable($dir)) {
      //chmod($dir, 0777); // ディレクトリの書き込み権限を付与
      shell_exec("sudo chmod 0777 $dir");
    }
    if (!file_exists($tokenFile)) {
      file_put_contents($tokenFile, ""); // ファイルがなければ作成
    }
    $lines = file($tokenFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $validTokens = [];
    $now = time();
    foreach ($lines as $line) {
      list($timestamp, $token) = explode(",", $line);
      if (($now - (int)$timestamp) < $tokenLifetime) {
          $validTokens[] = "$timestamp,$token"; // 有効なトークンを保持
      }
    }
    // ファイルを更新（期限切れを削除）
    file_put_contents($tokenFile, implode("\n", $validTokens) . "\n");
    return $validTokens;
  }
}
