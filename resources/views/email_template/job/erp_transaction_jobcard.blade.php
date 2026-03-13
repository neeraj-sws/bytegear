<!doctype html>
<html lang="en-US">

<head>
  <meta content="text/html; charset=utf-8" http-equiv="Content-Type" />
  <title>GENICS ORDER</title>
  <meta name="description" content="Appointment Reminder Email Template">
</head>
<style>
  a:hover {
    text-decoration: underline !important;
  }
</style>

<body marginheight="0" topmargin="0" marginwidth="0" style="margin: 0px; background-color: #f2f3f8;" leftmargin="0">
  <table cellspacing="0" border="0" cellpadding="0" width="100%" bgcolor="#f2f3f8" style="@import url(https://fonts.googleapis.com/css?family=Rubik:300,400,500,700|Open+Sans:300,400,600,700); font-family: 'Open Sans', sans-serif;">
    <tr>
      <td>
        <table style="background-color: #f2f3f8; max-width:670px; margin:0 auto;" width="100%" border="0" align="center" cellpadding="0" cellspacing="0">         
          <!-- Email Content -->
          <tr>
            <td>
              <table width="95%" border="0" align="center" cellpadding="0" cellspacing="0" style="max-width:670px; background:#fff; border-radius:3px;-webkit-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);-moz-box-shadow:0 6px 18px 0 rgba(0,0,0,.06);box-shadow:0 6px 18px 0 rgba(0,0,0,.06);padding:0 18px;letter-spacing: 1px;">
                <tr>
                  <td style="height:40px;">&nbsp;</td>
                </tr>
                <!-- Details Table -->
                <tr>
                  <td>
                    <table cellpadding="0" cellspacing="0" style="width: 100%;">
                      <tbody>
                        <tr>
                          <td>
                            <table cellpadding="0" cellspacing="0" style="width: 100%;">
                              <tr>
                                <td style="padding-top: 10px; font-size: 16px; color: #333; text-align: center;">
                                  We are pleased to inform you that your order #{{$data['job_data']->jobcard_unicode}} has been Created successfully.
                                </td>
                              </tr>
                            </table>
                          </td>
                          <td style="vertical-align:top;width:25%;padding-top:15px;">
                               @if ($data['image'])
                             <img src="{{ asset($data['image']) }}" class="logo" width="96" border="0" style="width: 145px; height: auto !important; display: block; text-align: center; margin: auto;">
                              @endif
                          </td>
                        </tr>
                        
                        <tr>
                          <td style="padding-top:35px;" colspan="2">
                            <table border="1" style="border-collapse:collapse;width:100%;" cellpadding="12" cellspacing="5">
                              <thead>
                                <tr>
                                  <th>Sl No.</th>
                                  <th>HSN Code</th>
                                  <th>Material Description</th>
                                  <th>Qty</th>
                                  <th>Rate</th>
                                  <th>Tax Rate (%)</th>
                                  <th>Taxable Value</th>
                                  <th>IGST</th>
                                  <th>Total</th>
                                </tr>
                              </thead>
                              <tbody>
                                @php $grandTotal = 0; @endphp

                                  @foreach ($data['productStocks'] as $item)
                                  @php 
                                      $data = calculateTax($item) ?? ['total' => 0, 'taxable_value' => 0, 'igst' => 0]; 
                                      $grandTotal += $data['total']; 
                                  @endphp
                                  <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ ucwords($item->product->product_name) }}</td>
                                    <td>{{ $item->productData->product_name ?? 'N/A' }}</td>
                                    <td>{{ $item->quantity ?? 0 }}</td>
                                    <td>{{ $item->price ?? 0 }}</td>
                                    <td>{{ $item->tax ?? 0 }}</td>
                                    <td>{{ number_format($data['taxable_value'] ??  0, 2) }}</td>
                                    <td>{{ number_format($data['igst'] ??  0, 2) }}</td>
                                    <td>{{ number_format($data['total'] ??  0, 2) }}</td>
                                  </tr>
                                @endforeach
                              </tbody>
                              <tfoot>
                                <tr>
                                  <th colspan="8" style="text-align:right;">Total</th>
                                  <td style="text-align:right;">
                                    ₹{{ number_format($grandTotal, 2) }}
                                  </td>
                                </tr>
                              </tfoot>
                            </table>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </td>
                </tr>
                <tr>
                  <td style="height:40px;">&nbsp;</td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>

</html>
