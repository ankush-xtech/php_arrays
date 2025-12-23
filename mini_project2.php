<?php 


$orders = [
    ["order_id" => 101, "user" => "Ankush", "status" => "completed", "amount" => 1200],
    ["order_id" => 102, "user" => "Rahul",  "status" => "pending",   "amount" => 800],
    ["order_id" => 103, "user" => "Ankush", "status" => "completed", "amount" => 1500],
    ["order_id" => 104, "user" => "Suman",  "status" => "cancelled", "amount" => 500],
    ["order_id" => 105, "user" => "Rahul",  "status" => "completed", "amount" => 700],
    ["order_id" => 106, "user" => "Suman",  "status" => "completed", "amount" => 900],
    ["order_id" => 107, "user" => "Ankush", "status" => "pending",   "amount" => 400],
];


// ✅ Task 1: Get only COMPLETED orders
$countCompletedPerUser = [];
$completedOrderAmountPerUser = [];
// foreach($orders as $order){
//     if($order['status']=='completed'){
//         echo $order['user']  . " " . $order['status'] . " " . $order['amount'] . '<br>';
//     }
//     // Task 2: Count completed orders per user

//     if($order['status']=="completed"){
//         $countUser = $order['status'];

//         if(!isset($countCompletedPerUser[$countUser])){
//             $countCompletedPerUser[$countUser] = 0 ;
//         }
//         $countCompletedPerUser[$countUser]++;
//     }

//     // Task 3: Total completed order amount per user
//      if($order['status']=='completed'){
//         $user = $order['user'];
//         $orderAmount = $order['amount'];
//         if(!isset($completedOrderAmountPerUser[$user])){
//             $completedOrderAmountPerUser[$user] = 0 ;
//         }
//         $completedOrderAmountPerUser[$user] += $orderAmount;
//      }

    
//     // 👉 Find the TOP customer (highest completed order amount)

//      foreach($orders as $order){
//         if($order['status']=='completed'){
//             $user = $order['user'];
//             $amount = $order['amount'];

//             if(!isset($topCustomer[$user])){
//                 $topCustomer[$user] = 0;
//             }
//             $topCustomer[$user] += $amount;
//             asort($topCustomer[$user]);
//         }
//      }
// }
$totalCompletedOrders = 0;
$countByUser = [];
$amountByUser = [];

foreach ($orders as $order) {

    // Process only completed orders
    if ($order['status'] !== 'completed') {
        continue;
    }

    $user   = $order['user'];
    $amount = $order['amount'];

    // 1️⃣ Total completed orders
    $totalCompletedOrders++;

    // 2️⃣ Count per user
    if (!isset($countByUser[$user])) {
        $countByUser[$user] = 0;
    }
    $countByUser[$user]++;

    // 3️⃣ Amount per user
    if (!isset($amountByUser[$user])) {
        $amountByUser[$user] = 0;
    }
    $amountByUser[$user] += $amount;
}
$topCustomerName = '';
$topCustomerAmount = 0;

foreach ($amountByUser as $user => $totalAmount) {
    if ($totalAmount > $topCustomerAmount) {
        $topCustomerAmount = $totalAmount;
        $topCustomerName = $user;
    }
}



// ✅ Task 5: Build the final dashboard array

$dashboard = [
    "total_completed_orders" => $totalCompletedOrders,
    "completed_order_count_by_user" => $countByUser,
    "completed_amount_by_user" => $amountByUser,
    "top_customer" => [
        "name" => $topCustomerName,
        "amount" => $topCustomerAmount
    ]
];


// Debug / Output
echo "<pre>";
print_r($dashboard);
die();




?>