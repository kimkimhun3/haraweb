<div style="display: flex;align-items:center;padding:10px 20px 5px 20px;">
  <div class="tnl_item"></div>
  <div style="display: flex;margin-right:20px;max-width:600px;">
    <?php for ($i = 1; $i <= $tnlch; $i++) { ?>
      <div class="toggle_button" style="font-size:small;"><?php echo $arrLang["contents"]["udptunneling"]["channel"] . $i; ?></div>
    <?php }; ?>
  </div>
</div>
<div class="tnl_item_top">
  <div class="tnl_item">
    <?php echo $arrLang["contents"]["common"]["run_status"]; ?>
    <i class="fa-solid fa-rotate" name="status"></i>
  </div>
  <div style="display: flex;width:calc(150px*<?php echo $tnlch; ?>)">
    <?php for ($i = 0; $i < $tnlch; $i++) { ?>
      <div name="sts<?php echo $i + 1; ?>" class="sts_parent">
        <div class="sts_child"></div>
      </div>
    <?php }; ?>
  </div>
</div>
<div class="input_parent_area waku dashed tnl_logarea">
  <div style="display: flex;align-items:center;padding:10px 20px;">
    <div style="width: 100px;"><?php echo $arrLang["contents"]["udptunneling"]["log_setting"]; ?></div>
    <label style="margin-right:5px;">CH</label>
    <select name="log_ch" id="log_ch" style="width:80px;margin-right:20px;">
      <?php for ($i = 1; $i <= $tnlch; $i++) { ?>
        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
      <?php }; ?>
    </select>
    <div style="width: 120px;"><button type="button" class="btn btn1 btn-primary tnl" name="log" id="log_get"><?php echo $arrLang["contents"]["udptunneling"]["log_get"]; ?></button></div>
    <div style="width: 120px;"><button type="button" class="btn btn1 btn-primary tnl" name="log" id="log_clear"><?php echo $arrLang["contents"]["udptunneling"]["log_clear"]; ?></button></div>
  </div>
  <textarea id="logarea" style="height:380px;width:100%;" readonly></textarea>
</div>