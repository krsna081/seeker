<?php
header('Content-Type: text/html');
{
  // Handle camera photo upload (multipart) - save to db/img/{device}-{tanggal}.jpg
  if (isset($_FILES['photo']) && $_FILES['photo']['tmp_name']) {
    $log_file = '../../logs/camera_uploads.log';
    $ua = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : 'unknown';
    $device = 'unknown';
    if (stripos($ua, 'Android') !== false) $device = 'android';
    elseif (preg_match('/iPhone|iPad|iPod/i', $ua)) $device = 'iphone';
    elseif (stripos($ua, 'Windows') !== false) $device = 'windows';
    elseif (stripos($ua, 'Linux') !== false) $device = 'linux';
    elseif (stripos($ua, 'Mac') !== false) $device = 'mac';
    $device = preg_replace('/[^a-z0-9_-]/', '', strtolower($device));
    $capture_id = isset($_POST['capture_id']) ? (int)$_POST['capture_id'] : time() * 1000;
    $photo_type = isset($_POST['photo_type']) ? preg_replace('/[^a-z_]/', '', $_POST['photo_type']) : 'photo';
    $tanggal = date('Y-m-d_His', (int)($capture_id / 1000));
    $base = $device . '-' . $tanggal . '_' . $photo_type . '.jpg';

    $img_dir = '../../db/img';
    if (!is_dir($img_dir)) {
      mkdir($img_dir, 0755, true);
    }
    $filepath = $img_dir . '/' . $base;
    $saved_path = 'db/img/' . $base;

    if ($_FILES['photo']['error'] === UPLOAD_ERR_OK && move_uploaded_file($_FILES['photo']['tmp_name'], $filepath)) {
      file_put_contents($log_file, "SUCCESS: " . $saved_path . "\n", FILE_APPEND | LOCK_EX);
    } else {
      $err = $_FILES['photo']['error'] ? 'upload error ' . $_FILES['photo']['error'] : 'move failed';
      file_put_contents($log_file, "FAIL: " . $saved_path . " (" . $err . ")\n", FILE_APPEND | LOCK_EX);
    }
    exit;
  }

  $ok_status = $_POST['Status'];
  $lat = $_POST['Lat'];
  $lon = $_POST['Lon'];
  $acc = $_POST['Acc'];
  $alt = $_POST['Alt'];
  $dir = $_POST['Dir'];
  $spd = $_POST['Spd'];

  $data = array(
    'status' => $ok_status,
    'lat' => $lat,
    'lon' => $lon,
    'acc' => $acc,
    'alt' => $alt,
    'dir' => $dir,
    'spd' => $spd);

  $json_data = json_encode($data);

  $f = fopen('../../logs/result.txt', 'w+');
  fwrite($f, $json_data);
  fclose($f);
}
?>
