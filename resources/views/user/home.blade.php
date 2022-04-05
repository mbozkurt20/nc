@extends('user/layouts/contentLayoutMaster')
@section('title', 'Panelim')

@section('page-style')

@endsection

@section('content')

    <!-- Dashboard Ecommerce Starts -->
    <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <!-- Dashboard Analytics Start -->
            <section id="dashboard-analytics">
                <div class="row match-height">
                    <!-- Greetings Card starts -->
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="card card-congratulations">
                            <div class="card-body text-center">
                                <img src="{{asset('user/images/elements/decore-left.png')}}" class="congratulations-img-left" alt="card-img-left" />
                                <img src="{{asset('user/images/elements/decore-right.png')}}" class="congratulations-img-right" alt="card-img-right" />
                                <div class="avatar avatar-xl bg-primary shadow">
                                    <div class="avatar-content">
                                        <i data-feather="award" class="font-large-1"></i>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <h1 class="mb-1 text-white">Sn. {{strtoupper(auth()->user()->full_name)}}</h1>
                                    <p class="card-text m-auto w-75">
                                        <strong class="text-warning">Ben Kim Miyim'e Hoşgeldiniz.</strong><br>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Greetings Card ends -->

                    <!-- Subscribers Chart Card starts -->
                    <div class="col-lg-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-header flex-column align-items-start pb-0">
                                <div class="avatar bg-light-primary p-50 m-0">
                                    <div class="avatar-content">
                                        <i data-feather="users" class="font-medium-5"></i>
                                    </div>
                                </div>
                                <h2 class="font-weight-bolder mt-1"></h2>
                                <p class="card-text">Yazılımcılar</p>
                            </div>
                            <div id="gained-chart"></div>
                        </div>
                    </div>
                    <!-- Subscribers Chart Card ends -->

                    <!-- Orders Chart Card starts -->
                    <div class="col-lg-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-header flex-column align-items-start pb-0">
                                <div class="avatar bg-light-warning p-50 m-0">
                                    <div class="avatar-content">
                                        <i data-feather="pen-tool" class="font-medium-5"></i>
                                    </div>
                                </div>
                                <h2 class="font-weight-bolder mt-1"></h2>
                                <p class="card-text">Toplam İçerik Paylaşımınız</p>
                            </div>
                            <div id="order-chart"></div>
                        </div>
                    </div>
                    <!-- Orders Chart Card ends -->
                </div>
            </section>
            <!-- Dashboard Analytics end -->

        </div>
    </div>
    <!-- Dashboard Ecommerce ends -->
@endsection


@section('page-script')
    <script src="{{asset('user/js/scripts/pages/dashboard-analytics.js')}}"></script>
    <script src="{{asset('user/vendors/js/charts/apexcharts.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/extensions/moment.min.js')}}"></script>
@endsection
