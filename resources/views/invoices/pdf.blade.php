<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <title>
        فاتورة {{ $invoice->invoice_number }}
    </title>

    <style>

        *{
            box-sizing:border-box;
        }
body{

    margin:0;

    padding:20px;

    padding-bottom:95px;

    background:#f5f5f5;

    direction:rtl;

    font-family: DejaVu Sans, sans-serif;
}

        .page{

            width:100%;

            background:#fff;

            border:1px solid #eee;
                min-height:100%;

    position:relative;
        }

        /* ===================================================
                            HEADER
        =================================================== */

        .header{

            background:#fff;

            padding:18px 28px 14px;

            border-bottom:2px solid #d91f26;
        }

        .header-table{

            width:100%;

            border-collapse:collapse;
        }

        .header-table td{

            vertical-align:middle;
        }

        /* ===== RIGHT ===== */

        .header-right{

            width:30%;

            text-align:right;
        }
        

        .invoice-info-table{

    width:100%;

    border-collapse:collapse;
}

.invoice-info-table td{

    vertical-align:middle;
}

.barcode-box{

    width:90px;

    text-align:center;
}

.barcode-image{

    width:75px;

    height:auto;

    display:block;

    margin:0 auto 5px;
}

.barcode-text{

    font-size:14px;
    font-weight:bold;
    color:#080808;
    line-height:1.4;
}

.invoice-details{

    padding-right:10px;
}
        .invoice-meta{

            margin-bottom:8px;

            font-size:13px;
        }

        .meta-label{

            font-weight:bold;

            color:#444;
        }

        .meta-value{

            color:#d91f26;

            font-weight:bold;
        }

        .meta-date{

            color:#222;
        }

        /* ===== CENTER ===== */

        .header-center{

            width:40%;

            text-align:center;
        }

        .invoice-title{

            font-size:48px;

            font-weight:bold;

            color:#d91f26;

            line-height:1;
        }

        /* ===== LEFT ===== */

        .header-left{

    width:30%;

    text-align:left;
}

.store-box{

    text-align:center;

    width:180px;

    margin-right:auto;
}

.logo{

    width:75px;

    display:block;

    margin:0 auto 8px;
}

.store-name-ar{

    font-size:14px;

    font-weight:bold;

    color:#000;

    white-space:nowrap;

    display:block;

    text-align:center;

    margin-top:4px;

    margin-bottom:2px;

    line-height:1.2;
}
.store-name-en{

    font-size:13px;
    font-weight:bold;

    color:#000;

    letter-spacing:1px;

    line-height:1.3;

    text-align:center;
}
       

        .logo{

            width:70px;
        }

        


        /* ===================================================
                            CONTENT
        =================================================== */

        .content{

            padding:20px 25px;
             padding-bottom:80px;
        }

        /* ===================================================
                            BOXES
        =================================================== */

        .top-boxes{

            width:100%;

            border-collapse:separate;

            border-spacing:10px;

            margin-bottom:20px;
        }

        .top-boxes td{

            width:50%;

            vertical-align:top;
        }

        .box{

            border:1px solid #e8e8e8;

            border-radius:8px;

            padding:15px;

            min-height:90px;
        }

        .box-title{

            color:#d91f26;

            font-size:18px;

            font-weight:bold;

            margin-bottom:15px;
        }

        .info-line{

            margin-bottom:10px;

            font-size:13px;
        }

        .label{

            font-weight:bold;

            color:#555;

            display:inline-block;

            width:100px;
        }


        html, body{

    height:100%;
}
        /* ===================================================
                            TABLE
        =================================================== */

        .invoice-table{

            width:100%;

            border-collapse:collapse;

            margin-top:10px;
        }

        .invoice-table thead{

            background:#d91f26;

            color:white;
        }

        .invoice-table th{

            padding:12px 8px;

            border:1px solid #ffffff20;

            font-size:13px;
        }

        .invoice-table td{

            padding:12px 8px;

            border:1px solid #ececec;

            text-align:center;

            font-size:12px;
        }

        .invoice-table tbody tr:nth-child(even){

            background:#fafafa;
        }

        /* ===================================================
                            SUMMARY
        =================================================== */

        .summary{

            width:100%;

            margin-top:25px;
        }

        .summary td{

            vertical-align:middle;
        }

        .thanks{

            color:#d91f26;

            font-size:20px;

            font-weight:bold;

            text-align:center;
        }

        .total-box{

            width:260px;

            border:1px solid #ececec;

            border-radius:8px;

            overflow:hidden;
        }

        .total-table{

            width:100%;

            border-collapse:collapse;
        }

        .total-price{

            width:45%;

            background:#d91f26;

            color:white;

            text-align:center;

            font-size:28px;

            font-weight:bold;

            padding:16px 10px;
        }

        .total-label{

            text-align:center;

            color:#d91f26;

            font-size:18px;

            font-weight:bold;
        }

        .currency{

            font-size:11px;

            color:#666;

            margin-top:5px;
        }

/* ===================================================
                    FOOTER
=================================================== */

.footer{

    position: fixed;

    bottom: 0;

    left: 0;

    right: 0;

    width: 100%;

    background:#d91f26;

    color:#fff;

    padding:10px 18px;

    overflow:hidden;
}
/* ===== CURVE ===== */

.footer-top-shape{

    position:absolute;

    top:-1px;

    left:50%;

    transform:translateX(-50%);

    width:58px;

    height:9px;

    background:#fff;

    border-bottom-left-radius:30px;

    border-bottom-right-radius:30px;
}

/* ===== TABLE ===== */

.footer-table{

    width:100%;

    border-collapse:collapse;
}

.footer-table td{

    vertical-align:middle;
}

/* ===== RIGHT ===== */

.footer-right{

    width:60%;

    text-align:right;

    padding-right:4px;
}

/* ===== LEFT ===== */

.footer-left{

    width:28%;

    text-align:left;

    padding-left:8px;
}

/* ===== DIVIDER ===== */

.footer-divider{

    width:12%;
}

.divider{

    width:1px;

    height:34px;

    background:rgba(255,255,255,.4);

    margin:auto;
}

/* ===== ITEMS ===== */

.footer-item{

    margin-bottom:4px;

    white-space:nowrap;
}

/* ===== ICON ===== */

.icon{

    display:inline-block;

    width:14px;

    text-align:center;

    font-size:10px;

    margin-left:4px;
}

/* ===== TEXT ===== */

.footer-text{

    font-size:10px;

    font-weight:bold;

    line-height:1.5;
}

/* ===== NUMBERS ===== */

.numbers-row{

    margin-top:2px;
}

.numbers{

    white-space:nowrap;

    letter-spacing:0;
}
        

    </style>

</head>

<body>

<div class="page">

    <!-- ===================================================
                            HEADER
    =================================================== -->

    <div class="header">

        <table class="header-table">

            <tr>

                <!-- RIGHT -->

                <td class="header-right">

    <table class="invoice-info-table">

        <tr>

            <td class="barcode-box">

                <img src="{{ public_path('images/barcode.png') }}"
                     class="barcode-image">

                <div class="barcode-text">

                    امسح الباركود للتسوق

                </div>

            </td>

           

        </tr>

    </table>

</td>

                <!-- CENTER -->

                <td class="header-center">

                    <div class="invoice-title">

                        فاتورة

                    </div>

                </td>

                <!-- LEFT -->

                <td class="header-left">

    <div class="store-box">

        <img src="{{ public_path('images/logo.png') }}"
             class="logo">

        <div class="store-name-ar">

متجر المتسوق الذكي 
        </div>

        <div class="store-name-en">

            SMART SHOPPER STORE

        </div>

    </div>

</td>

            </tr>

        </table>

    </div>

    <!-- ===================================================
                            CONTENT
    =================================================== -->

    <div class="content">

        <!-- BOXES -->

        <table class="top-boxes">

            <tr>

                <td>

                    <div class="box">

                        <div class="box-title">

                            بيانات العميل

                        </div>

                        <div class="info-line">

                            <span class="label">
                                اسم العميل :
                            </span>

                            {{ $invoice->customer_name }}

                        </div>

                    </div>

                </td>

                <td>

                    <div class="box">

                        <div class="box-title">

                            معلومات الفاتورة

                        </div>

                        <div class="info-line">

                            <span class="label">
                                رقم الفاتورة :
                            </span>

                            {{ $invoice->invoice_number }}

                        </div>

                        <div class="info-line">

                            <span class="label">
                                تاريخ الفاتورة :
                            </span>

                            {{ $invoice->invoice_date }}

                        </div>

                    </div>

                </td>

            </tr>

        </table>

        <!-- TABLE -->

        <table class="invoice-table">

            <thead>

                <tr>

                    <th width="60">
                        #
                    </th>

                    <th>
                        الصنف
                    </th>

                    <th width="120">
                        الكمية
                    </th>

                    <th width="140">
                        السعر
                    </th>

                    <th width="160">
                        الإجمالي
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($invoice->items as $item)

                    <tr>

                        <td>

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            {{ $item->item_name }}

                        </td>

                        <td>

                            {{ $item->quantity }}

                        </td>

                        <td>

                            {{ number_format($item->price,2) }}

                        </td>

                        <td>

                            {{ number_format($item->total,2) }}

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

        <!-- SUMMARY -->

        <table class="summary">

            <tr>

                <td width="50%">

                    <div class="thanks">

                        شكراً لتعاملكم معنا

                    </div>

                </td>

                <td width="50%" align="left">

                    <div class="total-box">

                        <table class="total-table">

                            <tr>

                                <td class="total-price">

                                    {{ number_format($invoice->total_amount,2) }}

                                </td>

                                <td class="total-label">

                                   الاجمالي

                                    <div class="currency">

                                        ريال يمني

                                    </div>

                                </td>

                            </tr>

                        </table>

                    </div>

                </td>

            </tr>

        </table>

    </div>

    <!-- ===================================================
                            FOOTER
    =================================================== -->

    <div class="footer">

    <div class="footer-top-shape"></div>

    <table class="footer-table">

        <tr>

            <!-- RIGHT -->

            <td class="footer-right">

                <div class="footer-item">

                    <span class="icon">📍</span>

                    <span class="footer-text">

                        صنعاء - شارع مارب - معهد القدس - بجانب العياشي للشيبس والفلافل

                    </span>

                </div>

                <div class="footer-item numbers-row">

                    <span class="icon">☎</span>

                    <span class="footer-text numbers">

                        01320159 - 772880628 - 737639680 - 779761642 - 770791064

                    </span>

                </div>

            </td>

            <!-- CENTER -->

            <td class="footer-divider">

                <div class="divider"></div>

            </td>

            <!-- LEFT -->

            <td class="footer-left">

                <div class="footer-item">

                    <span class="icon">✉</span>

                    <span class="footer-text">

                        smartshopper@gmail.com

                    </span>

                </div>

                <div class="footer-item">

                    <span class="icon">🌐</span>

                    <span class="footer-text">

                        www.smartshopper.com

                    </span>

                </div>

            </td>

        </tr>

    </table>

</div>

</body>

</html>