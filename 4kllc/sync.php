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
  <div id="title"><?php echo $arrLang["contents"]["streamin-p2p"]["coding_mode"]; ?></div>
  <table style="width:1000px;">
    <thead>
      <tr>
        <th style="width:220px;"><?php echo $arrLang["contents"]["annexedtable"]["synchronization_name"]; ?></th>
        <th style="width:220px;"><?php echo $arrLang["contents"]["annexedtable"]["selectable_functions"]; ?></th>
        <th style="width:280px;"><?php echo $arrLang["contents"]["annexedtable"]["description"]; ?></th>
        <th style="width:280px;"><?php echo $arrLang["contents"]["annexedtable"]["notes"]; ?></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><?php echo $arrLang["contents"]["streamin-p2p"]["p2p_func0"]; ?></td>
        <td id="0">RTP<br>RTP/RTCP</td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["coding_disp1"]; ?></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["coding_notes1"]; ?></td>
      </tr>
      <tr>
        <td><?php echo $arrLang["contents"]["streamin-p2p"]["p2p_func1"]; ?></td>
        <td id="1">RTP<br>RTP/RTCP<br>RTP+FEC<br>RTP/RTCP+FEC</td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["coding_disp2"]; ?></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["coding_notes2"]; ?></td>
      </tr>
      <tr>
        <td><?php echo $arrLang["contents"]["streamin-p2p"]["p2p_func2"]; ?></td>
        <td id="2">RTP<br>RTP/RTCP<br>RTP/RTCP+AVPF(<?php echo $arrLang["contents"]["common"]["re_sending"]; ?>)</td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["coding_disp3"]; ?></td>
        <td><?php echo $arrLang["contents"]["annexedtable"]["coding_notes3"]; ?></td>
      </tr>
    </tbody>
  </table>
</body>

</html>