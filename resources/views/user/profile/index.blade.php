@extends('user/layouts/contentLayoutMaster')
@section('title', 'Profilim')

@section('vendor-style')
    <link rel="stylesheet" type="text/css" href="{{asset('user/css/pages/page-profile.css')}}">
@endsection
@section('content')
    <div class="content-body">
        <div id="user-profile">
            <!-- profile header -->
            <div class="row">
                <div class="col-12">
                    <div class="card profile-header mb-2">
                        <!-- profile cover photo -->
                        <img class="card-img-top" src="{{asset('user/images/profile/user-uploads/timeline.jpg')}}" alt="User Profile Image" />
                        <!--/ profile cover photo -->

                        <div class="position-relative">
                            <!-- profile picture -->
                            <div class="profile-img-container d-flex align-items-center">
                                <div class="profile-img">
                                    <img src="{{\App\Helpers\UserHelper::profileImage()}}" class="rounded img-fluid" alt="Card image" />
                                </div>
                                <!-- profile title -->
                                <div class="profile-title ml-3">
                                    <h2 class="text-white">{{auth()->user()->full_name}}</h2>
                                    <p class="text-white">{{auth()->user()->job }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- tabs pill -->
                        <div class="profile-header-nav">
                            <!-- navbar -->
                            <nav class="navbar navbar-expand-md navbar-light justify-content-end justify-content-md-between w-100">
                                <button class="btn btn-icon navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                    <i data-feather="align-justify" class="font-medium-5"></i>
                                </button>

                                <!-- collapse  -->
                                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                    <div class="profile-tabs d-flex justify-content-between flex-wrap mt-1 mt-md-0">
                                        <ul class="nav nav-pills mb-0">
                                                <li></li>
                                                <li></li>
                                                <li></li>
                                        </ul>
                                        <!-- edit button -->
                                        <a target="_blank" href="{{route('profile.edit.page')}}" class="btn btn-primary">
                                            <i data-feather="edit" class="d-block d-md-none"></i>
                                            <span class="font-weight-bold d-none d-md-block">Profil Düzenle</span>
                                        </a>
                                    </div>
                                </div>
                                <!--/ collapse  -->
                            </nav>
                            <!--/ navbar -->
                        </div>
                    </div>
                </div>
            </div>
            <!--/ profile header -->

            <!-- profile info section -->
            <section id="profile-info">
                <div class="row">
                    <!-- left profile info section -->
                    <div class="col-lg-3 col-12 order-2 order-lg-1">
                        <!-- about -->
                        @php($auth = auth()->user())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-75">Bilgilerim</h5>
                                <p class="card-text">{{$auth->full_name}}</p>
                                <p class="card-text">{{$auth->phone}}</p>
                                <p class="card-text">{{$auth->birth_data}}</p>
                                <div class="mt-2">
                                    <h5 class="mb-75">Katılma Tarihi:</h5>
                                    <p class="card-text">{{date('d-m-Y H:i',strtotime($auth->created_at))}}</p>
                                </div>
                                <div class="mt-2">
                                    <h5 class="mb-75">Lokasyon:</h5>
                                    <p class="card-text">{{$auth->userDetail->regionName}} / {{$auth->userDetail->country}} </p>
                                </div>
                                <div class="mt-2">
                                    <h5 class="mb-75">Email:</h5>
                                    <small class="card-text"><a target="_blank" href="mailto:{{$auth->email}}">{{$auth->email}}</a></small>
                                </div>

                            </div>
                        </div>
                        <!--/ about -->
                    </div>
                    <!--/ left profile info section -->

                    <!-- center profile info section -->
                    <div class="col-lg-6 col-12 order-1 order-lg-2">
                        <!-- post 1 -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-start align-items-center mb-1">
                                    <!-- avatar -->
                                    <div class="avatar mr-1">
                                        <img src="{{\App\Helpers\UserHelper::profileImage()}}" alt="avatar img" height="50" width="50" />
                                    </div>
                                    <!--/ avatar -->
                                    <div class="profile-user-info">
                                        <h6 class="mb-0">Hakkımda</h6>
                                        <small class="text-muted"></small>
                                    </div>
                                </div>
                                <p class="card-text">
                                    {{$auth->userDetail->about != null ? $auth->userDetail->about : 'İçerik Bulunmuyor'}}
                                </p>
                                <!-- post img -->

                            </div>
                        </div>
                    </div>
                    <!--/ center profile info section -->

                    <!-- right profile info section -->
                    <div class="col-lg-3 col-12 order-3">
                        <!-- latest profile pictures -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-0">Sosyal Medya</h5>
                                <div class="mt-2">
                                    <h5 class="mb-50">Instagram:</h5>
                                    <p class="card-text mb-0"><a target="_blank" class="btn btn-gradient-{{$auth->userDetail->instagram != null ? 'success' : 'danger'}} btn-sm" href="{{$auth->userDetail->instagram}}"><i class="fa fa-{{$auth->userDetail->instagram != null ? 'check-circle' : 'circle-exclamation'}}"></i> Instagram</a></p>
                                </div>
                                <div class="mt-2">
                                    <h5 class="mb-50 ">Twitter:</h5>
                                    <p class="card-text mb-0"><a target="_blank" class="btn btn-gradient-{{$auth->userDetail->twitter != null ? 'primary fa fa-check-circle' : 'danger'}} btn-sm"  href="{{$auth->userDetail->twitter}}"><i class="fa fa-{{$auth->userDetail->twitter != null ? 'check-circle' : 'circle-exclamation'}}"></i> Twitter</a></p>
                                </div>
                                <div class="mt-2">
                                    <h5 class="mb-50">Linkedln:</h5>
                                    <p class="card-text mb-0"><a target="_blank" class="btn btn-gradient-{{$auth->userDetail->linkedin != null ? 'primary fa fa-check-circle' : 'danger'}} btn-sm" href="{{$auth->userDetail->linkedin}}"><i class="fa fa-{{$auth->userDetail->linkedin != null ? 'check-circle' : 'circle-exclamation'}}"></i> Linkedln </a></p>
                                </div>
                                <div class="mt-2">
                                    <h5 class="mb-50">Facebook:</h5>
                                    <p class="card-text mb-0"><a target="_blank" class="btn btn-gradient-{{$auth->userDetail->facebook != null ? 'primary fa fa-check-circle' : 'danger'}} btn-sm" href="{{$auth->userDetail->facebook}}"><i class="fa fa-{{$auth->userDetail->facebook != null ? 'check-circle' : 'circle-exclamation'}}"></i> Facebook</a></p>
                                </div>
                                <div class="mt-2">
                                    <h5 class="mb-50">Medium:</h5>
                                    <p class="card-text mb-0"><a target="_blank" class="btn btn-gradient-{{$auth->userDetail->medium != null ? 'primary fa fa-check-circle' : 'danger'}} btn-sm" href="{{$auth->userDetail->medium}}"><i class="fa fa-{{$auth->userDetail->medium != null ? 'check-circle' : 'circle-exclamation'}}"></i> Medium</a></p>
                                </div>
                            </div>
                        </div>
                        <!--/ latest profile pictures -->
                    </div>
                    <!--/ right profile info section -->
                </div>
            </section>
            <!--/ profile info section -->
        </div>

    </div>
@endsection

