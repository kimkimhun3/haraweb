<?php
$mytitle = str_replace(".php", "", substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1));
if ($mytitle == "gps73c") {
  $mytitle = "delivery";
}
?>
<header class="ant-layout-header">
  <div class="ant-pro-global-header flex-leftright" style="min-width:440px;">
    <div class="page-title"><?php echo $arrLang["contents"][$mytitle]["page-title"]; ?></div>
    <div class="min-width:65px;">
      <a href="javascript:logout();" class="logout">
        <i class="fa-solid fa-right-from-bracket" style="margin-right:5px;"></i><?php echo $arrLang["contents"]["login"]["logout"]; ?>
      </a>
    </div>
  </div>
</header>