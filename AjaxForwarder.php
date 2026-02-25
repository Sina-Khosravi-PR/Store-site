<?php
require_once 'config/api.php';

header('Content-Type: application/json; charset=utf-8');
$api = new Api();
$ajax = $_GET['ajax'] ?? '';

if ($ajax === 'AdminLogin') {
    echo $api->adminLogin();
} elseif ($ajax === 'AdminRegister') {
    echo $api->adminRegister();
} else {
    echo json_encode(['status' => '0', 'mess' => 'درخواست نامعتبر است'], JSON_UNESCAPED_UNICODE);
}
