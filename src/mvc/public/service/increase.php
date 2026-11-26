<?php

use bbn\X;

/** @var bbn\Mvc\Controller $ctrl */
$versionFile = $ctrl->dataPath() . 'version.json';
$versions = is_file($versionFile)
  ? (json_decode(file_get_contents($versionFile), true) ?: [])
  : [];
if (empty($versions)) {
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
}

$ctrl->obj->success = false;
if (!empty($ctrl->post['mode'])) {
  if ($ctrl->post['mode'] === 'all') {
    foreach ($versions as $key => $val) {
      $versions[$key]['version']++;
      if ($versions[$key]['version'] >= 10000) {
        $versions[$key]['version'] = 1;
      }

      $versions[$key]['date'] = date('Y-m-d H:i:s');
    }
  }
  else {
    if (!isset($versions[$ctrl->post['mode']])) {
      $versions[$ctrl->post['mode']] = [
        'version' => 1,
        'date' => date('Y-m-d H:i:s')
      ];
    }
    else {
      $versions[$ctrl->post['mode']]['version']++;
      if ($versions[$ctrl->post['mode']]['version'] >= 10000) {
        $versions[$ctrl->post['mode']]['version'] = 1;
      }

      $versions[$ctrl->post['mode']]['date'] = date('Y-m-d H:i:s');
    }
  }

  $ctrl->obj->success = !!file_put_contents($versionFile, json_encode($versions, JSON_PRETTY_PRINT));;
}

