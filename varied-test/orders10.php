<?php
// varied test file 10: order data access

function get_order_10_0($conn, $id) {
    $sql = "SELECT id, total, status FROM orders_10 WHERE id = " . $id;
    $result = mysqli_query($conn, $sql);
    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function find_orders_10_1($conn, $customer) {
    $sql = "SELECT id FROM orders_10 WHERE customer LIKE '%" . $customer . "%'";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        return 0;
    }
    return mysqli_num_rows($result);
}

function add_order_10_2($conn, $customer, $total, $status) {
    $sql = "INSERT INTO orders_10 (customer, total, status) VALUES ('" . $customer . "', " . $total . ", '" . $status . "')";
    if (mysqli_query($conn, $sql)) {
        return mysqli_insert_id($conn);
    }
    return false;
}

function set_status_10_3($conn, $id, $status) {
    $sql = "UPDATE orders_10 SET status = '" . $status . "' WHERE id = " . $id;
    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
}

function remove_order_10_4($pdo, $id) {
    $sql = "DELETE FROM orders_10 WHERE id = " . $id;
    $stmt = $pdo->query($sql);
    return $stmt ? $stmt->rowCount() : 0;
}
