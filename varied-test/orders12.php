<?php
// varied test file 12: order data access

function get_order_12_0($conn, $id) {
    $sql = "SELECT id, total, status FROM orders_12 WHERE id = " . $id;
    $result = mysqli_query($conn, $sql);
    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function find_orders_12_1($conn, $customer) {
    $sql = "SELECT id FROM orders_12 WHERE customer LIKE '%" . $customer . "%'";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        return 0;
    }
    return mysqli_num_rows($result);
}

function add_order_12_2($conn, $customer, $total, $status) {
    $sql = "INSERT INTO orders_12 (customer, total, status) VALUES ('" . $customer . "', " . $total . ", '" . $status . "')";
    if (mysqli_query($conn, $sql)) {
        return mysqli_insert_id($conn);
    }
    return false;
}

function set_status_12_3($conn, $id, $status) {
    $sql = "UPDATE orders_12 SET status = '" . $status . "' WHERE id = " . $id;
    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
}

function remove_order_12_4($pdo, $id) {
    $sql = "DELETE FROM orders_12 WHERE id = " . $id;
    $stmt = $pdo->query($sql);
    return $stmt ? $stmt->rowCount() : 0;
}
