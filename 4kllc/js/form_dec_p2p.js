
$(function () {
  $.each(arrJitter["value"], function (index, value) {
    $("select#jitter").append('<option value="' + value + '">' + value + "</option>");
  });
  $("#jitter option[value=" + arrJitter["default"] + "]").attr('selected', 'selected').change();
  $.each(arrDelayTime["value"], function (index, value) {
    $("select#delay_time").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#delay_time option[value=" + arrDelayTime["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrDecVCodec["value"], function (index, value) {
    if ($('#v_codec option[value="' + value["cd"] + '"]').length == 0) {
      $("#v_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
  });
  $("#v_codec option[value=" + arrDecVCodec["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrDecFunction["value"], function (index, value) {
    $("select#function").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#function option[value=" + arrDecFunction["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrStorage["value"], function (index, value) {
    $("#storage_file").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#storage_file option[value=" + arrStorage["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrStorageBit["value"], function (index, value) {
    $("#storage_bit").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#storage_bit option[value=" + arrStorageBit["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrSwitch["value"], function (index, value) {
    $("#switch").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#switch option[value=" + arrSwitch["default"]["cd"] + "]").attr('selected', 'selected').change();
  $('input[name^="recv_ip"]').blur(function () {
    var num = this.id.split("recv_ip")[1];
    if(num == ""){
      num = 1;
    }
    recv_ip[num - 1] = this.value;
  });
  $(document).on("change","#delay_time",function(){
    if($(this).val() == "custom"){
      $("#delay_time_custom_Area").removeClass("is-hidden");
    }else{
      $("#delay_time_custom_Area").addClass("is-hidden");
    }
  });
  $(document).on("change", "#switch", function () {
    if ($(this).val() == 1 || $(this).val() == 2) {
      $(".switch_detail").removeClass("is-hidden");
      if ($(this).val() == 1) {
        $(".switch_time").removeClass("is-hidden");
      } else {
        $(".switch_time").addClass("is-hidden");
      }
      $("#function").val(0).change();
      $("#sync").val(2).change();
    } else {
      $(".switch_detail").addClass("is-hidden");
      $(".switch_time").addClass("is-hidden");
    }
    
    windowHeightChange();
  });
  $(document).on("change", "input[name^='ip_multi']", function () {
    var num = "";
    var num2 = 0;
    if (this.value > 1) {
      num = this.value;
      num2 = this.value - 1;
    }
    if ($(this).is(':checked')) {
      $("#recv_ip" + num).removeClass("is-readonly");
      $("#recv_ip" + num).val(recv_ip[num2]);
      autocomcsschange($("#recv_ip" + num), 0);
      if ($("#recv_ip" + num).val() != "") {
        $("#recv_ip" + num).valid();
      }
    } else {
      $("#recv_ip" + num).addClass("is-readonly");
      $("#recv_ip" + num).val(ip);
      autocomcsschange($("#recv_ip" + num), 1);
      if ($("#recv_ip-error" + num).length > 0) {
        $("#recv_ip" + num).valid();
      }
    }
  });
  $(document).on("change", "#two_way_audio", function () {
    if ($(this).val() == "on") {
      $("#two_way_custom").removeClass("is-hidden");
    } else {
      $("#two_way_custom").addClass("is-hidden");
    }
    windowHeightChange();
  });
  $(document).on("change", "#sync", function () {
    if($(this).val() == 0){
      $.each($("#function option:not([value='0']):not([value='1'])"),function(index,value){
        changeDoWrap(this);
      });
    }else if($(this).val() == 1){
      $.each($("#function option[value!='2']"),function(index,value){
        changeDoUnWrap(this);
      });
      changeDoWrap($("#function option[value='2']"));
    }else{
      $.each($("#function option"),function(index,value){
        if(value.value > 2){
          changeDoWrap(this);
        }else{
          changeDoUnWrap(this);
        }
      });
    }
    if(this.value != 2){
      $("#dlyrc").val("on").change();
    }
    if(this.value == 0){
      $.each($("#storage_file option:not([value='off'])"),function(index,value){
        changeDoWrap(this);
      });
      $("#storage_file").val("off").change();
    }else{
      $.each($("#storage_file option:not([value='off'])"),function(index,value){
        changeDoUnWrap(this);
      });
    }
  });
  $(document).on("change", "#function", function () {
    //encryption off
    if ($(this).val() == "0" || $(this).val() == "2" || $(this).val() == "3") {
      changeDoWrap($("select#encryption option[value='on']"));
    } else {
      var select = $('select#encryption').val();
      changeDoUnWrap($("select#encryption option[value='on']"));
      $('select#encryption').val(select);
    }
    //encoder ip & port
    if ($(this).val() == "1" || $(this).val() == "2" || $(this).val() == "4") {
      if ($("#encip").hasClass("is-hidden")) {
        $("#encip").removeClass("is-hidden");
      }
    } else {
      if (!$("#encip").hasClass("is-hidden")) {
        $("#encip").addClass("is-hidden");
      }
    }
    //sync
    if ($(this).val() == "3" || $(this).val() == "4") {//FEC
      changeDoWrap($("select#sync option[value='0']"));
      changeDoWrap($("select#sync option[value='2']"));
      changeDoUnWrap($("select#sync option[value='1']"));
    } else if ($(this).val() == "2") {//AVPF
      changeDoWrap($("select#sync option[value='0']"));
      changeDoWrap($("select#sync option[value='1']"));
      changeDoUnWrap($("select#sync option[value='2']"));
    } else {//RTP 
      changeDoUnWrap($("select#sync option[value='2']"));
      changeDoUnWrap($("select#sync option[value='1']"));
      changeDoUnWrap($("select#sync option[value='0']"));
    }
    //cngc
    var cngc = $("#cngc").val();
    if($(this).val() == 1 || $(this).val() == 2 || $(this).val() == 4){
      changeDoUnWrap($("#cngc option[value='true']"));
      if(cngc == "false"){
        $("#cngc").val("false");
      }
    }else{
      changeDoWrap($("#cngc option[value='true']"));
    }
    setJitterDelayDlyrc();
    checkSwitch();
    windowHeightChange();
  });
  $(document).on("change", "#sync", function () {
    //latency menu change
    if ($(this).val() == 0 || $(this).val() == 1) {
      $("#novideo_area").addClass("is-hidden");
      $("#dlyrc_area").addClass("is-hidden");
      changeDoWrap($("select#jitter option[value='0']"));
    } else {
      $("#novideo_area").removeClass("is-hidden");
      $("#dlyrc_area").removeClass("is-hidden");
      changeDoUnWrap($("select#jitter option[value='0']"));
    }
    checkSwitch();
    windowHeightChange();
  });
  $(document).on("change", "#dlyrc", function () {
    setJitterDelayDlyrc();
  });
  $(document).on("change", "#a_codec", function () {
    var str = $(this).val();
    /*20241127 span wrap使用不可のため変更*/
    //const wrap_twoway = $('select#two_way_audio option[value="on"]').parent().attr("class");
    //const wrap_vcodec_none = $('#v_codec option[value="none"]').parent().attr("class");
    if (str === "none") {
      $("#two_way_bit").prop("disabled", true);
      if (!$("#abit_custom").hasClass("is-hidden")) {
        $("#abit_custom").addClass("is-hidden");
      }

      changeDoWrap($('select#v_codec option[value="none"]'));
      changeDoWrap($('select#two_way_audio option[value="on"]'));
      /*20241127 span wrap使用不可のため変更
      if (wrap_vcodec_none !== "wrap") {
        var select = $('select#v_codec').val();
        $('select#v_codec option[value="none"]').wrap('<span class="wrap"></span>');
        $('select#v_codec').val(select);
      }
      if (wrap_twoway != "wrap") {
        $('select#two_way_audio option[value="on"]').wrap('<span class="wrap"></span>').change();
      }*/
      for (value of arrABit_AAC["value"]) {
        $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
      }
      $("#a_bitrate").val(arrABit_AAC["default"]["cd"]).change();
    } else {
      $("#a_bitrate option").remove();
      $("#a_bitrate").prop("disabled", false);
      if (str == "opus") {
        $.each(arrABit_Opus_p2p["value"], function (index, value) {
          $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
        });
        $("#a_bitrate").val(arrABit_Opus_p2p["default"]["cd"]).change();
      } else {
        $.each(arrABit_AAC["value"], function (index, value) {
          $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
        });
        $("#a_bitrate").val(arrABit_AAC["default"]["cd"]).change();
      }
      changeDoUnWrap($('select#two_way_audio option[value="on"]'));
      changeDoUnWrap($('select#v_codec option[value="none"]'));
      /*if (wrap_twoway == "wrap") {
        var select = $('select#two_way_audio').val();
        $('select#two_way_audio option[value="on"]').unwrap();
        $('select#two_way_audio').val(select);
      }
      if (wrap_vcodec_none == "wrap") {
        $('select#v_codec option[value="none"]').unwrap();
      }*/
    }
  });

  $(document).on("change", "#storage_file", function () {
    if ($(this).val() == "off") {
      if (!$("#storage_path").hasClass('is-readonly')) {
        $("#storage_path").addClass("is-readonly");
      }
      if (!$("#storage_bit").hasClass('is-readonly')) {
        $("#storage_bit").addClass("is-readonly");
      }
      $("#storage_path-error").remove();
      autocomcsschange($("#storage_path"), 1);
    } else {
      if ($("#storage_path").hasClass('is-readonly')) {
        $("#storage_path").removeClass("is-readonly");
      }
      if ($("#storage_bit").hasClass('is-readonly')) {
        $("#storage_bit").removeClass("is-readonly");
      }
      autocomcsschange($("#storage_path"), 0);
    }
  });
  //To save
  $('#save').on('click', function () {
    isLogin();
    var settingType = "basic";
    if ($("button[name=back_detail_setting]").css('display') != "none") {
      settingType = "detail";
    }
    $("input[name=settingType]").val(settingType);

    if (!$("#basic").validate().form()) {
      return false;
    }
    if (settingType == "detail") {
      if (!$("#detail").validate().form()) {
        return false;
      }
    }

    $("input[name='id']").val(id);
    $("input[name='layerid']").val(layer);

    if (confirm(arrLangMessage.save)) {
      $("#save").prop("disabled", true);
      dispLoading("");
      var obj = $('#basic').serialize();
      if (settingType == "detail") {
        obj = $('#basic, #detail').serialize();
      }

      $.ajax({
        type: "POST",
        url: settingUrl,
        data: obj,
      }).done(function (rtndata) {
        if (!$.isArray(rtndata)) {
          alert(rtndata);
        } else {
          if (rtndata[0] == "OK") {
            window.parent.setData(rtndata[1]);
            //var mytr = window.parent.document.getElementById(id + "-" + layer);
            //$(mytr).children("td[name='status_txt']").text("");
            alert(arrLangMessage.result_ok);
            $('.inline_close').trigger('click');
          } else {
            $("#errorMsg").html(rtndata[0]);
            $("#errorMsg").removeClass("is-hidden");
            $(window).scrollTop($('body').position().top);
          }
        }
        removeLoading();
      }).fail(function (XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        console.log(error);
        removeLoading();
      }).always(() => {
        $("#save").prop("disabled", false);
      });

    } else {
      return false;
    }
  });

  //ネットワーク設定formの内容チェックルールとエラーメッセージ設定
  $('#basic').validate({
    rules: {
      switch_time: {
        required: {
          depends: function () {
            if ($('select[name="switch"]').val() == 1 || $('select[name="switch"]').val() == 2) {
              return true;
            } else {
              return false;
            }
          }
        },
        switch_time: {
          depends: function () {
            if ($('select[name="switch"]').val() == 1 || $('select[name="switch"]').val() == 2) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      recv_ip: {
        required: {
          depends: function () {
            if ($('input[name="ip_multi"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        },
        IP4Checker: {
          depends: function () {
            if ($('input[name="ip_multi"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      recv_port: {
        required: true,
        portnumberP2P: true,
        isEven: true
      },
      recv_ip2: {
        required: {
          depends: function () {
            if ($('input[name="ip_multi2"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        },
        IP4Checker: {
          depends: function () {
            if ($('input[name="ip_multi2"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      recv_port2: {
        required: {
          depends: function () {
            if ($('input[name="ip_multi2"]').is(':checked') || $("#recv_port3").val() != "" || $("#recv_port4").val() != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: true,
        isEven: true
      },
      recv_ip3: {
        required: {
          depends: function () {
            if ($('input[name="ip_multi3"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        },
        IP4Checker: {
          depends: function () {
            if ($('input[name="ip_multi3"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      recv_port3: {
        required: {
          depends: function () {
            if ($('input[name="ip_multi3"]').is(':checked') || $("#recv_port4").val() != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: true,
        isEven: true
      },
      recv_ip4: {
        required: {
          depends: function () {
            if ($('input[name="ip_multi4"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        },
        IP4Checker: {
          depends: function () {
            if ($('input[name="ip_multi4"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      recv_port4: {
        required: {
          depends: function () {
            if ($('input[name="ip_multi4"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: true,
        isEven: true
      },
      v_codec:{
        required:true,
        isListValue:true
      },
      a_codec:{
        required:true,
        isListValue:true
      },
      two_way_audio: {
        required: true
      },
      two_way_ip: {
        required: {
          depends: function () {
            if ($('select[name="two_way_audio"]').val() == "on") {
              return true;
            } else {
              return false;
            }
          }
        },
        ip_domain: {
          depends: function () {
            if ($('select[name="two_way_audio"]').val() == "on") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32
      },
      two_way_port: {
        required: {
          depends: function () {
            if ($('select[name="two_way_audio"]').val() == "on") {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: {
          depends: function () {
            if ($('select[name="two_way_audio"]').val() == "on") {
              return true;
            } else {
              return false;
            }
          }
        },
        isEven: {
          depends: function () {
            if ($('select[name="two_way_audio"]').val() == "on") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      a_bitrate: {
        required: {
          depends: function () {
            if ($('select[name="a_bitrate"]').val() == "custom") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      a_bitrate_custom: {
        required: {
          depends: function () {
            if ($('select[name="a_bitrate"]').val() == "custom") {
              return true;
            } else {
              return false;
            }
          }
        },
        a_bitrate_P2P: {
          depends: function () {
            if ($('select[name="a_bitrate"]').val() == "custom") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      delay_time_custom:{
        required: {
          depends: function () {
            if ($('select[name="delay_time"]').val() == "custom") {
              return true;
            } else {
              return false;
            }
          }
        },
        range: [100, 10000]
      },
      desc:{
        maxlength:16
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      if(element.next(".tooltip4kllc").length > 0){
        element = element.next(".tooltip4kllc");
      }
      error.insertAfter(element);
    }
  });
  $('#detail').validate({
    rules: {
      encoder_ip: {
        required: {
          depends: function () {
            if ($("#function").val() == "1" || $("#function").val() == "2" || $("#function").val() == "4") {
              return true;
            } else {
              return false;
            }
          }
        },
        ip_domain: {
          depends: function () {
            if ($("#function").val() == "1" || $("#function").val() == "2" || $("#function").val() == "4") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32
      },
      encoder_port: {
        required: {
          depends: function () {
            if ($("#function").val() == "1" || $("#function").val() == "2" || $("#function").val() == "4") {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: {
          depends: function () {
            if ($("#function").val() == "1" || $("#function").val() == "2" || $("#function").val() == "4") {
              return true;
            } else {
              return false;
            }
          }
        },
        isEven: {
          depends: function () {
            if ($("#function").val() == "1" || $("#function").val() == "2" || $("#function").val() == "4") {
              return true;
            } else {
              return false;
            }
          }
        },
      },
      ttl: {
        required: true,
        ttl: true
      },
      storage_path: {
        required: function () { return (layer == 0 && $('select[name="storage_file"]').val() != "off"); },
        filename :function () { return (layer == 0 && $('select[name="storage_file"]').val() != "off"); },
      },
      storage_bit: {
        required: function () { return (layer == 0 && $('select[name="storage_file"]').val() != "off"); },
        storage_bit: {
          depends: function () {
            if (layer == 0 && $('select[name="storage_file"]').val() != "off") {
              return true;
            } else {
              return false;
            }
          }
        }
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      if(element.next(".tooltip4kllc").length > 0){
        element = element.next(".tooltip4kllc");
      }
      error.insertAfter(element);
    }
  });
});
function setData(data) {
  $("#id_text").text("ID : " + data.id);
  var mydata = data.layer.filter(function (d) { return d.id == layer; })[0];
  mydata.switch ??= 0;
  mydata.cngc ??= false;
  mydata.storage_file ??='off';
  mydata.ip_multi2 ??= false;
  mydata.ip_multi3 ??= false;
  mydata.ip_multi4 ??= false;
  mydata.dlyrc ??= "on";
  mydata.two_way_audio = (mydata.a_codec === "none") ? "off" : mydata.two_way_audio;
  recv_ip[0] = mydata.recv_ip;
  recv_ip[1] = mydata.recv_ip2;
  recv_ip[2] = mydata.recv_ip3;
  recv_ip[3] = mydata.recv_ip4;
  if(mydata.sync < 2){
    mydata.dlyrc = "on";
  }
  $.each(mydata, function (index, value) {
    if (index == "ip_multi") {
      if (value) {
        $("#ip_multi").prop('checked', true).change();
      } else {
        $("#ip_multi").prop('checked', false).change();
      }
    } else if (index == "ip_multi2") {
      if (value) {
        $("#ip_multi2").prop('checked', true).change();
      } else {
        $("#ip_multi2").prop('checked', false).change();
      }
    } else if (index == "ip_multi3") {
      if (value) {
        $("#ip_multi3").prop('checked', true).change();
      } else {
        $("#ip_multi3").prop('checked', false).change();
      }
    } else if (index == "ip_multi4") {
      if (value) {
        $("#ip_multi4").prop('checked', true).change();
      } else {
        $("#ip_multi4").prop('checked', false).change();
      }
    }else if(index == "desc"){
      $("#desc").html(value);
    } else {
      if (value !== "") {
        if(value === true || value === false){
          $("#" + index).val(value.toString()).change();
        }else{
          $("#" + index).val(value).change();
        }
      }
    }
  });
  mydata = mydata;
}

function checkSwitch() {
  let select_function = $("#function").val();
  let select_sync = $("#sync").val();
  if (!(select_function == 0 && select_sync == 2)) {
    $.each($("#switch option:not([value='0'])"), function(index, value) {
      changeDoWrap(this);
    });
    $("#switch").val(0).change();
  }else{
    $.each($("#switch option"), function(index, value) {
      changeDoUnWrap(this);
    });
  }
}
function setJitterDelayDlyrc(){
  let sync = $("#sync").val();
  let fval = $("#function").val();
  let dlyrc = $("#dlyrc").val();
  if(fval == 2){
    if($("#detailBtn_back").css('display') != 'none'){
      if($("#delay_time_area").hasClass("is-hidden")){
        $("#detailBtn_back").prop("disabled",true);
      }
    }
    $("#buffer_area").addClass("is-hidden");
    $("#delay_time_area").removeClass("is-hidden");
    if($("#delay_time").val() == "custom"){
      $("#delay_time_custom_Area").removeClass("is-hidden");
    }
  }else{
    if($("#detailBtn_back").css('display') != 'none'){
      if($("#buffer_area").hasClass("is-hidden")){
        $("#detailBtn_back").prop("disabled",true);
      }
    }
    $("#buffer_area").removeClass("is-hidden");
    $("#delay_time_area").addClass("is-hidden");
    $("#delay_time_custom_Area").addClass("is-hidden");
  }
  if(sync < 2 || fval > 2){
    $("#label_b").text(arrLang["contents"]["streamin-p2p"]["buffer"]+"("+arrLangCommon.msecond+")");
    return;
  }
  if(dlyrc == "on" && fval == 2){
    $("#label_l").text(arrLang["contents"]["streamin-p2p"]["buffer"]+"("+arrLangCommon.second+")");
  }
  if(dlyrc == "on" && fval < 2){
    $("#label_b").text(arrLang["contents"]["streamin-p2p"]["buffer"]+"("+arrLangCommon.msecond+")");
  }
  if(dlyrc == "off" && fval == 2){
    $("#label_l").text(arrLang["contents"]["streamin-p2p"]["latetime"]+"("+arrLangCommon.second+")");
  }
  if(dlyrc == "off" && fval < 2){
    $("#label_b").text(arrLang["contents"]["streamin-p2p"]["latetime"]+"("+arrLangCommon.msecond+")");
  }
}