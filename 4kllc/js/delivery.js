
$(function () {
  $("#cngc_dialog").dialog({
    position: { my: "center", at: "center top", of: window },
    autoOpen: false,
    draggable: true,
    dialogClass: 'dialogWithDropShadow',
    modal: true,
    width: 1250,
    title: arrLang.contents.delivery.cngc_btn,
    beforeClose: function (event, ui) {
      dispLoading("");
      stopTimer();
      loginKeep($("#cngc_dialog"));
      cngcRenew();
    },
    close: function (event, ui) {
      $("#cngc_dialog").addClass("is-hidden");
      removeLoading();
    }
  });
  $("#cngc").on("click", function () {
    isLogin();
    if (settingData.active_id == 0) {
      alert(arrLangMessage.enc_not_run);
      return false;
    }
    if (settingData.active_id > 4) {
      alert(arrLangMessage.p2p_notactive);
      return false;
    }
    if (settingData.data[settingData.active_id - 1].cngc === false || settingData.data[settingData.active_id - 1].cngc == "off") {
      alert(arrLangMessage.cngc_off);
      return false;
    }
    dispLoading("");
    ajaxCheckStatus(settingData.active_id).done(function (result) {
      if (!result) {
        alert(arrLangMessage.enc_not_run);
        removeLoading();
        return false;
      }
      totalLostNum = 0;
      $("#cngc_dialog").dialog("open");
      $("#cngc_dialog").removeClass("is-hidden");
      $("#cngc_start").click();
    });
  });
  $("#cngc_start").on("click", function () {
    $.ajax({
      type: "POST",
      url: ajaxGetCngUrl,
      datatype: "json",
      data: { cnt: debugCnt }
    }).done(function (cngdata) {
      if (cngdata.status) {
        setPause(false);
        $("#ylabel").css("visibility", "visible");
        isErrorFlg = false;
        startTimer();
      } else {
        if (typeof cngdata.msg !== "undefined") {
          alert(cngdata.msg);
        }
        removeLoading();
      }
    });
  });
  $('#cngc_stop').on('click', function () {
    dispLoading("");
    isErrorFlg = false;
    setPause(true, "noall");
    setTimeout(function () {
      removeLoading();
    }, 2000);
    stopTimer();
  });
  $("#cngc_renew").on("click", function () {
    dispLoading("");
    cngcRenew();
    /*setPause(false);
    $("#ylabel").css("visibility","visible");*/
    $("#cngc_start").click();
  });
  $("#start").on('click', function () {
    var id = $("#start_id").val();
    var id2 = 0;
    var confirm_msg = confirm_msg = arrLangMessage["save"];
    if (id != "0") {
      //未設定はNG
      if ($("tr[id='data" + id + "'] td[name='vcodec']").text() == "" && $("tr[id='data" + id + "'] td[name='vcodec']").children().length == 0) {
        alert(arrLangMessage["ng_id"]);
        return false;
      }
    }
    if ($('#start_id2').is(':visible')) {
      id2 = $('#start_id2').val();
    }
    if (id2 > 0) {
      //未設定はNG
      if ($("tr[id='data" + id2 + "'] td[name='vcodec']").text() == "" && $("tr[id='data" + id2 + "'] td[name='vcodec']").children().length == 0) {
        alert(arrLangMessage["ng_id"]);
        return false;
      }
    }
    if (!confirm(confirm_msg)) {
      return false;
    } else {
      dispLoading("");
      $.ajax({
        type: "POST",
        url: root + "/function/ajaxEncDec.php",
        data: {
          "id": id,
          "id2": id2,
          "type": "start"
        },
        datatype: "json"
      }).done(function (data) {
        alert(data.msg);
        if (data.result) {
          settingData.start_id = id;
          settingData.start_id2 = id2;
        }
        removeLoading();
      }).fail(function (XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        alert(arrLangMessage["result_error"]);
        removeLoading();
      });
    }
  });

  $("#stop").on('click', function () {
    if (!confirm(arrLangMessage.stop_confirm)) {
      return false;
    }
    dispLoading("");
    $.ajax({
      type: "POST",
      url: root + "/function/ajaxEncDec.php",
      data: {
        "id": 0,
        "type": "stop"
      },
      datatype: "json"
    }).done(function (data) {
      if (data.errnum < 0) {
        alert(data.msg);
        removeLoading();
        return false;
      }
      settingData.active_id = 0;
      isRun = false;
      setStatus(data);
      alert(data.msg);
      removeLoading();
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      alert(arrLangMessage["result_error"]);
      removeLoading();
    });
  });

  $("#active").on('click', function () {
    var id = $("#active_id").val();
    if (id == "") return false;
    if (id != 0) {
      //未設定はNG
      if ($("tr[id='data" + id + "'] td[name='vcodec']").text() == "" && $("tr[id='data" + id + "'] td[name='vcodec']").children().length == 0) {
        alert(arrLangMessage["ng_id"]);
        return false;
      }
    }
    if (!confirm(arrLangMessage["execut"])) {
      return false;
    } else {
      dispLoading("");
      $.ajax({
        type: "POST",
        url: root + "/function/ajaxEncDec.php",
        data: {
          "id": id,
          "type": "active"
        },
        datatype: "json"
      }).done(function (data) {
        if (data.errnum < 0) {
          alert(data.msg);
          removeLoading();
          return false;
        }
        if (typeof data.active !== "undefined") {
          settingData.active_id = data.active;
          //$("#active_id").val(data.active);
        }
        $.when(
          getStatus()
        ).done(function () {
          alert(data["msg"]);
          removeLoading();
        }).fail(function (jqXHR, textStatus, error) {
          if (XMLHttpRequest.status == 401) {
            top.location.href = "/";
            return;
          }
          console.log(error);
        });

      }).fail(function (XMLHttpRequest, textStatus, error) {
        if (XMLHttpRequest.status == 401) {
          top.location.href = "/";
          return;
        }
        alert(arrLangMessage["result_error"]);
        removeLoading();
      });
    }
  });
  $("a").on('keydown', function (e) {
    return false;
  });
  $("#iframe").modaal({
    type: 'iframe',
    width: 750,
    height: 800,
    id: 'p2p-ifame',
    before_close: function (modal_wrapper) {
      isLogin();
    },
    after_close: function (modal_wrapper) {
      modalFlg = false;
    }
  })
  $("#iframe_rtsp").modaal({
    type: 'iframe',
    width: 750,
    height: 800,
    id: 'rtsp-ifame',
    before_close: function (modal_wrapper) {
      isLogin();
    },
    after_close: function () {
      modalFlg = false;
    }
  })
  $("#iframe_srt").modaal({
    type: 'iframe',
    width: 750,
    height: 835,
    id: 'srt-ifame',
    before_close: function (modal_wrapper) {
      isLogin();
    },
    after_close: function () {
      modalFlg = false;
    }
  })
  $("#iframe_webrtc").modaal({
    type: 'iframe',
    width: 750,
    height: 835,
    id: 'webrtc-ifame',
    before_close: function (modal_wrapper) {
      isLogin();
    },
    after_close: function () {
      modalFlg = false;
    }
  })
});

function goDelete(id) {
  if (id == 1 || id == 11 || id == 21 || id == 31) return;
  var id2 = 0;
  if ($('#start_id2').is(':visible')) {
    id2 = settingData.start_id2;
  }
  if (id == settingData.start_id || id == id2 || (isRun && id == settingData.active_id)) {
    alert(arrLangMessage["ng_id_delete"]);
    return false;
  }
  if (!confirm(arrLangMessage["delete"])) {
    removeLoading();
    return false;
  }
  dispLoading("");
  ajaxCheckStatus(id).done(function (result) {
    if (result) {
      isRun = true;
      alert(arrLangMessage["enc_ope_error"]);
      removeLoading();
      return false;
    } else {
      isRun = false;
    }
    $.ajax({
      type: "POST",
      url: root + "/function/ajaxEncDec.php",
      data: {
        "id": id,
        "type": "delete",
      }
    }).done(function (data) {
      if (!data.result) {
        alert(data.msg);
        removeLoading();
        return false;
      }
      $("#data" + id).children("td").slice(3).text("");
      $("#data" + id + " td[name='delete'] i").addClass("visibility-hidden");
      if(settingData.active_id == id){
        settingData.active_id = 0;
        getStatus();
      }
      alert(data.msg);
      removeLoading();
    }).fail(function (XMLHttpRequest, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      alert(error);
      removeLoading();
    });
  }).fail(function (XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
  });
}

function goSetting(id) {
  if (modalFlg) return;
  modalFlg = true;
  dispLoading("");
  ajaxCheckStatus(id).done(function (result) {
    if (result) {
      isRun = true;
    } else {
      isRun = false;
    }
    selectid = String(id);
    if (selectid < 10) {
      $("#iframe").click();
    } else if (selectid < 20) {
      $("#iframe_rtsp").click();
    } else if (selectid < 30) {
      $("#iframe_srt").click();
    } else {
      $("#iframe_webrtc").click();
    }
  }).fail(function (XMLHttpRequest, textStatus, error) {
    if (XMLHttpRequest.status == 401) {
      top.location.href = "/";
      return;
    }
  }).always(() => {
    removeLoading();
  });
}

function getStatus() {
  return $.Deferred(function () {
    var self = this;
    $.ajax({
      type: "POST",
      url: ajaxGetStatusUrl,
      datatype: "json"
    }).done(function (arrStatus) {
      isRun = arrStatus.isRun;
      setStatus(arrStatus);
      self.resolve();
    }).fail(function (jqXHR, textStatus, error) {
      if (XMLHttpRequest.status == 401) {
        top.location.href = "/";
        return;
      }
      console.log(error);
      self.resolve();
    });
  });
}
function setStatus(arrStatus) {
  if (isRun) {
    $("#cngc").prop("disabled", false);
  } else {
    $("#cngc").prop("disabled", true);
  }
  //初期化
  $(".status_text").removeClass("status_text_run");
  $(".status_text").removeClass("status_text_error");
  $("tr").removeClass();
  $("#p2p_status").text(arrLangStatus[arrStatus.status.PE[0]]);
  $("#rtsp_status").text(arrLangStatus[arrStatus.status.RS[0]]);
  $("#srt_status").text(arrLangStatus[arrStatus.status.SS[0]]);
  $("#webrtc_status").text(arrLangStatus[arrStatus.status.WR[0]]);
  changeActiveBtn();
  let targetObject = settingData.data.find(obj => obj.id === arrStatus.active_id);
  let v_codec_value = targetObject ? targetObject.v_codec : "";
  if(v_codec_value == ""){
    arrStatus.active_id = 0;
  }
  if (isRun) {
    if(arrStatus.active_id > 0){
      $("#active_id").val(arrStatus.active_id);
    }
  }
  $.each(arrStatus.status, function (index, value) {
    var startsWithE = value.some(function(item) {
      return item.startsWith("E");
    });
    //Run
    if ($.inArray("RN", value) !== -1) {
      if (index == "PE") {
        $("#p2p_status").addClass("status_text_run");
      } else if (index == "RS") {
        $("#rtsp_status").addClass("status_text_run");
      } else if (index == "WR") {
        $("#webrtc_status").addClass("status_text_run");
      }else {
        $("#srt_status").addClass("status_text_run");
      }
      $("#data" + arrStatus.active_id).addClass("active_tr");
    //Error
    }else if(startsWithE || $.inArray("DI", value) !== -1){
      if (index == "PE") {
        $("#p2p_status").addClass("status_text_error");
      } else if (index == "RS") {
        $("#rtsp_status").addClass("status_text_error");
      } else if (index == "WR") {
        $("#webrtc_status").addClass("status_text_error");
      } else {
        $("#srt_status").addClass("status_text_error");
      }
      $("#data" + arrStatus.active_id).addClass("active_error_tr");
    }
  });

  //音声双方向status表示追加
  if (arrStatus["active_id"] > 0 && arrStatus["active_id"] <= 4) {
    if (arrStatus.twoway != "RN" && arrStatus.twoway != "IS") {
      if (arrStatus.twoway == "EC") {
        $("#p2p_status").append(" ( " + arrLangCommon["two_way_audio"] + " : " + arrLangStatus["EC_Enc"] + " )");
      } else {
        $("#p2p_status").append(" ( " + arrLangCommon["two_way_audio"] + " : " + arrLangStatus[arrStatus.twoway + "2"] + " )");
      }
      $("#p2p_status").removeClass("status_text_run");
      $("#p2p_status").addClass("status_text_error");
      $("#data" + arrStatus.active_id).addClass("active_error_tr");
    }
  }
}
function setData(jsondata) {
  settingData = jsondata;
  $("#start_id").val(jsondata.start_id);
  if (typeof jsondata.start_id2 == "undefined") {
    jsondata.start_id2 = 0;
  }
  $("#start_id2").val(jsondata.start_id2);
  
  for (value of jsondata["data"]) {
    if (value.v_codec != "") {
      if (value.id == 1 || value.id == 11 || value.id == 21 || value.id == 31) {
        $("#data" + value.id + " td[name='delete']").html('<i class="fa-solid fa-xmark"></i>');
      } else {
        $("#data" + value.id + " td[name='delete'] i").removeClass("visibility-hidden");
      }
      if (typeof value.desc === "undefined") {
        value.desc = "";
      }
      if (typeof value.format === "undefined") {
        value.format = "RTP";
      }
      $("#data" + value.id + " td[name='desc']").html("<span>" + value.desc + "</span>");
      const vCodecList = (value.id === 31 || value.id === 32) ? arrEncVCodecWebRTC: arrEncVCodec;
      const codecObj = vCodecList.value.find(d => d.cd === value.v_codec);
      // if (arrEncVCodec.value.find((d) => d.cd == value.v_codec) != undefined) {
      //   if (value.v_codec == "none") {
      //     $("#data" + value.id + " td[name='vcodec']").html('<i class = "fa-regular fa-eye-slash" ></i>');
      //     $("#data" + value.id + " td[name='reso']").html("---");
      //     $("#data" + value.id + " td[name='vbit']").html("---");
      //     $("#data" + value.id + " td[name='frame']").html("---");
      //   } else {
      //     $("#data" + value.id + " td[name='format']").html("");
      //     $("#data" + value.id + " td[name='vcodec']").html(arrEncVCodec.value.find((d) => d.cd == value.v_codec).label);
      //     if (value.resolution == "custom") {
      //       $("#data" + value.id + " td[name='reso']").html(value.resolution_w + "x" + value.resolution_h);
      //     } else if (value.resolution == "auto") {
      //       $("#data" + value.id + " td[name='reso']").html(arrLangCommon["auto"]);
      //     } else {
      //       $("#data" + value.id + " td[name='reso']").html(value.resolution);
      //     }
      //     if (value.v_bitrate == "custom") {
      //       $("#data" + value.id + " td[name='vbit']").html(value.v_bitrate_custom);
      //     } else {
      //       $("#data" + value.id + " td[name='vbit']").html(value.v_bitrate);
      //     }
      //     if (value.v_framerate == "auto") {
      //       $("#data" + value.id + " td[name='frame']").html(arrLangCommon["auto"]);
      //     } else {
      //       $("#data" + value.id + " td[name='frame']").html(value.v_framerate);
      //     }
      //   }
      //   $("#data" + value.id + " td[name='format']").html(value.format.toUpperCase());
      // } else {
      //   $("#data" + value.id + " td[name='vcodec']").html("");
      // }
      if (codecObj !== undefined) {
        if (value.v_codec === "none") {
          $("#data" + value.id + " td[name='vcodec']")
            .html('<i class="fa-regular fa-eye-slash"></i>');
          $("#data" + value.id + " td[name='reso']").html("---");
          $("#data" + value.id + " td[name='vbit']").html("---");
          $("#data" + value.id + " td[name='frame']").html("---");
        } else {

          $("#data" + value.id + " td[name='format']").html("");

          $("#data" + value.id + " td[name='vcodec']")
            .html(codecObj.label);

          if (value.resolution === "custom") {
            $("#data" + value.id + " td[name='reso']")
              .html(value.resolution_w + "x" + value.resolution_h);
          } else if (value.resolution === "auto") {
            $("#data" + value.id + " td[name='reso']")
              .html(arrLangCommon["auto"]);
          } else {
            $("#data" + value.id + " td[name='reso']")
              .html(value.resolution);
          }

          if (value.v_bitrate === "custom") {
            $("#data" + value.id + " td[name='vbit']")
              .html(value.v_bitrate_custom);
          } else {
            $("#data" + value.id + " td[name='vbit']")
              .html(value.v_bitrate);
          }

          if (value.v_framerate === "auto") {
            $("#data" + value.id + " td[name='frame']")
              .html(arrLangCommon["auto"]);
          } else {
            $("#data" + value.id + " td[name='frame']")
              .html(value.v_framerate);
          }
        }

        $("#data" + value.id + " td[name='format']")
          .html(value.format.toUpperCase());

      } else {
        $("#data" + value.id + " td[name='vcodec']").html("");
      }
      if (arrACodec.value.find((d) => d.cd == value.a_codec) != undefined) {
        if (value.a_codec == "none") {
          $("#data" + value.id + " td[name='acodec']").html('<i class = "fa-regular fa-bell-slash"></i>');
          $("#data" + value.id + " td[name='abit']").html("---");
        } else {
          $("#data" + value.id + " td[name='acodec']").html(arrACodec.value.find((d) => d.cd == value.a_codec).label);
          if (value.a_bitrate == "custom") {
            $("#data" + value.id + " td[name='abit']").html(value.a_bitrate_custom);
          } else {
            $("#data" + value.id + " td[name='abit']").html(value.a_bitrate);
          }
        }
      } else {
        $("#data" + value.id + " td[name='acodec']").html("");
      }
      if (value.id < 5) {
        $("#data" + value.id + " td[name='dport']").html(value.ip1_dport);
        $("#data" + value.id + " td[name='sport']").html((Number(value.ip1_dport) + 2));
        if (value.format == "rtp") {
          if (value.function === "") {
            $("#data" + value.id + " td[name='function']").html(arrLangCommon["no_setting"]);
          } else if (arrEncFunction.value.find((d) => d.cd == value.function) != undefined) {
            $("#data" + value.id + " td[name='function']").html("<span>" + arrEncFunction.value.find((d) => d.cd == value.function).label + "</span>");
          } else {
            $("#data" + value.id + " td[name='function']").html("");
          }
        } else {
          $("#data" + value.id + " td[name='function']").html("--");
        }
        $("#data" + value.id + " td[name='ip']").html("<span>" + value.ip1_ipaddress + "</span>");
      } else if (value.id == 11 || value.id == 12) {
        $("#data" + value.id + " td[name='port']").html(value.port);
      } else if (value.id == 21 || value.id == 22) {
        if (value.cnct_mode == "listener") {
          $("#data" + value.id + " td[name='cncturi']").html(" : " + value.port);
        } else {
          $("#data" + value.id + " td[name='cncturi']").html("<span>" + value.ip + " : " + value.port + "</span>");
        }
      } else if (value.id == 31 || value.id == 32) {
        $("#data" + value.id + " td[name='turn']").html(value.stun_server.replace(/^[a-z]+:/i, ''));
        if (value.function === "") {
          $("#data" + value.id + " td[name='function']").html(arrLangCommon["no_setting"]);
        } else if (arrEncWebRTCFunction.value.find((d) => d.cd == value.function) != undefined) {
          $("#data" + value.id + " td[name='function']").html("<span>" + arrEncWebRTCFunction.value.find((d) => d.cd == value.function).label + "</span>");
        } else {
          $("#data" + value.id + " td[name='function']").html("");
        }

      }
    }
  }
}

function cngcRenew() {
  setPause(true);
  totalLostNum = 0;
  $("div[id^='y_']").removeClass("is-hidden");
  $(".ymax").removeClass("ymax");
  $("#ylabel").css("visibility", "hidden");
  $("div[id^=cngc_sts_]").removeClass();
  $("div[id^=cngc_sts_]").addClass("circle_normal");
  $("td[id^=cng_data_").text("");
  $(".now_step").addClass("no_step");
  $(".now_step").removeClass("now_step");
  myChart.data.datasets.forEach((dataset) => {
    dataset.data = [];
  })
  myChart.data.datasets[0].pointRadius = [];
  myChart.data.datasets[0].pointStyle = [];
  myChart.update();
  isErrorFlg = false;
  isCngFlg = false;
  isEndCngFlg = false;
}