<?php
function route($uri)
{
    // Normalize the URI by removing the leading slash and any trailing slashes
    $uri = rtrim(ltrim($uri, '/'), '/'); // Strips leading and trailing slashes
    // print_r($uri);
    // exit();

    // Match the URI with the corresponding case
    switch ($uri) {
        case '':
        case 'index':
            require __DIR__ . '/home.php';
            break;


        case 'faculty':
            require __DIR__ . '/faculty.php';
            break;

        case 'chartered-accountant':
            require __DIR__ . '/chartered-accountant.php';
            break;

        case 'company-secretary':
            require __DIR__ . '/company-secretary.php';
            break;

        case 'cost-and-management-accountant':
            require __DIR__ . '/cost-and-management-accountant.php';
            break;

        case 'materials':
            require __DIR__ . '/materials.php';
            break;

        case 'question':
            require __DIR__ . '/question.php';
            break;

        case 'feedback':
            require __DIR__ . '/feedback.php';
            break;

        case 'gallery':
            require __DIR__ . '/gallery.php';
            break;

        case 'about':
            require __DIR__ . '/about.php';
            break;

        case 'prestigious-alumini':
            require __DIR__ . '/prestigious-alumini.php';
            break;

        case 'contact':
            require __DIR__ . '/contact.php';
            break;

        case 'charted_accountant':
            require __DIR__ . '/chartered-accountant.php';
            break;

        case 'alumini':
            require __DIR__ . '/prestigious-alumini.php';
            break;


        default:
            // If no route is found, return 404 error
            http_response_code(404);
            echo "404 - Page Not Found";
            break;
    }
}
