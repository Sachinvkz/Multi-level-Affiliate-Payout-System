<?php
require_once 'user.php';
require_once 'sale.php';

$user = new user();
$sale = new sale();

try {
    $user1 = $user->create("Root User", "root1@example.com");
    $user2 = $user->create("User_Level1", "user_level1@example.com", $user1);
    $user3 = $user->create("User_Level2", "user_level2@example.com", $user2);
    $user4 = $user->create("User_Level3", "user_level3@example.com", $user3);
    $user5 = $user->create("User_Level4", "user_level4@example.com", $user4);
    $user6 = $user->create("User_Level5", "user_level5@example.com", $user5);
    $user7 = $user->create("User_Level6_Seller", "seller1@example.com", $user6);

    echo $sale->recordSale($user6, 2000);

} catch (Exception $e) {
    echo "Error occured : " . $e->getMessage();
}