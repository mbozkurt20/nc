@extends('user/layouts/contentLayoutMaster')
@section('title', 'Profilimi Düzenle')
@section('page-style')
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection

@section('content')
    <div class="content-body">
        <section id="page-account-settings">
            <div class="row">
                <!-- left menu section -->
                <div class="col-md-3 mb-2 mb-md-0">
                    <ul class="nav nav-pills flex-column nav-left">
                        <!-- general -->
                        <li class="nav-item">
                            <a class="nav-link active" id="account-pill-general" data-toggle="pill"
                               href="#account-vertical-general" aria-expanded="true">
                                <i data-feather="user" class="font-medium-3 mr-1"></i>
                                <span class="font-weight-bold">Hesap Bilgileri</span>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link" id="account-pill-general-sosyal" data-toggle="pill"
                               href="#personel-data-vertical-general-sosyal" aria-expanded="true">
                                <i data-feather="globe" class="font-medium-3 mr-1"></i>
                                <span class="font-weight-bold">Sosyal Medya</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="account-pill-password" data-toggle="pill"
                               href="#account-vertical-password" aria-expanded="false">
                                <i data-feather="lock" class="font-medium-3 mr-1"></i>
                                <span class="font-weight-bold">Parola Değiştir</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"
                               href="{{route('profile.index')}}" aria-expanded="false">
                                <i data-feather="arrow-right" class="font-medium-3 mr-1"></i>
                                <span class="font-weight-bold">Profilime Git</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <!--/ left menu section -->

                <!-- right content section -->
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- general tab -->
                                <div role="tabpanel" class="tab-pane active" id="account-vertical-general"
                                     aria-labelledby="account-pill-general" aria-expanded="true">
                                    <!-- header media -->
                                    <div class="media">
                                        <a href="javascript:void(0);" class="mr-25">
                                            <img src="{{\App\Helpers\UserHelper::profileImage()}}"
                                                 id="account-upload-img "
                                                 class="rounded mr-50 profile-img" alt="profile image"
                                                 height="80" width="80"/>
                                        </a>
                                        <!-- upload and reset button -->
                                        <div class="media-body mt-75 ml-1">
                                            <form data-link="{{route('profile.update',Auth::id())}}"
                                                  onsubmit="return false" id="profile-img-update"
                                                  enctype="multipart/form-data" class="d-inline">
                                                @method('put')
                                                <input type="hidden" name="reqType" value="profile-image-update">
                                                <label for="account-upload" class="btn btn-sm btn-primary mb-75 mr-75">Yükle</label>
                                                <input type="file" name="photo" id="account-upload" hidden
                                                       accept="image/*"
                                                       onchange="$.ajaxUpdate('#profile-img-update',1,0)"/>
                                            </form>
                                            <form data-link="{{route('profile.update',Auth::id())}}"
                                                  onsubmit="return false" class="d-inline profile-image-reset">
                                                @method('put')
                                                <input type="hidden" name="reqType" value="profile-image-reset">
                                                <button class="btn btn-sm btn-outline-danger mb-75"
                                                        onclick="$.ajaxUpdate('.profile-image-reset',1,0)">Resmi Kaldır
                                                </button>

                                            </form>
                                            <p>İzin verilen dosya tipleri; JPG, GIF or PNG. </p>
                                        </div>
                                        <!--/ upload and reset button -->
                                    </div>
                                    <!--/ header media -->

                                    <!-- form -->
                                    <form data-link="{{route('profile.update',Auth::id())}}" class="validate-form mt-2"
                                          onsubmit="return false" id="account-update">
                                        @method('put')
                                        <input type="hidden" name="reqType" value="account-update">

                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-fullname">Ad Soyad</label>
                                                    <input type="text" class="form-control" required
                                                           id="account-fullname" name="full_name" placeholder="Ad Soyad"
                                                           value="{{Auth::user()->full_name}}"/>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-e-mail">E-mail</label>
                                                    <input disabled type="email" class="form-control" required
                                                           id="account-e-mail" name="email" placeholder="Email"
                                                           value="{{Auth::user()->email}}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-phone">Telefon</label>
                                                    <input type="number" class="form-control" id="account-phone"
                                                           name="phone" placeholder="Telefon Numaranız"
                                                           value="{{Auth::user()->phone}}"/>
                                                </div>
                                            </div>

                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-phone">Yazılım Alanınız</label>
                                                    <select class="form-control" id="account-job" name="job" id="">
                                                        @foreach($jobs as $job)
                                                            @if($job->name == Auth::user()->job)
                                                                <option selected
                                                                        value="{{$job->name}}">{{$job->name}}</option>
                                                            @else
                                                                <option value="{{$job->name}}">{{$job->name}}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-location">Lokasyon</label>
                                                    <select class="form-control" id="account-job" name="location" id="">
                                                        @foreach(\font\cities() as $city)
                                                            @if($city == auth()->user()->city)
                                                                <option selected value="{{$city}}">{{$city}}</option>
                                                            @else
                                                                <option value="{{$city}}">{{$city}}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary mt-2 mr-1"
                                                        onclick="$.ajaxUpdate('#account-update',0)">Güncelle
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <!--/ form -->
                                </div>
                                <!--/ general tab -->


                                <div role="tabpanel" class="tab-pane" id="personel-data-vertical-general-sosyal"
                                     aria-labelledby="account-pill-general-sosyal" aria-expanded="true">
                                    <!-- form -->
                                    <form data-link="{{route('profile.update',Auth::id())}}" class="validate-form mt-2"
                                          onsubmit="return false" id="personel-data-sosyal">
                                        @method('put')
                                        <input type="hidden" name="reqType" value="personel-data-sosyal">
                                        <div class="row">
                                            <div class="col-md-6 col-sm-8">
                                                <div class="form-group">
                                                    <label for="instagram-input">Instagram</label>
                                                    <div class="input-group input-group-merge">
                                                        <div class="input-group-prepend">
                                                        <span class="input-group-text" id="basic-addon5">
                                                            <i class="fa fa-instagram font-medium-2"></i>
                                                        </span>
                                                        </div>
                                                        <input id="instagram-input" name="instagram"
                                                               {{old('instagram')}} type="url" class="form-control"
                                                               value="{{isset(auth()->user()->userDetail->instagram) ? auth()->user()->userDetail->instagram : '' }}"
                                                               placeholder="https://www.instagram.com/"
                                                               aria-describedby="basic-addon5"/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-8">
                                                <label for="twitter-input">Twitter</label>
                                                <div class="input-group input-group-merge">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="basic-addon3">
                                                            <i class="fa fa-twitter font-medium-2"></i>
                                                        </span>
                                                    </div>
                                                    <input name="twitter" {{old('twitter')}} id="twitter-input"
                                                           type="url" class="form-control"
                                                           value="{{isset(auth()->user()->userDetail->twitter) ? auth()->user()->userDetail->twitter : ''}}"
                                                           placeholder="https://www.twitter.com/"
                                                           aria-describedby="basic-addon3"/>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-8">
                                                <label for="facebook-input">Facebook</label>
                                                <div class="input-group input-group-merge">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="basic-addon4">
                                                            <i class="fa fa-facebook font-medium-2"></i>
                                                        </span>
                                                    </div>
                                                    <input id="facebook-input" name="facebook"
                                                           {{old('facebook')}} type="url" class="form-control"
                                                           value="{{isset(auth()->user()->userDetail->facebook) ? auth()->user()->userDetail->facebook : ''}}"
                                                           placeholder="https://www.facebook.com/"
                                                           aria-describedby="basic-addon4"/>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-8">
                                                <div class="form-group">
                                                    <label for="linkedin-input">Linkedin</label>
                                                    <div class="input-group input-group-merge">
                                                        <div class="input-group-prepend">
                                                        <span class="input-group-text" id="basic-addon3">
                                                            <i class="fa fa-linkedin font-medium-2"></i>
                                                        </span>
                                                        </div>
                                                        <input name="linkedin" {{old('linkedin')}} id="linkedin-input"
                                                               type="url" class="form-control"
                                                               value="{{isset(auth()->user()->userDetail->linkedin) ? auth()->user()->userDetail->linkedin : ''}}"
                                                               placeholder="https://www.twitter.com/"
                                                               aria-describedby="basic-addon3"/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-8">
                                                <label for="Medium-input">Medium</label>
                                                <div class="input-group input-group-merge">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="basic-addon4">
                                                            <i class="fa fa-medium font-medium-2"></i>
                                                        </span>
                                                    </div>
                                                    <input id="Medium-input" name="medium" {{old('medium')}} type="url"
                                                           class="form-control"
                                                           value="{{isset(auth()->user()->userDetail->medium) ? auth()->user()->userDetail->medium : ''}}"
                                                           placeholder="https://www.medium.com/"
                                                           aria-describedby="basic-addon4"/>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-8">
                                                <label for="Github-input">Github</label>
                                                <div class="input-group input-group-merge">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="basic-addon4">
                                                            <i class="fa fa-github font-medium-2"></i>
                                                        </span>
                                                    </div>
                                                    <input id="Github-input" name="github" {{old('github')}} type="url"
                                                           class="form-control"
                                                           value="{{isset(auth()->user()->userDetail->github) ? auth()->user()->userDetail->github : ''}}"
                                                           placeholder="https://www.github.com/"
                                                           aria-describedby="basic-addon4"/>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary mr-1 mt-1"
                                                        onclick="$.ajaxUpdate('#personel-data-sosyal',0)">Güncelle
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <!--/ form -->
                                </div>
                                <!-- change password -->
                                <div class="tab-pane fade" id="account-vertical-password" role="tabpanel"
                                     aria-labelledby="account-pill-password" aria-expanded="false">
                                    <!-- form -->
                                    <form id="password-update" method="post"
                                          data-link="{{route('profile.update',Auth::id())}}" onsubmit="return false;"
                                          class="validate-form">
                                        @method('put')
                                        <input type="hidden" name="reqType" value="password-update">

                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-old-password">Şuanki Parola</label>
                                                    <div class="input-group form-password-toggle input-group-merge">
                                                        <input type="password" class="form-control"
                                                               id="account-old-password" name="password"
                                                               placeholder="Eski Parola"/>
                                                        <div class="input-group-append">
                                                            <div class="input-group-text cursor-pointer">
                                                                <i data-feather="eye"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-new-password">Yeni Parola </label>
                                                    <div class="input-group form-password-toggle input-group-merge">
                                                        <input type="password" id="account-new-password"
                                                               name="new-password" class="form-control"
                                                               placeholder="Yeni Parola "/>
                                                        <div class="input-group-append">
                                                            <div class="input-group-text cursor-pointer">
                                                                <i data-feather="eye"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6">
                                                <div class="form-group">
                                                    <label for="account-retype-new-password">Yeni Parola Tekrar</label>
                                                    <div class="input-group form-password-toggle input-group-merge">
                                                        <input type="password" class="form-control"
                                                               id="account-retype-new-password"
                                                               name="new-password_confirmation"
                                                               placeholder="Yeni Parola Tekrar"/>
                                                        <div class="input-group-append">
                                                            <div class="input-group-text cursor-pointer"><i
                                                                    data-feather="eye"></i></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary mr-1 mt-1"
                                                        onclick="$.ajaxUpdate('#password-update',0)">Güncelle
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <!--/ form -->
                                </div>
                                <!--/ change password -->


                            </div>
                        </div>
                    </div>
                </div>
                <!--/ right content section -->
            </div>
        </section>
        <!-- / account setting page -->

    </div>
    <script>
        function social() {
            axios({
                method: 'post',
                url: '{{route('social.media')}}',
                data: $('#social-form').serialize()
            }).then(res => {
                toastr.success('Sosyal Medyanız Başarıyla Güncellendi');
                console.log(res)
            }).catch(err => {
                if (err.response.status == 500) {
                    toastr.error('Bir Hata Meydana Geldi')
                    console.log({error: err})
                }


            })
        }
    </script>
@endsection

@section('vendor-script')
    <script src="{{asset('user/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>

@endsection
