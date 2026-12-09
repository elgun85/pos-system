<!DOCTYPE html>
<html lang={{app()->getLocale()}}>

<head>
    <meta charset="UTF-8">
    <title>{{ $store->name_store }} #{{ $sale->sale_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 3mm;
            font-size: 12px;
            color: #000;
        }

        @page {
            size: 80mm auto;
            /* Kağız eni 80mm, uzunluq məzmuna görə */
            margin: 0;
            /* Brauzerin avtomatik haşiyələrini ləğv edir */
        }

        @media print {

            html,
            body {
                width: 80mm;
                margin: 0;
                padding: 4mm;
            }

            header,
            footer {
                display: none !important;
            }
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        .bold {
            font-weight: bold;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            padding: 3px 0;
            word-wrap: break-word;
        }
    </style>
</head>

<body>
    <div class="text-center">
        @if ($store->receipt_show_logo && $store->logo)
            <img src="{{ asset('storage/' . $store->logo) }}" style="max-height:60px">
        @endif

        <h2 style="margin:0;">{{ $store->name_store }}</h2>
        {!! Str::markdown($store->receipt_header, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}

        @if ($store->receipt_show_phone)
            <div>{{ __('resource.supplier.phone') }}: {{ $store->phone }}</div>
        @endif
        @if ($store->receipt_show_address)
            <div>{{ __('resource.supplier.address') }}: {{ $store->address }}</div>
        @endif
        @if ($store->receipt_show_vat)
            <div>{{ __('resource.vat') }}: {{ $store->vat }}</div>
        @endif
        <p class="text-left">{{ __('resource.created') }}: {{ $sale->created_at?->format('d.m.Y H:i:s') }}</p>

        <p class="text-left">{{ __('resource.receipt') }} №: {{ $sale->sale_number }}</p>

        <p class="text-left">{{ __('resource.cashier') }}: {{ $sale->user?->name ?? __('resource.not') }}</p>
    </div>

    <div class="divider"></div>

    <table>
        <thead>
            <tr class="bold">
                <th class="text-left">{{ __('resource.product') }}</th>
                <th class="text-center">{{ __('resource.quantity') }} </th>
                <th class="text-right"> {{ __('resource.price') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ Str::limit($item->product?->name, 30, '...') }}
                        @if ($item->product?->brand)
                            <span style="font-size: 10px; color: #555;">({{ $item->product->brand->name }})</span>
                        @endif

                    </td>
                    <td class="text-center">{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }}
                    </td>
                    <td class="text-right">{{ number_format($item->total, 2) }} {{ $store->currency_symbol }}</td>

                </tr>

                @if ((float) $item->discount_amount > 0)
                    <tr>
                        <td colspan="3" class="text-right" style="font-size: 10px; padding-top: 0;">
                            {{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }}
                            x {{ number_format($item->price, 2) }}
                            | {{ __('resource.discount') }}:
                            -{{ number_format($item->discount_amount, 2) }} {{ $store->currency_symbol }}
                            @if ($item->discount_type === 'percent')
                                ({{ rtrim(rtrim(number_format($item->discount_value, 2, '.', ''), '0'), '.') }}%)
                            @endif
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    @php
        $gross = $sale->items->sum(fn($i) => (float) $i->price * (float) $i->quantity);
        $itemsDiscount = $sale->items->sum(fn($i) => (float) $i->discount_amount);
        $extraDiscount = (float) $sale->discount;
        $totalSaved = $itemsDiscount + $extraDiscount;
    @endphp

    <div class="text-right">
  {{--       <p>{{ __('resource.total') }}:
            {{ number_format($sale->total + $sale->discount, 2) }} {{ $store->currency_symbol }}</p> --}}
        <p>{{ __('resource.total') }}: {{ number_format($gross, 2) }} {{ $store->currency_symbol }}</p>

            @if ($itemsDiscount > 0)
        <p>{{ __('resource.items_discount') }}: -{{ number_format($itemsDiscount, 2) }} {{ $store->currency_symbol }}</p>
    @endif

    @if ($extraDiscount > 0)
        <p>{{ __('resource.discount_add') }}: -{{ number_format($extraDiscount, 2) }} {{ $store->currency_symbol }}</p>
    @endif

    <p class="bold">{{ __('resource.result') }}: {{ number_format($sale->total, 2) }} {{ $store->currency_symbol }}</p>

    @if ($totalSaved > 0)
        <p style="font-size: 11px;">{{ __('resource.you_saved') }}: {{ number_format($totalSaved, 2) }} {{ $store->currency_symbol }}</p>
    @endif

{{--     <hr style="color: blue">

        @if ($sale->discount > 0)
            <p>{{ __('resource.discount') }}: -{{ number_format($sale->discount, 2) }} {{ $store->currency_symbol }}
            </p>
        @endif
        <p class="bold">{{ __('resource.result') }}: {{ number_format($sale->total, 2) }}
            {{ $store->currency_symbol }}</p> --}}
    </div>

    <div class="divider"></div>
    <p class="text-center bold"> {{ $store->receipt_footer }}</p>

    {{--     <script>
        window.onload = function() {
            window.print();
            // Çap pəncərəsi bağlandıqdan sonra vərəqi avtomatik bağlasın
            window.onafterprint = function() {
                window.close();
            };
        }
    </script> --}}

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
            }, 300);
        });

        window.addEventListener('afterprint', () => {
            window.close();
        });
    </script>
</body>

</html>
