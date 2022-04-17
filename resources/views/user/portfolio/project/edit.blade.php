@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection
@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Proje</h2>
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
            <div class="col-md-12 col-sm-12">
                <section class="form-control-repeater">
                    <div class="row">

                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <form id="projects-form-update" onsubmit="update();return false">
                                        <div class="invoice-repeater">
                                            <div data-repeater-list="projects">
                                                <div class="row d-flex align-items-end">
                                                    <div class="col-md-4 col-12">
                                                        <div class="form-group">
                                                            <label for="category"> Kategori / Başlık </label>
                                                            <input value="{{$project->category}}" required name="category" type="text" class="form-control" id="category" aria-describedby="category"
                                                                   placeholder="web design"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 col-12">
                                                        <div class="form-group">
                                                            <label for="category">Bu proje hangi alanı içeriyor? </label>
                                                            <select required class="form-control" aria-describedby="domain" name="domain" id="">
                                                                <option {{$project->domain == 'web' ? 'selected' : ''}} value="web">Web</option>
                                                                <option {{$project->domain == 'app' ? 'selected' : ''}} value="app">App</option>
                                                                <option {{$project->domain == 'desktop' ? 'selected' : ''}} value="desktop">Desktop</option>
                                                                <option {{$project->domain == 'other' ? 'selected' : ''}} value="other">Diğer</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 col-12">
                                                        <div class="form-group">
                                                            <label for="date">Proje Tarihi </label>
                                                            <input value="{{$project->date}}" type="text" class="form-control bg-white date-picker"
                                                                    name="date"  required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 col-3">
                                                        <div class="form-group">
                                                            <label for="itemDetail">Proje Url (Varsa)</label>
                                                            <input value="{{$project->url}}" class="form-control" aria-describedby="url" type="url" name="url">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-3">
                                                        <div class="form-group">
                                                            <label for="itemDetail">Proje Sahipliği</label>
                                                            <input value="{{$project->client}}" required class="form-control" aria-describedby="client" placeholder="BKM Company" type="text" name="client">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="border rounded p-2">
                                                        <h4 class="mb-1">Vitrin Görseli</h4>
                                                        <div class="media flex-column flex-md-row">
                                                            <img src="{{asset('storage/projects/'.$project->image)}}"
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
                                                                            <input name="image" type="file"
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

                                                    <div class="col-md-12">
                                                        <br>
                                                        <div class="form-group">
                                                            <label for="itemDetail">Proje Görselleri </label><br>
                                                            <input value="{{$project->images}}" multiple type="file" name="images[]" class="form-control">
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <div class="col-md-12 col-12">
                                                        <div class="form-group">
                                                            <label for="itemDetail">Proje İçeriği</label><br>
                                                            <textarea required class="form-control" id="detail" aria-describedby="detail" name="description" cols="8" rows="5">{{$project->description}}</textarea>
                                                        </div>
                                                    </div>
                                                    <small class="alert-primary">Proje sahipliği : Proje bir şirkete yapılmışsa şirket ismi, kendinizin ise boş bırakabilir veya bir sahiplendirme ismi girebilirsiniz. </small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 mt-50">
                                                <hr>
                                                <div class="form-group">
                                                    <button type="submit" class="btn btn-gradient-success mr-1">Güncelle</button>
                                                    <button type="reset" class="btn btn-outline-secondary">Temizle</button>
                                                </div>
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
        </div>
    </div>
    <div class="content-overlay"></div>

@endsection

@section('vendor-script')
    <script src="{{asset('user/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/pickers/flatpickr/l10n/tr.js')}}"></script>
    <script src="{{asset('user/vendors/js/editors/quill/quill.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/vendors.min.js')}}"></script>
@endsection

@section('page-script')

    <script src="{{asset('user/js/scripts/pages/page-blog-edit.js')}}"></script>
    <script>
        function update(){
            var bodyFormData = new FormData($('#projects-form-update')[0]);
            axios({
                method: 'post',
                url: '{{route('user.project.update',$project->id)}}',
                data: bodyFormData,
                config: {headers: {'Content-Type': 'multipart/form-data'}}
            }).then(res => {
                toastr.success('Projeniz Başarıyla Güncellendi')
                document.getElementById('projects-form').reset();
                console.log(res)
            }).catch(err => {
                if (err.response.status == 400) {
                    toastr.warning(err.response.data)
                }
                console.log({error: err})
            })
        }
    </script>
@endsection


