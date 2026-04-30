<?php
require_once(dirname(__FILE__) . "/function/function.php");
LogOut("INFO", "[PAGE]" . $_SERVER['PHP_SELF']);
session_start();
if (!isLogin()) {
  echo "<script>top.location.href='/login';</script>";
  die();
};
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<?php require_once(dirname(__FILE__) . "/linkheader.php"); ?>

</head>

<body class="annexedtable">
  <div id="title"><?php echo $arrLang["contents"]["delivery"]["coding_mode"]; ?></div>
  <table style="width:1000px;">
    <thead>
      <tr>
        <th style="width:260px;"><?php echo $arrLang["contents"]["delivery"]["coding_mode"]; ?></th>
        <th style="width:90px;">P2P</th>
        <th style="width:90px;">RTSP<br><?php echo $arrLang["contents"]["common"]["server"]; ?></th>
        <th style="width:90px;">SRT<br><?php echo $arrLang["contents"]["common"]["server"]; ?></th>
        <th style="width:235px;"><?php echo $arrLang["contents"]["annexedtable"]["description"]; ?></th>
        <th style="width:235px;"><?php echo $arrLang["contents"]["annexedtable"]["notes"]; ?></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><?php echo $arrLang["contents"]["delivery"]["mode_bit_limit"]; ?></td>
        <td style="text-align: center;"><i class="fa-regular fa-circle"></i></td>
        <td style="text-align: center;"></td>
        <td style="text-align: center;"></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["sync_disp1"]; ?></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["sync_notes1"]; ?></td>
      </tr>
      <tr>
        <td><?php echo $arrLang["contents"]["delivery"]["mode_bit_nolimit"]; ?></td>
        <td style="text-align: center;"><i class="fa-regular fa-circle"></i></td>
        <td style="text-align: center;"><i class="fa-regular fa-circle"></i></td>
        <td style="text-align: center;"><i class="fa-regular fa-circle"></i></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["sync_disp2"]; ?></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["sync_notes2"]; ?></td>
      </tr>
      <tr>
        <td><?php echo $arrLang["contents"]["delivery"]["mode_fps"]; ?></td>
        <td style="text-align: center;"><i class="fa-regular fa-circle"></i></td>
        <td style="text-align: center;"><i class="fa-regular fa-circle"></i></td>
        <td style="text-align: center;"><i class="fa-regular fa-circle"></i></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["sync_disp3"]; ?></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["sync_notes3"]; ?></td>
      </tr>
      <tr>
        <td><?php echo $arrLang["contents"]["delivery"]["mode_low_fps"]; ?></td>
        <td style="text-align: center;"><i class="fa-regular fa-circle"></i></td>
        <td style="text-align: center;"></td>
        <td style="text-align: center;"></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["sync_disp4"]; ?></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["sync_notes4"]; ?></td>
      </tr>
    </tbody>
  </table>
</body>

</html>