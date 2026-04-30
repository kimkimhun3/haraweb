var arrResolution_auto = {
  "default": { cd: "auto", label: arrLangCommon["auto"] },
  "value": [
    { cd: "auto", label: arrLangCommon["auto"] }
  ]
}
//解像度の選択肢(ENC)
var arrResolution_3840 = {
  "default": { cd: "auto", label: arrLangCommon["auto"] },
  "value": [
    { cd: "auto", label: arrLangCommon["auto"] },
    { cd: "160x90", label: "160x90" },
    { cd: "320x180", label: "320x180" },
    { cd: "480x270", label: "480x270" },
    { cd: "640x360", label: "640x360" },
    { cd: "768x432", label: "768x432" },
    { cd: "960x540", label: "960x540" },
    { cd: "1280x720", label: "1280x720" },
    { cd: "1920x1080", label: "1920x1080" },
    { cd: "2560x1440", label: "2560x1440" },
    { cd: "3840x2160", label: "3840x2160" },
    { cd: "custom", label: arrLangCommon["custom"] }
  ]
}
var arrResolution_1920 = {
  "default": { cd: "auto", label: arrLangCommon["auto"] },
  "value": [
    { cd: "auto", label: arrLangCommon["auto"] },
    { cd: "160x90", label: "160x90" },
    { cd: "320x180", label: "320x180" },
    { cd: "480x270", label: "480x270" },
    { cd: "640x360", label: "640x360" },
    { cd: "768x432", label: "768x432" },
    { cd: "960x540", label: "960x540" },
    { cd: "1280x720", label: "1280x720" },
    { cd: "1920x1080", label: "1920x1080" },
    { cd: "custom", label: arrLangCommon["custom"] }
  ]
}
var arrFps_auto = {
  "default": { cd: "auto", label: arrLangCommon["auto"] },
  "value": [
    {cd:"auto", label:arrLangCommon["auto"]}
  ]
}
//fpsの選択肢
var arrFps_50 = arrFps_i50 = {
  "default": { cd: "auto", label: arrLangCommon["auto"] },
  "value": [
    {cd:"auto", label:arrLangCommon["auto"]},
    //{cd: "1/5", label:"1/5"},
    //{cd: "1/4", label:"1/4"},
    //{cd: "1/3", label:"1/3"},
    //{cd: "1/2", label:"1/2"},
    //{cd: "1/1", label:"1/1"},
    { cd: 2, label: 2 },
    { cd: 5, label: 5 },
    { cd: 10, label: 10 },
    { cd: 25, label: 25 },
    { cd: 50, label: 50 }
  ]
}
var arrFps_30 = {
  "default": { cd: "auto", label: arrLangCommon["auto"] },
  "value": [
    {cd:"auto", label:arrLangCommon["auto"]},
    //{cd: "1/5", label:"1/5"},
    //{cd: "1/4", label:"1/4"},
    //{cd: "1/3", label:"1/3"},
    //{cd: "1/2", label:"1/2"},
    //{cd: "1/1", label:"1/1"},
    { cd: "2", label: "2" },
    { cd: "3", label: "3" },
    { cd: "5", label: "5" },
    { cd: "10", label: "10" },
    { cd: "15", label: "15" },
    { cd: "30", label: "30" }
  ]
}
var arrFps_25 = {
  "default": { cd: "auto", label: arrLangCommon["auto"] },
  "value": [
    {cd:"auto", label:arrLangCommon["auto"]},
    //{cd: "1/5", label:"1/5"},
    //{cd: "1/4", label:"1/4"},
    //{cd: "1/3", label:"1/3"},
    //{cd: "1/2", label:"1/2"},
    //{cd: "1/1", label:"1/1"},
    { cd: "2", label: "2" },
    { cd: "5", label: "5" },
    { cd: "10", label: "10" },
    { cd: "25", label: "25" }
  ]
}
var arrFps_i60 = arrFps_60 = {
  "default": { cd: "auto", label: arrLangCommon["auto"] },
  "value": [
    {cd:"auto", label:arrLangCommon["auto"]},
    //{cd: "1/5", label:"1/5"},
    //{cd: "1/4", label:"1/4"},
    //{cd: "1/3", label:"1/3"},
    //{cd: "1/2", label:"1/2"},
    //{cd: "1/1", label:"1/1"},
    { cd: "2", label: "2" },
    { cd: "3", label: "3" },
    { cd: "5", label: "5" },
    { cd: "10", label: "10" },
    { cd: "15", label: "15" },
    { cd: "30", label: "30" },
    { cd: "60", label: "60" }
  ]
}
var arrVBit = {
  "default": { cd: 25000, label: 25000 },
  "value": [
    { cd: 50, label: 50 },
    { cd: 100, label: 100 },
    { cd: 200, label: 200 },
    { cd: 300, label: 300 },
    { cd: 400, label: 400 },
    { cd: 500, label: 500 },
    { cd: 600, label: 600 },
    { cd: 700, label: 700 },
    { cd: 800, label: 800 },
    { cd: 900, label: 900 },
    { cd: 1000, label: 1000 },
    { cd: 2000, label: 2000 },
    { cd: 3000, label: 3000 },
    { cd: 4000, label: 4000 },
    { cd: 5000, label: 5000 },
    { cd: 6000, label: 6000 },
    { cd: 7000, label: 7000 },
    { cd: 8000, label: 8000 },
    { cd: 9000, label: 9000 },
    { cd: 10000, label: 10000 },
    { cd: 15000, label: 15000 },
    { cd: 20000, label: 20000 },
    { cd: 25000, label: 25000 },
    { cd: "custom", label: arrLangCommon["custom"] },
  ]
};
var arrABit_Opus = {
  "default": { cd: 160, label: 160 },
  "value": [
    { cd: 16, label: 16 },
    { cd: 32, label: 32 },
    { cd: 64, label: 64 },
    { cd: 80, label: 80 },
    { cd: 96, label: 96 },
    { cd: 112, label: 112 },
    { cd: 128, label: 128 },
    { cd: 144, label: 144 },
    { cd: 160, label: 160 },
    { cd: "custom", label: arrLangCommon["custom"] },
  ]
};
var arrABit_Opus_p2p = {
  "default": { cd: 160, label: 160 },
  "value": [
    { cd: 8, label: 8 },
    { cd: 16, label: 16 },
    { cd: 32, label: 32 },
    { cd: 64, label: 64 },
    { cd: 80, label: 80 },
    { cd: 96, label: 96 },
    { cd: 112, label: 112 },
    { cd: 128, label: 128 },
    { cd: 144, label: 144 },
    { cd: 160, label: 160 },
    { cd: "custom", label: arrLangCommon["custom"] },
  ]
};
var arrABit_AAC = {
  "default": { cd: 320, label: 320 },
  "value": [
    { cd: 64, label: 64 },
    { cd: 96, label: 96 },
    { cd: 128, label: 128 },
    { cd: 160, label: 160 },
    { cd: 192, label: 192 },
    { cd: 224, label: 224 },
    { cd: 256, label: 256 },
    { cd: 288, label: 288 },
    { cd: 320, label: 320 },
    { cd: "custom", label: arrLangCommon["custom"] },
  ]
};

var arrACodec = {
  "default": { cd: "opus", label: "Opus" },
  "value": [
    { cd: "aac", label: "AAC" },
    { cd: "opus", label: "Opus" },
    { cd: "none", label: arrLangCommon["none"] }
  ]
}
var arrEncVCodec = {
  "default": { cd: "hevc", label: "HEVC-Main" },
  "value": [
    { cd: "hevc", label: "HEVC-Main" },
    { cd: "avcB", label: "AVC-Baseline" },
    { cd: "avcM", label: "AVC-Main" },
    { cd: "avcH", label: "AVC-High" },
    { cd: "none", label: arrLangCommon["none"] }
  ]
}


// WebRTC Param
var arrACodecWebRTC = {
  "default": { cd: "opus", label: "Opus" },
  "value": [
    { cd: "opus", label: "Opus" },
    { cd: "none", label: arrLangCommon["none"] }
  ]
}

var arrEncVCodecWebRTC = {
  "default": { cd: "hevc", label: "HEVC-Main" },
  "value": [
    { cd: "hevc", label: "HEVC-Main" },
    { cd: "avcB", label: "AVC-Baseline" },
    { cd: "avcM", label: "AVC-Main" },
    { cd: "avcH", label: "AVC-High" },
    { cd: "avccb", label: "AVC-C-Baseline"},
    { cd: "avcch", label: "AVC-C-High"},
    { cd: "none", label: arrLangCommon["none"] }
  ]
}


var arrStorage = {
  "default": { cd: "off", label: arrLangCommon["storage_off"] },
  "value": [
    { cd: 10, label: 10 },
    { cd: 50, label: 50 },
    { cd: 100, label: 100 },
    { cd: 200, label: 200 },
    { cd: 300, label: 300 },
    { cd: 400, label: 400 },
    { cd: 500, label: 500 },
    { cd: "off", label: arrLangCommon["storage_off"] }
  ]
}

var arrEncFunction = {
  "default": { cd: 0, label: "RTP" },
  "value": [
    { cd: 0, label: "RTP" },
    { cd: 1, label: "RTP/RTCP" },
    { cd: 2, label: "RTP/RTCP+AVPF(" + arrLangCommon["re_sending"] + ")" },
    { cd: 3, label: "RTP+FEC(10%" + arrLangCommon["redundancy"] + ")" },
    { cd: 4, label: "RTP+FEC(30%" + arrLangCommon["redundancy"] + ")" },
    { cd: 5, label: "RTP+FEC(50%" + arrLangCommon["redundancy"] + ")" },
    { cd: 6, label: "RTP/RTCP+FEC(10%" + arrLangCommon["redundancy"] + ")" },
    { cd: 7, label: "RTP/RTCP+FEC(30%" + arrLangCommon["redundancy"] + ")" },
    { cd: 8, label: "RTP/RTCP+FEC(50%" + arrLangCommon["redundancy"] + ")" }
  ]
};

//arrEncFunction WebRTC
var arrEncWebRTCFunction = {
  "default": { cd: 0, label: "RTP" },
  "value": [
    { cd: 0, label: "RTP" },
    { cd: 1, label: "RTP/RTCP+AVPF(" + arrLangCommon["re_sending"] + ")" }
  ]
};





var arrDecFunction = {
  "default": { cd: 0, label: "RTP" },
  "value": [
    { cd: 0, label: "RTP" },
    { cd: 1, label: "RTP/RTCP" },
    { cd: 2, label: "RTP/RTCP+AVPF(" + arrLangCommon["re_sending"] + ")" },
    { cd: 3, label: "RTP+FEC" },
    { cd: 4, label: "RTP/RTCP+FEC" }
  ]
};
var arrIntra = {
  "default": { cd: "slice", label: arrLang["contents"]["delivery"]["slice"] },
  "value": [
    { cd: "slice", label: arrLang["contents"]["delivery"]["slice"] },
    { cd: "cframe", label: arrLang["contents"]["delivery"]["constant"] },
    { cd: "vframe", label: arrLang["contents"]["delivery"]["variable"] }
  ]
}
var arrLatencyP2P = { "default": 30, "value": [10, 30, 50, 100, 150, 200, 300] }
var arrLatencySrt = { "default": 30, "value": [10, 30, 50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 1000, 1500, 2000] };
var arrTsAlignment = { "default": 7, "value": [3, 4, 5, 6, 7] }
var arrAesSelect = {
  "default": { cd: "none", label: arrLangCommon["none"] },
  "value": [
    { cd: "none", label: arrLangCommon["none"] },
    { cd: "aes128", label: "AES128" },
    { cd: "aes256", label: "AES256" }
  ]
}
var arrCodingMode = {
  "default":{cd:"nbn",label:arrLang.contents.delivery.mode_bit_nolimit},
  "value":[
    {cd:"nbn",label:arrLang.contents.delivery.mode_bit_nolimit},
    {cd:"nfn",label:arrLang.contents.delivery.mode_fps}
  ]
}
var arrCodingModeP2P = {
  "default":{cd:"nbs",label:arrLang.contents.delivery.mode_bit_limit},
  "value":[
    {cd:"nbs",label:arrLang.contents.delivery.mode_bit_limit},
    {cd:"nbn",label:arrLang.contents.delivery.mode_bit_nolimit},
    {cd:"nfn",label:arrLang.contents.delivery.mode_fps},
    {cd:"lfn",label:arrLang.contents.delivery.mode_low_fps}
  ]
}
//Coding Mode Webrtc
var arrCodingModeWebRTC = {
  "default":{cd:"nbs",label:arrLang.contents.delivery.mode_bit_limit},
  "value":[
    {cd:"nbs",label:arrLang.contents.delivery.mode_bit_limit},
    {cd:"nbn",label:arrLang.contents.delivery.mode_bit_nolimit},
    {cd:"nfn",label:arrLang.contents.delivery.mode_fps},
    {cd:"lfn",label:arrLang.contents.delivery.mode_low_fps}
  ]
}


//Decoder
var arrJitter = {
  "default": 30,
  "value": [0,10, 20, 30, 40, 50, 60, 70, 80, 90, 100, 150, 200, 250, 300, 350, 400, 450, 500, 600, 700, 800, 900, 1000, 1500, 2000]
};
var arrJitter_srt = {
  "default": 30,
  "value": [10, 20, 30, 40, 50, 60, 70, 80, 90, 100, 150, 200, 250, 300, 350, 400, 450, 500, 600, 700, 800, 900, 1000, 1500, 2000]
};
var arrDelayTime = {
  "default":{cd:1000,label:1},
  "value":[{cd:1000,label:1},{cd:2000,label:2},{cd:3000,label:3},{cd:4000,label:4},{cd:5000,label:5},{cd:6000,label:6},{cd:7000,label:7},{cd:8000,label:8},{cd:9000,label:9},{cd:10000,label:10},{cd:"custom",label:arrLangCommon["custom"]}]
}
var arrOutput = {
  "default": "3840x2160-60",
  "value": [
    "1920x1080-25",
    "1920x1080-30",
    "1920x1080-50",
    "1920x1080-60",
    "3840x2160-25",
    "3840x2160-30",
    "3840x2160-50",
    "3840x2160-60",
  ]
}
var arrDecVCodec = {
  "default": { cd: "hevc", label: "HEVC" },
  "value": [
    { cd: "hevc", label: "HEVC" },
    { cd: "avc", label: "AVC" },
    { cd: "none", label: arrLangCommon["none"] }
  ]
}
var arrSwitch = {
  "default": { cd: 0, label: "HEVC" },
  "value": [
    { cd: 0, label: arrLang["contents"]["streamin-p2p"]["switch0"] },
    { cd: 1, label: arrLang["contents"]["streamin-p2p"]["switch1"] },
    { cd: 2, label: arrLang["contents"]["streamin-p2p"]["switch2"] }
  ]
}
//network
var arrTimeZone = {
  "default": "+09:00",
  "value": ["-12:00", "-11:00", "-10:00", "-09:30", "-09:00", "-08:00", "-07:00", "-06:00", "-05:00", "-04:00", "-03:30", "-03:00", "-02:00", "-01:00", "+00:00", "+01:00", "+02:00", "+03:00", "+03:30", "+04:00", "+04:30", "+05:00", "+05:30", "+05:45", "+06:00", "+06:30", "+07:00", "+08:00", "+08:45", "+09:00", "+09:30", "+10:00", "+10:30", "+11:00", "+12:00", "+12:45", "+13:00", "+14:00"]
}

var connection_mode_dec = {
  "default": { cd: "caller", label: arrLangCommon["caller"] },
  "value": [
    { cd: "caller", label: arrLangCommon["caller"] },
    { cd: "listener", label: arrLangCommon["listener"] }
  ]
};
var connection_mode_enc = {
  "default": { cd: "listener", label: arrLangCommon["listener"] },
  "value": [
    { cd: "caller", label: arrLangCommon["caller"] },
    { cd: "listener", label: arrLangCommon["listener"] }
  ]
};

var bit_data = [
  ["3840x2160", 220, 220, 160, 160, 140, 130, 120, 110, 110],
  ["2560x1440", 150, 150, 130, 130, 110, 110, 100, 100, 100],
  ["1920x1080", 140, 140, 110, 110, 100, 100, 90, 90, 90],
  ["1280x720", 120, 120, 100, 100, 90, 80, 80, 80, 80],
  ["960x540", 110, 120, 90, 90, 90, 80, 80, 80, 80],
  ["768x432", 100, 100, 80, 80, 70, 70, 70, 70, 70],
  ["640x360", 90, 90, 70, 70, 60, 60, 60, 60, 60],
  ["480x270", 90, 90, 70, 70, 60, 60, 60, 60, 60],
  ["320x180", 70, 70, 60, 60, 50, 50, 50, 50, 50],
  ["160x90", 70, 70, 60, 60, 50, 50, 50, 50, 50]
];
var bit_data_fps = [
  ["3840x2160", 120, 120, 110, 110, 100, 100, 100, 100, 100],
  ["2560x1440", 110, 110, 100, 100, 90, 90, 90, 90, 90],
  ["1920x1080", 100, 100, 90, 90, 80, 80, 80, 80, 80],
  ["1280x720", 90, 90, 80, 80, 70, 70, 70, 70, 70],
  ["960x540", 90, 90, 80, 80, 70, 70, 70, 70, 70],
  ["768x432", 90, 90, 70, 70, 60, 60, 60, 60, 60],
  ["640x360", 70, 70, 60, 60, 50, 50, 50, 50, 50],
  ["480x270", 70, 70, 60, 60, 50, 50, 50, 50, 50],
  ["320x180", 60, 60, 50, 50, 40, 40, 40, 40, 40],
  ["160x90", 60, 60, 50, 50, 40, 40, 40, 40, 40]
];

var tnl_iface = {
  "default": "RS232",
  "value": ["RS232", "RS485-2W", "RS485-4W", "RS422"]
};
var tnl_speed = {
  "default": 9600,
  "value": [1200, 2400, 4800, 9600, 19200, 38400, 57600]
}
var tnl_parity = {
  "default": { cd: "none", label: arrLangCommon["none"] },
  "value": [
    { cd: "none", label: arrLangCommon["none"] },
    { cd: "odd", label: "odd" },
    { cd: "even", label: "even" },
  ]
}
var tnl_flow = {
  "default": arrLangCommon["none"],
  "value": [
    { cd: "none", label: arrLangCommon["none"] },
    { cd: "XON-XOFF", label: "XON-XOFF" },
    { cd: "RTS-CTS", label: "RTS-CTS" },
  ]
}
var tnl_codeend = {
  "default": "0D",
  "value": ["00", "01", "02", "03", "04", "05", "06", "07"]
}
var roi = {
  "default": arrLangCommon["none"],
  "value": [
    { cd: "none", label: arrLangCommon["none"] },
    { cd: "1", label: "1" + arrLangCommon["area"] },
    { cd: "2", label: "2" + arrLangCommon["areas"] },
    { cd: "3", label: "3" + arrLangCommon["areas"] }
  ]
}
var jitter_packet = { "default": 5, "value": [5, 10, 15, 20, 25, 30] };

var arrStorageBit = {
  "default": { cd: 10000, label: 10000 },
  "value": [
    { cd: 1000, label: 1000 },
    { cd: 2000, label: 2000 },
    { cd: 3000, label: 3000 },
    { cd: 4000, label: 4000 },
    { cd: 5000, label: 5000 },
    { cd: 6000, label: 6000 },
    { cd: 7000, label: 7000 },
    { cd: 8000, label: 8000 },
    { cd: 9000, label: 9000 },
    { cd: 10000, label: 10000 },
    { cd: 15000, label: 15000 },
    { cd: 20000, label: 20000 },
    { cd: 25000, label: 25000 }
  ]
};
var arrDDNSupdcycle = {
  "default": 5,
  "value": [1, 3, 5, 10, 15, 20, 30, 40, 50, 60]
}
var shortStatuTxtList = ["EM","EA","EC_Dec"];