@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('user/css/pages/page-blog.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('user/vendors/css/forms/select/select2.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/toast/content/toastr.css')}}">
@endsection

@section('content')

    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">İçerik Düzenle</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Anasayfa</a>
                                </li>
                                <li class="breadcrumb-item active">İçerik Düzenle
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
                                        <img src="{{\App\Helpers\UserHelper::profileImage()}}" width="38" height="38" alt="Avatar" />
                                    </div>
                                    <div class="media-body">
                                        <h6 class="mb-25">{{auth()->user()->name.' '.auth()->user()->surname}}</h6>
                                        <p class="card-text">{{date('F d, Y',strtotime(auth()->user()->created_at))}}</p>
                                    </div>
                                </div>
                                <!-- Form -->
                                <form id="blog-form-update" onsubmit="update();return false" class="mt-2">
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Başlık</label>
                                                <input value="{{$blog->title}}" name="title" type="text" id="blog-edit-title" class="form-control"  />
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-tags">Etiketler</label>
                                                <select name="tags[]" id="blog-edit-tags" class="select2 form-control" multiple>
                                                    @forelse($blog->tags as $c)
                                                        <option selected value="{{$c->tag}}">{{$c->tag}}</option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-status">Durum</label>
                                                <select name="status" class="form-control" id="blog-edit-status">
                                                    <option {{$blog->status == 1 ? 'selected' : ''}} value="1">Yayınlanan</option>
                                                    <option {{$blog->status == 2 ? 'selected' : ''}} value="2">Bekliyor</option>
                                                    <option {{$blog->status == 3 ? 'selected' : ''}} value="3">Taslak</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 mb-2">
                                            <div class="border rounded p-2">
                                                <h4 class="mb-1">Blog Görseli</h4>
                                                <div class="media flex-column flex-md-row">
                                                    <img src="{{asset('storage/blog/'.$blog->image)}}" id="blog-feature-image" class="rounded mr-2 mb-1 mb-md-0" width="170" height="110" alt="Blog Featured Image" />
                                                    <div class="media-body">
                                                        <small class="text-muted">Gerekli görüntü çözünürlüğü 800x400, görüntü boyutu 10mb.</small>
                                                        <p class="my-50">
                                                            <a href="javascript:void(0);" id="blog-image-text">{{$blog->image}}</a>
                                                        </p>
                                                        <div class="d-inline-block">
                                                            <div class="form-group mb-0">
                                                                <div class="custom-file">
                                                                    <input  name="image" type="file" class="custom-file-input" id="blogCustomFile" accept="image/*" />
                                                                    <label class="custom-file-label" for="blogCustomFile">Görsel Seç</label>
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
                                                <textarea required name="description" id="summernote" cols="30" rows="10">{{$blog->description}}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-12 mt-50">
                                           <div class="form-group">
                                               <button type="submit" class="btn btn-primary mr-1">Güncelle</button>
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
    <script src="{{asset('user/vendors/js/editors/quill/quill.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/editors/quill/katex.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/editors/quill/highlight.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/pages/page-blog-edit.js')}}"></script>

    <script>
        $(document).ready(function () {
            $("#blog-edit-tags").select2({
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
        function update() {
            var bodyFormData = new FormData($('#blog-form-update')[0]);
            axios({
                method: 'post',
                url: '{{route('blog.update',$blog->id)}}',
                data: bodyFormData,
                config: {headers: {'Content-Type': 'multipart/form-data'}}
            }).then(res => {
                toastr.success('Bloğunuz Başarıyla Güncellendi')
                setTimeout(() => {
                    location.href = '{{route('blogs')}}';
                }, 1200)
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
            $('#summernote').summernote();
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js">
@endsection
@section('vendor-script')
<script src="{{asset('user/vendors/js/editors/quill/quill.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/vendors.min.js')}}"></script>

@endsection
