<?php
// Impor kelas aplikasi yang sebenarnya
use App\InventoryManager;
use PHPUnit\Framework\TestCase;

class InventoryLogicTest extends TestCase
{
    // Hapus fungsi isStockLow() lokal dari sini

    public function testStockIsNotLowWhenAboveThreshold()
    {
        // Panggil fungsi dari kelas InventoryManager
        $this->assertFalse(InventoryManager::isStockLow(11, 10));
    }

    public function testStockIsLowWhenAtThreshold()
    {
        $this->assertTrue(InventoryManager::isStockLow(10, 10));
    }

    public function testStockIsLowWhenBelowThreshold()
    {
        $this->assertTrue(InventoryManager::isStockLow(9, 10));
    }
}