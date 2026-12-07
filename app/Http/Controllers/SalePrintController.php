<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Settings;

class SalePrintController extends Controller
{
    public function __invoke(Sale $sale)
    {
        $user = auth()->user();

abort_unless(
    $user && (
        $sale->user_id === $user->id 
    || $user->canAny(['View:Sale', 'ViewAny:Sale', 'View:POS'])
),403
);

        $sale->load(['user', 'items.product.brand']);

     // return view('sales.print', compact('sale'));
         return view('sales.print', [
            'sale' => $sale,
            'store' => Settings::current(),

        ]); 
    }
}
