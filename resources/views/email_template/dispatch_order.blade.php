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
                                    I would like to inform you that your order has been successfully dispatched.
                                  </td>
                                </tr>
                                <tr>
                                <td style="padding: 5px 0;width: 35%; font-weight:500; color:rgb(0 0 0)">
                                  ORDER ID :- {{ $data['order']->code }}
                                </td>
                              </tr>
                              <tr>
                                <td style="padding: 5px 0;width: 35%; font-weight:500; color:rgb(0 0 0)">
                                  Party Name :- {{ ucfirst($data['order']->party_name) }}
                                </td>
                              </tr>
                              <tr>
                                <td style="padding: 5px 0; width: 35%; font-weight:500; color:rgb(0 0 0)">
                                  Phone :- {{ $data['order']->number }}
                                </td>
                              </tr>
                              @if(!empty( $data['order']->city))
                                <tr>
                                  <td style="padding: 5px 0; width: 35%; font-weight:500; color:rgb(0 0 0)">
                                    City :- {{ $data['order']->city_name->city_name }}
                                  </td>
                                </tr>
                              @endif
                              <tr>
                                <td style="padding: 5px 0; width: 35%; font-weight:500; color:rgb(0 0 0)">
                                  Distributor :- {{ ucfirst($data['order']->distributor->full_name) }}
                                </td>                          
                              </tr>
                              <tr>
                                <td style="padding: 5px 0; width: 35%; font-weight:500; color:rgb(0 0 0)">
                                  Sales Agent :- {{ ucfirst($data['order']->salesPerson->full_name) }}
                                </td>                          
                              </tr>
                              @if(!empty($data['POD']))
                              <tr>
                                <td style="padding: 5px 0; width: 35%; font-weight: 500; color: rgb(0 0 0)">
                                  <a href="{{ asset($data['POD']) }}" download 
                                     >
                                    Download POD
                                  </a>
                                </td>

                              </tr>
                              @endif
                              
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
                                  <th>S.NO</th>
                                  <th>Item Name</th>
                                  <th>Quantity</th>
                                  <th>Amount</th>
                                  <th>SubTotal</th>
                                </tr>
                              </thead>
                              <tbody>
                                @php
                                  $i = 1;
                                  $total = 0;
                                @endphp

                                  @foreach ($data['items'] as $item)
                                  <tr>
                                    <td>{{ $i }}</td>
                                    <td>{{ ucwords($item->product->product_name) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>
                                      ₹{{ number_format($item->price, 2) }}
                                    </td>
                                    <td style="text-align:right;">
                                      @php
                                        $totalprice = $item->price * $item->quantity;
                                        $total += $totalprice;
                                      @endphp
                                      ₹{{ number_format($totalprice, 2) }}
                                    </td>
                                  </tr>
                                  @php $i++; @endphp
                                @endforeach
                              </tbody>
                              <tfoot>
                                <tr>
                                  <th colspan="4" style="text-align:right;">Total</th>
                                  <td style="text-align:right;">
                                    ₹{{ number_format($total, 2) }}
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
