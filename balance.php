<?php
$data = [
    {"192.168.1.17:9933" => 0}
];

header('Content-Type: application/json; charset=utf-8');
echo json_encode($data, JSON_UNESCAPED_SLASHES);
