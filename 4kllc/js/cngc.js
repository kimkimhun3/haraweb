Chart.register(ChartDataLabels);
var timerLoginKeep;
var isPause = true;
var isCngFlg = false;
var isEndCngFlg = false;
var isStudyFlg = false;
var debugCnt = 6;
var totalLostNum = 0;
let a = 0;
var events = [];
var cngevt = 0;
var right2 = {
  max: 1000,
};
var right3 = {
  max: 10000,
};
var step_max = 30000;
var left_max = 30000;
var left_step = 6;
var right_max = 1000;
var pointImg_start_s = createPointImage('/image/point_start_s.png');
var pointImg_start_l = createPointImage('/image/point_start_l.png');
var pointImg_end = createPointImage('/image/point_end.png');
var ctx = document.getElementById('canvas').getContext('2d');
var myChart = new Chart(ctx, {
  type: 'line',
  data: {
    datasets: [{
      label: 'bitrate',
      yAxisID: 'yAxis1',
      data: [],
      borderColor: 'red',
      ticks: {
        display: false,
      },
      pointStyle: [],
      pointBackgroundColor: 'red',
      pointRadius: [],
      datalabels: {
        labels:{
          title:{
            font:{
              weight:'bold',
              size:14
            }
          }
        },
        clip: true,
        align: 'top',
        anchor: 'end',
      },
    },
    {
      label: 'RTT(ms)',
      data: [],
      yAxisID: 'yAxis2',
      //cubicInterpolationMode: 'monotone',
      borderColor: 'rgb(0,0,255)',
      //fill: false,
      //pointStyle: 'rectRot',
      pointBackgroundColor: 'rgba(0,0,255,0.7)',
      datalabels: {
        display: false
      },
      ticks: {
        display: false
      }
    },
    {
      label: 'jitter(us)',
      data: [],
      yAxisID: 'yAxis2',
      //cubicInterpolationMode: 'monotone',
      borderColor: 'rgb(0,128,0)',
      //fill: false,
      //pointStyle: 'circle',
      pointBackgroundColor: 'rgba(0,128,0,0.7)',
      datalabels: {
        display: false
      }
    },
    ],
  },
  options: {
    fill: false,
    pointStyle: 'circle',
    pointRadius: 0,
    responsive: true,
    maintainAspectRatio: true,
    scales: {
      xAxes: {
        type: 'realtime',
        grid: {
          display: false,
        },
        ticks: {
          display: false,
        },
      },
      'yAxis1': {
        axis: 'y',
        type: 'linear',
        position: 'left',
        suggestedMax: left_max * 1.2,
        max: left_max,
        min: 0,
        ticks: {
          display: false,
          count: left_step + 1,
          callback: function (value, index, ticks) {
            return Math.round(value).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + "kbps";
          }
        },
        grid: {
          display: true,
          color: '#080',
          borderDash: [3, 3],
          borderDashOffset: 0,
        },
      },
      'yAxis2': {
        axis: 'y',
        type: 'linear',
        position: 'right',
        max: right_max,
        min: 0,
        title: {
          display: false,
        },
        grid: {
          display: true,
          drawOnChartArea: false,
        },
        ticks: {
          display: false,
          beginAtZero: true,
          stepSize: right_max / 10,
          callback: function (value, index, ticks) {
            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") + 'ms';
          },
        },
      },
    },
    plugins: {
      legend: {
        display: false
      },
      tooltip: {
        enabled: false,
      },
      streaming: {
        duration: 30000,
        refresh: 1500,
        delay: 2000,
        pause: true,
        onRefresh: function (chart) {
          if (isPause) {
            return false;
          }
          var cngdata = getCngdata();
          if (cngdata !== false && cngdata !== 0) {
            if (cngdata.CNGEVT != 0) {
              isCngFlg = true;
              isEndCngFlg = false;
            } else {
              if (isCngFlg) {
                isEndCngFlg = true;
              } else {
                isEndCngFlg = false;
              }
              isCngFlg = false;
            }
            var mark = 0;
            var mylabel = '';
            if (isEndCngFlg) {
              mark = 9;
            } else if (isCngFlg) {
              if(cngevt != cngdata.CNGEVT){
                mark = 1;
                mylabel = getEventName(cngdata.CNGEVT.toString());
              }
            }
            var myPoint= '';
            var myPointRadius = 1;
            if (mark == 1) {
              //small cng or large cng
              if (isLargeCng(cngdata.CNGEVT)) {
                myPoint = pointImg_start_l;
              } else {
                myPoint = pointImg_start_s;
              }
            } else if (mark == 9) {
              myPoint = pointImg_end;
            }else{
              myPointRadius = 0;
            }
            chart.data.datasets[0].pointRadius.push(myPointRadius);
            chart.data.datasets[0].pointStyle.push(myPoint);
            chart.data.datasets[0].data.push({
              x: Date.now(),
              y: cngdata["V-BITRATE"],
              label: mylabel,
            });
            chart.data.datasets[1].data.push({
              x: Date.now(),
              y: cngdata.NOWDT[1]
            });
            chart.data.datasets[2].data.push({
              x: Date.now(),
              y: (cngdata.NOWDT[0] / 1000)
            });
            cngevt = cngdata.CNGEVT;
          }
        }
      },
    }
  },
});

function getLostNum(lost) {
  var currentValue = $("#cng_data_2").text();
  var cngdataValue = lost;
  currentValue = (currentValue === "" || isNaN(currentValue)) ? 0 : parseFloat(currentValue);
  var rtn = currentValue;
  // cngdata.NOWDT[2]が大きい場合、差分を設定
  if (cngdataValue > currentValue) {
    rtn = cngdataValue - currentValue;
  }
  totalLostNum += rtn;
  return rtn;
}

function getCngdata() {
  if (isPause) {
    return false;
  }
  if (debugCnt > 15) {
    debugCnt = 6;
  } else {
    debugCnt++;
  }
  console.log(debugCnt);
  $.ajax({
    type: "POST",
    url: ajaxGetCngUrl,
    datatype: "json",
    data: { cnt: debugCnt }
  }).done(function (cngdata) {
    
    if (cngdata.status) {
      setTimeout(setYData, 3000, cngdata);
    } else {
      setPause(true);
      removeLoading();
      if (!isErrorFlg) {
        if(typeof cngdata.msg !== "undefined"){
          alert(cngdata.msg);
        }else{
          alert(arrLangMessage.error_occur);
        }
      }
      isErrorFlg = true;
    }
    a = cngdata;
  }).fail(function (jqXHR, textStatus, error) {
    if (jqXHR.status == 401) {
      top.location.href = "/";
      return;
    }
    setPause(true);
    isErrorFlg = true;/*
    a["V_BITRATE"] = 0;
    a["NOWDT"] = [0, 0, 0];
    a["CNGEVT"] = 0;*/
    removeLoading();
  });
  return a;
}
function setPause(Flg, type = "all") {
  isPause = Flg;
  myChart.options.plugins.streaming.pause = Flg;
  if (type == "all") {
    myChart.options.scales.yAxis1.ticks.display = !Flg;
    myChart.options.scales.yAxis2.ticks.display = !Flg;
  }
  myChart.update();
}
function setYData(cngdata) {
  if (isPause) {
    return false;
  }
  if (settingData.data[settingData.active_id - 1].v_bitrate == "custom") {
    mybit = settingData.data[settingData.active_id - 1].v_bitrate_custom;
  } else {
    mybit = settingData.data[settingData.active_id - 1].v_bitrate;
  }
  if (left_max != mybit) {
    myChart.options.scales.yAxis1.max = mybit;
    myChart.options.scales.yAxis1.suggestedMax = mybit * 1.2;
  }
  var ymax = $(".ymax").data("val");
  if(cngdata.STS == "UNCONG" || cngdata.STS == "CONG"){
    if (typeof ymax === 'undefined' || ymax != cngdata.MAXIDX) {
      $(".ymax").removeClass("ymax");
      num = cngdata.MAXIDX;
      if (cngdata.LEVEL == 3) {
        num = cngdata.MAXIDX * 2;
      }
      $('[data-val="' + num + '"]').addClass("ymax");
    }
  }else{
    $(".ymax").removeClass("ymax");
  }
  $("#cng_data_0").text(cngdata.NOWDT[0].toLocaleString());
  $("#cng_data_1").text(cngdata.NOWDT[1].toLocaleString());
  $("#cng_data_2").html(getLostNum(cngdata.NOWDT[2]).toLocaleString() + " <br>( " + totalLostNum.toLocaleString() + " )");
  $("#cng_data_3").text(cngdata.RTTDELTA.toLocaleString());
  if (cngdata.CNGEVT > 0) {
    var circle_sts = getSmallorLargeCngc(cngdata.CNGEVT.toString());
    if (circle_sts["r"] == "l") {
      $("#cngc_sts_r").removeClass();
      $("#cngc_sts_r").addClass("circle_over_l");
    } else if (circle_sts["r"] == "s") {
      $("#cngc_sts_r").removeClass();
      $("#cngc_sts_r").addClass("circle_over_s");
    } else if (circle_sts["r"] === false) {
      $("#cngc_sts_r").removeClass();
      $("#cngc_sts_r").addClass("circle_normal");
    }
    if (circle_sts["j"] == "l") {
      $("#cngc_sts_j").removeClass();
      $("#cngc_sts_j").addClass("circle_over_l");
    } else if (circle_sts["j"] == "s") {
      $("#cngc_sts_j").removeClass();
      $("#cngc_sts_j").addClass("circle_over_s");
    } else if (circle_sts["j"] === false) {
      $("#cngc_sts_j").removeClass();
      $("#cngc_sts_j").addClass("circle_normal");
    }
    if (circle_sts["p"] == "l") {
      $("#cngc_sts_p").removeClass();
      $("#cngc_sts_p").addClass("circle_over_l");
    } else if (circle_sts["p"] == "s") {
      $("#cngc_sts_p").removeClass();
      $("#cngc_sts_p").addClass("circle_over_s");
    } else if (circle_sts["p"] === false) {
      $("#cngc_sts_p").removeClass();
      $("#cngc_sts_p").addClass("circle_normal");
    }
  } else {
    $(".circle_over_s, .circle_over_l").removeClass("circle_over_s circle_over_l");
    $("div[id^=cngc_sts_]").addClass("circle_normal");
  }
  $("[id^='cngc_sensitive_']").removeClass("sensitive_active");
  if(cngdata.SENSITIV == 1){
    $("#cngc_sensitive_s").addClass("sensitive_active");
  }else if(cngdata.SENSITIV == 2){
    $("#cngc_sensitive_m").addClass("sensitive_active");
  }else if(cngdata.SENSITIV == 3){
    $("#cngc_sensitive_l").addClass("sensitive_active");
  }
  let waru = 1;
  if (cngdata.LEVEL == 3) {
    waru = 2;
  }
  if(step_max != cngdata.BITRATE[cngdata.BITRATE.length-1]){
    //step数書き換え一旦全テキスト空
    document.querySelectorAll('[id^="y_"]').forEach(div => div.textContent = '');
    $.each(cngdata.BITRATE, function(index, value) {
      var topval = (1-(value/mybit))*550-20;
      var num = (index+1)*waru;
      $('div[id^="y_'+num+'"]').css("top",topval+"px");
      $('div[id^="y_'+num+'"]').html((index+1) + "step<br>(" + value + "kbps/" + cngdata.FPS[index] + "fps)");
    });
    if (cngdata.LEVEL == 3) {
      $('div[id^="y_"]').each(function (index, element) {
        if (index % 2 != 0) {
          $(this).addClass("is-hidden");
        }
      });
    }
  }
  step_max = cngdata.BITRATE[cngdata.BITRATE.length-1];
  /////////now step//////////
  var nowstep = $(".now_step").data("val");
  if(typeof nowstep === 'undefined' ||cngdata.NOWIDX != nowstep/waru){
    $(".now_step").addClass("no_step");
    $(".now_step").removeClass("now_step");
    $('[data-val="'+cngdata.NOWIDX*waru+'"]').addClass("now_step");
  }
  ///////////////////////////

  myChart.options.scales.yAxis1.ticks.display = true;
  if (left_step != cngdata.LEVEL) {
    left_step = cngdata.LEVEL;
    myChart.options.scales.yAxis1.ticks.count = left_step + 1;
  }
  $.each(cngdata.BITRATE, function (index, value) {
    myChart.options.scales.yAxis1.ticks[index + 1] = value;
  });
  var use_right = right2;
  if (cngdata.NOWDT[1] >= 1000) {
    use_right = right3;
  }
  myChart.options.scales.yAxis2.max = use_right.max;
  myChart.options.scales.yAxis2.ticks.stepSize = use_right.max / 10;
  myChart.options.scales.yAxis2.ticks.display = true;

  myChart.update();
  removeLoading();
}

function isLargeCng(hexValue) {
  var binaryValue = parseInt(hexValue, 16).toString(2).padStart(10, '0');
  var leftBits = binaryValue.slice(0, -5); 
  return leftBits.includes('1');
}
function getSmallorLargeCngc(hexValue){
  var binaryValue = parseInt(hexValue, 16).toString(2).padStart(10, '0');
  var reversedBits = binaryValue.split('').reverse();
  var setBitsIndexes = [];
  $.each(reversedBits, function(index, bit) {
    if (bit === '1') {
      setBitsIndexes.push(index);
    }
  });
  var result = {"p":false,"j":false,"r":false};
  if(setBitsIndexes.indexOf(5)>=0){
    result["p"] = "l";
  }else if(setBitsIndexes.indexOf(0)>=0){
    result["p"] = "s";
  }
  if(setBitsIndexes.indexOf(6)>=0){
    result["j"] = "l";
  }else if(setBitsIndexes.indexOf(1)>=0){
    result["j"] = "s";
  }
  if(setBitsIndexes.indexOf(7)>=0 || setBitsIndexes.indexOf(8)>=0 || setBitsIndexes.indexOf(9)>=0){
    result["r"] = "l";
  }else if(setBitsIndexes.indexOf(2)>=0 || setBitsIndexes.indexOf(3)>=0 || setBitsIndexes.indexOf(4)>=0){
    result["r"] = "s";
  }
  return result;
}

function getEventName(hexValue){
  var binaryValue = parseInt(hexValue, 16).toString(2).padStart(10, '0');
  var events = {
      'b0': "P",
      'b1': "J",
      'b2': "R",
      'b3': "R",
      'b4': "R",
      'b5': "P",
      'b6': "J",
      'b7': "R",
      'b8': "R",
      'b9': "R",
  };
  var activatedEvents = [];
  for (var i = binaryValue.length-1; i >= 0; i--) {
    if (binaryValue.charAt(i) === '1') {
      if(!activatedEvents.includes(events['b' + (binaryValue.length-i-1)])){
        activatedEvents.push(events['b' + (binaryValue.length-i-1)]);
      }
    }
  }
  return activatedEvents;
}

function createPointImage(src) {
  var img = new Image();
  img.src = src;
  img.width = 25;
  img.height = 22;
  return img;
}
function startTimer(){
  timerLoginKeep = setInterval(() => {
    loginKeep($("#cngc_dialog"));
  }, 600000);
}
function stopTimer(){
  clearInterval(timerLoginKeep);
}