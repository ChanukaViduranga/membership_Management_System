<?php
$page_title = "Member List";
require_once 'includes/auth_check.php';
require_once 'includes/header.php';
require_once 'includes/db_connection.php';

// Pagination variables
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($current_page - 1) * $per_page;

// Build the base query
$query = "SELECT * FROM members";
$count_query = "SELECT COUNT(*) FROM members";

// Apply filters if they exist
$