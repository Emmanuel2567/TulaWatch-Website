<?php
$token=”azatest”;
$url=””;//Enter quickpost payment end point
 4
$data=[
"amount"=>"25000",
"naration"=>"Payment for monthly product x subscription",
"mobilemoney_number"=>"070489000",
"reference"=>"PPY8888A"
]
//Calling the function
$request= post_tokenized_data_to_url($url, $data, $token);
if($request->status==”OK”)
{
}
function post_tokenized_data_to_url($url, $data, $token)
{
$json = json_encode($data);
$headers = array();
$headers[] = 'Content-Type: application/json';
$headers[] = "Authorization: Bearer ".$token; // Prepare the authorisation
token
$ch = curl_init();
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers); // Inject the token into
the header
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST,"POST");
curl_setopt($ch,CURLOPT_RETURNTRANSFER, true); // Do not send to screen
curl_setopt($ch, CURLOPT_USERAGENT, 'QUICKPOST');
curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
curl_setopt($ch, CURLOPT_HTTPHEADER,$headers);
$response=curl_exec($ch);
curl_close($ch);
 5
$response=json_decode($response);
return $response;
}
?>