<?php
// includes/functions.php

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function get_statistics($conn) {
    $stats = [];
    $sql = "SELECT stat_name, stat_value, stat_unit FROM pollution_stats";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $stats[$row['stat_name']] = [
                'value' => $row['stat_value'],
                'unit' => $row['stat_unit']
            ];
        }
    }
    return $stats;
}

function get_total_pledges($conn) {
    $sql = "SELECT COUNT(*) as total FROM pledges";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function get_recent_pledges($conn, $limit = 5) {
    $sql = "SELECT name, pledge_text, created_at FROM pledges ORDER BY created_at DESC LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    $pledges = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $pledges[] = $row;
    }
    return $pledges;
}

function get_random_fact($conn) {
    $sql = "SELECT fact_text, fact_source FROM pollution_facts WHERE is_active = 1 ORDER BY RAND() LIMIT 1";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

function get_upcoming_events($conn, $limit = 3) {
    $sql = "SELECT * FROM cleanup_events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT $limit";
    $result = mysqli_query($conn, $sql);
    return $result;
}

// Fixed track_page_view function with table existence check
function track_page_view($conn, $page_url, $ip_address, $user_agent) {
    // Check if page_views table exists
    $check_table = mysqli_query($conn, "SHOW TABLES LIKE 'page_views'");
    if (mysqli_num_rows($check_table) == 0) {
        // Create the table if it doesn't exist
        $create_sql = "CREATE TABLE IF NOT EXISTS page_views (
            id INT AUTO_INCREMENT PRIMARY KEY,
            page_url VARCHAR(255),
            ip_address VARCHAR(45),
            user_agent TEXT,
            viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        mysqli_query($conn, $create_sql);
    }
    
    $sql = "INSERT INTO page_views (page_url, ip_address, user_agent) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $page_url, $ip_address, $user_agent);
        return mysqli_stmt_execute($stmt);
    }
    return false;
}
?>