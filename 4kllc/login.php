<?php
ini_set('display_errors', 'On');
require_once(dirname(__FILE__) . "/function/function.php");

$errMsg = "";
$login = false;
if (isset($_POST['username']) && isset($_POST['password'])) {
  if (isAccount($_POST['username'], $_POST['password'])) {
    session_start();
    if (file_exists($typefilename) && file_get_contents($typefilename) == 1) {
      $_SESSION[$obj["mode"]] = array("time" => time(), "user" => $_POST["username"]);
    }else{
      $_SESSION[$obj["mode"]."_p"] = array("time" => time(), "user" => $_POST["username"]);
    }
    $login = true;
  } else {
    $errMsg = $arrLang["message"]["no_account"];
  }
}

$submode = getSubMode();
$lang = $obj["language"];

?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <?php require_once(dirname(__FILE__) . "/linkheader.php"); ?>
  <script>
    <?php if ($login) { ?>
      location.href = "<?php echo $root; ?>/";
    <?php }; ?>
  </script>
</head>

<body style="background-color:#2A2D8E;">
  <div class="container4">
    <div class="form">
      <div>
        <div>
          <div style="margin-bottom:5px;"><img style="margin:10px;width:30%;height:30%;" src="<?php echo $root; ?>/image/hytec_text_small.png" alt="hytec_logo"></div>
          <div><img src="<?php echo $root; ?>/image/LLC-4000<?php echo $obj["submode"]; ?>.png" alt="LLC-4000_logo"></div>
          <div style="margin-top:5px;"><img src="<?php echo $root; ?>/image/<?php echo $obj["mode"]; ?>1.png" width="130px" height="34px" alt="type"></div>
        </div>
      </div>
      <div>
        <div><?php echo $errMsg; ?></div>
        <form name="login" id="login" method="post">
          <input type="text" name="username" class="form-control-sm " placeholder="<?php echo $arrLang["contents"]["login"]["username"]; ?>" maxlength="32">
          <div class="input-wrap">
            <input type="password" id="password" name="password" class="form-control-sm " placeholder="<?php echo $arrLang["contents"]["login"]["password"]; ?>" maxlength="32">
            <i class="toggle-pass fa-solid fa-eye-slash" style="color:gray;"></i>
          </div>
          <button type="submit" class="btn btn-primary login"><?php echo $arrLang["contents"]["login"]["login"]; ?></button>
        </form>
      </div>
    </div>
  </div>
</body>

</html>