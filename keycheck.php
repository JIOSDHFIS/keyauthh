<?php
header('Content-Type: application/json');

// JSON dosyası ile keyleri sakla
$keys_file = __DIR__ . '/keys.json';

// Eğer dosya yoksa oluştur
if(!file_exists($keys_file)){
    $default_keys = array(
        "TEST-1DAY" => false,
        "TEST-5DAY" => false,
        "TEST-WEEK" => false,
        "TEST-MONTH" => false,
        "TEST-LIFE" => false,
        "TEST-BANNED" => true
    );
    file_put_contents($keys_file, json_encode($default_keys, JSON_PRETTY_PRINT));
}

$keys = json_decode(file_get_contents($keys_file), true);

// Key POST veya GET ile gönderilebilir
$key = "";
if(isset($_POST['key'])){
    $key = trim($_POST['key']);
} elseif(isset($_GET['key'])){
    $key = trim($_GET['key']);
} else {
    echo json_encode(array("status"=>"invalid","message"=>"Key gönderilmedi"));
    exit;
}

// Key kontrolü
if(!array_key_exists($key, $keys)){
    echo json_encode(array("status"=>"invalid","message"=>"Key geçersiz"));
    exit;
}

if($keys[$key] === true){
    echo json_encode(array("status"=>"banned","message"=>"Key banlı"));
    exit;
}

// Valid key
echo json_encode(array("status"=>"valid","message"=>"Key geçerli"));
?>
