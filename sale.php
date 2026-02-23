<?php
require_once 'database.php';
require_once 'user.php';

class Sale {
    private $db;
    private $commissionRates = [
        1 => 10,
        2 => 5,
        3 => 3,
        4 => 2,
        5 => 1
    ];

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function recordSale($user_id, $amount) {

        if (!is_numeric($amount) || $amount <= 0) {
            throw new Exception("Sale amount is invalid");
        }

        $this->db->beginTransaction();

        try {
            $insert_sale_record = $this->db->prepare("
                INSERT INTO sales (user_id, amount)
                VALUES (?, ?)
            ");
            $insert_sale_record->execute([$user_id, $amount]);
            $sale_id = $this->db->lastInsertId();
            $this->distributeCommission($user_id, $sale_id, $amount);

            $this->db->commit();
            return "Sale record added and commissions distributed successfully.";

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function distributeCommission($user_id, $sale_id, $amount) {

        $currentUser = $user_id;
        $level = 1;

        while ($level <= 5) {

            $fetch_parent = $this->db->prepare("
                SELECT parent_id FROM users WHERE id = ?
            ");
            $fetch_parent->execute([$currentUser]);
            $parent_id = $fetch_parent->fetchColumn();

            if (!$parent_id) 
                break;

            $percentage = $this->commissionRates[$level];
            $commissionAmount = ($amount * $percentage) / 100;

            $insert_commisions = $this->db->prepare("
                INSERT INTO commissions 
                (sale_id, user_id, level, percentage, commission_amount)
                VALUES (?, ?, ?, ?, ?)
            ");

            $insert_commisions->execute([
                $sale_id,
                $parent_id,
                $level,
                $percentage,
                $commissionAmount
            ]);

            $currentUser = $parent_id;
            $level++;
        }
    }
}