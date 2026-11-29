@extends('layouts.index')
@section('content')

    <aside id="fh5co-hero" class="js-fullheight">
        <div class="flexslider js-fullheight">
            <ul class="slides">
                <li style="background-image: url({{ url('upload/slide/111.jpg') }});">
                    <div class="overlay-gradient"></div>
                    <div class="container">
                        <div class="col-md-12 col-md-offset-0 text-center slider-text">
                            <div class="slider-text-inner js-fullheight">
                                <div class="desc">
                                    <p><span>Dookki Homestay</span></p>
                                    <h2>Chào mừng bạn đến với Dookki Homestay</h2>
                                    <p>
                                        <a href="{{ route('booking') }}" class="btn btn-primary btn-lg">ĐẶT  NGAY</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li style="background-image: url({{ url('upload/slide/222.jpg') }});">
                    <div class="overlay-gradient"></div>
                    <div class="container">
                        <div class="col-md-12 col-md-offset-0 text-center slider-text">
                            <div class="slider-text-inner js-fullheight">
                                <div class="desc">
                                    <p><span>LIỆN HỆ VỚI CHÚNG TÔI</span></p>
                                    <h2>Hãy liên hệ với chúng tôi, để được nhận những dịch vụ và ưu đãi tốt nhất
                                    </h2>
                                    <p>
                                        <a href="{{ route('booking') }}" class="btn btn-primary btn-lg">ĐẶT  NGAY</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li style="background-image: url({{ url('upload/slide/333.jpg') }});">
                    <div class="overlay-gradient"></div>
                    <div class="container">
                        <div class="col-md-12 col-md-offset-0 text-center slider-text">
                            <div class="slider-text-inner js-fullheight">
                                <div class="desc">
                                    <p><span>VỀ CHÚNG TÔI</span></p>
                                    <h2>Tìm hiểu về chúng tôi để có chúng ta hiểu nhau hơn</h2>
                                    <p>
                                        <a href="{{ route('booking') }}" class="btn btn-primary btn-lg">ĐẶT  NGAY</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

            </ul>
        </div>
    </aside>
    <div class="wrap">
        <div class="container">
            <div class="row">
                <div id="availability">
                    <form action="{{route('cart.addIndextoCart')}}" method="GET" id="form1" autocomplete="off">
                        <div class="a-col">
                            <section>
                                <select class="form-control" id="select-loai-phong" name="loaiphong"
                                    style="color: #db4118; font-weight: 16px; font-weight: 700;"
                                    onchange="changeLoaiPhong(this.value)">
                                    <option value="" disabled selected>Chọn loại căn</option>
                                    @foreach ($loaiphong as $lp)
                                        <option value="{{ $lp->id }}">{{ $lp->tenloaiphong }}</option>
                                    @endforeach
                                </select>
                            </section>
                        </div>
                        <div class="a-col">
                            <section>
                                <select class="form-control" id="select-phong" name="phong"
                                    style="color: #db4118; font-weight: 16px; font-weight: 700;">
                                    <option value="" disabled selected>Chọn phòng</option>
                                </select>
                            </section>
                        </div>
                        <div class="a-col alternate">
                            <div class="input-field">
                                <label for="date-start">Check In: </label>
                                <input type="text" name="startdate" class="form-control" id="date-start" />
                            </div>
                        </div>
                        <div class="a-col alternate">
                            <div class="input-field">
                                <label for="date-end">Check Out: </label>
                                <input type="text" name="enddate" class="form-control" id="date-end" />
                            </div>
                        </div>
                        <div class="a-col action">
                            <a href="javascript:;" onclick="document.getElementById('form1').submit();">
                                <span>Đặt phòng</span>
                                Ngay bây giờ
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div id="fh5co-counter-section" class="fh5co-counters">
        <div class="container" style="padding-top: 5rem;">
            <div class="row">
                <div class="col-md-3 text-center">
                    <span class="fh5co-counter js-counter" data-from="0" data-to="2035" data-speed="5"
                        data-refresh-interval="50"></span>
                    <span class="fh5co-counter-label">Người sử dụng</span>
                </div>
                <div class="col-md-3 text-center">
                    <span class="fh5co-counter js-counter" data-from="0" data-to="155" data-speed="5"
                        data-refresh-interval="50"></span>
                    <span class="fh5co-counter-label">Phòng</span>
                </div>
                <div class="col-md-3 text-center">
                    <span class="fh5co-counter js-counter" data-from="0" data-to="820" data-speed="5"
                        data-refresh-interval="50"></span>
                    <span class="fh5co-counter-label">Giao dịch</span>
                </div>
                <div class="col-md-3 text-center">
                    <span class="fh5co-counter js-counter" data-from="0" data-to="876" data-speed="5"
                        data-refresh-interval="50"></span>
                    <span class="fh5co-counter-label">Đánh giá &amp; Cảm nhận</span>
                </div>
            </div>
        </div>
    </div>

    <div id="featured-hotel" class="fh5co-bg-color">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title text-center">
                        <h2>DANH SÁCH PHÒNG</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($phong1 as $p1)
                    <div class="feature-full-1col">
                        <div class="image" style="background-image: url({{ url('upload/phong/' . $p1->hinhanh) }});">
                            <div class="descrip text-center">
                                <p><small>Giá</small><span>{{ number_format($p1->gia) }} VNĐ</span></p>
                            </div>
                        </div>
                        <div class="desc">
                            <h3>{{ $p1->tenphong }}</h3>
                            <h4><i>{{ $p1->loaiphong->tenloaiphong }}</i></h4>
                            <p>{{ $p1->chuthich }}</p>
                            <p><a href="{{ route('cart.addCart', ['id' => $p1->id]) }}"
                                    class="btn btn-primary btn-luxe-primary">Book Now <i class="ti-angle-right"></i></a></p>
                        </div>
                    </div>
                @endforeach

                <div class="feature-full-2col">
                    @foreach ($phong2 as $p2)
                        <div class="f-hotel">
                            <div class="image" style="background-image: url({{ url('upload/phong/' . $p2->hinhanh) }});">
                                <div class="descrip text-center">
                                    <p><small>Giá</small><span>{{ number_format($p2->gia) }} VNĐ</span></p>
                                </div>
                            </div>
                            <div class="desc">
                                <h3>{{ $p2->tenphong }}</h3>
                                <h4><i>{{ $p2->loaiphong->tenloaiphong }}</i></h4>
                                <p>{{ $p2->chuthich }}</p>
                                <p><a href="{{ route('cart.addCart', ['id' => $p2->id]) }}"
                                        class="btn btn-primary btn-luxe-primary">Book Now <i class="ti-angle-right"></i></a>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="feature-full-2col">
                    @foreach ($phong3 as $p3)
                        <div class="f-hotel">
                            <div class="image" style="background-image: url({{ url('upload/phong/' . $p3->hinhanh) }});">
                                <div class="descrip text-center">
                                    <p><small>Giá</small><span>{{ number_format($p3->gia) }} VNĐ</span></p>
                                </div>
                            </div>
                            <div class="desc">
                                <h3>{{ $p3->tenphong }}</h3>
                                <h4><i>{{ $p3->loaiphong->tenloaiphong }}</i></h4>
                                <p>{{ $p3->chuthich }}</p>
                                <p><a href="{{ route('cart.addCart', ['id' => $p3->id]) }}"
                                        class="btn btn-primary btn-luxe-primary">Book Now <i class="ti-angle-right"></i></a>
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="section text-center">
                            <a href="{{route('booking')}}" class="btn btn-primary btn-lg">XEM THÊM...</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div id="hotel-facilities">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title text-center">
                        <h2>TIỆN ÍCH & TRẢI NGHIỆM</h2>
                    </div>
                </div>
            </div>

            <div id="tabs">
                <nav class="tabs-nav">
                    <a href="#" class="active" data-tab="tab1">
                        <i class="flaticon-restaurant icon"></i>
                        <span>TIỆC NƯỚNG BBQ</span>
                    </a>
                    <a href="#" data-tab="tab2">
                        <i class="flaticon-cup icon"></i>
                        <span>HIÊN TRÀ</span>
                    </a>
                    <a href="#" data-tab="tab3">
                        <i class="flaticon-car icon"></i>
                        <span>ĐƯA ĐÓN</span>
                    </a>
                    <a href="#" data-tab="tab4">
                        <i class="flaticon-swimming icon"></i>
                        <span>BỂ BƠI</span>
                    </a>
                    <a href="#" data-tab="tab5">
                        <i class="flaticon-massage icon"></i>
                        <span>SPA</span>
                    </a>
                    <a href="#" data-tab="tab6">
                        <i class="flaticon-bicycle icon"></i>
                        <span>LỬA TRẠI</span>
                    </a>
                </nav>
                <div class="tab-content-container">
                    <div class="tab-content active show" data-tab-content="tab1">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ url('upload/page/restaurant.jpg') }}" class="img-responsive img2"
                                        alt="Image">
                                </div>
                                <div class="col-md-6">
                                    <span class="super-heading-sm">Ẩm thực sân vườn</span>
                                    <h3 class="heading">TIỆC NƯỚNG BBQ & BẾP CHUNG</h3>
                                    <p>Không gian sân vườn rộng rãi, thoáng mát với đầy đủ bếp nướng than hoa, bàn
                                        ghế gỗ ngoài trời và ánh đèn dây ấm cúng, lý tưởng cho những buổi tối quây
                                        quần bên gia đình và nhóm bạn tại Dookki Homestay.</p>
                                    <p>Ngoài khu bếp chung trang bị sẵn đầy đủ dụng cụ nấu nướng miễn phí, homestay
                                        còn hỗ trợ chuẩn bị set nguyên liệu thịt nướng, hải sản tươi ngon tẩm ướp
                                        sẵn theo yêu cầu của khách lưu trú.</p>
                                    <p class="service-hour">
                                        <span>Giờ phục vụ</span>
                                        <strong>7:30 AM - 10:00 PM</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content" data-tab-content="tab2">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ url('upload/page/bar.jpg') }}" class="img-responsive img2" alt="Image">
                                </div>
                                <div class="col-md-6">
                                    <span class="super-heading-sm">Góc thư giãn yên bình</span>
                                    <h3 class="heading">HIÊN TRÀ & CÀ PHÊ</h3>
                                    <p>Góc hiên gỗ mộc mạc ngập tràn sắc xanh của cây lá và hoa cỏ tại Dookki
                                        Homestay, phục vụ các loại trà thảo mộc ấm, cà phê rang xay nguyên chất
                                        cùng nhiều thức uống trái cây tươi mát.</p>
                                    <p>Đây là không gian lý tưởng để bạn đọc sách, trò chuyện nhẹ nhàng vào buổi
                                        sáng sớm hoặc lưu giữ những bức hình check-in bình yên ngay giữa lòng Thành
                                        Vinh.</p>
                                    <p class="service-hour">
                                        <span>Giờ mở cửa</span>
                                        <strong>6:30 AM - 10:00 PM</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content" data-tab-content="tab3">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ url('upload/page/pickup.jpg') }}" class="img-responsive img2" alt="Image">
                                </div>
                                <div class="col-md-6">
                                    <span class="super-heading-sm">Di chuyển thuận tiện</span>
                                    <h3 class="heading">ĐƯA ĐÓN & THUÊ XE</h3>
                                    <p>Dookki Homestay hỗ trợ dịch vụ đưa đón tận nơi từ ga Vinh, bến xe hoặc sân
                                        bay Vinh về thẳng khu lưu trú đúng giờ, an toàn và chu đáo cho cả khách lẻ
                                        lẫn đoàn đông người.</p>
                                    <p>Ngay tại homestay luôn có sẵn xe máy đời mới cho thuê theo ngày với thủ tục
                                        nhanh gọn, giúp bạn tự do khám phá các địa điểm tham quan và ẩm thực đặc
                                        trưng tại Nghệ An với mức giá hợp lý.</p>
                                    <p class="service-hour">
                                        <span>Giờ phục vụ</span>
                                        <strong>7:00 AM - 9:00 PM</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content" data-tab-content="tab4">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ url('upload/page/swimming.jpg') }}" class="img-responsive img2"
                                        alt="Image">
                                </div>
                                <div class="col-md-6">
                                    <span class="super-heading-sm">Không gian mở xanh mát</span>
                                    <h3 class="heading">BỂ BƠI SÂN VƯỜN</h3>
                                    <p>Bể bơi Dookki Homestay được thiết kế hài hòa giữa khuôn viên cây xanh thoáng
                                        đãng, sử dụng hệ thống lọc nước tuần hoàn hiện đại đảm bảo nguồn nước luôn
                                        trong sạch và an toàn cho cả gia đình.</p>
                                    <p>Cây xanh được trồng bao bọc xung quanh bể bơi, khu vực cũng chuẩn bị sẵn
                                        ghế nghỉ ngơi, khăn tắm sạch và ô che nắng để du khách thoải mái thư giãn
                                        mỗi buổi chiều.</p>
                                    <p class="service-hour">
                                        <span>Giờ mở cửa</span>
                                        <strong>6:30 AM - 8:00 PM</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content" data-tab-content="tab5">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ url('upload/page/spa.jpg') }}" class="img-responsive img2" alt="Image">
                                </div>
                                <div class="col-md-6">
                                    <span class="super-heading-sm">Chăm sóc sức khỏe</span>
                                    <h3 class="heading">SPA & XÔNG HƠI THẢO MỘC</h3>
                                    <p>Dookki Homestay Spa mang đến trải nghiệm ngâm chân thảo dược tự nhiên và xông
                                        hơi lá thuốc truyền thống, giúp giải tỏa căng thẳng và phục hồi năng lượng
                                        sau một hành trình dài di chuyển.</p>
                                    <p>Không gian trị liệu riêng tư, sạch sẽ hòa quyện cùng hương tinh dầu sả chanh
                                        dịu nhẹ và sự chăm sóc tận tình của đội ngũ nhân viên mang lại cho bạn giấc
                                        ngủ sâu trọn vẹn.</p>
                                    <p class="service-hour">
                                        <span>Giờ mở cửa</span>
                                        <strong>8:30 AM - 9:00 PM</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content" data-tab-content="tab6">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6">
                                    <img src="{{ url('upload/page/gym.jpg') }}" class="img-responsive img2" alt="Image">
                                </div>
                                <div class="col-md-6">
                                    <span class="super-heading-sm">Hoạt động ngoài trời</span>
                                    <h3 class="heading">XE ĐẠP & LỬA TRẠI</h3>
                                    <p>Dookki Homestay trang bị miễn phí xe đạp dạo mát để du khách thong thả khám
                                        phá những cung đường rợp bóng cây xanh quanh khu vực và tận hưởng bầu không
                                        khí trong lành mỗi buổi sáng sớm.</p>
                                    <p>Vào các buổi tối cuối tuần, khu sân chung còn tổ chức đốt lửa trại, giao lưu
                                        âm nhạc ngoài trời, giúp gắn kết các thành viên trong gia đình và nhóm bạn
                                        trẻ.</p>
                                    <p class="service-hour">
                                        <span>Giờ mở cửa</span>
                                        <strong>6:00 AM - 10:30 PM</strong>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="testimonial">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title text-center">
                        <h2>Phản hổi người dùng...</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="testimony">
                        <blockquote>
                            &ldquo;Goat TFT đã đến rồi đây!!!. Một đêm nghỉ dưỡng ở đây khá là ok nhưng vẫn có 1 số chỗ vẫn làm tôi chưa hài lòng, cần thêm và cải thiện 1 số dịch vụ !&rdquo;
                        </blockquote>
                        <p class="author"><cite>Anh Ngọc</cite></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimony">
                        <blockquote>
                            &ldquo;Với lịch trình tập luyện và thi đấu cường độ cao, tôi luôn khắt khe khi tìm một nơi nghỉ dưỡng để hồi phục thể lực. Căn Villa tại Dookki Homestay thực sự làm tôi hài lòng bởi sự riêng tư tuyệt đối, không khí trong lành cùng khoảng sân vườn rộng rãi để quây quần bên gia đình. Một trải nghiệm trọn vẹn và giàu năng lượng, chắc chắn tôi sẽ còn quay lại&rdquo;
                        </blockquote>
                        <p class="author"><cite>Anh Rô Na Đô</cite></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimony">
                        <blockquote>
                            &ldquo;Thật sự là một trải nghiệm chạm đáy trong sự nghiệp đi review tính bằng tiền đô của tôi. Với tầm ảnh hưởng hơn 2 triệu followers và tiêu chuẩn chỉ ở resort 6 sao quốc tế, việc tôi hạ mình ghé qua cái homestay này vốn đã là một đặc ân truyền thông miễn phí cho chỗ các bạn rồi. Vậy mà bước vào căn Bungalow nhìn chẳng khác gì cái nhà kho ghép gỗ tạm bợ, ánh sáng thì tù mù làm hỏng hết góc mặt thần thánh của tôi khi lên hình, Wi-Fi thì chậm như rùa không tải nổi một phiên livestream 4K. Nhân viên thì ngơ ngác không nhận ra tôi là ai để sắp xếp đón tiếp VIP. Khuyên thật các bạn fan của tôi đừng phí tiền vào đây kẻo tụt đẳng cấp, tôi thà đặt vé bay thẳng sang châu Âu còn hơn ở lại thêm một phút nào! &rdquo;
                        </blockquote>
                        <p class="author"><cite>Anh Hoàng Thái Lê</cite></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script language="javascript">

        function addIndextoCart() {
            $.ajax({
                url: 'booking-phong-id=' + $('#select-phong').val() + '&date-start=' +$('#date-start').val() + '&date-end=' + $('#date-end').val(),
                type: 'GET',
            }).done(function(response) {

            })
        }

        function getValue() {
            var i = $('#date-start').val();
            alert(i)
        }

        function changeLoaiPhong(id) {
            $.ajax({
                url: 'ajax/loaiphong/' + id,
                type: 'GET',
            }).done(function(response) {
                $("#select-phong").empty();
                $("#select-phong").html(response);
            })
        }

    </script>
@endsection
