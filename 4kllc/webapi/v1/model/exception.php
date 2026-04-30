<?php

class llcException extends Exception
{
  public $title = "";
  public $code = 400;
  public $type = "";
  public $invalid_params;
  public function __construct($result, $type, $title, $invalid_params = null)
  {
    //parent::__construct('WebAPIの接続に失敗しました。', 800);
    $this->code = (int)$result;
    $this->title = $title;
    $this->type = $type;
    if ($invalid_params != null && count($invalid_params) > 0) {
      $this->invalid_params = $invalid_params;
    }
  }
  public function getResult()
  {
    $rtn = array(
      "result" => $this->code,
      "type" => $this->type,
      "title" => $this->title
    );
    if ($this->invalid_params != null) {
      $rtn["invalid_params"] = $this->invalid_params;
    }
    return $rtn;
  }
}

class InvalidParamException extends Exception
{
  public $code = 400;
  public $type = "InvalidParameters";
  public $title = "Your request parameters are invalid.";
  public $invalid_params;
  public function __construct($invalid_params)
  {
    $this->invalid_params = $invalid_params;
  }
  public function getResult()
  {
    $rtn = array(
      "result" => $this->code,
      "type" => $this->type,
      "title" => $this->title
    );
    $rtn["invalid_params"] = $this->invalid_params;
    return $rtn;
  }
}
