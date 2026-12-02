<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerTransaction;
use App\Models\PaymentMethod;
use DomainException;
use Illuminate\Support\Facades\DB;

class CustomerDebtService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Müştəridən borc ödənişi qəbul edir.
     *
     * Müştəri sətri kilidlənir və borc kilid daxilində yenidən hesablanır:
     * eyni müştəriyə paralel iki ödəniş borcdan artıq məbləğ yaza bilməz.
    
     */
    public function receivePayment(
        Customer $customer,
        float $amount,
        int $paymentMethodId,
        ?string $notes = null
    ): CustomerTransaction {
        $amount = round($amount, 2);
        if ($amount <= 0) {
            throw new DomainException(__('resource.payment_amount_positive'));
        }

        return DB::transaction((function () use ($customer, $amount, $paymentMethodId, $notes) {
            $locked = Customer::query()
                ->whereKey($customer->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $debt = round((float) $locked->total_debt, 2);

            if ($amount > $debt) {
                throw new DomainException(
                    __('resource.payment_amount_exceeds_debt', ['debt' => number_format($debt, 2),])
                );
            }
            if (! PaymentMethod::whereKey($paymentMethodId)->where('status', true)->exists()) {
                throw new DomainException(__('resource.payment_info'));
            }
            return CustomerTransaction::create([
                'customer_id'       => $locked->id,
                'payment_method_id' => $paymentMethodId,
                'user_id'           => auth()->id(),
                'type'              => 'payment',
                'amount'            => $amount,
                'notes'             => filled($notes) ? $notes : __('resource.generalDebtPayment'),
            ]);
        }));
    }
}
