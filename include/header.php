<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KCSPP67" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <div class="mainmenu-area">
        <nav class="navbar">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="https://deeppanacademy.com/index"><img src="img/logo-dp.png"
                            alt=""></a>
                </div>
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a href="https://deeppanacademy.com/index">Home</a></li>
                        <li><a href="https://deeppanacademy.com/faculty">Faculty Profile</a> </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);">Courses</a>
                            <ul class="dropdown-menu">
                                <!--<li class="dropdown-submenu"><a href="chartered-accountant">Chartered Accountant (CA)</a></li>-->
                                <li class="dropdown-submenu"><a
                                        href="https://deeppanacademy.com/chartered-accountant">Chartered Accountant
                                        (CA)</a></li>
                                <li><a href="https://deeppanacademy.com/company-secretary">Company Secretary (CS)</a>
                                </li>
                                <li><a href="https://deeppanacademy.com/cost-and-management-accountant">Cost &
                                        Management Accountant (CMA)</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);">Materials</a>
                            <ul class="dropdown-menu">
                                <?php
                                include "dbconnection.php";
                                $statement = $conn->prepare("SELECT * FROM category");
                                $statement->execute();
                                $result = $statement->fetchAll();
                                foreach ($result as $row) {
                                    echo '<li class="dropdown-submenu"><a href="https://deeppanacademy.com/materials">' . $row["menu_name"] . '</a></li>';
                                }
                                ?>
                            </ul>
                        </li>
                        <!-- <li><a href="contact.php">Material</a></li> -->
                        <!-- <li><a href="question.php">Question</a></li> -->
                        <li class="dropdown">
                            <a href="javascript:void(0);">Question</a>
                            <ul class="dropdown-menu">
                                <?php
                                include "dbconnection.php";
                                $statement = $conn->prepare("SELECT * FROM course_information");
                                $statement->execute();
                                $result = $statement->fetchAll();
                                foreach ($result as $row) {
                                    echo '<li class="dropdown-submenu"><a href="https://deeppanacademy.com/question">' . $row["course_name"] . '</a></li>';
                                }
                                ?>
                            </ul>
                        </li>
                        <li><a href="https://deeppanacademy.com/feedback">Feedback</a></li>
                        <li><a href="https://deeppanacademy.com/gallery">Gallery</a></li>
                        <li><a href="https://deeppanacademy.com/about">About us</a></li>
                        <li><a href="https://deeppanacademy.com/prestigious-alumini">Prestigious Alumini</a></li>
                        <li><a href="https://deeppanacademy.com/contact">Contact</a></li>
                    </ul>
                </div>
                <!-- /.navbar-collapse -->
            </div>
        </nav>
    </div>