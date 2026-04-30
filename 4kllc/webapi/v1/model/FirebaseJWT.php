<?php
require_once(dirname(__FILE__) . "/../../vendor/autoload.php");

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class FirebaseJWT
{
  private string $signer;
  private string $private_key;
  private string $public_key;

  public function __construct()
  {
    $this->signer = JWT_ALG;
    if (file_exists("C:/xampp/htdocs/debug.txt")) { //debug
      $this->private_key = file_get_contents(dirname(__FILE__) . '/../../config/private.pem');
      $this->public_key = file_get_contents(dirname(__FILE__) . '/../../config/public.pem');
    }else{
      $this->private_key = file_get_contents('/etc/apache2/webapi/private.pem');
      $this->public_key = file_get_contents('/etc/apache2/webapi/public.pem');
    }
  }

  // tokenの生成
  public function createToken($username): string
  {
    global $superusername;
    $role = "user";
    if ($username === $superusername) {
      $role = "admin";
    }
    $payload = [
      'iss' => JWT_ISSUER,
      'name' => $username,
      'iat' => time(),
      'role' => $role,
      'exp' => time() + JWT_EXPIRES,
      'nbf' => time()
    ];

    return JWT::encode($payload, $this->private_key, $this->signer);
  }

  // tokenの検証
  public function checkToken(string $jwt): bool
  {
    try {
      // 署名検証
      //$decoded = JWT::decode($jwt, $this->public_key, [$this->signer]);
      $decoded = JWT::decode($jwt, new Key($this->public_key, $this->signer));
      // iss検証
      if ($decoded->iss !== JWT_ISSUER) {
        throw new Exception('iss error');
      }

      // sub検証
      /*if ($decoded->sub !== 'Hello!') {
        throw new Exception('sub error');
      }*/
    } catch (Exception $e) {
      return false;
    }

    return true;
  }

  // tokenからデータを取得
  public function getData(string $jwt): array
  {
    return (array)JWT::decode($jwt, new Key($this->public_key, $this->signer));
  }
}
