<?php

namespace App\Services;

use App\Models\ProductVariant;
use App\Models\ProductVariantSector;
use App\Models\ProductSector;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockMovementService
{
    public static function registerMovement(array $data, ProductVariant $variant, $user)
    {
        return DB::transaction(function () use ($data, $variant, $user) {
            $quantity = $data['quantity'];
            $factor = $data['type'] === 'exit' ? -1 : 1;
            $sectorId = $data['sector_id'] ?? null;
            
            // Se tem setor específico, atualizar dados do setor
            if ($sectorId) {
                self::updateSectorStock($variant, $sectorId, $quantity, $factor, $data);
            }
            
            // Sempre atualizar dados gerais da variante
            self::updateVariantStock($variant, $quantity, $factor, $data);
            
            // Registrar movimentação
            StockMovement::create([
                'product_variant_id' => $variant->id,
                'type' => $data['type'],
                'reason' => $data['reason'] ?? null,
                'quantity' => $quantity,
                'last_stock' => $variant->current_stock - ($quantity * $factor),
                'new_stock' => $variant->current_stock,
                'cost_price' => $data['cost_price'] ?? null,
                'sale_id' => $data['sale_id'] ?? null,
                'sale_price' => $data['sale_price'] ?? null,
                'description' => $data['description'] ?? 'Stock updated via service',
                'movement_date' => $data['movement_date'] ?? now(),
                'user_id' => $user->id,
                'sector_id' => $sectorId,
            ]);
            
            // Atualizar produto pai
            self::updateProductStock($variant->product, $quantity, $factor, $data, $sectorId);
        });
    }
    
    private static function updateSectorStock(ProductVariant $variant, int $sectorId, float $quantity, int $factor, array $data)
    {
        $sectorData = ProductVariantSector::firstOrCreate(
            [
                'product_variant_id' => $variant->id,
                'sector_id' => $sectorId
            ],
            [
                'current_stock' => 0,
                'minimum_stock_level' => $variant->minimum_stock_level,
                'avarage_cost' => 0
            ]
        );
        
        $oldStock = $sectorData->current_stock;
        $sectorData->current_stock += ($quantity * $factor);
        
        // Validar estoque negativo
        if ($sectorData->current_stock < 0) {
            throw new \Exception('Estoque insuficiente no setor. Disponível: ' . $oldStock);
        }
        
        // Atualizar custo médio se for entrada
        if ($data['type'] === 'entry' && isset($data['cost_price'])) {
            $oldCost = $sectorData->avarage_cost ?? 0;
            $newCost = $data['cost_price'];
            $sectorData->avarage_cost = ($oldStock * $oldCost + $quantity * $newCost) 
                / max($sectorData->current_stock, 1);
        }
        
        $sectorData->save();
    }
    
    private static function updateVariantStock(ProductVariant $variant, float $quantity, int $factor, array $data)
    {
        $oldStock = $variant->current_stock;
        $variant->current_stock += ($quantity * $factor);
        
        // Validar estoque negativo para dados gerais
        if ($variant->current_stock < 0) {
            throw new \Exception('Estoque geral insuficiente. Disponível: ' . $oldStock);
        }
        
        // Atualizar custo médio se for entrada
        if ($data['type'] === 'entry' && isset($data['cost_price'])) {
            $oldCost = $variant->avarage_cost ?? 0;
            $newCost = $data['cost_price'];
            $variant->avarage_cost = ($oldStock * $oldCost + $quantity * $newCost) 
                / max($variant->current_stock, 1);
        }
        
        $variant->save();
    }
    
    private static function updateProductStock($product, float $quantity, int $factor, array $data, ?int $sectorId)
    {
        // Atualizar dados gerais do produto
        $oldProductStock = $product->current_stock;
        $product->current_stock += ($quantity * $factor);
        
        if ($data['type'] === 'entry' && isset($data['cost_price'])) {
            $oldCost = $product->avarage_cost ?? 0;
            $newCost = $data['cost_price'];
            $product->avarage_cost = ($oldProductStock * $oldCost + $quantity * $newCost) 
                / max($product->current_stock, 1);
        }
        
        $product->save();
        
        // Atualizar dados do produto por setor se especificado
        if ($sectorId) {
            $productSector = ProductSector::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'sector_id' => $sectorId
                ],
                [
                    'current_stock' => 0,
                    'minimum_stock_level' => $product->minimum_stock_level,
                    'avarage_cost' => 0
                ]
            );
            
            $oldSectorStock = $productSector->current_stock;
            $productSector->current_stock += ($quantity * $factor);
            
            if ($data['type'] === 'entry' && isset($data['cost_price'])) {
                $oldCost = $productSector->avarage_cost ?? 0;
                $newCost = $data['cost_price'];
                $productSector->avarage_cost = ($oldSectorStock * $oldCost + $quantity * $newCost) 
                    / max($productSector->current_stock, 1);
            }
            
            $productSector->save();
        }
    }
    
    public static function consolidateStockFromSectors(ProductVariant $variant)
    {
        // Recalcular estoque geral baseado nos setores
        $totalStock = $variant->productVariantSectors()->sum('current_stock');
        $avgCost = $variant->productVariantSectors()
            ->selectRaw('AVG(avarage_cost * current_stock) / SUM(current_stock) as weighted_avg')
            ->value('weighted_avg') ?? 0;
            
        $variant->update([
            'current_stock' => $totalStock,
            'avarage_cost' => $avgCost
        ]);
        
        // Atualizar produto pai também
        $product = $variant->product;
        $productTotalStock = $product->productVariants()->sum('current_stock');
        $productAvgCost = $product->productVariants()
            ->selectRaw('AVG(avarage_cost * current_stock) / SUM(current_stock) as weighted_avg')
            ->value('weighted_avg') ?? 0;
            
        $product->update([
            'current_stock' => $productTotalStock,
            'avarage_cost' => $productAvgCost
        ]);
    }
}
