<?php
include_once '../header.php';
$version = getVersion();
$appversion = $version[0];
$kernelversion = $version[1];
$fpgaversion = $version[2];
$carrierversion = $version[3];
$network = getNW("--ip");
$dns = getNW("--dns");
$myip = $network[0];
$netmask = $network[1];
$dgw = $network[2];
$dns1=$dns[0];
$dns2 = $dns[1];


?>
<body>
    <?php include_once '../title.php'; ?>
    <div class="contents">
        <div class="modal-header setting_page_title">
            <h5 class="modal-title" id="modalTitle">
                <div style="display:flex;justify-content: flex-start;">
                    <div class="sub_category"><?php echo $arrLang["contents"]["information"]["information"]; ?></div>
                </div>
            </h5>
        </div>
        <div class="contentHeader">
      <div class="contentArea">
          <table class="table1">
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["information"]["app_version"]; ?></th>
                <td style="text-align: left;">
                  <div style="margin-right: 50px;"><?php echo $appversion; ?></div>
                </td>
              </div>
            </tr>
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["information"]["carrier_version"]; ?></th>
                <td style="text-align: left;">
                  <div style="margin-right: 50px;"><?php echo $carrierversion."-".$fpgaversion; ?></div>
                </td>
              </div>
            </tr>
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["common"]["ipaddress"]; ?></th>
                <td style="text-align: left;">
                  <div style="margin-right: 50px;"><?php echo $myip; ?></div>
                </td>
              </div>
            </tr>
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["common"]["netmask"]; ?></th>
                <td style="text-align: left;">
                  <div style="margin-right: 50px;"><?php echo $netmask; ?></div>
                </td>
              </div>
            </tr>
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["common"]["dgw"]; ?></th>
                <td style="text-align: left;">
                  <div style="margin-right: 50px;"><?php echo $dgw; ?></div>
                </td>
              </div>
            </tr>
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["common"]["preferred_dns_ip"]; ?></th>
                <td style="text-align: left;">
                  <div style="margin-right: 50px;"><?php echo $dns1; ?></div>
                </td>
              </div>
            </tr>
            <tr>
              <div class="form-group">
                <th style="width:200px;"><?php echo $arrLang["contents"]["common"]["alternate_dns_ip"]; ?></th>
                <td style="text-align: left;">
                  <div style="margin-right: 50px;"><?php echo $dns2; ?></div>
                </td>
              </div>
            </tr>
          </table>
      </div>
</body>
</html>
