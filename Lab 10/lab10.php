<?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $host = getenv('DB_HOST') ?: 'localhost';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';
    $dbname = getenv('DB_NAME') ?: 'lab10';

    try {
        $conn = mysqli_connect($host, $user, $password, $dbname);
        mysqli_set_charset($conn, 'utf8mb4');
    } catch (mysqli_sql_exception $e) {
        error_log('Database connection failed: ' . $e->getMessage());
        http_response_code(500);
        exit('Database connection failed.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $redirect = function () {
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        };
        
        // ---  PIZZA ADMIN ---
        if (isset($_POST['add_pizza'])) {
            $name = trim($_POST['name'] ?? '');
            $price = (float) ($_POST['price'] ?? 0);

            if ($name !== '' && $price >= 0) {
                $stmt = mysqli_prepare($conn, "INSERT INTO pizzas (name, price) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, "sd", $name, $price);
                mysqli_stmt_execute($stmt);
            }

            $redirect();
        }
        if (isset($_POST['update_pizza'])) {
            $id = (int) ($_POST['item_id'] ?? 0);
            $price = (float) ($_POST['new_price'] ?? 0);

            if ($id > 0 && $price >= 0) {
                $stmt = mysqli_prepare($conn, "UPDATE pizzas SET price = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "di", $price, $id);
                mysqli_stmt_execute($stmt);
            }

            $redirect();
        }
        if (isset($_POST['delete_pizza'])) {
            $id = (int) ($_POST['item_id'] ?? 0);

            if ($id > 0) {
                $stmt = mysqli_prepare($conn, "DELETE FROM pizzas WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }

            $redirect();
        }

        // ---  TOPPINGS ADMIN ---
        if (isset($_POST['add_topping'])) {
            $name = trim($_POST['name'] ?? '');
            $price = (float) ($_POST['price'] ?? 0);

            if ($name !== '' && $price >= 0) {
                $stmt = mysqli_prepare($conn, "INSERT INTO toppings (name, price) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmt, "sd", $name, $price);
                mysqli_stmt_execute($stmt);
            }

            $redirect();
        }
        if (isset($_POST['update_topping'])) {
            $id = (int) ($_POST['item_id'] ?? 0);
            $price = (float) ($_POST['new_price'] ?? 0);

            if ($id > 0 && $price >= 0) {
                $stmt = mysqli_prepare($conn, "UPDATE toppings SET price = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "di", $price, $id);
                mysqli_stmt_execute($stmt);
            }

            $redirect();
        }
        if (isset($_POST['delete_topping'])) {
            $id = (int) ($_POST['item_id'] ?? 0);

            if ($id > 0) {
                $stmt = mysqli_prepare($conn, "DELETE FROM toppings WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }

            $redirect();
        }

        // --- 🛒 ORDERING SYSTEM ---
        if (isset($_POST['create_order'])) {
            $customer = trim($_POST['customer'] ?? '');
            $pizzaId = (int) ($_POST['pizza_id'] ?? $_POST['pizza'] ?? 0);
            $qty = max(1, (int) ($_POST['qty'] ?? 1));
            $toppingIds = array_values(array_filter(array_map('intval', (array) ($_POST['toppings'] ?? []))));

            if ($customer !== '' && $pizzaId > 0) {
                $stmt = mysqli_prepare($conn, "SELECT name, price FROM pizzas WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $pizzaId);
                mysqli_stmt_execute($stmt);
                $pizzaResult = mysqli_stmt_get_result($stmt);

                if ($pizza = mysqli_fetch_assoc($pizzaResult)) {
                    $pizzaName = $pizza['name'];
                    $pizzaPrice = (float) $pizza['price'];
                    $toppingNames = [];
                    $toppingsTotal = 0.0;

                    if ($toppingIds) {
                        $placeholders = implode(',', array_fill(0, count($toppingIds), '?'));
                        $types = str_repeat('i', count($toppingIds));
                        $stmt = mysqli_prepare($conn, "SELECT name, price FROM toppings WHERE id IN ($placeholders)");
                        mysqli_stmt_bind_param($stmt, $types, ...$toppingIds);
                        mysqli_stmt_execute($stmt);
                        $toppingResult = mysqli_stmt_get_result($stmt);

                        while ($topping = mysqli_fetch_assoc($toppingResult)) {
                            $toppingNames[] = $topping['name'];
                            $toppingsTotal += (float) $topping['price'];
                        }
                    }

                    $toppingsText = implode(', ', $toppingNames);
                    $total = ($pizzaPrice + $toppingsTotal) * $qty;
                    $status = 'Pending';

                    $stmt = mysqli_prepare($conn, "INSERT INTO orders (customer, pizza, toppings, qty, total, status) VALUES (?, ?, ?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "sssids", $customer, $pizzaName, $toppingsText, $qty, $total, $status);
                    mysqli_stmt_execute($stmt);
                }
            }

            $redirect();
        }

        // --- 📋 MANAGE ORDERS ---
        if (isset($_POST['update_status'])) {
            $id = (int) ($_POST['order_id'] ?? 0);
            $status = 'Completed';

            if ($id > 0) {
                $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "si", $status, $id);
                mysqli_stmt_execute($stmt);
            }

            $redirect();
        }
        if (isset($_POST['delete_order'])) {
            $id = (int) ($_POST['order_id'] ?? 0);

            if ($id > 0) {
                $stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
            }

            $redirect();
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🍕 Pizza Master Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #FF6B6B 0%, #FFA500 100%); min-height: 100vh; padding: 40px 20px; color: #333;}
        .container { max-width: 1200px; margin: 0 auto; }
        header { text-align: center; color: white; margin-bottom: 40px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        h1 { font-size: 3em; margin-bottom: 10px; }
        
        .grid-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;}
        .full-width { grid-column: 1 / -1; }
        @media(max-width: 800px) { .grid-layout { grid-template-columns: 1fr; } }
        
        .card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .card h2 { color: #FF6B6B; border-bottom: 3px solid #FFA500; padding-bottom: 10px; margin-bottom: 20px; }
        
        .form-group { display: flex; gap: 10px; margin-bottom: 20px; align-items: flex-end; }
        .form-stack { display: flex; flex-direction: column; gap: 8px; margin-bottom: 15px; }
        input[type="text"], input[type="number"] { padding: 10px; border: 2px solid #FF6B6B; border-radius: 8px; width: 100%; }
        
        .radio-group, .checkbox-group { display: flex; flex-direction: column; gap: 10px; }
        .selection-item { display: flex; align-items: center; padding: 10px; border-radius: 8px; cursor: pointer; background: #fff5f5;}
        .selection-item:hover { background-color: #ffe8e8; }
        .selection-item input { margin-right: 10px; width: 18px; height: 18px; accent-color: #FF6B6B; }
        .price { color: #FFA500; font-weight: bold; }
        
        button { padding: 10px 15px; background: #FF6B6B; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
        button:hover { background: #FFA500; }
        .btn-large { width: 100%; padding: 15px; font-size: 1.1em; }
        .btn-update { background: #4CAF50; padding: 6px 12px; font-size: 0.9em; }
        .btn-delete { background: #f44336; padding: 6px 12px; font-size: 0.9em; }
        .btn-complete { background: #2196F3; padding: 6px 12px; font-size: 0.9em; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ecf0f1; }
        th { background-color: #FFF5E6; color: #FF6B6B; }
        .price-input { width: 90px !important; padding: 6px !important; margin-right: 5px; border: 1px solid #ccc !important;}
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8em; font-weight: bold; color: white; }
        .bg-pending { background-color: #FFA500; }
        .bg-completed { background-color: #4CAF50; }
        
        .action-buttons { display: flex; gap: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🍕 Pizza Master Dashboard</h1>
            <p>Admin Menu Management & Live Ordering System</p>
        </header>

        <div class="grid-layout">
            
            <div class="card">
                <h2>⚙️ Manage Pizzas</h2>
                <form method="post" class="form-group">
                    <div style="flex: 2;"><input type="text" name="name" placeholder="New Pizza Name" required></div>
                    <div style="flex: 1;"><input type="number" name="price" step="0.01" min="0" placeholder="Price" required></div>
                    <button type="submit" name="add_pizza">Add</button>
                </form>
                <table>
                    <thead>
                        <tr><th>Pizza Name</th><th>Price</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php
                            // TODO 3: Read from 'pizzas' table using mysqli_query and mysqli_fetch_assoc
                            // Remember to use htmlspecialchars() for security!
                            $pizzaResult = mysqli_query($conn, "SELECT * FROM pizzas ORDER BY id");
                            if (mysqli_num_rows($pizzaResult) > 0) {
                                while ($pizza = mysqli_fetch_assoc($pizzaResult)) {
                                    echo "<tr>";
                                    echo "<td><strong>" . htmlspecialchars($pizza['name']) . "</strong></td>";
                                    echo "<td>₱" . number_format($pizza['price'], 2) . "</td>";
                                    echo "<td>
                                            <form method='post' style='display:flex; gap:5px;'>
                                                <input type='hidden' name='item_id' value='" . $pizza['id'] . "'>
                                                <input type='number' name='new_price' value='" . $pizza['price'] . "' step='0.01' class='price-input' required>
                                                <button type='submit' name='update_pizza' class='btn-update'>Save</button>
                                                <button type='submit' name='delete_pizza' class='btn-delete' onclick='return confirm(\"Delete this pizza?\")'>✖</button>
                                            </form>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'><em>No pizzas found. Add one above!</em></td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h2>⚙️ Manage Toppings</h2>
                <form method="post" class="form-group">
                    <div style="flex: 2;"><input type="text" name="name" placeholder="New Topping Name" required></div>
                    <div style="flex: 1;"><input type="number" name="price" step="0.01" min="0" placeholder="Price" required></div>
                    <button type="submit" name="add_topping">Add</button>
                </form>
                <table>
                    <thead>
                        <tr><th>Topping Name</th><th>Price</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php
                            // TODO 4: Read from 'toppings' table and generate rows dynamically
                            //should also contain the a form with input to update price and a delete button similar to pizzas
                            $toppingResult = mysqli_query($conn, "SELECT * FROM toppings ORDER BY id");
                            if (mysqli_num_rows($toppingResult) > 0) {
                                while ($topping = mysqli_fetch_assoc($toppingResult)) {
                                    echo "<tr>";
                                    echo "<td><strong>" . htmlspecialchars($topping['name']) . "</strong></td>";
                                    echo "<td>₱" . number_format($topping['price'], 2) . "</td>";
                                    echo "<td>
                                            <form method='post' style='display:flex; gap:5px;'>
                                                <input type='hidden' name='item_id' value='" . $topping['id'] . "'>
                                                <input type='number' name='new_price' value='" . $topping['price'] . "' step='0.01' class='price-input' required>
                                                <button type='submit' name='update_topping' class='btn-update'>Save</button>
                                                <button type='submit' name='delete_topping' class='btn-delete' onclick='return confirm(\"Delete this topping?\")'>✖</button>
                                            </form>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'><em>No toppings found. Add one above!</em></td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" style="max-width: 800px; margin: 0 auto 30px auto;">
            <h2>🛒 Place New Order</h2>
            <form method="post">
                <div class="form-stack">
                    <label><strong>Customer Name</strong></label>
                    <input type="text" name="customer" required>
                </div>

                <div class="grid-layout" style="gap: 20px; margin-bottom: 0;">
                    
                    <div class="form-stack">
                        <label><strong>Select Pizza</strong></label>
                        <div class="radio-group">
                            <?php 
                                // TODO 5: Fetch Pizzas from DB to generate radio buttons
                                $pizzaResult = mysqli_query($conn, "SELECT * FROM pizzas ORDER BY id");
                                if (mysqli_num_rows($pizzaResult) > 0) {
                                    while ($pizza = mysqli_fetch_assoc($pizzaResult)) {
                                        echo "<label class='selection-item'>";
                                        echo "<input type='radio' name='pizza_id' value='" . $pizza['id'] . "' required>";
                                        echo "<span><strong>" . htmlspecialchars($pizza['name']) . "</strong> - <span class='price'>₱" . number_format($pizza['price'], 2) . "</span></span>";
                                        echo "</label>";
                                    }
                                } else {
                                    echo "<label class='selection-item'><em>No pizzas available. Please add some pizzas first.</em></label>";
                                }
                            ?>
                        </div>
                    </div>

                    <div class="form-stack">
                        <label><strong>Select Toppings</strong> <small>(optional)</small></label>
                        <div class="checkbox-group">
                            <?php 
                                // TODO 6: Fetch Toppings from DB to generate checkboxes
                                $toppingResult = mysqli_query($conn, "SELECT * FROM toppings ORDER BY id");
                                if (mysqli_num_rows($toppingResult) > 0) {
                                    while ($topping = mysqli_fetch_assoc($toppingResult)) {
                                        echo "<label class='selection-item'>";
                                        echo "<input type='checkbox' name='toppings[]' value='" . $topping['id'] . "'>";
                                        echo "<span><strong>" . htmlspecialchars($topping['name']) . "</strong> - <span class='price'>₱" . number_format($topping['price'], 2) . "</span></span>";
                                        echo "</label>";
                                    }
                                } else {
                                    echo "<label class='selection-item'><em>No toppings available.</em></label>";
                                }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="form-stack" style="margin-top: 15px;">
                    <label><strong>Quantity</strong></label>
                    <input type="number" name="qty" min="1" value="1" required>
                </div>

                <button type="submit" name="create_order" class="btn-large">🚀 Submit Order</button>
            </form>
        </div>

        <div class="card full-width">
            <h2>📋 Live Kitchen Orders</h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Customer</th><th>Order Details</th><th>Total</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            // TODO 7: Read from 'orders' table and display live kitchen orders
                            // If status is Pending, show the Checkmark (✔) button. Otherwise, hide it.
                            $orderResult = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
                            if (mysqli_num_rows($orderResult) > 0) {
                                while ($order = mysqli_fetch_assoc($orderResult)) {
                                    echo "<tr>";
                                    echo "<td>" . $order['id'] . "</td>";
                                    echo "<td><strong>" . htmlspecialchars($order['customer']) . "</strong></td>";
                                    echo "<td>";
                                    echo "<strong>Pizza:</strong> " . htmlspecialchars($order['pizza']) . "<br>";
                                    if (!empty($order['toppings'])) {
                                        echo "<strong>Toppings:</strong> " . htmlspecialchars($order['toppings']) . "<br>";
                                    }
                                    echo "<strong>Qty:</strong> " . $order['qty'];
                                    echo "</td>";
                                    echo "<td>₱" . number_format($order['total'], 2) . "</td>";
                                    echo "<td><span class='badge " . ($order['status'] == 'Pending' ? 'bg-pending' : 'bg-completed') . "'>" . $order['status'] . "</span></td>";
                                    echo "<td class='action-buttons'>";
                                    
                                    if ($order['status'] == 'Pending') {
                                        echo "<form method='post' style='display:inline;'>";
                                        echo "<input type='hidden' name='order_id' value='" . $order['id'] . "'>";
                                        echo "<button type='submit' name='update_status' class='btn-complete'>✔ Complete</button>";
                                        echo "</form>";
                                    }
                                    
                                    echo "<form method='post' style='display:inline;'>";
                                    echo "<input type='hidden' name='order_id' value='" . $order['id'] . "'>";
                                    echo "<button type='submit' name='delete_order' class='btn-delete' onclick='return confirm(\"Delete this order?\")'>✖ Delete</button>";
                                    echo "</form>";
                                    
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center;'><em>No orders yet. Place your first order above!</em></td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</body>
</html>