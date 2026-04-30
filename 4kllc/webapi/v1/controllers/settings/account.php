<?php
require_once(dirname(__FILE__) . "/../../model/account.php");
class AccountController
{
  public $code = 200;
  public $url;
  public $request_body;
  function __construct()
  {
    $this->url = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'] . mb_substr($_SERVER['SCRIPT_NAME'], 0, -9) . basename(__FILE__, ".php") . "/";
    $this->request_body = json_decode(mb_convert_encoding(file_get_contents('php://input'), "UTF8", "ASCII,JIS,UTF-8,EUC-JP,SJIS-WIN"), true);
  }

  public function put()
  {
    global $obj;
    LogOut("INFO", "Account Setting Start");
    $put = $this->request_body;
    if (empty($put) || !is_array($put)) {
      $put = array();
    }
    LogOut("INFO", "body:" . json_encode($put));
    $account = new Account();
    $paramcheckrtn[] = $account->check_username($put["username"] ?? "");
    $paramcheckrtn[] = $account->check_password($put["password"] ?? "");
    $paramcheckrtn[] = $account->check_active_password($put["active_password"] ?? "");
    $paramcheckrtn = array_filter($paramcheckrtn, function ($value) {
      return $value !== null;
    });
    if (count($paramcheckrtn) > 0) {
      throw new InvalidParamException(array_values($paramcheckrtn));
    }
    $account->username = $put["username"];
    $account->password = password_hash($put["password"], PASSWORD_BCRYPT);
    ///////update network/////////////////////
    $obj["user"] = $account;
    writeSettingData($obj);
    //////////////////////////////////////////
    $rtn = array("result" => 0);
    LogOut("INFO", "Account Setting End");
    if (isset($rtn)) {
      return $rtn;
    }
  }

  public function options(): array
  {
    header("Access-Control-Allow-Methods: OPTIONS,PUT");
    header("Access-Control-Allow-Headers: Content-Type");
    return [];
  }

  private function is_set($value): bool
  {
    return !(is_null($value) || $value === "");
  }
}
