<?php
require_once __DIR__ . '/../vendor/autoload.php';
$router = new \Bramus\Router\Router();
$router->get('/', function () {
    require_once __DIR__ . '/../src/View/index.php';
});
$router->get('/dangki', function () {
    require_once __DIR__ . '/../src/View/register.php';
});
$router->post('/dangki', function () {
    require_once __DIR__ . '/../src/View/register.php';
});

$router->get('/dangnhap', function () {
    require_once __DIR__ . '/../src/view/dn.php';
});
$router->post('/dangnhap', function () {
    // require_once __DIR__ .'/../src/view/dn.php';
    require_once __DIR__ . '/../src/Controller/UserController.php';
    login($pdo);
});
$router->get('/user', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    if (isset($_GET['keyword'])) {
        userIndex($pdo);
        return;
    } else {
        $categoryId = $_GET['category'] ?? null;
        showPages($pdo, $categoryId);
    }
});
$router->get('/products', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    showManage($pdo);
});
$router->get('/admin', function () {
        require_once __DIR__ . '/../src/Controller/ProductController.php';

   GDadmin($pdo);
});
$router->get('/dangxuat', function () {
    require_once __DIR__ . '/../src/Controller/UserController.php';
    logout();
});
$router->get('/insertProduct', function () {
    require_once __DIR__ . '/../src/view/add_product.php';
});
$router->post('/insertProduct', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    addProduct($pdo);
});
$router->get('/deleteProduct', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $id = $_GET['id'] ?? null;
    deleteProductController($pdo, $id);
});
$router->get('/edit_form', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $id = $_GET['id'] ?? null;
    editProductForm($pdo, $id);
});
$router->post('/edit_form', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $id = $_GET['id'] ?? null;
    $reviewId = $_GET['review_id'];
    updateProductController($pdo, $id);
});
$router->get('/detail', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';

    $id = $_GET['id'] ?? null;
    productDetailController($pdo, $id);
});
$router->post('/InsertReview', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    submitReview(pdo: $pdo);
});
$router->post('/DeleteReview', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    deleteReviewController($pdo);
});
$router->get('/cart', function () {
    session_start();
    if (!isset($_SESSION['id'])) {
        header("Location: /dangnhap"); // nếu chưa đăng nhập thì chuyển tới login
        exit;
    }
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'];
    cartController($pdo, $userId);
});
$router->get('/insertToCart', function () {
    session_start();

    if (!isset($_SESSION['id'])) {
        header("Location: /dangnhap"); // nếu chưa đăng nhập thì chuyển tới login
        exit;
    }

    require_once __DIR__ . '/../src/Controller/ProductController.php';

    $userId = $_SESSION['id'];
    $productId = $_GET['id'] ?? null;

    if ($productId) {
        addToCartController($pdo, $userId, $productId, 1); // mặc định quantity = 1
    } else {
        header("Location: /"); // nếu không có id sản phẩm
        exit;
    }
});

$router->get('/updatecart', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'];
    $productId = (int)($_GET['product_id'] ?? 0);
    // quantity có thể là scalar (GET quantity=...) hoặc array quantity[<id>]=...
    $quantity = 1;
    if (isset($_GET['quantity'])) {
        if (is_array($_GET['quantity'])) {
            // lấy phần tử tương ứng nếu có
            if ($productId && isset($_GET['quantity'][$productId])) {
                $quantity = max(1, (int)$_GET['quantity'][$productId]);
            } else {
                // nếu không tìm thấy key theo productId, lấy phần tử đầu tiên
                $first = reset($_GET['quantity']);
                $quantity = max(1, (int)$first);
            }
        } else {
            $quantity = max(1, (int)$_GET['quantity']);
        }
    }

    updateCartQuantityController($pdo, $userId, $productId, $quantity);
});
$router->get('/deletecart', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'];
    $productId = (int)$_GET['product_id'];
    removeCartItemController($pdo, $userId, $productId);
});
$router->get('/orderdetail', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'];
    getOrdersByUserController($pdo, $userId);
});
$router->get('/history', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'];
    placeOrderController($pdo, $userId);
});
$router->get('/infor', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'];
    getUserProfilecontroller($pdo, $userId);
});
$router->post('/cancelcart', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'];
    $orderId = $_POST['order_id'];
    cancelOrderController($pdo, $orderId, $userId);
});
$router->post('/infor', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'];
    $fullName = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $addressId = $_POST['address_id'];
    $street = $_POST['street'];
    $country = $_POST['country'];
    $postalCode = $_POST['postal_code'];
    $city = $_POST['city'];
    updateUserProfileController(
        $pdo,
        $userId,
        $fullName,
        $email,
        $phone,
        $addressId,
        $street,
        $city,
        $country,
        $postalCode
    );
});
$router->get('/vanchuyen', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    vanChuyenController($pdo);
});

$router->post('/vanchuyen', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $userId = $_SESSION['id'] ?? null;
    $orderId = $_POST['order_id'] ?? null;
    shippingOrderController($pdo, $orderId, $userId);
});

$router->get('/xacnhan', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    Laydonhangdangchoxacnhan(pdo: $pdo);
});

$router->get('/ship', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    getOrdersByStatusController($pdo);
});
$router->get('/hoanthanh', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $orderId = $_GET['order_id'];
    makeShipperController($pdo, $orderId);
});
// Accept POST for hoanthanh so order_id can be sent via POST
$router->post('/hoanthanh', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    $orderId = $_POST['order_id'] ?? null;
    makeShipperController($pdo, $orderId);
});
$router->get('/manageTK', function () {
    require_once __DIR__ . '/../src/Controller/UserController.php';
    quanLyTaiKhoan($pdo);
});
$router->post('/deleteUser', function () {
    require_once __DIR__ . '/../src/Controller/UserController.php';
    $userId = $_POST['id'];
    deleteUserController($pdo, $userId);
});
$router->post('/updateUser', function () {
    require_once __DIR__ . '/../src/Controller/UserController.php';
    updateUserRoleController($pdo);
});
$router->get('/doanhthu', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    thongkedieukhien($pdo);
});
$router->get('/Allorder', function () {
    session_start();
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    getCompletedOrCancelledOrdersController($pdo);
});
$router->post('/huydonhang', function () {
    require_once __DIR__ . '/../src/Controller/ProductController.php';
    session_start();
    
    $orderId = $_POST['order_id'] ?? null;
    $role = $_SESSION['role'] ?? null;
    test( $pdo, $orderId );
   
});
$router->run();
