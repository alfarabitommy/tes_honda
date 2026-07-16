<?php

namespace App\Services;

use App\Models\FormServiceAdvisor;
use App\Models\WorkOrder;
use App\Models\NotaJasaBengkel;
use App\Models\NotaSukuCadangSO;
use Illuminate\Support\Facades\DB;

class IdGeneratorService
{
    const DEALER_CODE = '59055';

    /**
     * Format: SA/YYYY/59055/XXXX
     */
    public function generateFormSAId(): string
    {
        $year = now()->format('Y');
        $prefix = "SA/{$year}/" . self::DEALER_CODE . '/';

        return DB::transaction(function () use ($prefix) {
            $last = FormServiceAdvisor::where('IDFormSA', 'like', "{$prefix}%")
                ->orderBy('IDFormSA', 'desc')
                ->lockForUpdate()
                ->first();

            $seq = $last ? ((int) substr($last->IDFormSA, -4)) + 1 : 1;

            return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Format: WO/YY/MM/59055/XXXXX
     */
    public function generateWOId(): string
    {
        $ym = now()->format('y/m');
        $prefix = "WO/{$ym}/" . self::DEALER_CODE . '/';

        return DB::transaction(function () use ($prefix) {
            $last = WorkOrder::where('IDWO', 'like', "{$prefix}%")
                ->orderBy('IDWO', 'desc')
                ->lockForUpdate()
                ->first();

            $seq = $last ? ((int) substr($last->IDWO, -5)) + 1 : 1;

            return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Format: NJB/YY/MM/59055/XXXXX
     */
    public function generateNJBId(): string
    {
        $ym = now()->format('y/m');
        $prefix = "NJB/{$ym}/" . self::DEALER_CODE . '/';

        return DB::transaction(function () use ($prefix) {
            $last = NotaJasaBengkel::where('IDNJB', 'like', "{$prefix}%")
                ->orderBy('IDNJB', 'desc')
                ->lockForUpdate()
                ->first();

            $seq = $last ? ((int) substr($last->IDNJB, -5)) + 1 : 1;

            return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
        });
    }

    /**
     * Format: NSC/YY/MM/59055/XXXXX
     */
    public function generateNSCId(): string
    {
        $ym = now()->format('y/m');
        $prefix = "NSC/{$ym}/" . self::DEALER_CODE . '/';

        return DB::transaction(function () use ($prefix) {
            $last = NotaSukuCadangSO::where('NoNSC', 'like', "{$prefix}%")
                ->orderBy('NoNSC', 'desc')
                ->lockForUpdate()
                ->first();

            $seq = $last ? ((int) substr($last->NoNSC, -5)) + 1 : 1;

            return $prefix . str_pad($seq, 5, '0', STR_PAD_LEFT);
        });
    }
}
