<?php
require_once(dirname(__FILE__) . "/../../config/settingdata.php");

class Account
{
  public $username;
  public $password;

  function __construct()
  {
    $rtn = readSettingData("user");
    if (isset($rtn["username"])) $this->password = $rtn["username"];
    if (isset($rtn["password"])) $this->password = $rtn["password"];
  }

  public function check_username($username)
  {
    if ($username === "") {
      return array("username", "required");
    }
    if (!checkPatternMatch("symbol", $username)) {
      return array("username", "must be alphanumeric ");
    }
  }

  public function check_password($password)
  {
    if ($password === "") {
      return array("password", "required");
    }
    if (!checkPatternMatch("symbol", $password)) {
      return array("password", "must be alphanumeric ");
    }
  }

  public function check_active_password($active_password)
  {
    if ($active_password === "") {
      return array("active_password", "required");
    }
    if (!password_verify($active_password, $this->password)) {
      return array("active_password", "not correct");
    }
  }
}
