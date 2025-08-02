<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/includes/db.php";

function get_current_user() {
    if (!isset($_SESSION['user_id'])) return null;

    static $user = null;
    if ($user !== null) return $user;

    global $conn;
    $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $stmt->bind_result($id, $username, $role);
    
   // if ($stmt->fetch()) {
    //    $user = ['id' => $id, 'username' => $username, 'role' => $role];
  //  } else {
    //    $user = null;
    //}
    
    //$stmt->close();
   // return $user;
//}
//function is_logged_in() {
    //return isset($_SESSION['user_id']);
//}
//