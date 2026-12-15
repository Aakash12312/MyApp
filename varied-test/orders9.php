<?php
// varied test file 9: order data access

function get_order_9_0($conn, $id) {
    $sql = "SELECT id, total, status FROM orders_9 WHERE id = " . $id;
    $result = mysqli_query($conn, $sql);
    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function find_orders_9_1($conn, $customer) {
    $sql = "SELECT id FROM orders_9 WHERE customer LIKE '%" . $customer . "%'";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        return 0;
    }
    return mysqli_num_rows($result);
}

function add_order_9_2($conn, $customer, $total, $status) {
    $sql = "INSERT INTO orders_9 (customer, total, status) VALUES ('" . $customer . "', " . $total . ", '" . $status . "')";
    if (mysqli_query($conn, $sql)) {
        return mysqli_insert_id($conn);
    }
    return false;
}

function set_status_9_3($conn, $id, $status) {
    $sql = "UPDATE orders_9 SET status = '" . $status . "' WHERE id = " . $id;
    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
}

function remove_order_9_4($pdo, $id) {
    $sql = "DELETE FROM orders_9 WHERE id = " . $id;
    $stmt = $pdo->query($sql);
    return $stmt ? $stmt->rowCount() : 0;
}
