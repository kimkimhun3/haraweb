$(function () {
  jQuery.extend(jQuery.validator.messages, {
    required: arrLangValidation.required,
    equalTo: arrLangValidation.equalTo,
    range: arrLangValidation.range,
    maxlength: arrLangValidation.maxlength,
    number: arrLangValidation.number,
    digits: arrLangValidation.digits,
    pattern:arrLangValidation.filename
  });

  /**
 * IPアドレスチェック
 */
  $.validator.addMethod('IP4Checker', function (value, element) {
    if (this.optional(element)) {
      return true;
    }
    const regex = /^(([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\.){3}([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])$/;
    var result = value.match(regex);
    return result;
  }, arrLangValidation.invalid);

  /**
 * ポート番号チェック(1-65535)
 */
  $.validator.addMethod('portnumber', function (value, element) {
    var Flg = true;
    if (value == "") {
    }
    else if (!numberMaxMinCheck(value, 1, 65535)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.port);

  /**
* ポート番号チェックP2P用(1-65532)
*/
  $.validator.addMethod('portnumberP2P', function (value, element) {
    var Flg = true;
    if (value == "") {
    }
    else if (!numberMaxMinCheck(value, 1, 65532)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.port_p2p);

  /**
 * 偶数値チェック
 */
  $.validator.addMethod('isEven', function (value, element) {
    var Flg = true;
    if (value == "") {
    }
    if (value % 2 != 0) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.even);

  /**
 * 32単位チェック
 */
  $.validator.addMethod('isDivisible32', function (value, element) {
    var Flg = true;
    if (value == "") {
    }
    if (value % 32 != 0) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.indivisible32);

  /**
 * カスタム映像幅の範囲内チェック
 */
  $.validator.addMethod('resolution_w', function (value) {
    var Flg = true;
    if ($("#resolution").val() == "custom") {
      var reso_max = $("#resolution option:not([value='custom']):last").val();
      var reso_max_x = Number(reso_max.substr(0, reso_max.indexOf('x')));
      var reso_min_x = 128;
      if (!numberMaxMinCheck(value, reso_min_x, reso_max_x)) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.limit_ng);

  /**
 * カスタム映像高さの範囲内チェック
 */
  $.validator.addMethod('resolution_h', function (value) {
    var Flg = true;
    if ($("#resolution").val() == "custom") {
      var reso_max = $("#resolution option:not([value='custom']):last").val();
      var reso_max_y = Number(reso_max.substr(reso_max.indexOf('x') + 1));
      var reso_min_y = 90;
      if (!numberMaxMinCheck(value, reso_min_y, reso_max_y)) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.limit_ng);

  /**
 * framerateチェック
 */
  $.validator.addMethod('framerate', function (value) {
    var Flg = true;
    if (value == "") {
    }
    else if ($.isNumeric(value) === false || value < 2 || value > $("#v_framerate").children().eq(0).val() || value % 2 != 0) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.limit_ng);
  /**
    * Bitrate Custom Value Check
    */
  $.validator.addMethod('v_bitrate', function (value) {
    var Flg = true;
    if ($("#v_bitrate").val() == "custom") {
      if (!numberMaxMinCheck(value, 20, 25000)) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.vbit);
  /**
    * Bitrate Custom for VH4 Value Check
    */
  $.validator.addMethod('v_bitrate_vh4', function (value) {
    var Flg = true;
    if ($("#v_bitrate").val() == "custom") {
      if (!numberMaxMinCheck(value, 90, 6000)) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.vbit_vh4);
  /**
    *IP DSCP Value Check
    */
  $.validator.addMethod('ip_dscp', function (value) {
    var Flg = true;
    if (value == "" || !numberMaxMinCheck(value, 0, 63)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.dscp);

  /**
    *RTP MTU Value Check
    */
  $.validator.addMethod('rtp_mtu', function (value) {
    var Flg = true;
    if (value == "" || !numberMaxMinCheck(value, 600, 1400)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.rtp_mtu);

  /**
    *MinQ Value Check
    */
  $.validator.addMethod('minq', function (value) {
    var Flg = true;
    if (value == "" || !numberMaxMinCheck(value, 0, 51)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.minq);

  /**
    *a_bitrate custom Value Check
    */
  $.validator.addMethod('a_bitrate', function (value) {
    var Flg = true;
    if ($("#a_codec").val() == "none") {
      return Flg;
    }
    if ($("#a_bitrate").val() == "custom") {
      var a_bit = $("#a_codec").val();
      var max = 320;
      var min = 16;
      if (a_bit == "opus") {
        max = 160;
      } else {
        min = 64;
      }
      if (!numberMaxMinCheck(value, min, max)) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.avit);

  /**
  *a_bitrate(P2P) custom Value Check
  */
  $.validator.addMethod('a_bitrate_P2P', function (value) {
    var Flg = true;
    if ($("#a_codec").val() == "none") {
      return Flg;
    }
    if ($("#a_bitrate").val() == "custom") {
      var a_bit = $("#a_codec").val();
      var max = 320;
      var min = 8;
      if (a_bit == "opus") {
        max = 160;
      } else {
        min = 64;
      }
      if (!numberMaxMinCheck(value, min, max)) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.avit);
  /** 
    *MTU Value Check
    */
  $.validator.addMethod('mtu', function (value) {
    var Flg = true;
    if (value == "" || !numberMaxMinCheck(value, 600, 1500)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.mtu);


  $.validator.addMethod('server_ip', function (value) {
    var Flg = true;
    if ($('select[name="ntp_select"]').val() == "on-ip") {
      const regex = /^(([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])\.){3}([0-9]|[1-9][0-9]|1[0-9]{2}|2[0-4][0-9]|25[0-5])$/;
      var result = value.match(regex);
      Flg = result;
    }
    return Flg;
  }, arrLangValidation.invalid);

  $.validator.addMethod('alphanumber', function (value) {
    var Flg = true;
    if (value == "") {
      Flg = true;
    } else {
      if (value.match(/[^A-Za-z0-9]+/)) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.alphanumber);

  //AES passwordチェック
  $.validator.addMethod('aespassword', function (value) {
    var Flg = true;
    if ($("#aes_select").val() == "none") {
      return true;
    }
    if ($("#aes_select").val() == "aes128") {
      if (value.length < 10 || value.length > 16) {
        Flg = false;
      }
    } else {
      if (value.length < 17 || value.length > 32) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.aes);

  $.validator.addMethod('debug_vbit', function (value, element) {
    var Flg = true;
    if (!$('#video_data_bit').is(':checked')) {
      return true;
    }
    if (!numberMaxMinCheck(value, 20, startbit)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.limit_ng);

  $.validator.addMethod('ttl', function (value, element) {
    var Flg = true;
    if (!numberMaxMinCheck(value, 1, 255)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.limit_ng);
  $.validator.addMethod('storage_bit', function (value, element) {
    var Flg = true;
    if (!numberMaxMinCheck(value, 1000, 25000)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.limit_ng);
  /*
  RTSP username check
  */
  $.validator.addMethod('head_numerics', function (value, element) {
    var Flg = true;
    if ($.isNumeric(value.substr(0, 1))) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.head_numerics_ng);

  $.validator.addMethod('tnlend_code', function (value, element) {
    var Flg = true;
    var tmp = parseInt(value, 16);
    if (!$.isNumeric(tmp) || tmp < 0 || tmp > 255) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.tnl_end_code);
  $.validator.addMethod('tnlend_time', function (value, element) {
    var Flg = true;
    if (!numberMaxMinCheck(value, 10, 1000)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.tnl_end_time);
  $.validator.addMethod('ts_alignment', function (value, element) {
    var Flg = true;
    if (!numberMaxMinCheck(value, 3, 7)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.ts_alignment);
  $.validator.addMethod('switch_time', function (value, element) {
    var Flg = true;
    if (value != 0) {
      if (!numberMaxMinCheck(value, 5, 30)) {
        Flg = false;
      }
    }
    return Flg;
  }, arrLangValidation.limit_ng);
  $.validator.addMethod('roi_area', function (value, element) {
    var Flg = true;
    let roi = $("#roi").val();
    if (roi == 2) {
      if (element.id == "roi1_area") {
        if (value == $("#roi2_area").val()) {
          Flg = false;
        }
      } else if (element.id == "roi2_area") {
        if (value == $("#roi1_area").val()) {
          Flg = false;
        }
      }
    } else if (roi == 3) {
      if (element.id == "roi1_area") {
        if (value == $("#roi2_area").val() || value == $("#roi3_area").val()) {
          Flg = false;
        }
      } else if (element.id == "roi2_area") {
        if (value == $("#roi1_area").val() || value == $("#roi3_area").val()) {
          Flg = false;
        }
      } else if (element.id == "roi3_area") {
        if (value == $("#roi1_area").val() || value == $("#roi2_area").val()) {
          Flg = false;
        }
      }
    }
    return Flg;
  }, arrLangValidation.roiarea_ng);
  $.validator.addMethod('alphanumericsymbols', function (value, element) {
    var Flg = true;
    var regex = /^[a-zA-Z0-9.-]+$/;
    if (!regex.test(value)) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.alphanumericsymbols);

  $.validator.addMethod('ip_domain', function (value, element) {
    var Flg = true;
    var ipRegex = /^(25[0-5]|2[0-4][0-9]|[0-1]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[0-1]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[0-1]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[0-1]?[0-9][0-9]?)$/;
    var domainRegex = /^([a-zA-Z0-9]+(-[a-zA-Z0-9]+)?\.)+[a-zA-Z]{2,}$/;
    if (ipRegex.test(value)) {
      Flg = true;
    } else if (domainRegex.test(value)) {
      Flg = true;
    } else {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.ip_domain);

  $.validator.addMethod('subnetmask', function (value, element) {
    var Flg = true;
    var ipRegex = /^(25[0-5]|2[0-4][0-9]|[0-1]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[0-1]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[0-1]?[0-9][0-9]?)\.(25[0-5]|2[0-4][0-9]|[0-1]?[0-9][0-9]?)$/;
    if (!ipRegex.test(value) || value == "0.0.0.0") {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.invalid);
  $.validator.addMethod('isListValue', function (value, element) {
    var isValueInArray = false;
    const page = window.location.href.split('/').pop();
    var list;
    if (page.startsWith("delivery")) {
      if (element.id == "v_codec") {
        if (page.startsWith("delivery-webrtc")) {
          list = arrEncVCodecWebRTC["value"];
        } else {
          list = arrEncVCodec["value"];
        }
      } else if(element.id == "a_codec"){
        // list = arrACodec["value"];
          if (page.startsWith("delivery-webrtc")) {
            list = arrACodecWebRTC["value"];
          } else {
            list = arrACodec["value"];
          }

      } else if(element.id == "coding_mode"){
        if(page.startsWith("delivery-p2p")){
          list = arrCodingModeP2P["value"];
        } else if (page.startsWith("delivery-webrtc")) {
          list = arrCodingModeWebRTC["value"];
        }
          else{
          list = arrCodingMode["value"];
        }
      }
    } else if (page.startsWith("streamin")) {
      if (element.id == "v_codec") {
        list = arrDecVCodec["value"];
      }else if(element.id == "a_codec"){
        list = arrACodec["value"];
      }
    }
    if(element.id == "aes_select"){
      list = arrAesSelect["value"];
    }else if(element.id == "intra_type"){
      list = arrIntra["value"];
    }
    var isValueInArray = list.some(function (item) {
      return item.cd === value;
    });
    return isValueInArray;
  }, arrLangValidation.invalid)

  //filename check 
  $.validator.addMethod('filename', function (value,element) {
    return this.optional(element) || /^[a-zA-Z0-9\-_./]{1,32}$/.test(value);
    //return this.optional(element) || /^[a-zA-Z0-9\-_./]+$/.test(value);
  }, arrLangValidation.filename);

  /*$.validator.addMethod('desc', function (value, element) {
    var Flg = true;
    if (countBytes(value) > 16) {
      Flg = false;
    }
    return Flg;
  }, arrLangValidation.maxbite);*/
});