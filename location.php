<?php
$ip = $_SERVER['REMOTE_ADDR'];
$details = json_decode(file_get_contents("http://ipinfo.io/{$ip}/json"));
print_r($details);
echo $details->city;
$comments = ' test a href';
echo strpos($comments, '<a href');
?>