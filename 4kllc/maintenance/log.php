<?php
include_once '../header.php';
?>
<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["log"]["log"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <form method="POST" action="<?php echo $root; ?>/function/ajaxLogDownload.php">
        <table class="table1">
          <tr>
            <div class="form-group">
              <th style="width:200px;"><?php echo $arrLang["contents"]["log"]["log_select"]; ?></th>
              <td style="text-align: left;">
                <div style="margin-right: 50px;">
                  <select name="log_kind">
                    <option value="1"><?php echo $arrLang["contents"]["log"]["syslog"]; ?></option>
                    <option value="2"><?php echo $arrLang["contents"]["log"]["applog"]; ?></option>
                  </select>
                </div>
              </td>
            </div>
          </tr>
        </table>
        <div style="width:100%;text-align:center;margin-top:20px;"><button type="submit" class="btn btn300 btn-primary" name="download" id="download" style="width: 300px;"><?php echo $arrLang["contents"]["log"]["download"]; ?></button></div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>