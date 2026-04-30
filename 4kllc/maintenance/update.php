<?php
include_once '../header.php';
?>
<script type='text/javascript' src="<?php echo $root; ?>/js/form_update.js?ver=<?php echo filemtime($webdirectrypath . '/js/form_update.js').$obj["version"] ; ?>"></script>
<body>
  <?php include_once '../title.php'; ?>
  <div class="contents">
    <div class="modal-header setting_page_title">
      <h5 class="modal-title" id="modalTitle">
        <div style="display:flex;justify-content: flex-start;">
          <div class="sub_category"><?php echo $arrLang["contents"]["update"]["fileupdate"]; ?></div>
        </div>
      </h5>
    </div>
    <div class="contentHeader">
      <div class="contentArea">
        <form name="update" id="update" enctype="multipart/form-data">
          <input type="hidden" name="MAX_FILE_SIZE" value="367001600" />
          <table class="table1">
            <tr>
              <th style="width:200px;"><?php echo $arrLang["contents"]["update"]["fileselect"]; ?></th>
              <td>
                <div class="form-group form-row fileselect">
                  <label class="input-group-btn">
                    <span class="btn btn1 btn-secondary btn-sm choose"><?php echo $arrLang["contents"]["common"]["choose"]; ?></span>
                    <input type="file" style="display:none;" name="selectfiles[]" id="selectfile" multiple />
                  </label>
                  <input type="text" class="form-control form-control-sm" readonly="" id="filetext" style="width:70%;">
                </div>
              </td>
            </tr>
            <tr>
              <th><?php echo $arrLang["contents"]["update"]["upload_status"]; ?></th>
              <td style="text-align: left;">
                <progress value="0" id="prog" max=100 style="width: 80%;"></progress>(<span id="pv" style="color:#00b200">0%</span>)
              </td>
            </tr>
            <tr>
              <th><?php echo $arrLang["contents"]["update"]["update_status"]; ?></th>
              <td style="text-align: left;">
                <progress value="0" id="prog2" max=100 style="width: 80%;"></progress>(<span id="pv2" style="color:#00b200">0%</span>)
              </td>
            </tr>
          </table>
          <div style="width:100%;text-align:center;margin-top:20px;"><button type="submit" class="btn btn300 btn-primary" name="button" id="upload" style="width: 300px;" disabled><?php echo $arrLang["contents"]["update"]["button"]; ?></button></div>
        </form>
      </div>
    </div>
  </div>
</body>

</html>