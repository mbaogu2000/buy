<?php
$pageurl=parse_url($_SERVER[ 'REQUEST_URI'], PHP_URL_PATH);
switch ($pageurl) {
    case '/':
    case '/home':
        include __DIR__."/pages/home.php";
        break;
    case '/about':
        include __DIR__."/pages/about.php";
        break;
    case '/header':
        include __DIR__."/pages/header.php";
        break;
    case '/footer':
        include __DIR__."/pages/footer.php";
    
    default:
        echo '404 error page';
        break;
}
git branch -M main
git remote add origin https://github.com/mbaogu2000/my-shop.git
git push -u origin main
?>


