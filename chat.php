<?php
include 'db.php';
$msg = $_POST['msg'];
$msg = strtolower(trim($msg));
$sql = "SELECT reply FROM chatbot WHERE question LIKE '%$msg%' LIMIT 1";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo $row['reply'];
} else {
    echo "Sorry, nange adhu gothilla. Bere kelvi keli!";
}
?>
