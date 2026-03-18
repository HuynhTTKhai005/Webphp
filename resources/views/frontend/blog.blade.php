@extends('layouts.sincay')

@section('title', 'Bài viết - Sincay')

@section('content')
    <div id="blog-save-config" data-save-url="{{ route('blog.save') }}"></div>
    <section class="titles text-center text-white"
        style="background: url({{ asset('assets/images/bgintro.png') }}) center/cover no-repeat; min-height: 360px;">
        <div class="container">
            <h2 class="tit">Bài viết Sincay</h2>
        </div>
    </section>

    <section class="section-mainmenu p-t-110 p-b-70  ">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 order-lg-2">


                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3">Sincay hôm nay</h5>
                            <p class="text-muted mb-3">
                                Mở cửa mới ngày 9:00 - 22:00. Đặt món nhanh qua menu online hoặc ghé quán để thưởng thức
                                nóng
                                hổi.
                            </p>
                            <a href="{{ route('menu') }}" class="btn btn-outline-danger w-100">Xem thực đơn</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 order-lg-1">
                    <article class="card border-0 shadow-sm mb-4">
                        <div class="row g-0">
                            <div class="col-md-5">
                                <img src="{{ asset('assets/images/intro_1.png') }}" class="img-fluid w-100 h-100"
                                    style="object-fit: cover;" alt="Mì cay Sincay">
                            </div>
                            <div class="col-md-7">
                                <div class="card-body p-4">
                                    <span class="badge bg-danger mb-3">Bài nổi bật</span>
                                    <h3 class="mb-3">Mì cay chuẩn vị Hàn, điều gì làm nên sự khác biệt?</h3>
                                    <p class="text-muted mb-3">
                                        Tại Sincay, nước dùng được nấu nhiều giờ từ xương và rau củ, kết hợp 7 cấp độ cay để
                                        phù hợp mới khẩu vị. Đây là bí quyết giữ vị đậm, thơm và hậu vị ngọt tự nhiên.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="card border-0 shadow-sm mb-3">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="{{ asset('assets/images/intro_2.jpg') }}" class="img-fluid w-100 h-100"
                                    style="object-fit: cover;" alt="Topping mì cay">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="mb-2">5 loại topping được gọi nhiều nhất</h5>
                                    <p class="text-muted mb-2">Bò Mỹ, xúc xích, nấm kim châm, phô mai và tôm là combo được
                                        khách hàng chọn nhiều nhất.</p>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="card border-0 shadow-sm mb-3">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="{{ asset('assets/images/intro_3.png') }}" class="img-fluid w-100 h-100"
                                    style="object-fit: cover;" alt="Không gian quán">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="mb-2">Không gian quán cho nhóm bạn cuối tuần</h5>
                                    <p class="text-muted mb-2">Thiết kế ấm cúng, bàn nhóm rộng rãi và khu vực riêng tư giúp
                                        bạn thoải mãi từ họp.</p>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="card border-0 shadow-sm mb-3">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="{{ asset('assets/images/intro_4.jpg') }}" class="img-fluid w-100 h-100"
                                    style="object-fit: cover;" alt="Mức cay">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="mb-2">Chọn cấp độ cay sao cho hợp khẩu vị</h5>
                                    <p class="text-muted mb-2">Người mới nên bắt đầu từ cấp 1-2, còn tín đồ cay có thể thử
                                        cấp
                                        5 trở lên để cảm nhận trọn vị.</p>
                                </div>
                            </div>
                        </div>
                    </article>

                    <article class="card border-0 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="{{ asset('assets/images/intro_1.png') }}" class="img-fluid w-100 h-100"
                                    style="object-fit: cover;" alt="Khuyến mãi">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="mb-2">Ưu đãi theo khung giờ tại Sincay</h5>
                                    <p class="text-muted mb-2">Khung giờ trưa và đầu tuần thường có combo tiết kiệm, phù hợp
                                        cho học sinh sinh viên.</p>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection
