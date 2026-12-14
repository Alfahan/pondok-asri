<div class="title" style="padding-bottom: 13px">
    <div style="text-align: center;text-transform: uppercase;font-size: 15px">
        Toko Alisya
    </div>
    <div style="text-align: center">
        Alamat: Jl. Industri curug Rt 24/06 Karang Anyar Klari Karawang
    </div>
    <div style="text-align: center">
        Telp: 0812-8689-9480
    </div>
</div>
<table style="width: 100%">
    <thead>
        <tr style="background-color: #e6e6e7;">
            <th scope="col">Date</th>
            <th scope="col">Invoice</th>
            <th scope="col">Admin</th>
            <th scope="col">Supplier</th>
            <th scope="col">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($purchases as $purchase)
        <tr>
            <td>{{ $purchase->created_at }}</td>
            <td>{{ $purchase->invoice }}</td>
            <td>{{ $purchase->admin->name ?? '' }}</td>
            <td>{{ $purchase->supplier->name_company ?? 'Umum' }}</td>
            <td class="text-end">{{ formatPrice($purchase->grand_total) }}</td>
        </tr>
        @endforeach
        <tr>
            <td colspan="4" class="text-end fw-bold" style="background-color: #e6e6e7;">TOTAL</td>
            <td class="text-end fw-bold" style="background-color: #e6e6e7;">{{ formatPrice($total) }}</td>
        </tr>
    </tbody>
</table>
