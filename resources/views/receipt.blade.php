<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Receipt</title>

    <style>
        body {
            font-family: monospace;
            width: 300px;
            margin: auto;
        }

        .center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
        }

        .total {
            font-weight: bold;
            font-size: 16px;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="center">
        <h3>MY SHOP</h3>
        <p>Thank you for shopping</p>
    </div>

    <div class="line"></div>

    <div>
        Order : {{ $order->id }} <br>
        Date : {{ $order->created_at }}
    </div>

    <div class="line"></div>

    @foreach ($order->orderdetails as $item)
        <div>
            {{ $item->product->p_name }}
        </div>

        <div class="row">
            <span>{{ $item->quantity }} x {{ number_format($item->unit_price, 2) }}</span>
            <span>{{ number_format($item->subtotal, 2) }}</span>
        </div>
    @endforeach

    <div class="line"></div>

    <div class="row total">
        <span>Total</span>
        <span>{{ number_format($payment->amount, 2) }}</span>
    </div>

    <div class="row">
        <span>Receive</span>
        <span>{{ number_format($payment->receive, 2) }}</span>
    </div>

    <div class="row">
        <span>Change</span>
        <span>{{ number_format($payment->change, 2) }}</span>
    </div>

    <div class="line"></div>

    <div class="center">
        Thank you 🙏
    </div>

</body>

</html>
