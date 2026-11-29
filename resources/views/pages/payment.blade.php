<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        html,
        body,
        .wrapper {
            background: #2e6b4e;
        }

        .steps {
            margin-top: -41px;
            display: inline-block;
            float: right;
            font-size: 16px
        }

        .step {
            float: left;
            background: white;
            padding: 7px 13px;
            border-radius: 1px;
            text-align: center;
            width: 100px;
            position: relative
        }

        .step_line {
            margin: 0;
            width: 0;
            height: 0;
            border-left: 16px solid #fff;
            border-top: 16px solid transparent;
            border-bottom: 16px solid transparent;
            z-index: 1008;
            position: absolute;
            left: 99px;
            top: 1px
        }

        .step_line.backline {
            border-left: 20px solid #f7f7f7;
            border-top: 20px solid transparent;
            border-bottom: 20px solid transparent;
            z-index: 1006;
            position: absolute;
            left: 99px;
            top: -3px
        }

        .step_complete {
            background: #357ebd
        }

        .step_complete a.check-bc,
        .step_complete a.check-bc:hover,
        .afix-1,
        .afix-1:hover {
            color: #eee;
        }

        .step_line.step_complete {
            background: 0;
            border-left: 16px solid #357ebd
        }

        .step_thankyou {
            float: left;
            background: white;
            padding: 7px 13px;
            border-radius: 1px;
            text-align: center;
            width: 100px;
        }

        .step.check_step {
            margin-left: 5px;
        }

        .ch_pp {
            text-decoration: underline;
        }

        .ch_pp.sip {
            margin-left: 10px;
        }

        .check-bc,
        .check-bc:hover {
            color: #222;
        }

        .SuccessField {
            border-color: #458845 !important;
            -webkit-box-shadow: 0 0 7px #9acc9a !important;
            -moz-box-shadow: 0 0 7px #9acc9a !important;
            box-shadow: 0 0 7px #9acc9a !important;
            background: #f9f9f9 url(../images/valid.png) no-repeat 98% center !important
        }

        .btn-xs {
            line-height: 28px;
        }

        /*login form*/
        .login-container {
            margin-top: 30px;
        }

        .login-container input[type=submit] {
            width: 100%;
            display: block;
            margin-bottom: 10px;
            position: relative;
        }

        .login-container input[type=text],
        input[type=password] {
            height: 44px;
            font-size: 16px;
            width: 100%;
            margin-bottom: 10px;
            -webkit-appearance: none;
            background: #fff;
            border: 1px solid #d9d9d9;
            border-top: 1px solid #c0c0c0;
            /* border-radius: 2px; */
            padding: 0 8px;
            box-sizing: border-box;
            -moz-box-sizing: border-box;
        }

        .login-container input[type=text]:hover,
        input[type=password]:hover {
            border: 1px solid #b9b9b9;
            border-top: 1px solid #a0a0a0;
            -moz-box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
            -webkit-box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .login-container-submit {
            /* border: 1px solid #3079ed; */
            border: 0px;
            color: #fff;
            text-shadow: 0 1px rgba(0, 0, 0, 0.1);
            background-color: #357ebd;
            /*#4d90fe;*/
            padding: 17px 0px;
            font-family: roboto;
            font-size: 14px;
            /* background-image: -webkit-gradient(linear, 0 0, 0 100%,   from(#4d90fe), to(#4787ed)); */
        }

        .login-container-submit:hover {
            /* border: 1px solid #2f5bb7; */
            border: 0px;
            text-shadow: 0 1px rgba(0, 0, 0, 0.3);
            background-color: #357ae8;
            /* background-image: -webkit-gradient(linear, 0 0, 0 100%,   from(#4d90fe), to(#357ae8)); */
        }

        .login-help {
            font-size: 12px;
        }

        .asterix {
            background: #f9f9f9 url(../images/red_asterisk.png) no-repeat 98% center !important;
        }

        /* images*/
        ol,
        ul {
            list-style: none;
        }

        .hand {
            cursor: pointer;
            cursor: pointer;
        }

        .cards {
            padding-left: 0;
        }

        .cards li {
            -webkit-transition: all .2s;
            -moz-transition: all .2s;
            -ms-transition: all .2s;
            -o-transition: all .2s;
            transition: all .2s;
            background-image: url('//c2.staticflickr.com/4/3713/20116660060_f1e51a5248_m.jpg');
            background-position: 0 0;
            float: left;
            height: 32px;
            margin-right: 8px;
            text-indent: -9999px;
            width: 51px;
        }

        .cards .mastercard {
            background-position: -51px 0;
        }

        .cards li {
            -webkit-transition: all .2s;
            -moz-transition: all .2s;
            -ms-transition: all .2s;
            -o-transition: all .2s;
            transition: all .2s;
            background-image: url('//c2.staticflickr.com/4/3713/20116660060_f1e51a5248_m.jpg');
            background-position: 0 0;
            float: left;
            height: 32px;
            margin-right: 8px;
            text-indent: -9999px;
            width: 51px;
        }

        .cards .amex {
            background-position: -102px 0;
        }

        .cards li {
            -webkit-transition: all .2s;
            -moz-transition: all .2s;
            -ms-transition: all .2s;
            -o-transition: all .2s;
            transition: all .2s;
            background-image: url('//c2.staticflickr.com/4/3713/20116660060_f1e51a5248_m.jpg');
            background-position: 0 0;
            float: left;
            height: 32px;
            margin-right: 8px;
            text-indent: -9999px;
            width: 51px;
        }

        .cards li:last-child {
            margin-right: 0;
        }

        /* images end */



        /*
 * BOOTSTRAP
 */
        .container {
            border: none;
        }

        .panel-footer {
            background: #fff;
        }

        .btn {
            border-radius: 1px;
        }

        .btn-sm,
        .btn-group-sm>.btn {
            border-radius: 1px;
        }

        .input-sm,
        .form-horizontal .form-group-sm .form-control {
            border-radius: 1px;
        }

        .panel-info {
            border-color: #999;
        }

        .panel-heading {
            border-top-left-radius: 1px;
            border-top-right-radius: 1px;
        }

        .panel {
            border-radius: 1px;
        }

        .panel-info>.panel-heading {
            color: #eee;
            border-color: #999;
        }

        .panel-info>.panel-heading {
            background-image: linear-gradient(to bottom, #555 0px, #888 100%);
        }

        hr {
            border-color: #999 -moz-use-text-color -moz-use-text-color;
        }

        .panel-footer {
            border-bottom-left-radius: 1px;
            border-bottom-right-radius: 1px;
            border-top: 1px solid #999;
        }

        .btn-link {
            color: #888;
        }

        hr {
            margin-bottom: 10px;
            margin-top: 10px;
        }

        /** MEDIA QUERIES **/
        @media only screen and (max-width: 989px) {
            .span1 {
                margin-bottom: 15px;
                clear: both;
            }
        }

        @media only screen and (max-width: 764px) {
            .inverse-1 {
                float: right;
            }
        }

        @media only screen and (max-width: 586px) {
            .cart-titles {
                display: none;
            }

            .panel {
                margin-bottom: 1px;
            }
        }

        .form-control {
            border-radius: 1px;
        }

        @media only screen and (max-width: 486px) {
            .col-xss-12 {
                width: 100%;
            }

            .cart-img-show {
                display: none;
            }

            .btn-submit-fix {
                width: 100%;

            }

        }

        /*
@media only screen and (max-width: 777px){
    .container{
        overflow-x: hidden;
    }
}*/

    </style>
</head>

<body>
    <link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//netdna.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
    <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
    <!------ Include the above in your HEAD tag ---------->

    <div class="container wrapper" style="padding-bottom: 10rem">
        <div class="row cart-head">
            <div class="container" style="padding-bottom: 5rem; padding-top: 2rem;">
                <div class="nav-header">
                    <a href="{{ route('website') }}"><img src="{{ url('upload/page/logo.png') }}" alt="" width="100px"
                            height="100px"></a>
                    <span> Dookki Homestay</span>
                </div>
            </div>
        </div>

        <div class="panel panel-info">
            <div class="panel-heading" style="color: white; background: #2e6b4e;">
                Ngày check in, check out:
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="col-xs-12">
                        <strong>Check in: </strong>
                        @if (Session::has('std') != null)
                            {{ Session::get('std') }}
                        @endif
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-xs-12">
                        <strong>Check out: </strong>
                        @if (Session::has('end') != null)
                            {{ Session::get('end') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>


        <div class="row cart-body">
            <form class="form-horizontal" method="post" action="{{ route('payment.postPayment') }}" autocomplete="off">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 col-md-push-6 col-sm-push-6">
                    <!--REVIEW ORDER-->
                    <div class="panel panel-info">
                        <div class="panel-heading" style="color: white; background: #2e6b4e;">
                            Chi tiết đặt phòng <div class="pull-right"><small><a class="afix-1"
                                        href="{{ route('mybooking') }}">Quay lại trang đặt
                                        phòng</a></small>
                            </div>
                        </div>
                        <div class="panel-body">

                            @if (Session::has('Cart') != null)
                                @foreach (Session::get('Cart')->phong as $item)
                                    <div class="form-group">
                                        <div class="col-sm-3 col-xs-3">
                                            <img class="img-responsive"
                                                src="{{ url('/upload/phong/' . $item['phongInfo']->hinhanh) }}" />
                                        </div>
                                        <div class="col-sm-6 col-xs-6">
                                            <div class="col-xs-12">{{ $item['phongInfo']->tenphong }}</div>
                                            <div class="col-xs-12"><small>Số lượng:
                                                    <span>{{ $item['soluong'] }}</span></small></div>
                                        </div>
                                        <div class="col-sm-3 col-xs-3 text-right">
                                            <h6><span>{{ number_format($item['phongInfo']->gia) }}</span>
                                                VNĐ</h6>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <hr />
                                    </div>
                                @endforeach
                            @endif

                            <div class="form-group">
                                <div class="col-xs-12">
                                    <strong>Tổng số phòng:</strong>
                                    <div class="pull-right"><span>
                                            @if (isset(Session::get('Cart')->tongSoluong))
                                                {{ number_format(Session::get('Cart')->tongSoluong) }}
                                            @endif
                                        </span><span>phòng</span></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <hr />
                            </div>
                            <div class="form-group">
                                <div class="col-xs-12">
                                    <strong>Tổng số tiền</strong>
                                    <div class="pull-right"><span>
                                            @if (isset(Session::get('Cart')->tongGia))
                                                {{ number_format(Session::get('Cart')->tongGia) }}
                                            @endif
                                        </span><span> VNĐ</span></div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <!--REVIEW ORDER END-->
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 col-md-pull-6 col-sm-pull-6">
                    <!--SHIPPING METHOD-->
                    <div class="panel panel-info">
                        <div class="panel-heading" style="color: white; background: #2e6b4e;">Thông tin khách hàng</div>
                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                                        aria-hidden="true">&times;</span></button>
                                @foreach ($errors->all() as $err)
                                    {{ $err }}<br>
                                @endforeach
                            </div>
                        @endif
                        <div class="panel-body">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label for="name">Họ và tên:</label>
                                    <input type="text" name="name" id="name" class="form-control" value=""
                                        placeholder="Điền họ và tên" />
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label for="email">Email:</label>
                                    <input type="email" name="email" id="email" class="form-control" value=""
                                        placeholder="Điền địa chỉ email" />
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label for="sdt">Số điện thoại:</label>
                                    <input type="text" name="sdt" id="sdt" class="form-control" value=""
                                        placeholder="Điền số điện thoại" />
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label for="diachi">Địa chỉ:</label>
                                    <textarea type="text" name="diachi" id="diachi" class="form-control" rows="4"
                                        placeholder="Điền địa chỉ"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label for="chuthich">Ghi chú:</label>
                                    <textarea type="text" name="chuthich" id="chuthich" class="form-control" rows="6"
                                        placeholder="Điền ghi chú"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label for="thanhtoan">Phương thức thanh toán:</label>
                                    <br>
                                    <select name="thanhtoan" id="thanhtoan">
                                        <option value="">Chọn phương thức</option>
                                        <option value="Thanh toán QR Code">Thanh toán QR Code (Ngân hàng VIB)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <button type="submit" class="btn btn-primary btn-submit-fix"
                                        style="background: #2e6b4e">Đặt phòng </button>
                                </div>
                            </div>
                        </div>
                    </div>

            </form>
        </div>
        <div class="row cart-footer">

        </div>
    </div>
  
<div id="qr-inline-box" style="display:none; margin-top:15px; padding:15px; background:#1e1e1e; border:1px solid #2e6b4e; border-radius:8px; text-align:center;">
    <p style="color:#4ade80; font-weight:bold; margin-bottom:8px;">Quét mã VietQR để thanh toán</p>
    <img src="{{ url('upload/page/qr-vib.jpg') }}" alt="QR VIB" style="width:200px; max-width:100%; border-radius:8px; background:#fff; padding:6px;">
    <p style="color:#fff; margin:10px 0 4px;">Chủ TK: <strong>NGUYỄN ANH NGỌC</strong></p>
    <p style="color:#ccc; margin:0 0 6px;">Ngân hàng: <strong>VIB</strong> — STK: <strong>378760941</strong></p>
    <p style="color:#facc15; font-size:16px; margin:0;">Số tiền: <strong class="qr-dynamic-amount">0 VNĐ</strong></p>
</div>

<div id="qr-confirm-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#181818; border:2px solid #2e6b4e; border-radius:12px; max-width:420px; width:100%; padding:24px; text-align:center; color:#fff; box-shadow:0 10px 30px rgba(0,0,0,0.6);">
        <h3 style="color:#4ade80; margin-top:0; margin-bottom:10px;">THANH TOÁN ĐẶT PHÒNG</h3>
        <p style="color:#d1d5db; font-size:14px; margin-bottom:14px;">Vui lòng quét mã QR bên dưới để hoàn tất đặt phòng tại <strong>Dookki Homestay</strong></p>
        
        <div style="background:#fff; display:inline-block; padding:10px; border-radius:10px; margin-bottom:14px;">
            <img src="{{ url('upload/page/qr-vib.jpg') }}" alt="QR Thanh Toán VIB" style="width:230px; height:auto; display:block;">
        </div>

        <div style="background:#242424; padding:12px; border-radius:8px; margin-bottom:16px; text-align:left; font-size:14px; line-height:1.7;">
            <div>Ngân hàng: <strong style="color:#fff;">VIB (VietQR)</strong></div>
            <div>Chủ tài khoản: <strong style="color:#fff;">NGUYỄN ANH NGỌC</strong></div>
            <div>Số tài khoản: <strong style="color:#fff;">378760941</strong></div>
            <div>Số tiền thanh toán: <strong class="qr-dynamic-amount" style="color:#facc15; font-size:17px;">0 VNĐ</strong></div>
            <div>Nội dung CK: <strong id="qr-transfer-note" style="color:#4ade80;">Dat phong Dookki Homestay</strong></div>
        </div>

        <div style="display:flex; gap:10px; justify-content:center;">
            <button type="button" id="btn-close-qr" style="padding:10px 18px; border:1px solid #555; background:#2a2a2a; color:#fff; border-radius:6px; cursor:pointer;">Quay lại</button>
            <button type="button" id="btn-submit-qr" style="padding:10px 18px; border:none; background:#2e6b4e; color:#fff; font-weight:bold; border-radius:6px; cursor:pointer;">Tôi đã chuyển khoản</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form.form-horizontal');
    if (!form) return;

    const paymentSelect = form.querySelector('select');
    const inlineBox = document.getElementById('qr-inline-box');
    const modal = document.getElementById('qr-confirm-modal');
    const btnClose = document.getElementById('btn-close-qr');
    const btnSubmit = document.getElementById('btn-submit-qr');
    let isConfirmed = false;

    if (paymentSelect && inlineBox) {
        paymentSelect.parentNode.appendChild(inlineBox);
    }

    function getTotalAmount() {
        const allElements = document.querySelectorAll('div, p, span, td, th, h4, h5, strong');
        for (let el of allElements) {
            if (el.children.length === 0 && el.textContent.trim().includes('Tổng số tiền')) {
                const container = el.parentElement;
                const match = container ? container.textContent.match(/[\d.,]+\s*VNĐ/i) : null;
                if (match) return match[0];
            }
        }
        const fallback = document.body.innerText.match(/Tổng số tiền[\s\S]{0,60}?([\d.,]+\s*VNĐ)/i);
        return fallback ? fallback[1] : 'Theo đơn đặt phòng';
    }

    function updateQrInfo() {
        const amount = getTotalAmount();
        document.querySelectorAll('.qr-dynamic-amount').forEach(el => el.textContent = amount);

        const nameInput = form.querySelector('input[type="text"]');
        const phoneInput = form.querySelector('input[type="tel"], input[name*="phone"], input[name*="sdt"]');
        const guestName = nameInput && nameInput.value.trim() ? nameInput.value.trim() : 'Khach';
        const guestPhone = phoneInput && phoneInput.value.trim() ? ' - ' + phoneInput.value.trim() : '';
        document.getElementById('qr-transfer-note').textContent = guestName + guestPhone + ' dat phong';
    }

    if (paymentSelect) {
        paymentSelect.addEventListener('change', function () {
            updateQrInfo();
            inlineBox.style.display = this.value ? 'block' : 'none';
        });
    }

    form.addEventListener('submit', function (e) {
        if (paymentSelect && !paymentSelect.value) {
            e.preventDefault();
            alert('Vui lòng chọn phương thức thanh toán QR Code!');
            paymentSelect.focus();
            return;
        }

        if (!isConfirmed) {
            e.preventDefault();
            updateQrInfo();
            modal.style.display = 'flex';
        }
    });

    btnClose.addEventListener('click', function () {
        modal.style.display = 'none';
    });

    btnSubmit.addEventListener('click', function () {
        isConfirmed = true;
        modal.style.display = 'none';
        form.submit();
    });
});
</script>
</body>


<script type="text/javascript">
    $(".alert").fadeTo(2000, 500).slideUp(500, function() {
        $(".alert").slideUp(500);
    });
</script>


</html>
