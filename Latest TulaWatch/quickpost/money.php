<?php
ini_set("display_errors", 0);
error_reporting(E_ALL);

class Mmpayment
{
    public $PhoneNumber;
    private $token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJkYXRhIjp7ImlhdCI6MTY1NjI2NzQ5OSwidXNlcl9pZCI6IjIxMTgiLCJidXNpbmVzc19uYW1lIjoiVHVsYSBXYXRjaCIsImVtYWlsIjoiaW5mby50dWxhdGF0Y2hAZ21haWwuY29tIiwicGhvbmUiOiIyNTY3MDAyMDQzMTYiLCJjYWxsX2JhY2siOiJodHRwczpcL1wvdHVsYXdhdGNoLmNvbVwvbW1fcGF5LnBocCJ9fQ.QRl3-yD2EAAGpLpOUBmvMYbHtpnqsyDn0bsIExU3P9o"; // Replace with your real token
    private $url = "https://api.quickpost.araknerd.com/payments/collection/request";
    private $naration = "TulaWatch Subscription";
    public $Success;
    public $Error;

    public function make_payment($ref, $phone, $amount, $link)
    {
        $dt = explode("_", $ref);
        $user_id = $dt[0] ?? 0;
        $plan = $dt[1] ?? '';

        $data = [
            "amount" => $amount,
            "naration" => $this->naration,
            "mobilemoney_number" => $phone,
            "reference" => $ref,
        ];

        $request = $this->post_tokenized_data_to_url($data);

        if ($request && $request->status == "OK") {
            $this->Success = "Subscription in progress for: " . $request->details->client_ref . " Waiting for confirmation";

            $sql = "INSERT INTO `tbl_transaction` 
                    (`user_id`, `plan`, `phone_number`, `amount`, `status`, `payment_method`)
                    VALUES('$user_id', '$plan', '$phone', '$amount', '2', '2')";
            mysqli_query($link, $sql);

            return true;
        }

        $this->Error = "Something went wrong: " . ($request->message ?? "Unknown error");
        return false;
    }

    public function update_sub_days($link, $plan, $user_id)
    {
        $query = "SELECT sub_days FROM users WHERE id='$user_id'";
        $result = $link->query($query);
        $row = $result ? $result->fetch_assoc() : null;
        $sub_days = $row ? $row["sub_days"] : date('Y-m-d');

        $today_date = date('Y-m-d');
        $expiry = strtotime($sub_days);
        $today = strtotime($today_date);
        $exp_date = ($expiry > $today) ? $sub_days : $today_date;

        switch (strtolower($plan)) {
            case "basic":
                $new_days = date('Y-m-d', strtotime($exp_date . ' +1 day'));
                break;
            case "premium":
                $new_days = date('Y-m-d', strtotime($exp_date . ' +7 days'));
                break;
            case "vip":
                $new_days = date('Y-m-d', strtotime($exp_date . ' +30 days'));
                break;
            default:
                $new_days = $exp_date;
        }

        $update = "UPDATE `users` SET `sub_days` = '$new_days' WHERE `id` = '$user_id'";
        $link->query($update);
    }

    public function post_tokenized_data_to_url($data)
    {
        $json = json_encode($data);
        $headers = [
            'Content-Type: application/json',
            "Authorization: Bearer " . $this->token
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_URL, $this->url);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'QUICKPOST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response);
    }
}
?>
