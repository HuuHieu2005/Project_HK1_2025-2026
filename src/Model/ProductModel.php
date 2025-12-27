<?php
require_once __DIR__ . '/bootstrap.php';

function getAllProducts($pdo)
{
    $stmt = $pdo->query("SELECT p.id, p.name, p.price, i.image_url, ps.sale_price 
                         FROM products p, product_images i, product_sale_prices ps 
                         WHERE p.id = i.product_id
                         AND ps.end_date is NULL
 and p.status='đang kinh doanh' and p.id=ps.product_id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Lấy 1 sản phẩm theo ID
function getProductById($pdo, $id)
{
    // Lấy thông tin sản phẩm
    $stmt = $pdo->prepare("SELECT * FROM products p WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        return null;
    }

    // Lấy số lượng tồn kho (dùng inventory)
    $stmt = $pdo->prepare("SELECT stock_quantity FROM inventory WHERE product_id = :id");
    $stmt->execute(['id' => $id]);
    $stock = $stmt->fetch(PDO::FETCH_ASSOC);
    $product['quantity'] = $stock ? $stock['stock_quantity'] : 0;

    // Lấy ảnh sản phẩm
    $stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = :id LIMIT 1");
    $stmt->execute(['id' => $id]);
    $image = $stmt->fetch(PDO::FETCH_ASSOC);
    $product['image_url'] = $image ? $image['image_url'] : null;

    // Lấy tên loại sản phẩm
    $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = :cid");
    $stmt->execute(['cid' => $product['category_id']]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
    $product['category_name'] = $category ? $category['name'] : null;
    // lấy giá bán
    $stmt = $pdo->prepare("SELECT sale_price FROM product_sale_prices WHERE product_id = :id AND end_date IS NULL");
    $stmt->execute(['id' => $id]);
    $sale = $stmt->fetch(PDO::FETCH_ASSOC);
    $product['sale'] = $sale ? $sale['sale_price'] : null;

    return $product;
}



function getAllCategories($pdo)
{
    $stmt = $pdo->prepare("SELECT id, name FROM categories");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getProductsByCategory($pdo, $categoryId)
{
    $stmt = $pdo->prepare("SELECT p.id, p.name, p.price, i.image_url , ps.sale_price
                           FROM products p, product_images i, product_sale_prices ps 
                           WHERE p.id = i.product_id
                           and ps.end_date is NULL and
                           ps.product_id = p.id
                        AND p.category_id = :cat and p.status='đang kinh doanh'");
    $stmt->execute(['cat' => $categoryId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getProductManage($pdo)
{
    $stmt = $pdo->prepare("
        SELECT 
            p.name AS product_name,p.id,  p.price,
             c.name AS category_name,i.image_url, sl.stock_quantity,p.status, ps.sale_price as sale
        FROM products p, product_images i, inventory sl, categories c, product_sale_prices ps
        WHERE p.id = i.product_id 
          AND p.id = sl.product_id 
          AND p.category_id = c.id
          and ps.end_date is NULL and p.id=ps.product_id
    ");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// -------------------------
function insertinfor($pdo, $name, $price, $categoryId, $status, $description)
{
    $stmt = $pdo->prepare("INSERT INTO products (name, price, category_id, status, description) 
                       VALUES (:name, :price, :category_id, :status,:description)  RETURNING id
    ");
    $stmt->execute([
        ':name' => $name,
        ':price' => $price,
        ':category_id' => $categoryId,
        ':status' => $status,
        ':description' => $description
    ]);
    return $stmt->fetchColumn();
}
function insertImage($pdo, $image_url, $product_id)
{
    $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url) 
                       VALUES ( :product_id, :image_url) 
    ");
    return  $stmt->execute([
        ':product_id' => $product_id,
        ':image_url' => $image_url
    ]);
}
function insertSL($pdo, $product_id, $stock_quantity)
{
    $stmt = $pdo->prepare("INSERT INTO inventory (product_id, stock_quantity) 
                       VALUES ( :product_id, :stock_quantity) 
    ");
    return  $stmt->execute([
        'product_id' => $product_id,
        'stock_quantity' => $stock_quantity
    ]);
}
function insertsale($pdo, $product_id, $sale_price)
{
    $stmt = $pdo->prepare("INSERT INTO product_sale_prices (product_id, sale_price, start_date) 
                       VALUES ( :product_id, :sale_price, NOW()) 
    ");
    return  $stmt->execute([
        ':product_id' => $product_id,
        ':sale_price' => $sale_price
    ]);
}
function deleteProduct($pdo, $id)
{
    try {
        // Kiểm tra xem sản phẩm đã từng được đặt hàng chưa
        $check = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = :id");
        $check->execute(['id' => $id]);
        $hasOrders = $check->fetchColumn();

        if ($hasOrders > 0) {
            session_start();
            // Nếu sản phẩm đã được đặt hàng -> không cho xóa
            $_SESSION['error_message'] = "Không thể xóa sản phẩm vì đã có trong đơn hàng.";
            return false;
        }

        // Xóa ảnh vật lý
        $stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = :id");
        $stmt->execute(['id' => $id]);
        $images = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($images as $img) {
            $filePath = __DIR__ . '/../../public/' . $img['image_url'];
            if (file_exists($filePath)) {
                unlink($filePath); // xóa file ảnh thật
            }
        }

        // Xóa ảnh trong DB
        $stmt = $pdo->prepare("DELETE FROM product_images WHERE product_id = :id");
        $stmt->execute(['id' => $id]);

        // Xóa tồn kho
        $stmt = $pdo->prepare("DELETE FROM inventory WHERE product_id = :id");
        $stmt->execute(['id' => $id]);
        //xóa giá bán
        $stmt = $pdo->prepare("DELETE FROM product_sale_prices WHERE product_id = :id");
        $stmt->execute(['id' => $id]);
        // Cuối cùng: Xóa sản phẩm
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    } catch (Exception $e) {
        error_log("Lỗi khi xóa sản phẩm: " . $e->getMessage());
        $_SESSION['error_message'] = "Đã xảy ra lỗi khi xóa sản phẩm.";
        return false;
    }
}

function updateProduct($pdo, $id, $name, $price,$sale, $category_id, $quantity, $image_url, $status, $description)
{
    try {
        // Cập nhật thông tin sản phẩm
        $sql = "UPDATE products 
                SET name = :name, price = :price, category_id = :category_id, status = :status, description = :description
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'name' => $name,
            'price' => $price,
            'category_id' => $category_id,
            'status' => $status,
            'description' => $description,
            'id' => $id
        ]);

        // Cập nhật số lượng tồn kho trong bảng inventory
        $sql = "UPDATE inventory SET stock_quantity = :quantity WHERE product_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'quantity' => $quantity,
            'id' => $id
        ]);

        // Nếu có ảnh mới thì cập nhật
        if ($image_url) {
            $sql = "UPDATE product_images SET image_url = :image_url WHERE product_id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'image_url' => $image_url,
                'id' => $id
            ]);
        }
        // cập nhật giá bán 
        $sql = "UPDATE product_sale_prices set end_date = NOW() WHERE product_id = :id AND end_date IS NULL";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);
        $sql = "INSERT INTO product_sale_prices (product_id, sale_price, start_date) 
                VALUES (:id, :sale_price, NOW())";
        $stmt = $pdo->prepare($sql);        
        $stmt->execute([
            'id' => $id,
            'sale_price' => $sale
        ]);

        return true;
    } catch (PDOException $e) {
        // Debug xem lỗi gì
        echo "Lỗi: " . $e->getMessage();
        return false;
    }
}
// ---------------------------------------------------
function getProduct($pdo, $id)
{
    // Lấy thông tin sản phẩm, ảnh, số lượng, category
    $stmt = $pdo->prepare("
        SELECT 
            p.id, p.name AS product_name, p.description, p.price,
            pi.image_url,
            i.stock_quantity,
            c.name AS category_name,p.status
            , ps.sale_price
        FROM products p, product_images pi, inventory i, categories c, product_sale_prices ps   
        WHERE p.id = :id
          AND p.id = pi.product_id
          AND p.id = i.product_id
          AND p.category_id = c.id
          and ps.end_date is NULL and p.id=ps.product_id
    ");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) return null;

    // Lấy danh sách đánh giá
    $stmt = $pdo->prepare("
        SELECT u.full_name, r.comment, r.rating, r.created_at,r.id,r.user_id
        FROM reviews r, users u
        WHERE r.product_id = :id
          AND r.user_id = u.id
        ORDER BY r.created_at DESC
    ");
    $stmt->execute(['id' => $id]);
    $product['reviews'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Tính điểm đánh giá trung bình
    $stmt = $pdo->prepare("
    SELECT AVG(rating) AS avg_rating
    FROM reviews
    WHERE product_id = :id
");
    $stmt->execute(['id' => $id]);
    $avg = $stmt->fetch(PDO::FETCH_ASSOC);

    // Nếu avg_rating null thì gán = 0 trước khi round
    $avgValue = $avg['avg_rating'] ?? 0;
    $product['avg_rating'] = round($avgValue, 1);

    return $product;
}

function productDetailController($pdo, $id)
{
    session_start();
    $product = getProduct($pdo, $id);
    if (!$product) {
        echo "<h2>Sản phẩm không tồn tại!</h2>";
        return;
    }
    require __DIR__ . '/../view/detail.php';
}
function userHasPurchased($pdo, $product_id, $user_id)
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM order_items, orders
        WHERE order_items.order_id = orders.id
          AND orders.user_id = :user_id
          AND order_items.product_id = :product_id
          AND orders.status = 'giao hàng thành công'
    ");
    $stmt->execute([
        'user_id' => $user_id,
        'product_id' => $product_id
    ]);
    return $stmt->fetchColumn() > 0;
}

function addReview($pdo, $product_id, $user_id, $rating, $comment)
{
    $stmt = $pdo->prepare("
        INSERT INTO reviews (product_id, user_id, rating, comment, created_at)
        VALUES (:product_id, :user_id, :rating, :comment, NOW())
    ");
    return $stmt->execute([
        'product_id' => $product_id,
        'user_id'    => $user_id,
        'rating'     => $rating,
        'comment'    => $comment
    ]);
}
function deleteReview($pdo, $reviewId, $userId)
{
    $sql = "DELETE FROM reviews WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id' => $reviewId,
        ':user_id' => $userId
    ]);
}

function getCartItems($pdo, $userId)
{
    $sql = "
        SELECT 
            ci.id AS cart_item_id,
            ci.quantity,
            p.id AS product_id,
            p.name,
            p.price,
            pi.image_url,
            COALESCE(ps.sale_price, p.price) AS current_price
        FROM cart_items ci, carts c, products p, product_images pi, product_sale_prices ps
        WHERE ci.cart_id = c.id
          AND ci.product_id = p.id
          AND p.id = pi.product_id
          AND c.user_id = :uid
          AND p.id = ps.product_id
          AND ps.end_date IS NULL
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['uid' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}




// Lấy cart id hoặc tạo mới nếu chưa có
function getOrCreateCartId($pdo, $userId)
{
    $stmt = $pdo->prepare("SELECT id FROM carts WHERE user_id = :uid LIMIT 1");
    $stmt->execute(['uid' => $userId]);
    $cart = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cart) {
        return $cart['id'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO carts (user_id) VALUES (:uid) RETURNING id");
        $stmt->execute(['uid' => $userId]);
        return $stmt->fetchColumn();
    }
}

function addToCart($pdo, $userId, $productId, $quantity = 1)
{
    try {
        // Kiểm tra sản phẩm tồn tại và đang kinh doanh
        $stmtCheck = $pdo->prepare("SELECT status FROM products WHERE id = :pid");
        $stmtCheck->execute(['pid' => $productId]);
        $product = $stmtCheck->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            $_SESSION['error_message'] = "Sản phẩm không tồn tại.";
            return false;
        }

        if ($product['status'] !== 'đang kinh doanh') {
            $_SESSION['error_message'] = "Sản phẩm này hiện không còn kinh doanh, không thể thêm vào giỏ.";
            return false;
        }

        // Lấy hoặc tạo cart cho user
        $cartId = getOrCreateCartId($pdo, $userId);

        // Kiểm tra sản phẩm đã có trong giỏ chưa
        $stmtItem = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = :cid AND product_id = :pid");
        $stmtItem->execute(['cid' => $cartId, 'pid' => $productId]);
        $item = $stmtItem->fetch(PDO::FETCH_ASSOC);

        if ($item) {
            // Nếu có, cập nhật số lượng
            $newQty = $item['quantity'] + $quantity;
            $stmtUpdate = $pdo->prepare("UPDATE cart_items SET quantity = :q WHERE id = :id");
            $stmtUpdate->execute(['q' => $newQty, 'id' => $item['id']]);
        } else {
            // Nếu chưa có, thêm mới (không lưu giá)
            $stmtInsert = $pdo->prepare("
                INSERT INTO cart_items (cart_id, product_id, quantity)
                VALUES (:cid, :pid, :q)
            ");
            $stmtInsert->execute([
                'cid' => $cartId,
                'pid' => $productId,
                'q' => $quantity
            ]);
        }

        return true;

    } catch (Exception $e) {
        $_SESSION['error_message'] = "Đã xảy ra lỗi khi thêm vào giỏ hàng.";
        error_log("Lỗi addToCart: " . $e->getMessage() . " - productId={$productId}, userId={$userId}");
        return false;
    }
}





function updateCartQuantity($pdo, $userId, $productId, $quantity)
{
    // Lấy cart_id của user
    $cartId = getOrCreateCartId($pdo, $userId);

    // Kiểm tra sản phẩm đã có trong cart chưa
    $stmt = $pdo->prepare("SELECT id FROM cart_items WHERE cart_id = :cid AND product_id = :pid");
    $stmt->execute(['cid' => $cartId, 'pid' => $productId]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    try {
        if ($item) {
            // Nếu có thì update số lượng
            $stmt = $pdo->prepare("UPDATE cart_items SET quantity = :qty WHERE id = :id");
            $stmt->execute(['qty' => $quantity, 'id' => $item['id']]);
        } else {
            // Nếu chưa có thì insert mới
            $stmt = $pdo->prepare("INSERT INTO cart_items (cart_id, product_id, quantity) 
                               VALUES (:cid, :pid, :qty)");
            $stmt->execute(['cid' => $cartId, 'pid' => $productId, 'qty' => $quantity]);
        }
        return true;
    } catch (PDOException $e) {
        error_log('updateCartQuantity error: ' . $e->getMessage());
        return false;
    }
}

function removeCartItem($pdo, $userId, $productId)
{
    // Lấy cart_id của user
    $cartId = getOrCreateCartId($pdo, $userId);

    // Xóa sản phẩm trong giỏ
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE cart_id = :cid AND product_id = :pid");
    $stmt->execute(['cid' => $cartId, 'pid' => $productId]);
}


///////////////////////////////////
// Tạo order mới từ giỏ hàng
function removeCart($pdo, $userId)
{
    $stmt = $pdo->prepare("
        DELETE FROM cart_items 
        WHERE cart_id IN (SELECT id FROM carts WHERE user_id = :uid)
    ");
    $stmt->execute(['uid' => $userId]);
}
function getUserAddress($pdo, $userId)
{
    $stmt = $pdo->prepare("
        SELECT id, street, city, country, postal_code
        FROM addresses
        WHERE user_id = :uid
        ORDER BY id ASC
        LIMIT 1
    ");
    $stmt->execute(['uid' => $userId]);
    return $stmt->fetch(); // false nếu không có địa chỉ
}
function placeOrder($pdo, $userId)
{
    // Lấy danh sách sản phẩm được chọn
    $selectedProducts = $_GET['selected_products'] ?? [];
    if (empty($selectedProducts) || !is_array($selectedProducts)) {
        $_SESSION['error_message'] = 'vui lòng chọn ít nhất một sản phẩm để đặt hàng!';

                // Chuyển hướng người dùng về trang giỏ hàng (hoặc trang bạn muốn)
                header('Location: /cart');
                exit();
    }

    // Lấy địa chỉ giao hàng của người dùng
    $address = getUserAddress($pdo, $userId);
    if (!$address) {
        // Lưu thông báo lỗi vào session
                $_SESSION['error_message'] = 'vui lòng nhập đầy đủ thông tin địa chỉ!';

                // Chuyển hướng người dùng về trang giỏ hàng (hoặc trang bạn muốn)
                header('Location: /infor');
                exit();
    }

    // Tạo chuỗi "?, ?, ?" tương ứng với số lượng sản phẩm được chọn
    $inQuery = implode(',', array_fill(0, count($selectedProducts), '?'));

    // Lấy thông tin sản phẩm trong giỏ hàng
    $sql = "
        SELECT 
            ci.product_id, 
            ci.quantity, 
            ps.sale_price AS price, 
            p.name
        FROM cart_items ci, carts c, products p, product_sale_prices ps
        WHERE ci.cart_id = c.id
          AND ci.product_id = p.id
        AND ps.product_id = p.id
        and ps.end_date is NULL
          AND c.user_id = ?
          AND ci.product_id IN ($inQuery)
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_merge([$userId], $selectedProducts));
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($cartItems)) {
        throw new Exception('Không tìm thấy sản phẩm được chọn!');
    }

    // Tính tổng tiền
    $total = 0;
    foreach ($cartItems as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    try {
        $pdo->beginTransaction();
        $stmtOrder = $pdo->prepare("
            INSERT INTO orders (user_id, address_id, total_amount, status, created_at)
            VALUES (:uid, :addr, :total, 'đang chờ xử lý', NOW())
            RETURNING id
        ");
        $stmtOrder->execute([
            'uid' => $userId,
            'addr' => $address['id'],
            'total' => $total
        ]);
        $orderId = $stmtOrder->fetchColumn();

        // ✅ Thêm từng sản phẩm vào order_items và trừ tồn kho
        $stmtItem = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, quantity, price)
            VALUES (:oid, :pid, :qty, :price)
        ");
        $stmtUpdateStock = $pdo->prepare("
            UPDATE inventory
            SET stock_quantity = stock_quantity - :qty
            WHERE product_id = :pid AND stock_quantity >= :qty
        ");

        foreach ($cartItems as $item) {
            // Trừ tồn kho
            $stmtUpdateStock->execute([
                'qty' => $item['quantity'],
                'pid' => $item['product_id']
            ]);

            if ($stmtUpdateStock->rowCount() === 0) {
                // Lưu thông báo lỗi vào session
                $_SESSION['error_message'] = 'Sản phẩm "' . htmlspecialchars($item['name']) . '" không đủ tồn kho.';

                // Chuyển hướng người dùng về trang giỏ hàng (hoặc trang bạn muốn)
                header('Location: /cart');
                exit();
            }


            // Thêm sản phẩm vào chi tiết đơn hàng
            $stmtItem->execute([
                'oid' => $orderId,
                'pid' => $item['product_id'],
                'qty' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        // ✅ Xóa các sản phẩm đã đặt khỏi giỏ hàng
        $sqlDel = "
            DELETE FROM cart_items
            WHERE cart_id = (SELECT id FROM carts WHERE user_id = ?)
              AND product_id IN ($inQuery)
        ";
        $stmtDel = $pdo->prepare($sqlDel);
        $stmtDel->execute(array_merge([$userId], $selectedProducts));

        $pdo->commit();
        return $orderId;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

function getOrdersByUser($pdo, $user_id)
{
    $sql = "
        SELECT 
            o.id AS order_id,
            o.created_at,
            o.total_amount,
            o.status,
            p.id AS product_id,
            p.name AS product_name,
            p.description AS product_description,
            p.price AS product_price,
            c.name AS category_name,
            pi.image_url,
            i.stock_quantity,
            oi.quantity AS order_quantity,
            oi.price AS order_price
        FROM orders o, order_items oi, products p, categories c, product_images pi, inventory i
        WHERE o.id = oi.order_id 
          AND oi.product_id = p.id
          AND p.category_id = c.id
          AND pi.product_id = p.id
          AND i.product_id = p.id
          AND o.user_id = :user_id
          and o.status = 'giao hàng thành công'
        ORDER BY o.created_at DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $user_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Gom nhóm theo order_id
    $orders = [];
    foreach ($rows as $row) {
        $oid = $row['order_id'];

        if (!isset($orders[$oid])) {
            $orders[$oid] = [
                'order_id' => $oid,
                'created_at' => $row['created_at'],
                'total_amount' => $row['total_amount'],
                'status' => $row['status'],
                'items' => []
            ];
        }

        $orders[$oid]['items'][] = [
            'product_id' => $row['product_id'],
            'product_name' => $row['product_name'],
            'description' => $row['product_description'],
            'category' => $row['category_name'],
            'price' => $row['product_price'],
            'order_price' => $row['order_price'],
            'quantity' => $row['order_quantity'],
            'stock_quantity' => $row['stock_quantity'],
            'image_url' => $row['image_url']
        ];
    }

    return $orders;
}



function getUserProfile($pdo, $userId)
{
    // Lấy thông tin user
    $stmt = $pdo->prepare("
        SELECT id, full_name, email, phone
        FROM users
        WHERE id = :id
        LIMIT 1
    ");
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Lấy địa chỉ (nếu có, lấy địa chỉ đầu tiên)
    $stmt = $pdo->prepare("
        SELECT id, street, city, country, postal_code
        FROM addresses
        WHERE user_id = :id
        ORDER BY id ASC
        LIMIT 1
    ");
    $stmt->execute(['id' => $userId]);
    $address = $stmt->fetch(PDO::FETCH_ASSOC);

    return ['user' => $user, 'address' => $address];
}

function updateUserProfile($pdo, $userId, $fullName, $email, $phone, $addressId = null, $street = null, $city = null, $country = null, $postalCode = null)
{
    try {
        $pdo->beginTransaction();

        // Cập nhật thông tin user
        $stmtUser = $pdo->prepare("
            UPDATE users 
            SET full_name = :full_name, email = :email, phone = :phone
            WHERE id = :id
        ");
        $stmtUser->execute([
            ':full_name' => $fullName,
            ':email'     => $email,
            ':phone'     => $phone,
            ':id'        => $userId
        ]);

        // Nếu có địa chỉ thì cập nhật hoặc thêm mới
        if ($addressId) {
            // Cập nhật địa chỉ hiện có
            $stmtAddr = $pdo->prepare("
                UPDATE addresses 
                SET street = :street, city = :city, country = :country, postal_code = :postal_code
                WHERE id = :id
            ");
            $stmtAddr->execute([
                ':street'      => $street,
                ':city'        => $city,
                ':country'     => $country,
                ':postal_code' => $postalCode,
                ':id'          => $addressId
            ]);
        } else {
            // Thêm mới địa chỉ
            $stmtAddr = $pdo->prepare("
                INSERT INTO addresses (user_id, street, city, country, postal_code)
                VALUES (:uid, :street, :city, :country, :postal_code)
            ");
            $stmtAddr->execute([
                ':uid'         => $userId,
                ':street'      => $street,
                ':city'        => $city,
                ':country'     => $country,
                ':postal_code' => $postalCode
            ]);
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Lỗi cập nhật user: " . $e->getMessage());
        return false;
    }
}

/////////////////////////////////////////
function getOrdersByUser1($pdo, $userId)
{
    $sql = "
        SELECT 
            o.id AS order_id,
            o.created_at,
            o.status,
            o.total_amount,
            oi.product_id,
            oi.quantity,
            oi.price AS price_at_order,
            p.name AS product_name,
            pi.image_url AS product_image,
            u.full_name AS user_name
        FROM orders o, order_items oi, products p, product_images pi, users u
        WHERE o.id = oi.order_id
          AND oi.product_id = p.id
          AND pi.product_id = p.id
          AND o.user_id = u.id
          AND o.user_id = :userId
        ORDER BY o.created_at DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['userId' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getPendingOrdersWithProducts($pdo, $status)
{
    $sql = "
        SELECT 
            o.id AS order_id,
            o.status,
            o.total_amount,
            o.created_at,
            u.full_name,
            u.email,
            a.street,
            a.city,
            a.country,
            a.postal_code
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN addresses a ON o.address_id = a.id
        WHERE o.status = :status
        ORDER BY o.created_at DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['status' => $status]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Lấy sản phẩm của từng đơn hàng
    foreach ($orders as &$order) {
        $order_id = $order['order_id'];

        $stmtItems = $pdo->prepare("
           SELECT 
    p.name AS product_name,
    oi.product_id,
    oi.quantity,
    oi.price
FROM order_items oi, products p
WHERE oi.product_id = p.id
  AND oi.order_id = :order_id

        ");
        $stmtItems->execute(['order_id' => $order_id]);
        $order['products'] = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
    }

    return $orders;
}




function cancelOrder($pdo, $orderId, $userId)
{
    try {
        $pdo->beginTransaction();

        // Lấy danh sách sản phẩm và số lượng trong đơn hàng
        $sqlItems = "SELECT product_id, quantity FROM order_items WHERE order_id = :orderId";
        $stmtItems = $pdo->prepare($sqlItems);
        $stmtItems->execute(['orderId' => $orderId]);
        $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        if (empty($items)) {
            $pdo->rollBack();
            return false; // đơn hàng không có sản phẩm
        }

        // Cộng lại tồn kho
        $stmtUpdateStock = $pdo->prepare("
            UPDATE inventory
            SET stock_quantity = stock_quantity + :qty
            WHERE product_id = :pid
        ");

        foreach ($items as $item) {
            $stmtUpdateStock->execute([
                'qty' => $item['quantity'],
                'pid'  => $item['product_id']
            ]);
        }

        // Cập nhật trạng thái đơn hàng thành 'đã hủy'
        $sqlOrder = "
            UPDATE orders 
            SET status = 'đã hủy' 
            WHERE id = :orderId 
              AND user_id = :userId 
              AND status = 'đang chờ xử lý'
        ";
        $stmtOrder = $pdo->prepare($sqlOrder);
        $stmtOrder->execute(['orderId' => $orderId, 'userId' => $userId]);

        // Commit transaction
        $pdo->commit();
        return true;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}

function shippingOrder($pdo, $orderId, $userId)
{
    // Cập nhật trạng thái đơn hàng thành 'đã hủy'
    $sql = "UPDATE orders SET status = 'đang vận chuyển' WHERE id = :orderId AND user_id = :userId AND status = 'đang chờ xử lý'";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['orderId' => $orderId, 'userId' => $userId]);
}
// Cho phép cập nhật trạng thái bởi admin/shipper (không kiểm tra user_id)
function shippingOrderByAdmin($pdo, $orderId)
{
    $sql = "UPDATE orders SET status = 'đang vận chuyển' WHERE id = :orderId AND status = 'đang chờ xử lý'";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['orderId' => $orderId]);
}
//
function getOrdersByStatus($pdo, $status)
{
    try {
        // 1️⃣ Lấy danh sách đơn hàng có trạng thái tương ứng
        $sql = "SELECT id AS order_id, user_id, address_id, total_amount, status, created_at
                FROM orders
                WHERE status = :status
                ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['status' => $status]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($orders as &$order) {
            // --- Mặc định để tránh undefined ---
            $order['user_name'] = 'Không rõ';
            $order['street'] = '';
            $order['city'] = '';
            $order['country'] = '';
            $order['products'] = [];

            // 2️⃣ Lấy thông tin người dùng
            $stmtUser = $pdo->prepare("SELECT full_name FROM users WHERE id = ?");
            $stmtUser->execute([$order['user_id']]);
            $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
            if ($user) {
                $order['user_name'] = $user['full_name'];
            }

            // 3️⃣ Lấy địa chỉ giao hàng
            if (!empty($order['address_id'])) {
                $stmtAddr = $pdo->prepare("SELECT street, city, country FROM addresses WHERE id = ?");
                $stmtAddr->execute([$order['address_id']]);
                $addr = $stmtAddr->fetch(PDO::FETCH_ASSOC);
                if ($addr) {
                    $order['street'] = $addr['street'] ?? '';
                    $order['city'] = $addr['city'] ?? '';
                    $order['country'] = $addr['country'] ?? '';
                }
            }

            // 4️⃣ Lấy danh sách sản phẩm trong đơn hàng
            $stmtItems = $pdo->prepare("SELECT product_id, quantity, price FROM order_items WHERE order_id = ?");
            $stmtItems->execute([$order['order_id']]);
            $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

            $products = [];
            foreach ($items as $item) {
                $stmtProduct = $pdo->prepare("SELECT name FROM products WHERE id = ?");
                $stmtProduct->execute([$item['product_id']]);
                $prod = $stmtProduct->fetch(PDO::FETCH_ASSOC);

                $products[] = [
                    'name' => $prod['name'] ?? 'Sản phẩm không tồn tại',
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ];
            }

            $order['products'] = $products;
        }

        return $orders;
    } catch (PDOException $e) {
        echo "Lỗi khi lấy danh sách đơn hàng: " . $e->getMessage();
        return [];
    }
}
function makeshipper($pdo, $orderId)
{
    $sql = "UPDATE orders SET status = 'giao hàng thành công' WHERE status = 'đang vận chuyển' AND id = :orderId";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['orderId' => $orderId]);
}

function getRevenueByDay($pdo)
{
    $sql = "
        SELECT 
            DATE(created_at) AS order_date,
            SUM(total_amount) AS total_revenue,
            COUNT(id) AS total_orders
        FROM orders
        WHERE status = 'giao hàng thành công'
        GROUP BY DATE(created_at)
        ORDER BY order_date DESC
    ";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}




// Lấy tất cả đơn hàng kèm danh sách sản phẩm (không JOIN)
function getCompletedOrCancelledOrders($pdo)
{
    $sql = "
        SELECT *
        FROM orders
        WHERE status IN ('giao hàng thành công', 'đã hủy')
        ORDER BY created_at DESC
    ";
    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($orders as &$order) {

        $sqlItems = "SELECT * FROM order_items WHERE order_id = :oid";
        $stmtItems = $pdo->prepare($sqlItems);
        $stmtItems->execute(['oid' => $order['id']]);
        $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as &$item) {

            // ✅ LẤY ID + NAME + PRICE
            $sqlProduct = "
                SELECT id, name, price
                FROM products
                WHERE id = :pid
            ";
            $stmtP = $pdo->prepare($sqlProduct);
            $stmtP->execute(['pid' => $item['product_id']]);
            $item['product'] = $stmtP->fetch(PDO::FETCH_ASSOC);

            // ✅ LẤY ẢNH
            $sqlImage = "
                SELECT image_url
                FROM product_images
                WHERE product_id = :pid
                LIMIT 1
            ";
            $stmtImg = $pdo->prepare($sqlImage);
            $stmtImg->execute(['pid' => $item['product_id']]);
            $img = $stmtImg->fetch(PDO::FETCH_ASSOC);

            $item['image'] = $img ? $img['image_url'] : null;
        }

        $order['items'] = $items;
    }

    return $orders;
}



function searchProducts($pdo, $keyword)
{
    $stmt = $pdo->prepare("
    SELECT 
        p.*, 
        (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) AS image_url
    FROM products p
    WHERE p.name LIKE :keyword
");
    $stmt->execute(['keyword' => "%$keyword%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function cancelOrderByAdmin($pdo, $orderId)
{
    try {
        $pdo->beginTransaction();

        // 1. Lấy danh sách sản phẩm trong đơn
        $stmt = $pdo->prepare("
            SELECT product_id, quantity
            FROM order_items
            WHERE order_id = :order_id
        ");
        $stmt->execute(['order_id' => $orderId]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Nếu đơn không có sản phẩm
        if (empty($items)) {
            throw new Exception("Đơn hàng không có sản phẩm");
        }

        // 2. Hoàn lại kho (inventory)
        foreach ($items as $item) {
            $stmtUpdate = $pdo->prepare("
                UPDATE inventory
                SET stock_quantity = stock_quantity + :qty
                WHERE product_id = :product_id
            ");
            $stmtUpdate->execute([
                'qty' => $item['quantity'],
                'product_id' => $item['product_id']
            ]);
        }

        // 3. Cập nhật trạng thái đơn
        $stmt = $pdo->prepare("
            UPDATE orders
            SET status = 'đã hủy'
            WHERE id = :id
              AND status <> 'giao hàng thành công'
        ");
        $stmt->execute(['id' => $orderId]);

        // 4. Commit
        $pdo->commit();
        return true;

    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}



// thống kê

function thongke($pdo, $date_start, $date_end)
{
    $sql = "
        SELECT 
            o.id,
            o.created_at,
            o.status,

            -- sản phẩm
            p.name AS product_name,

            -- hình ảnh
            pi.image_url AS product_image,

            -- giá lúc đặt hàng
            oi.price AS price_at_order,

            -- số lượng
            oi.quantity AS quantity,

            -- thành tiền
            (oi.price * oi.quantity) AS total_price

        FROM orders o, order_items oi, products p, product_images pi

        WHERE o.id = oi.order_id
          AND oi.product_id = p.id
          AND pi.product_id = p.id
          AND o.status = 'giao hàng thành công'
          AND o.created_at >= :date_start
          AND o.created_at <= :date_end

        ORDER BY o.created_at DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'date_start' => $date_start,
        'date_end' => $date_end
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

