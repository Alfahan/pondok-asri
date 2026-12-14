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
            <th scope="col">Name</th>
            <th scope="col">No Telp</th>
            <th scope="col">Address</th>
        </tr>
    </thead>
    <tbody>
        @foreach($suppliers as $supplier)
        <tr>
            <td>{{ $supplier->name_company }}</td>
            <td>{{ $supplier->no_telp }}</td>
            <td>{{ $supplier->address }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
