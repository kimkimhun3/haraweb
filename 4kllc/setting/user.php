<?php
include_once '../header.php';
$username = $obj["user"]["username"];
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_user.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_user.js') . $obj["version"]; ?>"></script>
<script>
  var settingUrl = '<?php echo $root; ?>/function/ajaxUserSetting.php';
</script>

<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["user"]["user_setting"]; ?></div>
        </div>
      </h5>
    </div>

    <div class="contentHeader">
      <div class="contentArea">
        <form name="user" id="user" method="post">
          <table class="table1">
            <tr>
              <th style="width:200px;"><?php echo $arrLang["contents"]["user"]["username"]; ?></th>
              <td style="text-align: left;">
                <div class="col-sm" style="position: relative;padding-left:0;">
                  <input class="form-control-sm inText ttip" type="text" name="username" id="username" value="<?php echo $username; ?>" maxlength="32" oninput="value = onlyAlphaNumber(value)" autocomplete="off" data-error_placement="#username_error">
                  <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["user_input"]; ?></div>
                </div>
                <label id="username_error" class="error_label"></label>
              </td>
            </tr>
            <tr>
              <th style="width:200px;"><?php echo $arrLang["contents"]["user"]["new_password"]; ?></th>
              <td style="text-align: left;">
                <div class="col-sm" style="position: relative;padding-left:0;">
                  <div class="input-wrap">
                    <input class="form-control-sm inText ttip" type="password" name="new_password" id="new_password" value="" maxlength="32" oninput="value = onlyAlphaNumber(value)" data-error_placement="#new_password_error">
                    <i class="toggle-pass fa-solid fa-eye-slash"></i>
                  </div>
                  <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["user_input"]; ?></div>
                </div>
                <label id="new_password_error" class="error_label"></label>
              </td>
            </tr>
            <tr>
              <th style="width:200px;"><?php echo $arrLang["contents"]["user"]["confirm_password"]; ?></th>
              <td style="text-align: left;">
                <div class="col-sm" style="position: relative;padding-left:0;">
                  <div class="input-wrap">
                    <input class="form-control-sm inText ttip" type="password" name="confirm_password" id="confirm_password" value="" maxlength="32" oninput="value = onlyAlphaNumber(value)" data-error_placement="#confirm_password_error">
                    <i class="toggle-pass fa-solid fa-eye-slash"></i>
                  </div>
                  <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["user_input"]; ?></div>
                </div>
                <label id="confirm_password_error" class="error_label"></label>
              </td>
            </tr>
            <tr>
              <th style="width:200px;"><?php echo $arrLang["contents"]["user"]["old_password"]; ?></th>
              <td style="text-align: left;">
                <div class="col-sm" style="position: relative;padding-left:0;">
                  <div class="input-wrap">
                    <input class="form-control-sm inText ttip" type="password" name="old_password" id="old_password" value="" maxlength="32" data-error_placement="#old_password_error">
                    <i class="toggle-pass fa-solid fa-eye-slash"></i>
                  </div>
                  <div class="tooltip4kllc"><?php echo $arrLang["tooltip"]["user_input"]; ?></div>
                </div>
                <label id="old_password_error" class="error_label"></label>
              </td>
            </tr>
          </table>
        </form>
        <div style="width: 100%;text-align:center;"><button type="button" class="btn btn300 btn-primary" name="save" id="save" style="width: 300px;"><?php echo $arrLang["contents"]["common"]["save"]; ?></button></div>
      </div>
    </div>
  </div>

</body>

</html>