<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <!--<script async src="https://www.googletagmanager.com/gtag/js?id=UA-138401198-1"></script>-->
    <!--<script>-->
    <!--  window.dataLayer = window.dataLayer || [];-->
    <!--  function gtag(){dataLayer.push(arguments);}-->
    <!--  gtag('js', new Date());-->

    <!--  gtag('config', 'UA-138401198-1');-->
    <!--</script>-->


    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4JHBNH8SB1"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-4JHBNH8SB1');
    </script>


    <!--google search console-->
    <meta name="google-site-verification" content="8mZmgo0OWSVTB_lqKxnDp1jy7y_aco6nvDFsscZVhW8" />
    <!--google search console-->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-KCSPP67');</script>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- newly added -->
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : "Default Title"; ?></title>
    <meta name="description"
        content="<?php echo isset($pageDescription) ? htmlspecialchars($pageDescription) : "Default description"; ?>">
    <!-- newly added -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!--<title>Deeppan Academy - Chartered Accountant (CA) | Company Secretary (CS) | Cost Management Accountant (CMA) | Educational Institution</title>-->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i"
        rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/owl.carousel.css" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">
    <!-- Favicon -->
    <link href="img/favicon.png" rel="shortcut icon" type="image/png">
    <!--canonical URL-->
    <?php
    $current_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    // $base_url = "https://deeppanacademy.com/"; 
    $base_url = "http://localhost/deeppan-academy/";
    //  // Replace with your base URL
    
    if ($current_url == $base_url . '/index') {
        echo '<link rel="canonical" href="' . $base_url . '" />';
    } else {
        echo '<link rel="canonical" href="' . $current_url . '" />';
    }
    ?>
    <!--canonical URL-->

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4812959302242779"
        crossorigin="anonymous"></script>
    <meta name="google-adsense-account" content="ca-pub-4812959302242779">