<?php
class exclusiveControl
{
  public $lockFile = '/usr/share/apache2/default-site/.lock';
  /**
   * ロックファイルを作成する
   * @param unknown $bid
   */
  public function make_lock_file()
  {
    touch($this->lockFile);
  }


  /**
   * ロックファイルを削除する。
   * @param unknown $bid
   */
  public function delete_lock_file()
  {
    unlink($this->lockFile);
  }


  /**
   * ロックファイルの存在確認
   * @param unknown $bid
   * @return true = 処理続行、false = エラーを出して中断
   */
  public function check_lock_file()
  {
    //ファイルチェック
    if (file_exists($this->lockFile)) {
      return false;
    }
    return true;
  }
}
