<?php

include "./inc/config.php";
include "./quickpost/MobileMoney.php";
$mm = new Mmpayment();

$data = json_decode(file_get_contents("php://input"));

$result = $mm->__execute_call_back($link, $data);

if ($result) {
    $info = array(
        'status' => 'OK',
        'details' => $result,
        'message' => $NewRequest->Success

    );
    print_r(json_encode($info));
} else {

    $info = array(
        'status' => 'Fail',
        'details' => $result,
        'message' => $NewRequest->Error
    );
    print_r(json_encode($info));
}
