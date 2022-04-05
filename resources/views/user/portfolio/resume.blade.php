@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link rel="stylesheet" type="text/css" href=".{{asset('user/css/pages/page-blog.css')}}">
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
    <link rel="stylesheet" href="{{asset('user/assets/toast/content/toastr.css')}}">
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Özgeçmiş</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Anasayfa</a>
                                </li>
                                <li class="breadcrumb-item active">İçerik
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-body">
            <!-- Blog Edit -->
            <div class="blog-edit-wrapper">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="media">
                                    <div class="avatar mr-75">
                                        <img src="{{\App\Helpers\UserHelper::profileImage()}}" width="38" height="38"
                                             alt="Avatar"/>
                                    </div>
                                    <div class="media-body">
                                        <h6 class="mb-25">{{auth()->user()->name.' '.auth()->user()->surname}}</h6>
                                        <p class="card-text">{{\Date\formatDate(auth()->user()->created_at)}}</p>
                                    </div>
                                </div>
                                <!-- Form -->
                                <form id="blog-form" onsubmit="save();return false" class="mt-2">
                                    @csrf
                                    <input hidden name="_token" type="text" value="{{ csrf_token() }}"/>

                                    <div class="row">

                                        <div class="col-md-12 col-sm-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Özgeçmiş</label>
                                                <textarea class="form-control" name="resume" id="" cols="30"
                                                          rows="10"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12 col-sm-12">
                                            <section class="form-control-repeater">
                                                <form action="#" class="invoice-repeater">
                                                    <div data-repeater-list="invoice">
                                                        <div data-repeater-item>

                                                        </div>
                                                    </div>
                                                </form>
                                            </section>
                                        </div>

                                        <div class="col-md-12 col-sm-12">
                                            <section class="form-control-repeater">
                                                <div class="row">
                                                    <!-- Invoice repeater -->
                                                    <div class="col-12">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h4 class="card-title">Eğitim</h4>
                                                            </div>
                                                            <div class="card-body">
                                                                <form action="#" class="invoice-repeater">
                                                                    <div data-repeater-list="education">
                                                                        <div data-repeater-item>
                                                                            <hr>
                                                                            <div class="row d-flex align-items-end">
                                                                                <div class="col-md-5 col-12">
                                                                                    <div class="form-group">
                                                                                        <label for="itemeducation">Aldığınız
                                                                                            Eğitim</label>
                                                                                        <input type="text"
                                                                                               class="form-control"
                                                                                               id="itemeducation"
                                                                                               aria-describedby="itemeducation"
                                                                                               placeholder="MASTER OF FINE ARTS & GRAPHIC DESIGN"/>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-3 col-12">
                                                                                    <div class="form-group">
                                                                                        <label for="itemedutime">Zaman
                                                                                            Aralığı</label>
                                                                                        <input type="text"
                                                                                               class="form-control"
                                                                                               id="itemedutime"
                                                                                               aria-describedby="itemedutime"
                                                                                               placeholder="2012-2022"/>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-2 col-12 mb-50">
                                                                                    <div class="form-group">
                                                                                        <button
                                                                                            class="btn btn-outline-danger text-nowrap px-1"
                                                                                            data-repeater-delete
                                                                                            type="button">
                                                                                            <i data-feather="x"
                                                                                               class="mr-25"></i>
                                                                                            <span>Sil</span>
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                            <!--altmaddeler-->
                                                                            <div data-repeater-list="maddeler">
                                                                                <div data-repeater-item>
                                                                                    <div class="row d-flex align-items-end">
                                                                                        <div class="col-md-8 col-12">
                                                                                            <div class="form-group">
                                                                                                <label for="madde">Açıklama Maddesi</label>
                                                                                                <input type="text" class="form-control" id="madde" aria-describedby="madde" placeholder="Developed numerous marketing programs (logos, brochures,infographics, presentations, and advertisements)."/>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="col-md-2 col-12 mb-50">
                                                                                            <div class="form-group">
                                                                                                <button class="btn btn-outline-warning text-nowrap px-1" data-repeater-delete type="button">
                                                                                                    <i data-feather="x" class="mr-25"></i>
                                                                                                    <span>Sil</span>
                                                                                                </button>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-2 col-12 mb-50">
                                                                                            <div class="form-group">
                                                                                                <button class="btn btn-icon  btn-gradient-success" type="button" data-repeater-create>
                                                                                                    <i data-feather="plus" class="mr-25"></i>
                                                                                                    <span>Yeni Ekle</span>
                                                                                                </button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>

                                                                                </div>
                                                                            </div>
                                                                            <!--/altmaddeler-->
                                                                        </div>
                                                                    </div>
                                                                    <hr>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <button class="btn btn-icon btn-primary"
                                                                                    type="button" data-repeater-create>
                                                                                <i data-feather="plus"
                                                                                   class="mr-25"></i>
                                                                                <span>Yeni Ekle</span>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- /Invoice repeater -->
                                                </div>
                                            </section>
                                        </div>

                                        <div class="col-md-12 col-sm-12">
                                            <section class="form-control-repeater">
                                                <div class="row">
                                                    <!-- Invoice repeater -->
                                                    <div class="col-12">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h4 class="card-title">İş Deneyimleriniz</h4>
                                                            </div>
                                                            <div class="card-body">
                                                                <form action="#" class="invoice-repeater">
                                                                    <div data-repeater-list="job">
                                                                        <div data-repeater-item>
                                                                            <div class="row d-flex align-items-end">
                                                                                <div class="col-md-4 col-12">
                                                                                    <div class="form-group">
                                                                                        <label for="itemname">Alan</label>
                                                                                        <input type="text"
                                                                                               class="form-control"
                                                                                               id="itemname"
                                                                                               aria-describedby="itemalan"
                                                                                               placeholder="SENIOR GRAPHIC DESIGN SPECIALIST"/>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-2 col-12">
                                                                                    <div class="form-group">
                                                                                        <label for="itemquantity">Zaman
                                                                                            Aralığı</label>
                                                                                        <input type="text"
                                                                                               class="form-control"
                                                                                               id="itemquantity"
                                                                                               aria-describedby="itemtime"
                                                                                               placeholder="2012-2022"/>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="col-md-2 col-12 mb-50">
                                                                                    <div class="form-group">
                                                                                        <button
                                                                                            class="btn btn-outline-danger text-nowrap px-1"
                                                                                            data-repeater-delete
                                                                                            type="button">
                                                                                            <i data-feather="x"
                                                                                               class="mr-25"></i>
                                                                                            <span>Sil</span>
                                                                                        </button>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <hr/>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <button class="btn btn-icon btn-primary"
                                                                                    type="button" data-repeater-create>
                                                                                <i data-feather="plus"
                                                                                   class="mr-25"></i>
                                                                                <span>Yeni Ekle</span>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- /Invoice repeater -->
                                                </div>
                                            </section>
                                        </div>

                                        <div class="col-12 mt-50">
                                            <hr>
                                            <div class="form-group">
                                                <button type="submit" class="btn btn-primary mr-1">Kaydet</button>
                                                <button type="reset" class="btn btn-outline-secondary">Temizle</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!--/ Form -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ Blog Edit -->

        </div>
    </div>
@endsection



@section('page-script')

    <script>
        function save() {
            var bodyFormData = new FormData($('#blog-form')[0]);
            axios({
                method: 'post',
                url: '{{route('blog.store')}}',
                data: bodyFormData,
                config: {headers: {'Content-Type': 'multipart/form-data'}}
            }).then(res => {
                toastr.success('Bloğunuz Başarıyla Kaydedildi')

                setTimeout(() => {
                    location.href = '{{route('blogs')}}';
                }, 1500)
                console.log(res)
            }).catch(err => {
                if (err.response.status == 400) {
                    toastr.warning(err.response.data)
                }
                console.log({error: err})
            })
        }
    </script>
    <script src="{{asset('user/vendors/js/vendors.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/forms/form-repeater.js')}}"></script>



    <script src="{{asset('user/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
@endsection
