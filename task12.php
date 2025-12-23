<?php

$orders = [
    ["order_id" => 1, "status" => "pending"],
    ["order_id" => 2, "status" => "completed"],
    ["order_id" => 3, "status" => "pending"],
    ["order_id" => 4, "status" => "cancelled"],
    ["order_id" => 5, "status" => "completed"],
    ["order_id" => 6, "status" => "pending"],
];

$countOrders = [];

foreach ($orders as $order) {

    $status = $order['status'];

    if (!isset($countOrders[$status])) {
        $countOrders[$status] = 0;
    }

    $countOrders[$status]++;
}

foreach ($countOrders as $status => $count) {
    echo $status . " => " . $count . "<br>";
}
