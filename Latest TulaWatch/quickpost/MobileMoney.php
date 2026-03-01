<?php

ini_set("display_errors", 0);
error_reporting(E_ALL);

class Mmpayment
{
    public $PhoneNumber;
    private $token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJkYXRhIjp7ImlhdCI6MTY1NjI2NzQ5OSwidXNlcl9pZCI6IjIxMTgiLCJidXNpbmVzc19uYW1lIjoiVHVsYSBXYXRjaCIsImVtYWlsIjoiaW5mby50dWxhd2F0Y2hAZ21haWwuY29tIiwicGhvbmUiOiIyNTY3MDAyMDQzMTYiLCJjYWxsX2JhY2siOiJodHRwczpcL1wvdHVsYXdhdGNoLmNvbVwvbW1fcGF5LnBocCJ9fQ.QRl3-yD2EAAGpLpOUBmvMYbHtpnqsyDn0bsIExU3P9o";
    private $url = "https://api.quickpost.araknerd.com/payments/collection/request";
    private $naration = "TulaWatch Subscription";
    public $Success;
    public $Error;

    public function make_payment($ref, $phone, $amount, $link)
    {
        $dt = explode("_", $ref);
        $user_id = $dt[0];
        $plan = $dt[1];

        $data = [
            "amount" => $amount,
            "naration" => $this->naration,
            "mobilemoney_number" => $phone,
            "reference" => $ref,
        ];

        $request = $this->post_tokenized_data_to_url($data);
        if ($request->status == "OK") {
            $this->Success = "Subscription in progress for: " . $request->details->client_ref . " Waiting for confirmation";

            $sql = "INSERT INTO `tbl_transaction` (`user_id`,`plan`,`phone_number`,`amount`,`status`,`payment_method`) 
                    VALUES('$user_id','$plan','$phone','$amount','2','2')";
            mysqli_query($link, $sql);

            return true;
        }

        $this->Error = "Something went wrong: " . $request->message;
        return $request->status;
    }

    public function send_sms($message, $contact)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.spysmsug.com/api/send?");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'username=spcybery&password=Spy2"hmd&sender=' . urlencode("TulaWatch") . '&message=' . urlencode($message) . '&contacts=' . $contact);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }

    public function update_sub_days($link, $plan, $user_id)
    {
        // Get current subscription expiry
        $query = "SELECT sub_days FROM users WHERE id='$user_id'";
        $sub_days = null;
        if ($result = $link->query($query)) {
            $row = $result->fetch_assoc();
            $sub_days = $row["sub_days"];
        }

        $today_date = date('Y-m-d');
        $exp_date = (!empty($sub_days) && strtotime($sub_days) > strtotime($today_date)) ? $sub_days : $today_date;

        // Add days according to plan
        switch($plan){
            case "TulaWatchPay1": $new_days = date('Y-m-d', strtotime("$exp_date +1 day")); break;
            case "TulaWatchPay2": $new_days = date('Y-m-d', strtotime("$exp_date +7 day")); break;
            case "TulaWatchPay3": $new_days = date('Y-m-d', strtotime("$exp_date +30 day")); break;
            case "TulaWatchPay4": $new_days = date('Y-m-d', strtotime("$exp_date +90 day")); break;
            case "TulaWatchPay5": $new_days = date('Y-m-d', strtotime("$exp_date +183 day")); break;
            case "TulaWatchPay6": $new_days = date('Y-m-d', strtotime("$exp_date +365 day")); break;
            default: $new_days = date('Y-m-d', strtotime("$exp_date +1 day")); break;
        }

        $query = "UPDATE users SET sub_days='$new_days' WHERE id='$user_id'";
        $link->query($query);
    }

    public function __execute_call_back($link, $data)
    {
        // Convert transaction date properly
        if(isset($data->trans_date->when) && strtotime($data->trans_date->when) !== false){
            $date = date('Y-m-d H:i:s', strtotime($data->trans_date->when));
        }else{
            $date = date('Y-m-d H:i:s'); // fallback to current server time
        }

        $dt = explode("_", $data->client_ref);
        $user_id = $dt[0];
        $plan = $dt[1];
        $trans_ref = isset($dt[2]) ? $dt[2] : '';

        $amount = $data->amount->amount ?? 0;
        $phone = $data->funds_source ?? '';
        $description = $data->naration ?? '';
        $charges = $data->charges->amount ?? 0;

        // Insert into tbl_bank
        $sql = "INSERT INTO tbl_bank (user_id, transaction_id, plan, fund_source, trans_date, cash_in, charges, description, payment_method)
                VALUES ('$user_id','111','$plan','$phone','$date','$amount','$charges','$description','Mobile Money')";
        $result = mysqli_query($link, $sql);

        if($data->status == "SUCCESS" && $result){
            // Update subscription
            $this->update_sub_days($link, $plan, $user_id);

            // Send success SMS
            switch($plan){
                case "TulaWatchPay1": $msg_desc = "2,000 UGX Per Day"; break;
                case "TulaWatchPay2": $msg_desc = "8,000 UGX Per Week"; break;
                case "TulaWatchPay3": $msg_desc = "25,000 UGX Per Month"; break;
                case "TulaWatchPay4": $msg_desc = "70,000 UGX Per 3 Months"; break;
                case "TulaWatchPay5": $msg_desc = "125,000 UGX for 6 months & get 1 month free"; break;
                case "TulaWatchPay6": $msg_desc = "225,000 UGX for 1 year & get 2 months"; break;
                default: $msg_desc = "TulaWatch Subscription"; break;
            }

            $message = "TulaWatch Subscription of $msg_desc successful, you are now activated";
            $this->send_sms($message, $phone);

            // Notification
            $sqlx = "INSERT INTO tbl_notification (user_id,message) VALUES ('$user_id','$message')";
            mysqli_query($link, $sqlx);

            $this->Success = "Subscription successful";
            return true;
        }

        // Failure handling
        $this->Error = "Subscription Failed";
        $fail_message = "TulaWatch subscription of $plan failed";
        $sqlz = "INSERT INTO tbl_notification (user_id,message) VALUES ('$user_id','$fail_message')";
        mysqli_query($link, $sqlz);
        return false;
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
