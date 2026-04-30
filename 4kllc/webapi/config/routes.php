<?php
use FastRoute\RouteCollector;

return [
  'routes'=>function(RouteCollector $r){
    $r->addGroup('/webapi/v1', function(RouteCollector $r) {
      $r->addRoute('POST', '/login', 'LoginController@post');//1
      $r->addRoute('PUT', '/settings/account', 'AccountController@put');//2
      //network
      $r->addRoute('GET', '/settings/network/{type:basic|ddns|snmp}', 'NetworkController@get');//3
      $r->addRoute('GET', '/settings/network', 'NetworkController@get');//3
      $r->addRoute('GET', '/settings/network/', 'NetworkController@get');//3
      $r->addRoute('PUT', '/settings/network/{type:basic|ddns|snmp}', 'NetworkController@put');//4
      $r->addRoute('PUT', '/settings/network', 'NetworkController@put');//4
      $r->addRoute('PUT', '/settings/network/', 'NetworkController@put');//4
      //ipfilter
      $r->addRoute('GET', '/settings/ipfilter', 'IpfilterController@get');//5
      $r->addRoute('PUT', '/settings/ipfilter', 'IpfilterController@put');//6
      //datetime
      $r->addRoute('GET', '/settings/datetime', 'DatetimeController@get');//7
      $r->addRoute('PUT', '/settings/datetime', 'DatetimeController@put');//8
      //output
      $r->addRoute('GET', '/settings/output', 'OutputController@get');//9
      $r->addRoute('PUT', '/settings/output', 'OutputController@put');//10
      //input
      $r->addRoute('GET', '/settings/input', 'InputController@get');//11
      $r->addRoute('PUT', '/settings/input', 'InputController@put');//12
      //outstreams
      $r->addRoute('GET', '/settings/outstreams', 'OutstreamsController@getAllID');//13
      $r->addRoute('GET', '/settings/outstreams/', 'OutstreamsController@getAllID');//13
      $r->addRoute('GET', '/settings/outstreams/{id:1|2|3|4|11|12|21|22}', 'OutstreamsController@getID');//13
      $r->addRoute('PUT', '/settings/outstreams/{id:1|2|3|4|11|12|21|22}', 'OutstreamsController@putID');//14
      $r->addRoute('DELETE', '/settings/outstreams/{id:2|3|4|12|22}', 'OutstreamsController@delete');//15
      $r->addRoute('GET', '/settings/outstreams/startid', 'OutstreamsController@getStartID');//16
      $r->addRoute('PUT', '/settings/outstreams/startid', 'OutstreamsController@putStartID');//17
      $r->addRoute('GET', '/settings/outstreams/status', 'OutstreamsController@getStatus');//18
      $r->addRoute('POST', '/settings/outstreams/run/{id:0|1|2|3|4|11|12|21|22}', 'OutstreamsController@postRun');//19
      $r->addRoute('GET', '/settings/outstreams/cngc', 'OutstreamsController@getCngc');//20
      //instreams
      $r->addRoute('GET', '/settings/instreams', 'InstreamsController@getID');//21
      $r->addRoute('GET', '/settings/instreams/', 'InstreamsController@getID');//21
      $r->addRoute('GET', '/settings/instreams/{id:1|2|3|4|21|22}', 'InstreamsController@getView');//21
      $r->addRoute('GET', '/settings/instreams/{id:1|2|3|4|21|22}/', 'InstreamsController@getView');//21
      $r->addRoute('GET', '/settings/instreams/{id:1|2|3|4|21|22}/{view:0|1|2|3|4}', 'InstreamsController@getView');//21
      $r->addRoute('PUT', '/settings/instreams/{id:1|2|3|4|21|22}/{view:0|1|2|3|4}', 'InstreamsController@putView');//22
      $r->addRoute('DELETE', '/settings/instreams/{id:1|2|3|4|21|22}/{view:0|1|2|3|4}', 'InstreamsController@delete');//23
      $r->addRoute('GET', '/settings/instreams/startid', 'InstreamsController@getStartID');//24
      $r->addRoute('PUT', '/settings/instreams/startid', 'InstreamsController@putStartID');//25
      $r->addRoute('GET', '/settings/instreams/status', 'InstreamsController@getStatus');//26
      $r->addRoute('POST', '/settings/instreams/run/{id:0|1|2|3|4|21|22}', 'InstreamsController@postRun');//27
      $r->addRoute('PUT', '/settings/instreams/showpattern/{id:1|2|3|4|21|22}', 'InstreamsController@putShowPattern');//28
      $r->addRoute('PUT', '/settings/instreams/showpattern/{id:1|2|3|4|21|22}/', 'InstreamsController@putShowPattern');//28
      $r->addRoute('PUT', '/settings/instreams/showpattern/{id:1|2|3|4|21|22}/{show_pattern:1|4}', 'InstreamsController@putShowPattern');//28
      $r->addRoute('POST', '/settings/instreams/switch', 'InstreamsController@postSwitch');//29
      $r->addRoute('POST', '/settings/instreams/layout/{view:1|2|3|4}', 'InstreamsController@postLayout');//51
      //udptunneling
      $r->addRoute('GET', '/settings/udptunneling/ch', 'UdptunnelingController@getCh');//30
      $r->addRoute('GET', '/settings/udptunneling/ch/', 'UdptunnelingController@getCh');//30
      $r->addRoute('GET', '/settings/udptunneling/ch/{ch:1|2|3|4}', 'UdptunnelingController@getCh');//30
      $r->addRoute('PUT', '/settings/udptunneling/ch/{ch:1|2|3|4}', 'UdptunnelingController@putCh');//31
      $r->addRoute('PUT', '/settings/udptunneling/startch', 'UdptunnelingController@putStartCh');//32
      $r->addRoute('GET', '/settings/udptunneling/status', 'UdptunnelingController@getStatus');//33
      $r->addRoute('POST', '/settings/udptunneling/active', 'UdptunnelingController@postActive');//34
      $r->addRoute('POST', '/settings/udptunneling/allstop', 'UdptunnelingController@postAllStop');//35
      $r->addRoute('GET', '/settings/udptunneling/log', 'UdptunnelingController@getLog');//36
      $r->addRoute('GET', '/settings/udptunneling/log/', 'UdptunnelingController@getLog');//36
      $r->addRoute('GET', '/settings/udptunneling/log/{ch:1|2|3|4}', 'UdptunnelingController@getLog');//36
      $r->addRoute('POST', '/settings/udptunneling/logclr', 'UdptunnelingController@postLogClr');//37
      $r->addRoute('POST', '/settings/udptunneling/logclr/', 'UdptunnelingController@postLogClr');//37
      $r->addRoute('POST', '/settings/udptunneling/logclr/{ch:1|2|3|4}', 'UdptunnelingController@postLogClr');//37
  
      //reboot
      $r->addRoute('POST', '/services/reboot', 'RebootController@post');//38
      //log
      $r->addRoute('GET', '/services/logfile', 'LogfileController@get');//39
      $r->addRoute('GET', '/services/logfile/', 'LogfileController@get');//39
      $r->addRoute('GET', '/services/logfile/{log_type:sys|app}', 'LogfileController@get');//39
      //statistics
      $r->addRoute('GET', '/services/statistics', 'StatisticsController@get');//40
      $r->addRoute('POST', '/services/statistics/clear', 'StatisticsController@postClear');//52
      //nwtool
      $r->addRoute('POST', '/services/nwtool/packet/{type:start|stop}', 'NwtoolController@postPacket');//41
      $r->addRoute('GET', '/services/nwtool/packet', 'NwtoolController@get');//42
      $r->addRoute('POST', '/services/nwtool/ping', 'NwtoolController@postPing');//43
      //mode
      $r->addRoute('GET', '/devices/mode', 'ModeController@get');//44
      //temperature
      $r->addRoute('GET', '/devices/temperature', 'TemperatureController@get');//45
      //version
      $r->addRoute('GET', '/devices/version', 'VersionController@get');//46
      //usbmem
      $r->addRoute('GET', '/devices/usbmem/status', 'UsbmemController@get');//47
      $r->addRoute('POST', '/devices/usbmem/retrieval', 'UsbmemController@post');//48
      //led
      $r->addRoute('GET', '/devices/led', 'LedController@get');//49
      $r->addRoute('POST', '/devices/led', 'LedController@postLed');//50
      $r->addRoute('POST', '/devices/led/', 'LedController@postLed');//50
      $r->addRoute('POST', '/devices/led/{type:on|off}', 'LedController@postLed');//50
      //rtcp status
      $r->addRoute('GET', '/services/rtcp', 'RtcpController@get');//53
    });
  },
  'json_required_routes' => array_merge(
    prefixRoutes('/webapi/v1', [
      'POST /login',//1
      'PUT /settings/account',//2
      'PUT /settings/network',//4
      'PUT /settings/network/',//4
      'PUT /settings/network/{type}',//4
      'PUT /settings/ipfilter',//6
      'PUT /settings/datetime',//8
      'PUT /settings/input',//10
      'PUT /settings/output',//12
      'PUT /settings/outstreams/{id}',//14
      'PUT /settings/outstreams/startid',//17
      'PUT /settings/instreams/{id}/{view}',//22
      'PUT /settings/instreams/startid',//25
      'POST /settings/instreams/switch',//29
      'PUT /settings/udptunneling/ch/{ch}',//31
      'PUT /settings/udptunneling/startch',//32
      'POST /settings/udptunneling/active',//34
      'POST /services/nwtool/packet/start',//41
      'POST /services/nwtool/ping'//43
    ])
  )
];

function prefixRoutes(string $prefix, array $routes): array {
  return array_map(function ($route) use ($prefix) {
      [$method, $path] = explode(' ', $route, 2);
      return "{$method} {$prefix}{$path}";
  }, $routes);
}
function isJsonRequired($method, $uri, $jsonRequiredRoutes) {
  foreach ($jsonRequiredRoutes as $pattern) {
      // 例: 'PUT /settings/outstreams/{id}'
      $routeParts = explode(' ', $pattern, 2);
      if (count($routeParts) !== 2) continue;

      list($routeMethod, $routePath) = $routeParts;

      // メソッドが一致しない場合はスキップ
      if ($method !== $routeMethod) continue;

      // プレースホルダーを正規表現に変換
      $regex = preg_replace('#\{[^/]+\}#', '[^/]+', $routePath);
      $regex = '#^' . $regex . '$#';

      if (preg_match($regex, $uri)) {
          return true;
      }
  }

  return false;
}