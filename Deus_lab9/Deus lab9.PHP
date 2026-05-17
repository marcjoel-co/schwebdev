<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🍕 Pizza Ordering System - Student Solution</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: linear-gradient(135deg, #FF6B6B 0%, #FFA500 50%, #FFD700 100%); min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        header { text-align: center; color: white; margin-bottom: 40px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }
        h1 { font-size: 3.5em; margin-bottom: 10px; text-transform: uppercase; }
        .card { background: white; border-radius: 20px; padding: 35px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); border: 3px solid #FF6B6B; margin-bottom: 30px; }
        .card h2 { color: #FF6B6B; border-bottom: 3px solid #FFA500; padding-bottom: 10px; margin-bottom: 20px; }
        .content { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .full-width { grid-column: 1 / -1; }
        .form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 15px; }
        input[type="text"], input[type="number"] { padding: 12px; border: 2px solid #FF6B6B; border-radius: 10px; }
        .radio-group, .checkbox-group { display: flex; flex-direction: column; gap: 10px; }
        .radio-item, .checkbox-item { display: flex; align-items: center; padding: 10px; border-radius: 8px; cursor: pointer; transition: background-color 0.3s;}
        .radio-item:hover, .checkbox-item:hover { background-color: #fff5f5; }
        .radio-item input, .checkbox-item input { margin-right: 10px; width: 18px; height: 18px; accent-color: #FF6B6B; cursor: pointer;}
        .radio-item label, .checkbox-item label { cursor: pointer; flex: 1; display: flex; justify-content: space-between; }
        .price { color: #FFA500; font-weight: 700; }
        button { padding: 15px; background: linear-gradient(135deg, #FF6B6B, #FFA500); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; width: 100%; text-transform: uppercase; font-size: 1.1em;}
        .summary-item { display: flex; justify-content: space-between; padding: 10px; background: #fff5f5; border-radius: 8px; margin-bottom: 10px; border-left: 4px solid #FFA500; }
        .total { font-weight: bold; color: white; font-size: 1.5em; background: linear-gradient(135deg, #FF6B6B, #FFA500); padding: 20px; border-radius: 10px; text-align: center; }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; }
        .menu-item { background: #FFF5E6; padding: 15px; border-radius: 12px; border: 2px solid #FFA500; text-align: center; }
        .menu-item-name { font-weight: bold; color: #FF6B6B; margin-bottom: 5px; }
        .order-counter { background: linear-gradient(135deg, #FF6B6B, #FFA500); color: white; }
        .order-item { background: rgba(255,255,255,0.2); padding: 10px; border-radius: 8px; margin-bottom: 5px; font-weight: 500; }
        .section-title { color: #FF6B6B; margin: 20px 0 10px; text-transform: uppercase; grid-column: 1 / -1; font-size: 1.2em;}
        .topping-list { list-style: none; margin-top: 5px; font-size: 0.9em; color: #555; }
        .topping-list li { display: inline-block; background: #ffe0b3; padding: 2px 8px; border-radius: 12px; margin: 2px; }
        hr { margin: 15px 0; border-color: #ffd1b3; }
    </style>
</head>
<body>

    <?php
        // Pre-defined Associative Arrays for the Menu
        $pizzaMenu = [
            "Cheese" => 150,
            "Margherita" => 160,
            "Veggie" => 170,
            "Pepperoni" => 180,
            "Four Cheese" => 190,
            "Hawaiian" => 200,
            "BBQ Chicken" => 220,
            "Meat Lovers" => 250
        ];

        $toppingsMenu = [
            "Onions" => 15,
            "Green Peppers" => 15,
            "Mushroom" => 20,
            "Jalapenos" => 20,
            "Olives" => 25,
            "Pineapple" => 25,
            "Extra Cheese" => 30,
            "Sausage" => 35,
            "Bacon" => 40
        ];
        
        // TODO: 1. Define your computePizzaTotal Function here
        function computePizzaTotal($pizzaPrice, $toppingsArray, $quantity) {
            $toppingsTotal = 0;
            foreach ($toppingsArray as $toppingPrice) {
                $toppingsTotal += $toppingPrice;
            }
            $total = ($pizzaPrice + $toppingsTotal) * $quantity;
            return $total;
        }
    ?>

    <div class="container">
        <header>
            <h1>🍕 Pizza Bites Express</h1>
            <p>Laboratory Exercise: PHP Control Structures & Functions</p>
        </header>

        <div class="content">
            <div class="card">
                <h2>🍴 Order Now</h2>
                <form method="post">
                    <div class="form-group">
                        <label>Customer Name</label>
                        <input type="text" name="customer" required value="<?php echo isset($_POST['customer']) ? htmlspecialchars($_POST['customer']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label>Select Your Pizza</label>
                        <div class="radio-group">
                            <?php 
                            // TODO: 2. Add functionality for pizza options
                            $selectedPizza = isset($_POST['pizza']) ? $_POST['pizza'] : '';
                            foreach($pizzaMenu as $pizza => $price):
                                $checked = ($selectedPizza == $pizza) ? 'checked' : '';
                            ?>
                            <div class="radio-item">
                                <input type="radio" name="pizza" id="pizza_<?php echo $pizza; ?>" value="<?php echo $pizza; ?>" <?php echo $checked; ?> required>
                                <label for="pizza_<?php echo $pizza; ?>">
                                    <span><?php echo $pizza; ?></span>
                                    <span class="price">₱<?php echo number_format($price, 2); ?></span>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Add Toppings</label>
                        <div class="checkbox-group">
                            <?php 
                            // TODO: 3. Add functionality for toppings options
                            $selectedToppings = isset($_POST['toppings']) ? $_POST['toppings'] : [];
                            foreach($toppingsMenu as $topping => $price):
                                $checked = (in_array($topping, $selectedToppings)) ? 'checked' : '';
                            ?>
                            <div class="checkbox-item">
                                <input type="checkbox" name="toppings[]" id="top_<?php echo $topping; ?>" value="<?php echo $topping; ?>" <?php echo $checked; ?>>
                                <label for="top_<?php echo $topping; ?>">
                                    <span><?php echo $topping; ?></span>
                                    <span class="price">+₱<?php echo number_format($price, 2); ?></span>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="qty" min="1" value="<?php echo isset($_POST['qty']) ? $_POST['qty'] : 1; ?>">
                    </div>

                    <button type="submit" name="order">🚀 Place Order</button>
                </form>
            </div>

            <div class="card">
                <h2>📋 Order Summary</h2>
                <?php
                    if (isset($_POST['order'])) {
                        // TODO: 4. Capture Form Data
                        $customerName = htmlspecialchars($_POST['customer']);
                        $selectedPizza = $_POST['pizza'];
                        $selectedToppingNames = isset($_POST['toppings']) ? $_POST['toppings'] : [];
                        $quantity = (int)$_POST['qty'];
                        
                        // Get prices
                        $pizzaPrice = $pizzaMenu[$selectedPizza];
                        $toppingPrices = [];
                        $selectedToppingsWithPrice = [];
                        foreach($selectedToppingNames as $toppingName) {
                            if(isset($toppingsMenu[$toppingName])) {
                                $toppingPrices[] = $toppingsMenu[$toppingName];
                                $selectedToppingsWithPrice[$toppingName] = $toppingsMenu[$toppingName];
                            }
                        }
                        
                        // TODO: 5. Call function and calculate Grand Total
                        $grandTotal = computePizzaTotal($pizzaPrice, $toppingPrices, $quantity);
                        
                        // TODO: 6. Display Results
                        ?>
                        <div style="margin-bottom: 20px;">
                            <div class="summary-item">
                                <strong>Customer:</strong> <span><?php echo $customerName; ?></span>
                            </div>
                            <div class="summary-item">
                                <strong>Pizza:</strong> 
                                <span><?php echo $selectedPizza; ?> (₱<?php echo number_format($pizzaPrice, 2); ?>)</span>
                            </div>
                            <div class="summary-item">
                                <strong>Toppings:</strong>
                                <span>
                                    <?php if(count($selectedToppingsWithPrice) > 0): ?>
                                        <?php 
                                        $toppingDisplay = [];
                                        foreach($selectedToppingsWithPrice as $name => $price) {
                                            $toppingDisplay[] = $name . " (+₱" . number_format($price, 2) . ")";
                                        }
                                        echo implode(", ", $toppingDisplay);
                                        ?>
                                    <?php else: ?>
                                        None
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="summary-item">
                                <strong>Quantity:</strong> <span><?php echo $quantity; ?></span>
                            </div>
                            <hr>
                            <div class="summary-item">
                                <strong>Subtotal (Pizza + Toppings):</strong>
                                <span>₱<?php echo number_format($pizzaPrice + array_sum($toppingPrices), 2); ?></span>
                            </div>
                            <div class="total">
                                <span>GRAND TOTAL:</span>
                                <span>₱<?php echo number_format($grandTotal, 2); ?></span>
                            </div>
                        </div>
                        <?php
                    } else {
                        echo "<p style='text-align: center; color: #999;'>Place an order to see summary</p>";
                    }
                ?>
            </div>

            <div class="card full-width">
                <h2>📚 Menu Price List</h2>
                <div class="menu-grid">
                    <?php 
                    // Display Pizza Menu with prices
                    foreach($pizzaMenu as $pizza => $price): ?>
                    <div class="menu-item">
                        <div class="menu-item-name"><?php echo $pizza; ?></div>
                        <div class="price">₱<?php echo number_format($price, 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <h3 style="margin: 20px 0 10px; color: #FF6B6B;">🍓 Toppings (+ add-on)</h3>
                <div class="menu-grid">
                    <?php 
                    // Display Toppings Menu with prices
                    foreach($toppingsMenu as $topping => $price): ?>
                    <div class="menu-item">
                        <div class="menu-item-name">➕ <?php echo $topping; ?></div>
                        <div class="price">₱<?php echo number_format($price, 2); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card full-width order-counter">
                <h2>🎯 Order Counter</h2>
                <?php
                    if (isset($_POST['order'])) {
                        // TODO: 8. Use a FOR loop to display the order line based on Quantity
                        $customerName = htmlspecialchars($_POST['customer']);
                        $selectedPizza = $_POST['pizza'];
                        $selectedToppingNames = isset($_POST['toppings']) ? $_POST['toppings'] : [];
                        $quantity = (int)$_POST['qty'];
                        $pizzaPrice = $pizzaMenu[$selectedPizza];
                        
                        // Calculate toppings total per pizza
                        $toppingsPerPizzaTotal = 0;
                        foreach($selectedToppingNames as $toppingName) {
                            if(isset($toppingsMenu[$toppingName])) {
                                $toppingsPerPizzaTotal += $toppingsMenu[$toppingName];
                            }
                        }
                        $pricePerPizza = $pizzaPrice + $toppingsPerPizzaTotal;
                        
                        echo "<p style='margin-bottom: 15px;'><strong>Order Details for {$customerName}:</strong> {$quantity} x {$selectedPizza}</p>";
                        echo "<div style='max-height: 300px; overflow-y: auto;'>";
                        
                        // FOR loop to display each item in the order
                        for($i = 1; $i <= $quantity; $i++) {
                            $itemTotal = $pricePerPizza;
                            echo "<div class='order-item'>";
                            echo "  <span>🍕 Order #{$i}: </span>";
                            echo "  <span><strong>{$selectedPizza}</strong> - ₱" . number_format($pizzaPrice, 2);
                            if(count($selectedToppingNames) > 0) {
                                echo " + toppings: " . implode(", ", $selectedToppingNames) . " (+₱" . number_format($toppingsPerPizzaTotal, 2) . ")";
                            }
                            echo " = ₱" . number_format($itemTotal, 2) . "</span>";
                            echo "</div>";
                        }
                        
                        echo "</div>";
                        echo "<hr>";
                        echo "<div class='order-item' style='background: rgba(255,255,255,0.3); font-weight: bold;'>";
                        echo "  <span>💰 TOTAL BILL:</span>";
                        echo "  <span>₱" . number_format($pricePerPizza * $quantity, 2) . "</span>";
                        echo "</div>";
                    } else {
                        echo "<p style='text-align: center;'>No orders placed yet. Fill out the form and click 'Place Order'!</p>";
                    }
                ?>
            </div>
        </div>
    </div>
</body>
</html>