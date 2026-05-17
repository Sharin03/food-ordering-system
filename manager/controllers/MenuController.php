<?php
class MenuController {
    private $conn;
    public function __construct($conn) { $this->conn = $conn; }

    public function categories() {
        $error = $success = '';
        $restaurant_id = $_SESSION['restaurant_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'add') {
                $name = trim($_POST['name'] ?? '');
                if (!$name) { $error = "Name required."; }
                else {
                    $stmt = $this->conn->prepare(
                        "INSERT INTO menu_categories (restaurant_id,name) VALUES (?,?)"
                    );
                    $stmt->bind_param("is", $restaurant_id, $name);
                    $stmt->execute();
                    $success = "Category added.";
                }
            } elseif ($action === 'delete') {
                $id = (int)$_POST['cat_id'];
                $stmt = $this->conn->prepare(
                    "DELETE FROM menu_categories WHERE id=? AND restaurant_id=?"
                );
                $stmt->bind_param("ii", $id, $restaurant_id);
                $stmt->execute();
                $success = "Category deleted.";
            } elseif ($action === 'rename') {
                $id   = (int)$_POST['cat_id'];
                $name = trim($_POST['name'] ?? '');
                $stmt = $this->conn->prepare(
                    "UPDATE menu_categories SET name=? WHERE id=? AND restaurant_id=?"
                );
                $stmt->bind_param("sii", $name, $id, $restaurant_id);
                $stmt->execute();
                $success = "Category renamed.";
            }
        }

        $stmt = $this->conn->prepare(
            "SELECT * FROM menu_categories WHERE restaurant_id=? ORDER BY display_order"
        );
        $stmt->bind_param("i", $restaurant_id);
        $stmt->execute();
        $categories = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        include 'views/menu_categories.php';
    }

    public function items() {
        $error = $success = '';
        $restaurant_id = $_SESSION['restaurant_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'add') {
                $name    = trim($_POST['name'] ?? '');
                $desc    = trim($_POST['description'] ?? '');
                $price   = (float)$_POST['price'];
                $cat_id  = (int)$_POST['category_id'];
                $avail   = isset($_POST['is_available']) ? 1 : 0;

                $image = null;
                if (!empty($_FILES['image']['name'])) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                        if (!is_dir('uploads/')) mkdir('uploads/', 0755, true);
                        $filename = 'item_' . time() . '.' . $ext;
                        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $filename);
                        $image = 'uploads/' . $filename;
                    }
                }

                $stmt = $this->conn->prepare(
                    "INSERT INTO menu_items (restaurant_id,category_id,name,description,price,image_path,is_available)
                     VALUES (?,?,?,?,?,?,?)"
                );
                $stmt->bind_param("iissdsi", $restaurant_id,$cat_id,$name,$desc,$price,$image,$avail);
                $stmt->execute();
                $success = "Item added.";

            } elseif ($action === 'delete') {
                $id = (int)$_POST['item_id'];
                $stmt = $this->conn->prepare(
                    "DELETE FROM menu_items WHERE id=? AND restaurant_id=?"
                );
                $stmt->bind_param("ii", $id, $restaurant_id);
                $stmt->execute();
                $success = "Item deleted.";

            } elseif ($action === 'toggle') {
                $id    = (int)$_POST['item_id'];
                $avail = (int)$_POST['is_available'];
                $stmt  = $this->conn->prepare(
                    "UPDATE menu_items SET is_available=? WHERE id=? AND restaurant_id=?"
                );
                $stmt->bind_param("iii", $avail, $id, $restaurant_id);
                $stmt->execute();
                $success = "Item updated.";
            }
        }

        $stmt = $this->conn->prepare(
            "SELECT mi.*, mc.name AS category_name FROM menu_items mi
             LEFT JOIN menu_categories mc ON mc.id=mi.category_id
             WHERE mi.restaurant_id=? ORDER BY mc.name, mi.name"
        );
        $stmt->bind_param("i", $restaurant_id);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt2 = $this->conn->prepare(
            "SELECT * FROM menu_categories WHERE restaurant_id=?"
        );
        $stmt2->bind_param("i", $restaurant_id);
        $stmt2->execute();
        $categories = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

        include 'views/menu_items.php';
    }

    public function discounts() {
        $error = $success = '';
        $restaurant_id = $_SESSION['restaurant_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'add') {
                $item_id  = (int)$_POST['menu_item_id'];
                $pct      = (float)$_POST['discount_pct'];
                $from     = $_POST['valid_from'];
                $until    = $_POST['valid_until'];
                $stmt = $this->conn->prepare(
                    "INSERT INTO discounts (menu_item_id,restaurant_id,discount_pct,valid_from,valid_until,is_active)
                     VALUES (?,?,?,?,?,1)"
                );
                $stmt->bind_param("iidss", $item_id,$restaurant_id,$pct,$from,$until);
                $stmt->execute();
                $success = "Discount created.";

            } elseif ($action === 'toggle') {
                $id     = (int)$_POST['discount_id'];
                $status = (int)$_POST['is_active'];
                $stmt   = $this->conn->prepare(
                    "UPDATE discounts SET is_active=? WHERE id=? AND restaurant_id=?"
                );
                $stmt->bind_param("iii", $status, $id, $restaurant_id);
                $stmt->execute();
                $success = "Discount updated.";

            } elseif ($action === 'delete') {
                $id = (int)$_POST['discount_id'];
                $stmt = $this->conn->prepare(
                    "DELETE FROM discounts WHERE id=? AND restaurant_id=?"
                );
                $stmt->bind_param("ii", $id, $restaurant_id);
                $stmt->execute();
                $success = "Discount deleted.";
            }
        }

        $stmt = $this->conn->prepare(
            "SELECT d.*, mi.name AS item_name FROM discounts d
             JOIN menu_items mi ON mi.id=d.menu_item_id
             WHERE d.restaurant_id=? ORDER BY d.valid_until DESC"
        );
        $stmt->bind_param("i", $restaurant_id);
        $stmt->execute();
        $discounts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt2 = $this->conn->prepare("SELECT id,name FROM menu_items WHERE restaurant_id=?");
        $stmt2->bind_param("i", $restaurant_id);
        $stmt2->execute();
        $items = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

        include 'views/discounts.php';
    }
}