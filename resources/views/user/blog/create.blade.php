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
                        <h2 class="content-header-title float-left mb-0">Blog Oluştur</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Anasayfa</a>
                                </li>
                                <li class="breadcrumb-item active">Blog Ekle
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
                                    <input hidden name="_token" type="text"
                                                       value="{{ csrf_token() }}"/>
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Başlık</label>
                                                <input required name="title" type="text" id="blog-edit-title"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-slug">Etiketler (kendi etiketiniz yazıp ekleyebilirsiniz)</label>
                                                <select  name="tags[]" class="dynamic-option-create-createTag" style="width: 100%;">

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-status">Durum</label>
                                                <select required name="status" class="form-control" id="blog-edit-status">
                                                    <option value="1">Yayınlanan</option>
                                                    <option value="2">Bekliyor</option>
                                                    <option value="3">Taslak</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-2">
                                            <div class="border rounded p-2">
                                                <h4 class="mb-1">İçerik Görselleri</h4>
                                                <div class="media flex-column flex-md-row">
                                                    <img src="{{asset('user/images/pages/d3464a4351fdf340ccb6bb37c281381a.gif')}}"
                                                         id="blog-feature-image" class="rounded mr-2 mb-1 mb-md-0"
                                                         width="170" height="110" alt="Blog Featured Image"/>
                                                    <div class="media-body">
                                                        <small class="text-muted">Gerekli görüntü çözünürlüğü 800x400,
                                                            görüntü boyutu 10mb.</small>
                                                        <p class="my-50">
                                                            <a href="javascript:void(0);" id="blog-image-text">C:\fakepath\blog.jpg</a>
                                                        </p>
                                                        <div class="d-inline-block">
                                                            <div class="form-group mb-0">
                                                                <div class="custom-file">
                                                                    <input multiple name="images[]" type="file"
                                                                           class="custom-file-input" id="blogCustomFile"
                                                                           accept="image/*"/>
                                                                    <label class="custom-file-label"
                                                                           for="blogCustomFile">Görselleri Seç</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group mb-2">
                                                <label>İçerik</label>
                                                <textarea required name="description" id="summernote" cols="30" rows="28"></textarea>
                                            </div>
                                        </div>


                                        <div class="col-12 mt-50">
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

    @section('vendor-script')
        <script src="{{asset('user/vendors/js/editors/quill/quill.min.js')}}"></script>
        <script src="{{asset('user/vendors/js/vendors.min.js')}}"></script>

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
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                toolbar: [
                    // [groupName, [list of button]]
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']]
                ]
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js">

@endsection
