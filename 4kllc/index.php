<?php
require_once(dirname(__FILE__) . "/function/function.php");
session_start();
if (!isLogin()) {
  echo "<script>top.location.href='$root/login';</script>";
  die();
};
$account_type = GetAuthType();
if (isset($_POST['language'])) {
  if ($_POST["language"] == "en" || $_POST["language"] == "jp") {
    $obj['language'] = $_POST['language'];
    writeSettingData($obj);
    $arrLang = getLangData();
  }
}
$mode = $obj["mode"];
$lang = $obj["language"];
$submode = $obj["submode"];
$tnlsts = getTNLsts();
$session_name = $obj["mode"];
if (file_exists($typefilename) && file_get_contents($typefilename) == 1) {
} else {
  $session_name .= "_p";
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <?php require_once(dirname(__FILE__) . "/linkheader.php"); ?>
  <script>
    var langData;
    $.getJSON('readjson.php', function(jsonData) {
      langData = jsonData;
    });
    var root = "<?php echo $root; ?>";
    var ajaxIsLoginUrl = "<?php echo $root; ?>/function/ajaxIsLogin.php";
    $(function() {
      var viewch = getStatusCh();
      $("#language").val("<?php echo $lang; ?>");
      $("li").eq(viewch).trigger("click");
      if (viewch > 6) {
        if ("<?php echo $mode; ?>" == "Dec") {
          $("div.languageArea,div.maintenance").css("margin-top", "10px");
        }
      }
      var margin = $(window).height() - $(".hytec").height() - $(".llc").height() - $(".llc").height() - $(".menu").height() - $(".languageArea").height();
      if (margin < 0) {
        margin = 0;
      }
      $("div.languageArea").css("margin-top", margin + "px");
    });

    function getStatusCh() {
      let index = -1;
      const lis = document.querySelectorAll('li');
      for (let i = 0; i < lis.length; i++) {
        const div = lis[i].querySelector('div');
        if (div && div.id === 'status') {
          index = i;
          break;
        }
      }
      return index;
    }
  </script>
</head>

<body class="leftareaBody">
  <div class="allcontents">
    <div class="leftArea">
      <div class="hytec">
        <div><img style="margin-top:8px;width:40%;height:40%;" src="<?php echo $root; ?>/image/hytec_text_small.png" alt="hytec_logo"></div>
        <div><img src="<?php echo $root; ?>/image/<?php echo $mode; ?>1.png" alt="type"></div>
      </div>
      <div class="llc">
        <img src="<?php echo $root; ?>/image/LLC-4000<?php echo $obj["submode"]; ?>.png" alt="LLC-4000_logo">
      </div>
      <div class="menu">
        <div class="setting">
          <div class="flex">
            <div><img src="<?php echo $root; ?>/image/icon_setting.png"></div>
            <h2 id="setting_menu"><?php echo $arrLang["menu"]["setting_menu"]["title"]; ?></h2>
          </div>
          <ul id="setting" name="menu">
            <?php
            foreach ($arrLang["menu"]["setting_menu"]["menu"] as $key => $value) {
              if (is_array($value)) {
                if ($key == $mode) {
                  foreach ($value as $childkey => $encdecmenu) {
                    if (file_exists("./setting/" . $childkey . ".php")) {
                      if ($mode == "Enc" && $submode == "GM") {
                        if ($childkey == "delivery") {
                          echo "<li><div id='gps73c'>" . $encdecmenu . "</div></li>";
                        } else {
                          continue;
                        }
                      } else {
                        echo "<li><div id='" . $childkey . "'>" . $encdecmenu . "</div></li>";
                      }
                    }
                  }
                }
                if ($key == $submode) {
                  foreach ($value as $childkey => $encdecmenu) {
                    if (file_exists("./setting/" . $childkey . ".php")) {
                      echo "<li><div id='" . $childkey . "'>" . $encdecmenu . "</div></li>";
                    }
                  }
                }
              } else {
                if ($mode == "Enc" && $submode == "GM") {
                  if ($key == "ipfilter" || $key == "user") {
                    continue;
                  }
                }
                if ($key === "udptunneling") {
                  if ($tnlsts["ch"] == 0) {
                    continue;
                  }
                }
                if (file_exists("./setting/" . $key . ".php")) {
                  echo "<li><div id='" . $key . "'>" . $value . "</div></li>";
                }
              }
            }
            ?>
          </ul>
        </div>
        <div class="maintenance">
          <div class="flex">
            <div><img src="<?php echo $root; ?>/image/icon_maintenance.png"></div>
            <h2 id="maintenance_menu"><?php echo $arrLang["menu"]["maintenance_menu"]["title"]; ?></h2>
          </div>
          <ul id="maintenance" name="menu">
            <?php
            foreach ($arrLang["menu"]["maintenance_menu"]["menu"] as $key => $value) {
              if (file_exists("./maintenance/" . $key . ".php")) {
                echo "<li><div id='" . $key . "'>" . $value . "</div></li>";
              }
            }
            if ($_SESSION[$session_name]["user"] == "hytec-6061") {
              echo "<li><div id='debug'>" . $arrLang["contents"]["debug"]["debug"] . "</div></li>";
            }
            ?>
          </ul>
        </div>
      </div>
      <?php if ($submode != "GM") { ?>
        <div class="languageArea">
          <div class="flex">
            <div style="height:19px;margin-right:10px;"><i class="fa-lg fa-solid fa-globe" style="color:white;"></i></div>
            <div style="color:#fff;text-align:center"><?php echo $arrLang["contents"]["common"]["language"]; ?></div>
            <div style="margin-left:10px;height:19px;">
              <form method="POST">
                <select id="language" name="language" class="loginck">
                  <option value="en"><?php echo $arrLang["contents"]["language"]["en"]; ?></option>
                  <option value="jp"><?php echo $arrLang["contents"]["language"]["jp"]; ?></option>
                </select>
              </form>
            </div>
          </div>
        </div>
      <?php }; ?>
    </div>
    <div class="rightArea">
      <iframe loading="lazy" name="content" src="" id="rightContent"></iframe>
    </div>
  </div>
  <div id="dialog" style="display: none;">
  </div>
  <div id="msg_dialog">
    <span class="ui-helper-hidden-accessible"><input type="image" /></span>
    <div></div>
  </div>
</body>

</html>