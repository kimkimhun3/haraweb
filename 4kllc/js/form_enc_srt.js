$(function () {
  $(document).on("change", "#a_codec", function () {
    var str = $(this).val();
    var aBitValue = $("#a_bitrate").val();
    //var v_codec_wrap = $("select#v_codec option[value='none']").parent().attr('class');
    if (str === "none") {
      $("#a_bitrate").addClass("is-readonly");
      if (!$("#abit_custom").hasClass("is-hidden")) {
        $("#abit_custom").addClass("is-hidden");
      }
      changeDoWrap($('select#v_codec option[value="none"]'));
       /*20241127 span wrap使用不可のため変更
      if (v_codec_wrap !== "wrap") {
        $('select#v_codec option[value="none"]').wrap("<span class='wrap'>");
      }*/
      $("#a_bitrate option").remove();
      for (value of arrABit_AAC["value"]) {
        $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
      }
      $("#a_bitrate").val(arrABit_AAC["default"]["cd"]).change();
    } else {
      $("#a_bitrate option").remove();
      $("#a_bitrate").removeClass("is-readonly");
      if (aBitValue == "custom") {
        $("#abit_custom").removeClass('is-hidden');
      }
      if (str == "opus") {
        for (value of arrABit_Opus["value"]) {
          $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
        }
        $("#a_bitrate option[value=" + arrABit_Opus["default"]["cd"] + "]").attr('selected', 'selected').change();
      } else {
        for (value of arrABit_AAC["value"]) {
          $("#a_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
        }
        $("#a_bitrate option[value=" + arrABit_AAC["default"]["cd"] + "]").attr('selected', 'selected').change();
      }
      changeDoUnWrap($('select#v_codec option[value="none"]'));
      /*20241127 span wrap使用不可のため変更
      if (v_codec_wrap == "wrap") {
        $('select#v_codec option[value="none"]').unwrap();
      }*/
    }
  });

  $.each(arrEncVCodec["value"], function (index, value) {
    if ($('#v_codec option[value="' + value["cd"] + '"]').length == 0) {
      $("#v_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
    }
  });
  $("#v_codec option[value=" + arrEncVCodec["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrACodec["value"], function (index, value) {
    if ($('#a_codec option[value="' + value["cd"] + '"]').length == 0) {
      $("#a_codec").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>").change();
    }
  });
  $("#a_codec option[value=" + arrACodec["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrIntra["value"], function (index, value) {
    $("#intra_type").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#intra_type option[value=" + arrIntra["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrLatencySrt["value"], function (index, value) {
    $("#latency").append('<option value="' + value + '">' + value + "</option>");
  });
  $("#latency option[value=" + arrLatencySrt["default"] + "]").attr('selected', 'selected').change();
  $.each(arrTsAlignment["value"], function (index, value) {
    $("#ts_alignment").append('<option value="' + value + '">' + value + "</option>");
  });
  $("#ts_alignment option[value=" + arrTsAlignment["default"] + "]").attr('selected', 'selected').change();
  $.each(arrAesSelect["value"], function (index, value) {
    $("#aes_select").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#aes_select option[value=" + arrAesSelect["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(arrVBit["value"], function (index, value) {
    $("#v_bitrate").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#v_bitrate option[value=" + arrVBit["default"]["cd"] + "]").attr('selected', 'selected').change();
  $.each(connection_mode_enc["value"], function (index, value) {
    $("#cnct_mode").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  });
  $("#cnct_mode option[value=" + connection_mode_enc["default"]["cd"] + "]").attr('selected', 'selected').change();
  for (value of arrCodingMode["value"]) {
    $("#coding_mode").append('<option value="' + value["cd"] + '">' + value["label"] + "</option>");
  }
  $("#coding_mode option[value=" + arrCodingModeP2P["default"]["cd"] + "]").attr('selected', 'selected').change();

  //To save
  $('#save').on('click', function () {
    isLogin();
    //$("#errorMsg").addClass("is-hidden");
    var settingType = "basic";
    if ($("button[name=back_detail_setting]").css('display') != "none") {
      settingType = "detail";
    }
    $("input[name=settingType]").val(settingType);
    if (!$("#basic").validate().form()) {
      return;
    }
    if (settingType == "detail") {
      if (!$("#detail").validate().form()) {
        return;
      }
    }
    $("input[name='id']").val(id);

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
            alert(arrLangMessage.result_ok);
            $('.inline_close').trigger('click');
          } else {
            $("#errorMsg").html(rtndata);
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
      cnct_mode: {
        required: true,
      },
      ip: {
        required: {
          depends: function () {
            if ($('select[name="cnct_mode"]').val() == "caller") {
              return true;
            } else {
              return false;
            }
          }
        },
        ip_domain: {
          depends: function () {
            if ($('select[name="cnct_mode"]').val() == "caller") {
              return true;
            } else {
              return false;
            }
          }
        },
        maxlength: 32
      },
      port: {
        required: true,
        portnumber: true
      },
      password: {
        required: {
          depends: function () {
            if ($('select[name="aes_select"]').val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        },
        alphanumber: {
          depends: function () {
            if ($('select[name="aes_select"]').val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        },
        aespassword: {
          depends: function () {
            if ($('select[name="aes_select"]').val() != "none") {
              return true;
            } else {
              return false;
            }
          }
        }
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
        a_bitrate: {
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
      desc:{
        maxlength:16
      }
    },
    errorElement: "div",
    errorPlacement: function (error, element) {
      if (element[0].name == "password") {
        error.appendTo(element.data('error_placement'));
      } else {
        if(element.next(".tooltip4kllc").length > 0){
          element = element.next(".tooltip4kllc");
        }
        error.insertAfter(element);
      }
    }
  });
  $('#detail').validate({
    rules: {
      minq: {
        required: true,
        digits: true,
        minq: true
      },
      intra_type:{
        required:true,
        isListValue:true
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
  $.each(data, function (index, value) {
    if(index == "desc"){
      $("#desc").html(value);
    }else if(index == "resolution" && inputInfo[2] == "auto"){
      $("#resolution").val("auto");
    }else if(index == "v_framerate" && inputInfo[4] == "auto"){
      $("#v_framerate").val("auto");
    }else{
      if (value !== "") {
        $("#" + index).val(value).change();
      }
    }
  })
  setNullResoFps(data);
}