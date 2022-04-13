@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link rel="stylesheet" type="text/css" href=".{{asset('user/css/pages/page-blog.css')}}">
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Hakkımda</h2>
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
                                @php($auth = auth()->user())
                                <!-- Form -->
                                <form id="about-form" onsubmit="save();return false" class="mt-2">
                                    @csrf
                                    <input hidden name="_token" type="text"
                                           value="{{ csrf_token() }}"/>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-8">
                                            <div class="form-group">
                                                <label for="gender">Cinsiyet</label>
                                                <select required name="gender" id="gender" class="form-control" >
                                                    <option value="">Seçiniz</option>
                                                    <option value="male" {{$auth->about != null ? ($auth->about->gender == 'male' ? 'selected' : '') : '' }}>
                                                        Erkek
                                                    </option>
                                                    <option
                                                        value="female" {{$auth->about  != null ? ($auth->about->gender == 'female' ? 'selected' : '') : '' }}>
                                                        Kadın
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-8">
                                            <div class="form-group">
                                                <label for="">Doğum Tarihi</label>
                                                <input required value="{{$auth->about != null ? $auth->about->birth_date : ''}}" type="text"
                                                       class="form-control bg-white date-picker"
                                                       name="birth_date" {{old('birth_date')}} >
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-8">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Web Site</label>
                                                <input value="{{$auth->about  != null ? $auth->about->web : ''}}" required name="web" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-sm-8">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Şehir</label>
                                                <input  name="city" type="text" id="blog-edit-title"
                                                        value="{{$auth->about  != null ? $auth->about->city : ''}}" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-8">
                                            <div class="form-group">
                                                <label for="freelance">Freelance</label>
                                                <select name="freelance" id="freelance" class="form-control" >
                                                    <option value="1">Mevcut</option>
                                                    <option value="0">Mevcut Değil</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-8">
                                            <div class="form-group">
                                                <label for="level">Seviye</label>
                                                <select required name="level" id="level" class="form-control" >
                                                    <option {{$auth->about  != null ? ($auth->about->level == 'Junior' ? 'selected' : '') : '' }} value="Junior">Junior</option>
                                                    <option {{$auth->about  != null ? ($auth->about->level == 'Middle' ? 'selected' : '') : '' }} value="Middle">Middle</option>
                                                    <option {{$auth->about  != null ? ($auth->about->level == 'Senior' ? 'selected' : '') : '' }} value="Senior">Senior</option>
                                                    <option {{$auth->about  != null ? ($auth->about->level == 'Master' ? 'selected' : '') : '' }} value="Master">Master</option>
                                                </select>
                                            </div>
                                        </div>



                                        <div class="col-12 mb-2">
                                            <div class="border rounded p-2">
                                                <h4 class="mb-1">Hakkımda Görseli </h4>
                                                <div class="media flex-column flex-md-row">
                                                    <img src="{{$auth->about  != null ? asset('storage/about/'.$auth->about->image) : asset('user/images/images.jpg')}}"
                                                        id="blog-feature-image" class="rounded mr-2 mb-1 mb-md-0"
                                                        width="170" height="110" alt="Blog Featured Image"/>
                                                    <div class="media-body">
                                                        <small class="text-muted">Gerekli görüntü çözünürlüğü 800x400,
                                                            görüntü boyutu 10mb.</small>
                                                        <p class="my-50">
                                                            <a href="javascript:void(0);" id="blog-image-text">{{$auth->about ? $auth->about->image : 'C:\fakepath\blog.jpg'}}</a>
                                                        </p>
                                                        <div class="d-inline-block">
                                                            <div class="form-group mb-0">
                                                                <div class="custom-file">
                                                                    <input value="{{$auth->about  != null ? $auth->about->image : ''}}" name="image" type="file"
                                                                           class="custom-file-input" id="blogCustomFile"
                                                                           accept="image/*"/>
                                                                    <label class="custom-file-label"
                                                                           for="blogCustomFile">Görsel Seç</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-2">
                                            <div class="border rounded p-2">
                                                <h4 class="mb-1">Genel Sayılar </h4>
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="">Referanslar</label>
                                                            <input value="{{$auth->about  != null ? $auth->about->reference : ''}}" class="form-control" name="reference" type="number">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="">Alınan Ödüller</label>
                                                            <input value="{{$auth->about  != null ? $auth->about->awards : ''}}" class="form-control" name="awards" type="number">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="">Projeler</label>
                                                            <input value="{{$auth->about  != null ? $auth->about->project : ''}}" class="form-control" name="project" type="number">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label for="">Deneyim Yılı</label>
                                                            <input value="{{$auth->about  != null ? $auth->about->year : ''}}" class="form-control" name="year" type="number">
                                                        </div>
                                                    </div>
                                                </div>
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
                                                                <h4 class="card-title">Bilgi Seviyeleri</h4>
                                                            </div>
                                                            <div class="card-body">
                                                               <div class="invoice-repeater">
                                                                   <div data-repeater-list="skills">
                                                                       @if(isset($auth->about))
                                                                           @foreach(json_decode($auth->about->skills) as $skill)
                                                                               <div data-repeater-item>
                                                                                   <div class="row d-flex align-items-end">
                                                                                       <div class="col-md-4 col-12">
                                                                                           <div class="form-group">
                                                                                               <label for="itemname">Alan</label>
                                                                                               <input value="{{$skill->alan}}" name="alan" type="text" class="form-control" id="itemname" aria-describedby="itemname"
                                                                                                      placeholder="Html, çizim, ekonomi vs."/>
                                                                                           </div>
                                                                                       </div>

                                                                                       <div class="col-md-2 col-12">
                                                                                           <div class="form-group">
                                                                                               <label for="itemcost">Oran %</label>
                                                                                               <input value="{{$skill->range}}" name="range" type="number" class="form-control" id="itemrange" aria-describedby="itemcost"
                                                                                                      placeholder="32"/>
                                                                                           </div>
                                                                                       </div>

                                                                                       <div class="col-md-2 col-12 mb-50">
                                                                                           <div class="form-group">
                                                                                               <button
                                                                                                   class="btn btn-outline-danger btn-sm text-nowrap px-1"
                                                                                                   data-repeater-delete
                                                                                                   type="button">
                                                                                                   <i data-feather="x"
                                                                                                      class="mr-25"></i>
                                                                                                   <span>Sil</span>
                                                                                               </button>
                                                                                           </div>
                                                                                       </div>
                                                                                   </div>
                                                                               </div>
                                                                           @endforeach
                                                                       @else
                                                                           <div data-repeater-item>
                                                                               <div class="row d-flex align-items-end">
                                                                                   <div class="col-md-4 col-12">
                                                                                       <div class="form-group">
                                                                                           <label for="itemname">Alan</label>
                                                                                           <input name="alan" type="text" class="form-control" id="itemname" aria-describedby="itemname"
                                                                                                  placeholder="Html, ekonomi, çizim vs."/>
                                                                                       </div>
                                                                                   </div>

                                                                                   <div class="col-md-2 col-12">
                                                                                       <div class="form-group">
                                                                                           <label for="itemcost">Oran %</label>
                                                                                           <input name="range" type="number" class="form-control" id="itemrange" aria-describedby="itemcost"
                                                                                                  placeholder="32"/>
                                                                                       </div>
                                                                                   </div>

                                                                                   <div class="col-md-2 col-12 mb-50">
                                                                                       <div class="form-group">
                                                                                           <button
                                                                                               class="btn btn-outline-danger btn-sm text-nowrap px-1"
                                                                                               data-repeater-delete
                                                                                               type="button">
                                                                                               <i data-feather="x"
                                                                                                  class="mr-25"></i>
                                                                                               <span>Sil</span>
                                                                                           </button>
                                                                                       </div>
                                                                                   </div>
                                                                               </div>
                                                                           </div>
                                                                       @endif
                                                                   </div>
                                                                   <div class="row">
                                                                       <div class="col-12">
                                                                           <button
                                                                               class="btn btn-icon btn-gradient-primary"
                                                                               type="button" data-repeater-create>
                                                                               <i data-feather="plus"
                                                                                  class="mr-25"></i>
                                                                               <span>Yeni Ekle</span>
                                                                           </button>
                                                                       </div>
                                                                   </div>
                                                               </div>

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
                                                <button type="submit" class="btn btn-gradient-success mr-1">Kaydet</button>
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
            var bodyFormData = new FormData($('#about-form')[0]);
            axios({
                method: 'post',
                url: '{{route('user.about.save')}}',
                data: bodyFormData,
                config: {headers: {'Content-Type': 'multipart/form-data'}}
            }).then(res => {
                toastr.success('Hakkımda Bilgileriniz Başarıyla Kaydedildi')
                console.log(res)
            }).catch(err => {
                if (err.response.status == 400) {
                    toastr.warning(err.response.data)
                }
                console.log({error: err})
            })
        }
    </script>

    <script src="{{asset('user/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/forms/form-repeater.js')}}"></script>



    <script src="{{asset('user/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
@endsection
