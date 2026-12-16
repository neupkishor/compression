<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,600;0,700;0,800;1,600&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
        }

        .container {
            width: 550px;
            height: 250px;
            background-color: #ffffff;
            border-bottom: 5px solid #07006B;
            box-shadow: inset 0 -5px 0 0px #00BCE2;
            margin: 20px 50px 0px 0px;
            padding-bottom: 30px;
        }

        .row {
            margin-bottom: 20px;
        }

        .col-md-4 {
            display: flex;
            flex-direction: column;
            float: left;
            width: 45%;
            border-right: 1px solid #00BCE2;
        }

        img {
            padding: 5px;
        }

        .col-md-8 {
            float: right;
            width: 50%;
            padding: 10px;
        }

        .logo {
            width: 195px;
            height: 147px;
            margin-left: 20px;
        }

        .name {
            margin: 0;
            padding: 0;
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 25px;
            color: #07006B;
        }

        .title {
            margin: 0px 0px 30px 0px;
            padding: 0;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 14px;
            font-style: italic;
            color: #00BCE2;
        }

        .details {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 15px;
            color: #07006B;
        }
        .details i{
            color:#00BCE2;
        }

        .qrcode {
            width: 100px;
            height: 100px;
            float: right;
            margin-left: 55px;
            margin-bottom: 20px;
        }
        .qrcode-text{
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 16px;
            margin: 50px 11px;
            color: #07006B;
        }

        a {
            text-decoration: none;
            color: #07006B;
        }

        .social-icons {
            margin-top: 10px;
        }

        .social-icons li {
            display: inline-block;
            margin-right: 10px;
        }

        .social-icons li a {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            text-align: center;
            font-size: 20px;
            line-height: 30px;
        }

        .social-icons li a:hover {
            background-color: #fff;
            color: #000;
        }

        .social-icons li a i {
            padding-top: 5px;
        }

        @media (max-width: 768px) {
            .container {
                width: 100%;
                border:none;
                box-shadow: none;
            }

            .row {
                margin-bottom: 10px;
                border-bottom: 5px solid #07006B;
                box-shadow: inset 0 -5px 0 0px #00BCE2;
            }

            .col-md-4 {
                float: none;
                width: 100%;
                border-right:none;
                border-bottom: 1px solid #00BCE2;
            }

            .col-md-8 {
                float: none;
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-lg-4 col-sm-12">
                @php
                    $companydetails = App\Models\CompanyDetail::with('media')
                        ->get()
                        ->first();
                    $qrcode = SimpleSoftwareIO\QrCode\Facades\QrCode::color(0, 188, 226);
                @endphp
                @if (!$companydetails->getFirstMediaUrl()==null)
                <img class="logo" src="{{ $companydetails->getFirstMediaUrl() }}" alt="Company logo">
                @else
                <h2 class="text-center qrcode-text">Scan to Visit our website</h2>
                @endif
                <div class="qrcode">
                    {{ $qrcode->generate('https://www.propertyinnepal.com.np') }}
                </div>
            </div>

            <div class="col-md-8 col-sm-12 col-lg-8">
                <h2 class="name">Property In Nepal</h2>
                @if ($companydetails->slogan)  
                <p class="title">{{ $companydetails->slogan }}</p>
                @endif
                <p class="details">
                    @if ($companydetails->contact)   
                    <i class="fa-solid fa-phone"></i>
                    &nbsp;&nbsp;<a href="tel:{{ $companydetails->contact }}">{{ $companydetails->contact }}
                    </a>
                    @endif
                </p>
                <p class="details">
                    @if ($companydetails->address)   
                    <i class="fa-solid fa-location-dot"></i>
                    <a href="https://goo.gl/maps/ngqaUxaW8brM4FPYA">
                        &nbsp;&nbsp;&nbsp;{{ $companydetails->address }}
                    </a>
                    @endif
                </p>
                <p class="details">
                    @if ($companydetails->email)  
                    <i class="fa-solid fa-envelope"></i>
                    <a href="mailto:{{ $companydetails->email }}">&nbsp;&nbsp;{{ $companydetails->email }}</a>
                    @endif
                </p>
                <p class="details">
                    @if ($companydetails->website)
                    <i class="fa-solid fa-globe"></i>
                    <a href="{{$companydetails->website}}">&nbsp;&nbsp;{{$companydetails->website}}</a>
                    @endif
                </p>
                <div class="social-icons">
                    <ul>
                        @if ($companydetails->facebook)
                        <li>
                            <a href="{{$companydetails->facebook}}">
                                <i class="fa-brands fa-facebook"></i>
                            </a>
                        </li>
                        @endif
                        @if ($companydetails->instagram)
                        <li>
                            <a href="{{$companydetails->instagram}}">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        @endif
                        @if ($companydetails->linkedin)
                        <li>
                            <a href="{{$companydetails->linkedin}}">
                                <i class="fa-brands fa-linkedin"></i>
                            </a>
                        </li>
                        @endif
                        @if ($companydetails->whatsapp)
                        <li>
                            <a href="{{$companydetails->whatsapp}}">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                        </li>
                        @endif
                        @if ($companydetails->tiktok)
                        <li>
                            <a href="{{$companydetails->tiktok}}">
                                <i class="fa-brands fa-tiktok"></i>
                            </a>
                        </li>
                        @endif
                        @if ($companydetails->youtube)
                        <li>
                            <a href="{{$companydetails->youtube}}">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
