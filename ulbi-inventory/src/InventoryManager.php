<?php
namespace App;

class InventoryManager
{
    /**
     * Memeriksa apakah jumlah stok saat ini berada di bawah atau sama dengan ambang batas.
     */
    public static function isStockLow(int $currentStock, int $threshold): bool
    {
        return $currentStock <= $threshold;
    }
}