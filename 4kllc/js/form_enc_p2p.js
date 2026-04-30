
$(function () {
  //roiエリア選択
  $(".grid-cell").click(function () {
    //v_framerateが1以下時はroi設定無効化
    if(isOneUner()){
      return;
    }
    if ($(this).hasClass("colored")) {
      $(this).toggleClass("colored");
      $('[data-area=' + this.innerText + ']').remove();
    } else {
      if ($(".colored").length < 3) {
        $(this).toggleClass("colored");
        var originalElement = $("div[name='qualityArea']");
        var clonedElement = originalElement.clone();
        $(clonedElement).attr("name", "qualityAreaClone");
        $(clonedElement).attr("data-area", this.innerText);
        $("#qualityTop").append(clonedElement);
        clonedElement.find("label[name='quality']").text(this.innerText);
        $(clonedElement).removeClass("is-hidden");
      }
    }
    changeViewFps();
  });

  $(document).on("change", "#format", function () {
    if ($(this).val() == "ts") {
      $("#two_way_audio").val("off");
      $("#function").val("0").change();
      $(".for_rtp").addClass("is-hidden");
      $(".for_ts").removeClass("is-hidden");
      $(".for_ts").removeClass("is-hidden");
      changeDoWrap($('select#coding_mode option[value="lfn"]'));
      changeDoWrap($('select#coding_mode option[value="nbs"]'));
      $(".for_1underfps").addClass("is-hidden");
    } else {
      $(".for_1underfps").removeClass("is-hidden");
      if ($("#intra_type").val() == "slice") {
        $(".for_rtp").not($("#intra_cycle_area")).removeClass("is-hidden");
      } else {
        $(".for_rtp").removeClass("is-hidden");
      }
      $(".for_ts").addClass("is-hidden");
      changeDoUnWrap($('select#coding_mode option[value="lfn"]'));
      changeDoUnWrap($('select#coding_mode option[value="nbs"]'));
    }
    $("#two_way_audio").change();
    $('select#coding_mode').change();
    changeViewFps();
    windowHeightChange();
  });
  $('#two_way_ip').blur(function () {
    two_way_ip = this.value;
  });
  $(document).on("change", "#two_way_ip_multi", function () {
    if ($('input[name="two_way_ip_multi"]').is(':checked')) {
      $("#two_way_ip").val(two_way_ip);
      $("#two_way_ip").removeClass("is-readonly");
      autocomcsschange($("#two_way_ip"), 0);
      if ($("#two_way_ip").val() != "") {
        $("#two_way_ip").valid();
      }
    } else {
      $("#two_way_ip").val(ip);
      $("#two_way_ip").addClass("is-readonly");
      autocomcsschange($("#two_way_ip"), 1);
      if ($("#two_way_ip-error").length > 0) {
        $("#two_way_ip-error").remove();
        $("#two_way_ip").valid();
      }
    }
  });

  $(document).on("change", "#two_way_audio", function () {
    if ($(this).val() == "on") {
      $("#two_way_custom").removeClass("is-hidden");
      if ($("#two_way_port").val() != "") {
        $("#two_way_port").valid();
      }
    } else {
      $("#two_way_custom").addClass("is-hidden");
    }
    windowHeightChange();
  });
  $(document).on("change", "#a_codec", function () {
    var str = $(this).val();
    var aBitValue = $("#a_bitrate").val();
    //const wrap_twoway = $('select#two_way_audio option[value="on"]').parent().attr("class");
    if (str === "none") {
      $("#a_bitrate").addClass("is-readonly");
      if (!$("#abit_custom").hasClass("is-hidden")) {
        $("#abit_custom").addClass("is-hidden");
      }
      if($('select#two_way_audio option[value="on"]').css("display") !== "none"){
        changeDoWrap($('select#two_way_audio option[value="on"]'));
        $("select#two_way_audio").val("off").change();
      }
      changeDoWrap($('select#v_codec option[value="none"]'));
      /*20241127 span wrap使用不可のため変更
      if (wrap_twoway !== "wrap") {
        $('select#two_way_audio option[value="on"]').wrap('<span class="wrap"></span>');
        $("select#two_way_audio").val("off").change();
      }*/
      $("#a_bitrate option").remove();
      for (value of arrABit_AAC["value"]) {
        $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
      }
      $("#a_bitrate").val(arrABit_AAC["default"]["cd"]).change();
    } else {
      changeDoUnWrap($('select#two_way_audio option[value="on"]'));
      /*20241127 span wrap使用不可のため変更
      if (wrap_twoway == "wrap") {
        $("select#two_way_audio").val("off").change();
      }*/
      $("#a_bitrate option").remove();
      $("#a_bitrate").removeClass("is-readonly");
      if (aBitValue == "custom") {
        $("#abit_custom").removeClass('is-hidden');
      }
      if (str == "opus") {
        for (value of arrABit_Opus_p2p["value"]) {
          $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
        }
        $("#a_bitrate").val(arrABit_Opus_p2p["default"]["cd"]).change();
      } else {
        for (value of arrABit_AAC["value"]) {
          $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
        }
        $("#a_bitrate").val(arrABit_AAC["default"]["cd"]).change();
      }
      changeDoUnWrap($('select#v_codec option[value="none"]'));
    }
    changeViewFps();
  });
  $.each(arrVBit["value"], function (index, value) {
    $("#v_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#v_bitrate option[value=" + arrVBit["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrACodec["value"], function (index, value) {
    if ($('#a_codec option[value="' + value["cd"] + '"]').length == 0) {
      $("#a_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
  });
  $("#a_codec option[value=" + arrACodec["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrEncVCodec["value"], function (index, value) {
    if ($('#v_codec option[value="' + value["cd"] + '"]').length == 0) {
      $("#v_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
  });
  $("#v_codec option[value=" + arrEncVCodec["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrEncFunction["value"], function (index, value) {
    $("#function").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#function option[value=" + arrEncFunction["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrIntra["value"], function (index, value) {
    $("#intra_type").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#intra_type option[value=" + arrIntra["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrStorage["value"], function (index, value) {
    $("#storage_file").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#storage_file option[value=" + arrStorage["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrLatencyP2P["value"], function (index, value) {
    $("#two_way_latency").append('<option value="' + value + '">' + value + "</option>");
  });
  $("#two_way_latency option[value=" + arrLatencyP2P["default"] + "]").attr('selected', 'selected').change();
  for (value of arrCodingModeP2P["value"]) {
    $("#coding_mode").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  }
  $("#coding_mode option[value=" + arrCodingModeP2P["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrTsAlignment["value"], function (index, value) {
    $("#ts_alignment").append('<option value="' + value + '">' + value + "</option>");
  });
  $("#ts_alignment option[value=" + arrTsAlignment["default"] + "]").attr('selected', 'selected').change();

  $(document).on("change", "#cngc", function () {
    changeViewFps();
  });
  $(document).on("change", "#ip1_ipaddress", function () {
    $("#ip1_ipaddress_copy").text($("#ip1_ipaddress").val());
  });
  $(document).on("change", "#ip1_dport", function () {
    $("#ip1_dport_copy").text($("#ip1_dport").val());
  });

  $(document).on("change", "[id$='_dport']", function () {
    if (this.name == "ip1_dport") return false;
    if (this.name == "ip2_dport") {
      $("#ip2_ipaddress").valid();
    } else if (this.name == "ip3_dport") {
      $("#ip3_ipaddress").valid();
    } else if (this.name == "ip4_dport") {
      $("#ip4_ipaddress").valid();
    }
  });

  $(document).on("change", "[id$='_ipaddress']", function () {
    if (this.name == "ip1_ipaddress") return false;
    if (this.name == "ip2_ipaddress") {
      $("#ip2_dport").valid();
    } else if (this.name == "ip3_ipaddress") {
      $("#ip3_dport").valid();
    } else if (this.name == "ip4_ipaddress") {
      $("#ip4_dport").valid();
    }
  });

  $(document).on("change", "#function", function () {
    var txt = $(this).val();
    if (txt == 0 || (txt > 1 && txt < 6)) {
      changeDoWrap($("select#encryption option[value='on']"));
    } else if (txt != 0) {
      changeDoUnWrap($("select#encryption option[value='on']"));
    }
    $("#ip1_sport").valid();
    //Fec
    if (txt >= 3) {
      changeDoWrap($("select#intra_type option[value='vframe']"));
      //No Fec
    } else {
      changeDoUnWrap($("select#intra_type option[value='vframe']"));
    }
    //cngc
    checkCngc();
    changeViewFps();
  });
  $(document).on("change", "#encryption", function () {
    var txt = $(this).val();
    if (txt == "on") {
      if ($("#function").val() == 0 || ($("#function").val() > 2 && $("#function").val() < 6)) {
        $("#function").val(1);
      }
    }
  });
  $(document).on("change", "#storage_file", function () {
    if ($(this).val() == "off") {
      if (!$("#storage_path").hasClass('is-readonly')) {
        $("#storage_path").addClass("is-readonly");
      }
      $("#storage_path-error").remove();
      changeDoUnWrap($("select#intra_type option[value='slice']"));
      /*20241127 span wrap使用不可のため変更
      if ($("select#intra_type option[value='slice']").parent().attr('class') == "wrap") {
        $("select#intra_type option[value='slice']").unwrap();
      }*/
      autocomcsschange($("#storage_path"), 1);
    } else {
      if ($("#storage_path").hasClass('is-readonly')) {
        $("#storage_path").removeClass("is-readonly");
      }
      var intra_selected = $("select#intra_type").val();
      $("#storage_path-error").remove();
      changeDoWrap($("select#intra_type option[value='slice']"));
       /*20241127 span wrap使用不可のため変更
      if ($("select#intra_type option[value='slice']").parent().attr('class') !== "wrap") {
        $("select#intra_type option[value='slice']").wrap("<span class='wrap'>");
      }*/
      if (intra_selected == "slice") {
        $("select#intra_type").val("cframe");
      }
      autocomcsschange($("#storage_path"), 0);
    }
    changeViewFps();
  });
  $(document).on("change", "#intra_type", function () {
    if ($(this).val() == "slice") {
      if (!$("#intra_cycle_area").hasClass("is-hidden")) {
        $("#intra_cycle_area").addClass("is-hidden");
      }
    } else {
      if ($("#format").val() == "rtp") {
        if ($("#intra_cycle_area").hasClass("is-hidden")) {
          $("#intra_cycle_area").removeClass("is-hidden");
        }
      }
    }
    checkStorage();
  });
  $(document).on("change", "#ip1_sport", function () {
    $("#ip1_sport").valid();
  });
  $(document).on("change", "#multiple_delivery", function () {
    $("input[id$='_ipaddress']").not("input[id='ip1_ipaddress']").valid();
    $("input[id$='_dport']").not("input[id='ip1_dport']").valid();
    $("#ip1_sport").valid();
    var func_val = $("#function").val();
    if ($(this).is(':checked')) {
      $("#ip1_sport").addClass("is-readonly");
      $("input[id$='_ipaddress']").not("input[id='ip1_ipaddress']").removeClass("is-readonly");
      $("input[id$='_dport']").not("input[id='ip1_dport']").removeClass("is-readonly");
      autocomcsschange($("#ip1_sport"), 1);
      autocomcsschange($("input[id$='_ipaddress']").not("input[id='ip1_ipaddress']"), 0);
      autocomcsschange($("input[id$='_dport']").not("input[id='ip1_dport']"), 0);
      if (func_val == "1" || func_val == "2" || func_val == "6" || func_val == "7" || func_val == "8") {
        $("#function").val("0").change();
      }
      if ($("input[id$='_ipaddress']").not("input[id='ip1_ipaddress']").val() != "") {
        $("input[id$='_ipaddress']").not("input[id='ip1_ipaddress']").valid();
      }
      if ($("input[id$='_dport']").not("input[id='ip1_dport']").val() != "") {
        $("input[id$='_dport']").not("input[id='ip1_dport']").valid();
      }
      $("#ip1_sport-error").remove();
      $("#ip1_sport").removeClass("error");
    } else {
      if ($("#ip1_sport").val() != "") {
        $("#ip1_sport").valid();
      }
      $("#ip1_sport").removeClass("is-readonly");
      $("input[id$='_ipaddress']").not("input[id='ip1_ipaddress']").addClass("is-readonly");
      $("input[id$='_dport']").not("input[id='ip1_dport']").addClass("is-readonly");
      autocomcsschange($("#ip1_sport"), 0);
      autocomcsschange($("input[id$='_ipaddress']").not("input[id='ip1_ipaddress']"), 1);
      autocomcsschange($("input[id$='_dport']").not("input[id='ip1_dport']"), 1);
      $("#function").val(func_val).change();
      $("div[id$='_ipaddress-error']").remove();
      $("div[id$='_dport-error']").remove();
      $("input[id$='_ipaddress']").removeClass("error");
      $("input[id$='_dport']").removeClass("error");
    }
    updateFunctionOptions();
  });
  $(document).on("change", "#v_framerate", function () {
    if($("#v_framerate-error").length > 0){
      $("#v_framerate-error").remove();
    }
    if(isOneUner()){
      $("#coding_mode").addClass("is-readonly");
      $("#intra_type").addClass("is-readonly");
      $("#intra_cycle").addClass("is-readonly");
      $("#roi_settingArea").addClass("is-hidden");
      $("#a_codec option:not([value='none'])").each(function (index) {
        changeDoWrap(this);
      });
    }else{
      $("#coding_mode").removeClass("is-readonly");
      $("#intra_type").removeClass("is-readonly");
      $("#intra_cycle").removeClass("is-readonly");
      $("#roi_settingArea").removeClass("is-hidden");
      $("#a_codec option:not([value='none'])").each(function (index) {
        changeDoUnWrap(this);
      });
    }
    checkCngc();
    checkStorage();
    updateFunctionOptions();
  });
  //符号化モード変更時の処理
  $(document).on("change", "#coding_mode", function () {
    if(this.value == "lfn"){
      $("#v_framerate").val("auto").change();
      $("#v_framerate option:not([value='auto'])").each(function(){
        changeDoWrap(this);
      });
    }else{
      $("#v_framerate option:not([value='auto'])").each(function(){
        changeDoUnWrap(this);
      });
      changeViewFps();
    }
  });
  //ネットワーク設定formの内容チェックルールとエラーメッセージ設定
  $('#basic').validate({
    rules: {
      ip1_ipaddress: {
        required: true,
        maxlength: 32,
        ip_domain: true
      },
      ip1_dport: {
        required: true,
        portnumberP2P: true,
        isEven: true
      },
      v_codec:{
        required:true,
        isListValue:true
      },
      coding_mode:{
        required:true,
        isListValue:true
      },
      a_codec:{
        required:true,
        isListValue:true
      },
      resolution: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      resolution_w: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        resolution_w: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        isDivisible32: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        }
      },
      resolution_h: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        resolution_h: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        isEven: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="resolution"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        }
      },
      v_bitrate_custom: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="v_bitrate"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        v_bitrate: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              if ($('select[name="v_bitrate"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        }
      },
      a_bitrate_custom: {
        required: {
          depends: function () {
            if ($('select[name="a_codec"]').val() != "none") {
              if ($('select[name="a_bitrate"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        },
        a_bitrate_P2P: {
          depends: function () {
            if ($('select[name="a_codec"]').val() != "none") {
              if ($('select[name="a_bitrate"]').val() == "custom") {
                return true;
              } else {
                return false;
              }
            }
            return false;
          }
        }
      },
      v_framerate: {
        required: {
          depends: function () {
            if ($('select[name="v_codec"]').val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      two_way_audio: {
        required: true
      },
      two_way_ip: {
        required: {
          depends: function () {
            if ($('select[name="two_way_audio"]').val() == "on" && $("#two_way_ip_multi").is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        },
        IP4Checker: {
          depends: function () {
            if ($('select[name="two_way_audio"]').val() == "on" && $("#two_way_ip_multi").is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        }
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
      ip1_sport: {
        required: {//RTCP:ONの時はSrc-Port必須
          depends: function () {
            if ($('select[name="function"]').val() == "1"
              || $('select[name="function"]').val() == "2"
              || $('select[name="function"]').val() == "6"
              || $('select[name="function"]').val() == "7"
              || $('select[name="function"]').val() == "8") {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: {//RTCP:ONの時はSrc-Port必須
          depends: function () {
            if ($('select[name="function"]').val() == "1"
              || $('select[name="function"]').val() == "2"
              || $('select[name="function"]').val() == "6"
              || $('select[name="function"]').val() == "7"
              || $('select[name="function"]').val() == "8") {
              return true;
            } else {
              if (!$('input[name="multiple_delivery"]').is(':checked') && this.value != "") {
                return true;
              } else {
                return false;
              }
            }
          }
        },
        isEven: {//RTCP:ONの時はSrc-Port必須
          depends: function () {
            if ($('select[name="function"]').val() == "1"
              || $('select[name="function"]').val() == "2"
              || $('select[name="function"]').val() == "6"
              || $('select[name="function"]').val() == "7"
              || $('select[name="function"]').val() == "8") {
              return true;
            } else {
              if (!$('input[name="multiple_delivery"]').is(':checked') && this.value != "") {
                return true;
              } else {
                return false;
              }
            }
          }
        }
      },
      ip2_ipaddress: {
        required: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked')
              && $.grep($("input[id$='_ipaddress']").not("input[id='ip1_ipaddress']").map(function (index, el) { return $(this).val(); }), function (e) { return e !== ""; }).length == 0) {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32,
        ip_domain: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ip2_dport: {
        required: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked')
              && $.grep($("input[id$='_dport']").not("input[id='ip1_dport']").map(function (index, el) { return $(this).val(); }), function (e) { return e !== ""; }).length == 0) {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        },
        isEven: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked')) {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ip3_ipaddress: {
        required: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked') && $('input[name="ip3_dport"]').val() != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32,
        ip_domain: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked') && $('input[name="ip3_dport"]').val() != "") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ip3_dport: {
        required: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked') && $('input[name="ip3_ipaddress"]').val() != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: true,
        isEven: true
      },
      ip4_ipaddress: {
        required: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked') && $('input[name="ip4_dport"]').val() != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32,
        ip_domain: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked') && $('input[name="ip4_dport"]').val() != "") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ip4_dport: {
        required: {
          depends: function () {
            if ($('input[name="multiple_delivery"]').is(':checked') && $('input[name="ip4_ipaddress"]').val() != "") {
              return true;
            } else {
              return false;
            }
          }
        },
        portnumberP2P: true,
        isEven: true
      },
      intra_type:{
        required:true,
        isListValue:true
      },
      ip_dscp: {
        required: true,
        digits: true,
        ip_dscp: true
      },
      ttl: {
        required: true,
        digits: true,
        ttl: true
      },
      rtp_mtu: {
        required: {
          depends: function () {
            if ($('select[name="format"]').val() == "rtp") {
              return true;
            } else {
              return false;
            }
          }
        },
        digits: {
          depends: function () {
            if ($('select[name="format"]').val() == "rtp") {
              return true;
            } else {
              return false;
            }
          }
        },
        rtp_mtu: {
          depends: function () {
            if ($('select[name="format"]').val() == "rtp") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      ts_alignment: {
        required: {
          depends: function () {
            if ($('select[name="format"]').val() == "ts") {
              return true;
            } else {
              return false;
            }
          }
        },
        digits: {
          depends: function () {
            if ($('select[name="format"]').val() == "ts") {
              return true;
            } else {
              return false;
            }
          }
        },
        ts_alignment: {
          depends: function () {
            if ($('select[name="format"]').val() == "ts") {
              return true;
            } else {
              return false;
            }
          }
        }
      },
      minq: {
        required: true,
        digits: true,
        minq: true
      },
      storage_path: {
        required: function () { return ($('select[name="storage_file"]').val() != "off"); },
        filename:function () { return ($('select[name="storage_file"]').val() != "off"); }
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
    if (!checkBitFps()) {
      alert(arrLangMessage.overbitfps);
      return false;
    }
    if (settingType == "detail") {
      if (!$("#detail").validate().form()) {
        return false;
      }
    }
    $("input[name='id']").val(id);

    if (confirm(arrLangMessage.save)) {
      $("#save").prop("disabled", true);
      dispLoading("");
      var obj = $('#basic').serialize();
      if (settingType == "detail") {
        //if($("#roi").val() != "none"){
        $.each($("div[name='qualityAreaClone']"), function (index, value) {
          let area_num = $(this).attr("data-area");
          let area_quality = $(this).find("select").val();
          var hiddenInput_area = $('<input>').attr({
            type: 'hidden',
            name: 'roi' + (index + 1) + '_area',
            value: area_num
          });
          $(this).append(hiddenInput_area);
          var hiddenInput_quality = $('<input>').attr({
            type: 'hidden',
            name: 'roi' + (index + 1) + '_quality',
            value: area_quality
          });
          $(this).append(hiddenInput_quality);
        });
        //}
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
            alert(arrLangMessage.result_ok);
            $('.inline_close').trigger('click');
          } else {
            $("#errorMsg").html(rtndata[0]);
            $("#errorMsg").removeClass("is-hidden");
            $(window).scrollTop($('body').position().top);
          }
        }
      }).fail(function (XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
      }).always(() => {
        $("#save").prop("disabled", false);
        removeLoading();
      });

    } else {
      return false;
    }
  });
});

function setData(data) {
  $("#id_text").text("ID : " + data.id);
  data.multiple_delivery = (data.hasOwnProperty('multiple_delivery') && typeof data.multiple_delivery === 'boolean') ? data.multiple_delivery : (data.ip1_sport == "" && (data.ip2_ipaddress != "" || data.ip3_ipaddress != "" || data.ip4_ipaddress != ""));
  data.format ??= 'rtp';
  data.cngc ??= "off";
  data.intra_type ??= 'slice';
  data.resolution ?? "auto";
  data.v_framerate ?? "auto";
  if(data.v_framerate === ""){
    data.v_framerate = "auto";
  }else if(data.v_framerate.indexOf("/") >= 0){
    data.cngc = "off";
    data.storage_file = "off";
  }
  if(data.cngc === false || data.cngc == "off"){
    data.cngc = "off";
  }else if(data.cngc === true){
    data.cngc = "on4";
  }
  if(data.resolution === ""){
    data.resolution = "auto";
  }
  $.each(data, function (index, value) {
    if (index == "two_way_ip_multi") {
      if (value) {
        $("#two_way_ip_multi").prop('checked', true).change();
      } else {
        $("#two_way_ip_multi").prop('checked', false).change();
      }
    }else if(index == "two_way_ip"){
      if($("#two_way_ip_multi").prop("checked")){
        $("#two_way_ip").val(value);
      }
    } else if (index == "multiple_delivery") {
      if (value) {
        $("#multiple_delivery").prop('checked', true).change();
      } else {
        $("#multiple_delivery").prop('checked', false).change();
      }
    } else if (index.match(/^roi\d+_area$/)) {
      if (data.format == "rtp" && data.v_framerate.indexOf("/") < 0) {
        $("#roi" + value).click();
        $('div[name="qualityAreaClone"][data-area="' + value + '"]').find("select").val();
      }
    } else if (index.match(/^roi\d+_quality$/)) {
      if (data.format == "rtp" && data.v_framerate.indexOf("/") < 0) {
        var matchResult = index.match(/^roi(\d+)_quality$/);
        let com = $("select[name='quality']")[matchResult[1]];
        $(com).val(value);
      }
    } else if(index == "resolution" && inputInfo["width"] == "auto"){
      $("#resolution").val("auto");
    } else if (index == "v_framerate"){
      if(inputInfo["fps"] !== "auto"){
        if(value.indexOf("/") >= 0) {
          $('#' + index + ' option').eq(Number(6 - value.substring(value.indexOf("/") + 1))).prop('selected', true);
          $('#v_framerate').trigger('change');
        }else{
          $("#v_framerate").val(value);
        }
      }else{
        $.each($("#v_framerate option[class='sfps']"), function (index, value) {
          changeDoWrap($("#v_framerate option[value='" + value.value + "']"));
        });
        $("#v_framerate").val("auto");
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
  })
  setNullResoFps(data);
  updateFunctionOptions();
}

function checkBitFps() {
  var func = $("#function").val();
  if (func >= 3 && func <= 8) {
    var bit = $("#v_bitrate").val();
    if (bit == "custom") {
      bit = $("#v_bitrate_custom").val();
    }
    var fps = $("#v_framerate").val();
    if (fps == "auto") {
      return true;
    }
    if (bit / fps > 500) {
      return false;
    }
  }
  return true;
}
function updateFunctionOptions() {
  let isMultipleDeliveryChecked = $("#multiple_delivery").is(':checked');
  let isOneUnerActive = isOneUner();

  // まず、#multiple_delivery の条件を適用
  $("#function option").each(function () {
    let val = parseInt($(this).val(), 10);

    if (isMultipleDeliveryChecked) {
      // #multiple_delivery がチェックされている場合 → 0,3,4,5 を表示、それ以外を非表示
      if ([0, 3, 4, 5].includes(val)) {
        changeDoUnWrap($(this));
      } else {
        changeDoWrap($(this));
      }
    } else {
      // すべての選択肢を一旦表示
      changeDoUnWrap($(this));
    }
  });

  // 次に、isOneUner() の条件を適用
  if (isOneUnerActive) {
    $("#function option").each(function () {
      let val = parseInt($(this).val(), 10);
      // 2以上の値を非表示（0,1 のみ表示）
      if (val >= 2) {
        changeDoWrap($(this));
      }
    });
  }
}

function checkCngc(){
  var cngc = $("#cngc").val();
  var func = $("#function").val();
  if(isOneUner()){
    $("#cngc").val("off");
    $("#cngc option[value^='on']").each(function(index, element) {
      changeDoWrap($(this));
    });
  }else{
    if(func == 1 || func == 2 || func == 6 || func == 7 || func == 8){
      $("#cngc option[value^='on']").each(function(index, element) {
        changeDoUnWrap($(this));
      });
      if(cngc == "off"){
        $("#cngc").val("off");
      }
    }else{
      $("#cngc option[value^='on']").each(function(index, element) {
        changeDoWrap($(this));
      });
    }
  }
}
function checkStorage(){
  var storage_file_selected = $("#storage_file").val();
  if($("#intra_type").val() == "slice" || isOneUner()){
    $("#storage_file option:not([value='off'])").each(function (index) {
      changeDoWrap(this);
    });
  }else{
    $("#storage_file option:not([value='off'])").each(function (index) {
      changeDoUnWrap(this);
    });
    $("#storage_file").val(storage_file_selected);
  }
}
function changeViewFps(){
  if(inputInfo["fps"] == "auto" || $("#v_codec").val() == "none"){
    return;
  }
  //ROIあり又は、輻輳ON又は、蓄積あり、音声有り、再送・FECの時は、fpsのリストから1/Nfpsを非表示
  if($('.grid-container .colored').length > 0 
  || $("#cngc").val() != "off" 
  || $("#storage_file").val() != "off"
  || $("#a_codec").val() != "none"
  || $("#function").val() >= 2 
){
    $.each($("#v_framerate option[class='sfps']"), function (index, value) {
      changeDoWrap($("#v_framerate option[value='" + value.value + "']"));
    });
  }else{
    if($("#coding_mode").val() != "lfn"){
      $.each($("#v_framerate option[class='sfps']"), function (index, value) {
        changeDoUnWrap($("#v_framerate option[value='" + value.value + "']"));
      });
    }
  }
  let fps = $("#v_framerate").val();
  
  if($("#v_framerate option[value='"+fps+"']").css("display") === "none"){
    $("#v_framerate").val("auto").change();
  }
}