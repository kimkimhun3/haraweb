<?php
require_once(dirname(__FILE__) . "/function/function.php");
LogOut("INFO", "[PAGE]" . $_SERVER['PHP_SELF']);
session_start();
if (!isLogin()) {
  echo "<script>top.location.href='/login';</script>";
  die();
};
$parent = "parent";
if(strpos($_SERVER['PHP_SELF'],"delivery-") > 0 || strpos($_SERVER['PHP_SELF'],"streamin-") > 0){
  $parent = "parent.parent";
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <?php require_once(dirname(__FILE__) . "/linkheader.php"); ?>
  <script>
    var submode = "<?php echo $obj["submode"]; ?>";
    var root = "<?php echo $root; ?>";
    var switchtype = "<?php echo strtolower($obj["mode"]); ?>";
    var arrLang = <?php echo $parent; ?>.langData;
    var arrLangCommon = arrLang.contents.common;
    var arrLangStatus = arrLang.contents.encdec_status;
    var arrLangValidation = arrLang.validation;
    var arrLangMessage = arrLang.message;
    var getjsonUrl = "<?php echo $root; ?>/function/ajaxGetJson.php";
    var ajaxGetStatusUrl = "<?php echo $root; ?>/function/ajaxGetStatus.php";
    var ajaxCheckStatusUrl = "<?php echo $root; ?>/function/ajaxCheckStatus.php";
    var ajaxLogoutUrl = "<?php echo $root; ?>/function/ajaxLogout.php";
    var ajaxIsLoginUrl = "<?php echo $root; ?>/function/ajaxIsLogin.php";
    var ajaxUploadUrl = "<?php echo $root; ?>/function/ajaxUpload.php";
    var restartUrl = '<?php echo $root; ?>/function/ajaxRestart.php';
    var removalUrl = "<?php echo $root; ?>/function/ajaxUSBremoval.php";
    var loginurl = "/login";
    var mypage = window.location.href.split('/').pop().substring(0, (window.location.href.split('/').pop()).indexOf('.'));
    if (mypage == "streamin" || mypage == "delivery" || mypage == "output" || mypage == "input" || mypage == "network" || mypage == "ipfilter" || mypage == "statistics" || mypage == "debug") {} else {
      if (parent.$("#loading").length > 0) {
        parent.removeLoading();
      }
    }
  </script>
  <script type='text/javascript' src="<?php echo $root; ?>/api/js/modaal.js"></script>
  <script type='text/javascript' src="<?php echo $root; ?>/js/paramlist.js?ver=<?php echo filemtime($webdirectrypath . '/js/paramlist.js') . $obj["version"]; ?>"></script>
  <script type='text/javascript' src="<?php echo $root; ?>/js/validation.js?ver=<?php echo filemtime($webdirectrypath . '/js/validation.js') . $obj["version"]; ?>"></script>