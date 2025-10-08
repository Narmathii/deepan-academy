<?php
$name = filter_input(INPUT_POST, 'name');
$email = filter_input(INPUT_POST, 'email');
$phone = filter_input(INPUT_POST, 'phone');
$comments = filter_input(INPUT_POST, 'comments');
$ratings = filter_input(INPUT_POST, 'ratings');

if (!empty($name)) {
    if (strpos($comments, '<a href') === false) {
        $ip = $_SERVER['REMOTE_ADDR'];


        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://ipinfo.io/{$ip}/json");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);

        $details = json_decode($response);

        if (!empty($details) && isset($details->country) && $details->country == "IN") {
            $host = "localhost";
            // $dbusername = "appteqin_test";
            // $dbpassword = "devproduction";
            $dbusername = "appteqin_test";
            $dbpassword = "";
            $dbname = "appteqin_deepan";

            // Create connection
            $conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

            if ($conn->connect_error) {
                die("Connect Error (" . $conn->connect_errno . ") " . $conn->connect_error);
            } else {

                $stmt = $conn->prepare("INSERT INTO feedback (name, email, phone, comments, ratings, ip) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssss", $name, $email, $phone, $comments, $ratings, $ip);

                if ($stmt->execute()) {
                    header("Location: feedback.php");
                    exit;
                } else {
                    echo "Error: " . $stmt->error;
                }

                $stmt->close();
                $conn->close();
            }
        } else {
            echo "oops :), ha ha ha :(";
        }
    } else {
        echo "oops :), ha ha ha :(";
    }
}
?>