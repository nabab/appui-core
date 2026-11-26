<?php
use bbn\X;
//header('Content-type: application/javascript; charset=utf-8');
//echo 'console.log("This SW has been created...");'.PHP_EOL;
/** @var bbn\Mvc\Controller $ctrl */
$ctrl->setMode('js');
$routes = $ctrl->getRoutes();
$plugins = [];
foreach ($routes as $r) {
  $plugins[$r['name']] = $r['url'];
}

$vfile = $ctrl->dataPath() . '/version.json';
$fp = @fopen($vfile, 'x');
if ($fp !== false) {
  $versions = [
    'cache' => [
      'version' => 1,
      'date' => date('Y-m-d H:i:s')
    ],
    'db' => [
      'version' => 1,
      'date' => date('Y-m-d H:i:s')
    ],
    'storage' => [
      'version' => 1,
      'date' => date('Y-m-d H:i:s')
    ]
  ];
  $version = 1;
  fwrite($fp, json_encode($versions, JSON_PRETTY_PRINT));
  fclose($fp);
}
else {
  $versions = json_decode(file_get_contents($vfile), true) ?: [];
  $version = !empty($versions['cache']['version']) ? intval($versions['cache']['version']) : 1;
}

$ctrl->addData([
  'version' => $version,
  'shared_path' => constant('BBN_SHARED_PATH'),
  'static_path' => constant('BBN_STATIC_PATH'),
  'site_url' => $ctrl->getRootUrl(),
  'plugins' => $plugins
]);
if (!empty($ctrl->post['connect'])) {
  X::log('is sent post connect', 'sw');
  X::log($ctrl->post, 'sw');
  $ctrl->setMode('json');
  $ctrl->obj = X::toObject($ctrl->data);
}
else {
  //$script = $ctrl->getView($ctrl->pluginUrl('appui-core') . 'index', 'js');
  $json = json_encode($ctrl->data, JSON_PRETTY_PRINT);
  if (!empty($ctrl->post)) {
    X::log($ctrl->post, 'sw');
  }

  $js = $ctrl->getView($ctrl->pluginUrl('appui-core') . '/service/index', 'js');
  echo 'let data = '.$json.';'.PHP_EOL.$js;
}

