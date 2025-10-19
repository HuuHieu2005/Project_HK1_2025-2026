<?php
require_once __DIR__ . '/../Model/ProductModel.php';

function showPage($pdo, $categoryId = null)
{
    if ($categoryId) {
        // Nếu có category, lấy sản phẩm theo category
        $products = getProductsByCategory($pdo, $categoryId);
    } else {
        // Nếu không, lấy tất cả sản phẩm
        $products = getAllProducts($pdo);
    }

    // Gọi view
    require __DIR__ . '/../View/Home.php';
}
function showPages($pdo, $categoryId = null)
{
    if ($categoryId) {
        // Nếu có category, lấy sản phẩm theo category
        $products = getProductsByCategory($pdo, $categoryId);
    } else {
        // Nếu không, lấy tất cả sản phẩm
        $products = getAllProducts($pdo);
    }

    // Gọi view
    require __DIR__ . '/../view/user.php';
}
function showManage($pdo)
{
    session_start();
    $products = getProductManage($pdo);
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        require_once __DIR__ . '/../view/admin.php';
    } else {
        echo "Bạn không có quyền truy cập trang này!";
        exit();
    }
}
// --------\
function addProduct($pdo)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name       = $_POST['name'] ?? '';
        $price      = $_POST['price'] ?? 0;
        $categoryId = $_POST['category_id'] ?? null;
        $stock      = $_POST['quantity'] ?? 0;
        $status     = $_POST['status'] ?? 'đang kinh doanh';
        $description= $_POST['description'] ?? '';

        $image_url = null;
        if (!empty($_FILES['image']['name'])) {
            $targetDir = __DIR__ . '/../../public/images/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

            $filename   = time() . '_' . basename($_FILES['image']['name']);
            $targetFile = $targetDir . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $image_url = 'images/' . $filename;
            }
        }

        // chỉ insert 1 lần duy nhất
        $product_id = insertinfor($pdo, $name, $price, $categoryId, $status, $description);

        // thêm ảnh nếu có
        if ($image_url) {
            insertImage($pdo, $image_url, $product_id);
        }

        // thêm số lượng
        insertSL($pdo, $product_id, $stock);

        // redirect để tránh submit lại khi refresh
        header("Location: /admin");
        exit();
    }
}
function deleteProductController($pdo, $id)
{
    if (deleteProduct($pdo, $id)) {
        // Xóa thành công
        $_SESSION['success'] = "Xóa sản phẩm thành công!";
    } else {
        $_SESSION['error'] = "Không thể xóa sản phẩm!";
    }

    header("Location: /admin");
    exit();
}
// Hiển thị form sửa
function editProductForm($pdo, $id)
{
    $product = getProductById($pdo, $id);
    $categories = getAllCategories($pdo);

    require __DIR__ . '/../view/editform.php';
}

// Xử lý update
function updateProductController($pdo, $id)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $category_id = $_POST['category_id'];
        $quantity = $_POST['quantity'];
        $status = $_POST['status'];
        $description = $_POST['description'] ?? '';
        $image_url = null;

        // Xử lý upload ảnh nếu có
        if (!empty($_FILES['image']['name'])) {
            $targetDir = __DIR__ . '/../../public/images/';
            $fileName = basename($_FILES['image']['name']);
            $targetFile = $targetDir . $fileName;
            move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);

            $image_url = "images/" . $fileName;
        }

        if (updateProduct($pdo, $id, $name, $price, $category_id, $quantity, $image_url, $status, $description)) {
            header("Location: /admin");
            exit;
        } else {
            echo "Cập nhật thất bại!";
        }
    }
}


function submitReview($pdo)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        session_start();
        $product_id = $_POST['product_id'];
        $rating     = $_POST['rating'];
        $comment    = trim($_POST['comment'] ?? '');

        // Giả sử bạn có session user_id
        $user_id = $_SESSION['id'];

        if ($product_id && $rating && $comment !== '') {
            addReview($pdo, $product_id, $user_id, $rating, $comment);
            header("Location: /detail?id=" . $product_id);
            exit;
        }
    }
}
function deleteReviewController($pdo)
{
    session_start();
   

    if (!isset($_SESSION['id'])) {
        $_SESSION['error'] = "Bạn cần đăng nhập để xóa bình luận!";
        header("Location: /login");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $reviewId  = $_POST['review_id'] ?? null;
        $productId = $_POST['product_id'] ?? null;
        $userId    = $_SESSION['id'];
        if ($reviewId && $productId) {
            $deleted = deleteReview($pdo, $reviewId, $userId);

            if ($deleted) {
                $_SESSION['success'] = "Xóa bình luận thành công!";
            } else {
                $_SESSION['error'] = "Bạn không có quyền xóa bình luận này!";
            }

           header("Location: /detail?id=" . $productId);
exit;

        } else {
            $_SESSION['error'] = "Dữ liệu không hợp lệ!";
            header("Location: /");
            exit;
        }
    }
}

    // function getCartItemsController($pdo, $userId) {
    //     $products=getCartItems($pdo, $userId);
    //     require_once __DIR__."/../view/cart.php";
    // }

function addToCartController($pdo, $userId, $productId, $quantity = 1)
{
    addToCart($pdo, $userId, $productId, $quantity);
    header("Location: /cart");
    exit;
}


function updateCartQuantityController($pdo, $userId, $productId, $quantity){
    session_start();
    $ok = updateCartQuantity($pdo, $userId, $productId, $quantity);
    if ($ok) {
        $_SESSION['success'] = 'Cập nhật giỏ hàng thành công.';
    } else {
        $_SESSION['error'] = 'Không thể cập nhật giỏ hàng. Vui lòng thử lại.';
    }
    // Sau khi cập nhật, chuyển về trang giỏ hàng để thấy thay đổi
    header("Location: /cart");
    exit();
}

function removeCartItemController($pdo, $userId, $productId){
    removeCartItem($pdo, $userId, $productId);
     header("Location: /cart");
}

function placeOrderController($pdo, $userId)
{
    placeOrder($pdo, $userId);
    header("Location: /cart");
}

function cartController($pdo, $userId) {
    $products = getCartItems($pdo, $userId);
    $pendingOrders=getOrdersByUser1($pdo, $userId,'đang chờ xử lý');
    $ShipOrders=getOrdersByUser1($pdo, $userId,'đang vận chuyển');
    require_once __DIR__ . '/../view/cart.php';
}
function getOrdersByUserController($pdo, $userId){
    $orders =getOrdersByUser($pdo, $userId);
    require_once __DIR__ . '/../view/order_detail.php';
}

function getUserProfilecontroller($pdo, $userId){
   $profile= getUserProfile($pdo, $userId);
   require_once __DIR__.'/../view/infor.php';}

function updateUserProfileController($pdo, $userId, $fullName, $email, $phone, $addressId = null, $street = null, $city = null, $country = null, $postalCode = null)
{
    // Gọi hàm updateUserProfile với các tham số thực tế
    updateUserProfile($pdo, $userId, $fullName, $email, $phone, $addressId, $street, $city, $country, $postalCode);

    header('Location: /infor');
    exit; // luôn nên có exit sau header redirect
}
//////////////////////////////
function cancelOrderController($pdo, $orderId, $userId) {
    session_start();
    $canceled = cancelOrder($pdo, $orderId, $userId);
    if ($canceled) {
        $_SESSION['success'] = "Hủy đơn hàng thành công!";
    } else {
        $_SESSION['error'] = "Không thể hủy đơn hàng!";
    }
    header("Location: /cart");
    exit();
}
function Laydonhangdangchoxacnhan($pdo) {
 
    $pendingOrders = getPendingOrdersWithProducts($pdo);
    require_once __DIR__ . '/../view/manageP.php';
}
function shippingOrderController($pdo, $orderId, $userId) {
    session_start();
    $shipped = shippingOrder($pdo, $orderId, $userId);
    if ($shipped) {
        $_SESSION['success'] = "Cập nhật trạng thái đơn hàng thành công!";
    } else {
        $_SESSION['error'] = "Không thể cập nhật trạng thái đơn hàng!";
    }
    header("Location: /xacnhan");
    exit();
}
function getOrdersByStatusController($pdo){
    $shippingOrders = getOrdersByStatus($pdo, 'đang vận chuyển');
    require_once __DIR__ . '/../view/shipper.php';
}
function makeShipperController($pdo, $orderId) {
    makeshipper($pdo, $orderId);
    header("Location: /ship");
    exit();
}