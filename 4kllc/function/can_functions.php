<?php
/**
 * CAN Tunneling backend helpers
 * ------------------------------------------------------------
 * Mirrors the UDP Tunneling helpers in structure and contracts.
 * Each function wraps a shell script via doCommand().
 *
 * Shell scripts (to be implemented by the hardware team):
 *   CAN-sts.sh  — status report
 *   CAN-end.sh  — stop active operation
 *   CAN-run.sh  — start CAN開始 with given params
 *
 * During UI development, USE_FAKE_CAN short-circuits these to
 * return session-backed values so the page behaves correctly
 * between requests without shell scripts present on disk.
 * ------------------------------------------------------------
 */

// Flip to false once the real shell scripts exist.
if (!defined('USE_FAKE_CAN')) {
  define('USE_FAKE_CAN', true);
}

// ============================================================
// FAKE STATE — session-backed so it survives across requests.
// Remove this whole block once USE_FAKE_CAN is set to false.
// ============================================================

/**
 * Initialise the fake state in $_SESSION if it doesn't exist.
 * Must be called after session_start().
 */
function can_fake_init()
{
  if (!USE_FAKE_CAN) return;
  if (!isset($_SESSION['fake_can'])) {
    $_SESSION['fake_can'] = [
      "enabled" => 1,                // CAN is available on this unit
      "runsts"  => 0,                // not running at boot
      "devsts"  => 1,                // device detected
      "devname" => "PCAN_USBBUS1",   // PCAN-style device name
      "start"   => 0,                // Start Operation preference (persisted)
    ];
  }
}

/**
 * Set the fake runsts (called by activebtn / allstopbtn handlers).
 * @param int $value 1 = running, 0 = stopped
 */
function can_fake_set_runsts($value)
{
  if (!USE_FAKE_CAN) return;
  can_fake_init();
  $_SESSION['fake_can']['runsts'] = (int)$value ? 1 : 0;
}

/**
 * Set the fake start preference (called by startbtn handler).
 * @param int $value 1 = ON, 0 = OFF
 */
function can_fake_set_start($value)
{
  if (!USE_FAKE_CAN) return;
  can_fake_init();
  $_SESSION['fake_can']['start'] = (int)$value ? 1 : 0;
}

// ============================================================
// END FAKE STATE
// ============================================================

/**
 * CAN-sts.sh
 * CAN Tunneling Status Get
 *
 * Single interface (no channel array). Mirrors getTNLsts() contract
 * but with scalars instead of 4-element arrays.
 */
function getCANsts()
{
  global $obj;

  // Defaults for "no hardware / not running" case
  $enabled = 1;
  $runsts  = 0;
  $devsts  = 0;
  $devname = "--";
  $start   = 0;

  if (USE_FAKE_CAN) {
    can_fake_init();
    $enabled = $_SESSION['fake_can']['enabled'];
    $runsts  = $_SESSION['fake_can']['runsts'];
    $devsts  = $_SESSION['fake_can']['devsts'];
    $devname = $_SESSION['fake_can']['devname'];
    $start   = $_SESSION['fake_can']['start'];
  } else {
    // Persisted Start Operation preference (from conf file)
    $tnlcan = $obj["tnlcan"] ?? "";
    if (is_array($tnlcan) && isset($tnlcan["start"])) {
      $start = (int)$tnlcan["start"];
    }

    $result = doCommand("CAN-sts", "");
    if ($result[0]) {
      // Expected shell output format (mirror of TNL-sts):
      //   line 1: header (ignored)
      //   line 2: "enabled <0|1>"
      //   line 3: "runsts <0|1>"
      //   line 4: "devsts <0|1>"
      //   line 5: "devname <n>"
      $enabled = isset($result[1][1]) ? (int)$result[1][1] : 0;
      $runsts  = isset($result[2][1]) ? (int)$result[2][1] : 0;
      $devsts  = isset($result[3][1]) ? (int)$result[3][1] : 0;
      if (isset($result[4][1])) {
        $devname = trim((string)$result[4][1]);
        if ($devname === "") {
          $devname = "--";
        }
      }
    }
  }

  return [
    "enabled" => $enabled,
    "runsts"  => $runsts,
    "devsts"  => $devsts,
    "devname" => $devname,
    "start"   => $start,
    "active"  => $runsts, // mirrors UDP: "active" in status = live runsts
  ];
}

/**
 * CAN-end.sh
 * CAN Tunneling Stop
 *
 * Emergency/active stop. Per spec: deletes all BCM channels,
 * MITRA detects ~10ms silence and self-stops.
 */
function can_allstop()
{
  if (USE_FAKE_CAN) {
    can_fake_set_runsts(0);
    return [true, "", ""];
  }
  $result = doCommand("CAN-end", "");
  return $result;
}

/**
 * CAN-run.sh
 * CAN Tunneling Start (CAN開始)
 *
 * Reads config from $obj["tnlcan"] and invokes the start script.
 * Unlike UDP, there's no channel — just one interface.
 */
function can_run()
{
  global $obj;

  if (USE_FAKE_CAN) {
    can_fake_set_runsts(1);
    return [true, "", ""];
  }

  // Ensure the tnlcan key exists with sensible defaults
  if (!array_key_exists('tnlcan', $obj)) {
    $obj["tnlcan"] = ["start" => 0, "active" => 0];
  }

  $mydata = $obj["tnlcan"];

  // Destination IP default (matches UDP pattern: opposite-unit address)
  $ip = "192.168.25.89";
  if (($obj["mode"] ?? "") === "Dec") {
    $ip = "192.168.25.90";
  }
  $port = "60010"; // CAN tunneling default port

  // Override with stored config if present
  if (is_array($mydata)) {
    if (!empty($mydata["ip"])) {
      $ip = $mydata["ip"];
    }
    if (!empty($mydata["port"])) {
      $port = $mydata["port"];
    }
  }

  $iface        = $mydata["iface"]        ?? "";
  $bitrate      = $mydata["bitrate"]      ?? "";
  $fd_enabled   = $mydata["fd_enabled"]   ?? "";
  $data_bitrate = $mydata["data_bitrate"] ?? "";
  $sample_point = $mydata["sample_point"] ?? "";
  $mode         = $mydata["mode"]         ?? "";

  $param = "";
  if ($iface !== "")        { $param .= " --iface="        . escapeshellarg($iface); }
  if ($bitrate !== "")      { $param .= " --bitrate="      . (int)$bitrate; }
  if ($fd_enabled !== "")   { $param .= " --fd="           . ((int)$fd_enabled ? 1 : 0); }
  if ($data_bitrate !== "") { $param .= " --data-bitrate=" . (int)$data_bitrate; }
  if ($sample_point !== "") { $param .= " --sample-point=" . (float)$sample_point; }
  if ($mode !== "")         { $param .= " --mode="         . escapeshellarg($mode); }
  $param .= " " . escapeshellarg($ip);
  $param .= " " . (int)$port;

  $result = doCommand("CAN-run", trim($param));
  return $result;
}