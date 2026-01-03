<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .header { display:flex; justify-content:space-between; align-items:center; }
    .card { border:1px solid #ccc; padding:14px; border-radius:8px; }
    .row { margin:6px 0; }
    .label { font-weight:bold; display:inline-block; width:160px; }
    .logo { max-height:60px; }
    .qr { width: 140px; }
    .images img { height:70px; margin-right:6px; margin-top:6px; border:1px solid #eee; }
  </style>
</head>
<body>

<div class="card">
  <div class="header">
    <div>
      <h2 style="margin:0;">Tenant Identification</h2>
      <div>Tenant ID: <b>{{ $customer->id }}</b></div>
      <div>Generated: {{ now()->format('Y-m-d H:i') }}</div>
    </div>
    <div style="text-align:right;">
      @if($customer->brand_logo_path)
        <img class="logo" src="{{ public_path('storage/'.$customer->brand_logo_path) }}" alt="Logo">
      @endif
    </div>
  </div>

  <hr>

  <div class="row"><span class="label">Brand Name:</span> {{ $customer->brand_name }}</div>
  <div class="row"><span class="label">Company Name:</span> {{ $customer->company_name }}</div>
  <div class="row"><span class="label">Tax Number:</span> {{ $customer->tax_number }}</div>

  <div class="row"><span class="label">Contact Person:</span> {{ $customer->contact_name }}</div>
  <div class="row"><span class="label">Contact Phone:</span> {{ $customer->contact_phone }}</div>

  <div class="row"><span class="label">Company Address:</span> {{ $customer->company_address }}</div>
  <div class="row"><span class="label">Shop Location:</span> Building {{ $customer->building }} - Floor {{ $customer->floor }}</div>

  <div class="row"><span class="label">Start Date:</span> {{ $customer->start_date }}</div>
  <div class="row"><span class="label">End Date:</span> {{ $customer->end_date ?? '-' }}</div>
  <div class="row"><span class="label">Status:</span> <b>{{ $customer->status }}</b></div>

  <hr>

  <table width="100%">
    <tr>
      <td>
        <div><b>QR Code</b></div>
        <img class="qr" src="data:image/png;base64,{{ $qrBase64 }}" alt="QR">
        <div style="font-size:10px;">{{ $tenantUrl }}</div>
      </td>
      <td style="text-align:right;">
        <div style="font-size:10px;">
          Scan the QR code to identify this tenant for mall management requests.
        </div>
      </td>
    </tr>
  </table>

  @if($customer->images && $customer->images->count())
    <hr>
    <div><b>Shop Images</b></div>
    <div class="images">
      @foreach($customer->images->take(6) as $img)
        <img src="{{ public_path('storage/'.$img->image_path) }}" alt="Shop Image">
      @endforeach
    </div>
  @endif

</div>

</body>
</html>
