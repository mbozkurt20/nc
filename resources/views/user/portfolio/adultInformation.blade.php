@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href=".{{asset('user/css/pages/page-blog.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('user/vendors/css/forms/select/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('user/assets/toast/content/toastr.css')}}">
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Diğer Bilgiler</h2>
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
                                        <h6 class="mb-25">{{auth()->user()->full_name}}</h6>
                                        <p class="card-text">{{\Date\formatDate(auth()->user()->created_at)}}</p>
                                    </div>
                                </div>
                                <!-- Form -->
                                @php($auth = auth()->user())
                                <form id="blog-form" onsubmit="save();return false" class="mt-2">
                                    @csrf
                                    <input hidden name="_token" type="text"
                                           value="{{ csrf_token() }}"/>
                                    <div class="row">
                                        <div class="col-md-12 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Kendini tanımlayacak bir cümle</label>
                                                <input value="{{$auth->adult ? $auth->adult->me : ''}}" required name="me" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-slug">Alanların & Yeteneklerin (ui-ux designer, software engineer, web developer)</label>
                                                <select name="skills[]" multiple class="dynamic-option-create-createTag" style="width: 100%;">
                                                    @if($auth->adult)
                                                        @foreach(json_decode($auth->adult->skills) as $skill)
                                                            <option selected value="{{$skill}}">{{$skill}}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-2">
                                            <div class="border rounded p-2">
                                                <h4 class="mb-1">Karşılama Görseli</h4>
                                                <div class="media flex-column flex-md-row">
                                                    <img src="{{$auth->adult ? asset('storage/adultInformation/'.$auth->adult->background) :  asset('user/images/pages/d3464a4351fdf340ccb6bb37c281381a.gif')}}"
                                                         id="blog-feature-image" class="rounded mr-2 mb-1 mb-md-0"
                                                         width="170" height="110" alt="Blog Featured Image"/>
                                                    <div class="media-body">
                                                        <small class="text-muted">Gerekli görüntü çözünürlüğü 992x600,
                                                            görüntü boyutu 10mb.</small>
                                                        <p class="my-50">
                                                            <a href="javascript:void(0);" id="blog-image-text">C:\fakepath\welcome.jpg</a>
                                                        </p>
                                                        <div class="d-inline-block">
                                                            <div class="form-group mb-0">
                                                                <div class="custom-file">
                                                                    <input value="{{$auth->adult ? $auth->adult->background : ''}}" name="background" type="file"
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

                                        <div class="col-12">
                                            <div class="form-group mb-2">
                                                <label>Lokasyonunuzun haritada gösterilmesini isterseniz</label><br>
                                                <small class="alert alert-primary"><a class="text-success" target="_blank" href="https://embedgooglemaps.com/tr/">Map</a> adresine giderek iframe src kodunu bu alana eklemelisiniz.</small>
                                                <input value="{{$auth->adult ? $auth->adult->map : ''}}" class="form-control" name="map" type="text">
                                            </div>
                                        </div>

                                        <div class="card-header">
                                            <h4 class="card-title">Tanımlama Yazıları (Opsiyonel) </h4>
                                            <small class="alert-primary">&nbsp;Alanları kendince tanımlayacak özet bir cümle</small>
                                        </div>

                                        <div class="col-md-12 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Hakkında  </label>
                                                <input value="{{$auth->adult ? $auth->adult->about : ''}}" placeholder="Lorem ipsum dolor sit amet consectetur adipisicing elit." required name="about" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Özgeçmiş </label>
                                                <input value="{{$auth->adult ? $auth->adult->resume : ''}}" placeholder="Lorem ipsum dolor sit amet consectetur adipisicing elit." required name="resume" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Bloglar  </label>
                                                <input value="{{$auth->adult ? $auth->adult->blog : ''}}" placeholder="Ör. Ben sosyal hayatımı yansıtan bloglar paylaşmayı severim." required name="blog" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Yetenekler </label>
                                                <input value="{{$auth->adult ? $auth->adult->service : ''}}" placeholder="Lorem ipsum dolor sit amet consectetur adipisicing elit." required name="service" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">İletişim  </label>
                                                <input value="{{$auth->adult ? $auth->adult->contact : ''}}" placeholder="Bu iletişim bilgilerim ile bana herzaman ulaşabilirsiniz" required name="contact" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Portföy</label>
                                                <input value="{{$auth->adult ? $auth->adult->portfolio : ''}}" placeholder="Lorem ipsum dolor sit amet consectetur adipisicing elit." required name="portfolio" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>

                                        <div class="col-12 mt-50">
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
    <script src="{{asset('user/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/editors/quill/katex.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/editors/quill/highlight.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/pages/page-blog-edit.js')}}"></script>

    <script>
        $(document).ready(function () {
            $("select.dynamic-option-create-createTag").select2({
                tags: true,
                multiple: true,
                createTag: (params) => {
                    return {
                        id: params.term,
                        text: params.term,
                    };
                }
            });
        })
    </script>

    <script>
        function save() {
            var bodyFormData = new FormData($('#blog-form')[0]);
            axios({
                method: 'post',
                url: '{{route('user.adultInformation.save')}}',
                data: bodyFormData,
                config: {headers: {'Content-Type': 'multipart/form-data'}}
            }).then(res => {
                toastr.success('Bilgiler Başarıyla Kaydedildi')
                console.log(res)
            }).catch(err => {
                if (err.response.status == 400) {
                    toastr.warning(err.response.data)
                }
                if (err.response.status == 500) {
                    toastr.error('Sistemsel Bir Hata Meydana Geldi')
                }
                console.log({error: err})
            })
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#summernote').summernote();
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js">

@endsection
