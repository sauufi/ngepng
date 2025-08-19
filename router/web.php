<?php defined('_BASEPATH') or die('Hacking Attempt!');


$actual_link = "https://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$request = parse_url($_SERVER['REQUEST_URI']);
$path = trim($request['path'], '/');
$parts = explode('/', $path);
$query = end($parts);

switch ($parts[0]) {

    case '':
        require '../app/Controllers/Home.php';
        require '../views/index.php';
        break;

    case 'about.html':
        require '../views/_about.php';
        break;

    case 'dmca.html':
        require '../views/_dmca.php';
        break;

    case 'terms.html':
        require '../views/_terms.php';
        break;

    case 'contact.html':
        require '../views/_contact.php';
        break;

    case 'download':
        $slug = $query;
        require '../app/Controllers/Preview.php';
        require '../views/download.php';
        break;

    case 'png':
        $slug = $query;
        require '../app/Controllers/Preview.php';
        require '../views/preview.php';
        break;

    case 'free':
        $keyword = $query;
        require '../app/Controllers/Search.php';
        require '../views/search.php';
        break;

    case 'users':
        $username = $query;
        require '../app/Controllers/Users.php';
        require '../views/users.php';
        break;

    case 'new.html':
        require '../app/Controllers/PngNew.php';
        require '../views/png-new.php';
        break;
        
    case 'trending.html':
        require '../app/Controllers/PngTrending.php';
        require '../views/png-trending.php';
        break;

    case 'trending-tags.html':
        require '../app/Controllers/PngTrendingTags.php';
        require '../views/png-trending-tags.php';
        break;
        
    case 'popular.html':
        require '../app/Controllers/PngPopular.php';
        require '../views/png-popular.php';
        break;
        
    case 'categories.html':
        require '../app/Controllers/PngCategories.php';
        require '../views/png-categories.php';
        break;  
        
    case 'admin.html':
        require '../app/Controllers/Admin.php';
        require '../views/__admin.php';
        break;

    case 'login.html':
        require '../app/Controllers/Login.php';
        require '../views/__login.php';
        break;

    case 'register.html':
        require '../app/Controllers/Register.php';
        require '../views/__register.php';
        break;

    case 'myimages.html':
        require '../app/Controllers/MyImages.php';
        require '../views/__myimages.php';
        break;

    case 'upload.html':
        require '../app/Controllers/Upload.php';
        require '../views/__upload.php';
        break;

    case 'multi-upload.html':
        require '../app/Controllers/MultiUpload.php';
        require '../views/multi-upload.php';
        break;

    case 'logout':
        require '../app/Controllers/Logout.php';
        break;


    case '404':
        http_response_code(404);
        $site_title .= " | 404 Page Not Found";
        require '../views/404.php';
        break;

    default:
        header("Location: $site_url/404");
        break;
}
