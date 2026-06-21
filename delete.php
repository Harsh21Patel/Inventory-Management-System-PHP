<?php
$db = mysqli_connect('localhost', 'root', '', 'inventorymanagement');
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>
<?php

if (isset($_GET['id'])) {

    // Security fix (CWE-89): cast to int and use a parameterized query instead of
    // concatenating $_GET['id'] directly into the SQL statement.
    $id = (int) $_GET['id'];
    $stmt = $db->prepare("DELETE FROM product WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $result = $stmt->execute();
    if ($result == true)
        echo "sucess";
    header("Location:table.php");
    exit;
}

?>
