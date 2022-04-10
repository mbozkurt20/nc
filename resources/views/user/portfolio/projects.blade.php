@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link rel="stylesheet" type="text/css" href="{{asset('user/vendors/css/file-uploaders/dropzone.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('user/css/plugins/forms/form-file-uploader.css')}}">
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Projeler</h2>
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

                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form id="projects-form" onsubmit="save();return false">
                                            <div class="invoice-repeater">
                                                <div data-repeater-list="projects">
                                                    <div class="row d-flex align-items-end">
                                                        <div class="col-md-4 col-12">
                                                            <div class="form-group">
                                                                <label for="category">Kategori </label>
                                                                <input required name="category" type="text" class="form-control" id="category" aria-describedby="category"
                                                                       placeholder="web design"/>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 col-12">
                                                            <div class="form-group">
                                                                <label for="category">Bu proje hangi alanı içeriyor? </label>
                                                                <select required class="form-control" aria-describedby="domain" name="domain" id="">
                                                                    <option value="web">Web</option>
                                                                    <option value="app">App</option>
                                                                    <option value="desktop">Desktop</option>
                                                                    <option value="other">Diğer</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4 col-12">
                                                            <div class="form-group">
                                                                <label for="date">Proje Tarihi </label>
                                                                <input  type="text" class="form-control bg-white date-picker"
                                                                       name="date"  required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6 col-3">
                                                            <div class="form-group">
                                                                <label for="itemDetail">Proje Url (Varsa)</label>
                                                                <input class="form-control" aria-describedby="url" type="url" name="url">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-3">
                                                            <div class="form-group">
                                                                <label for="itemDetail">Proje Sahipliği</label>
                                                                <input class="form-control" aria-describedby="client" placeholder="BKM Company" type="text" name="client">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="media flex-column flex-md-row">
                                                            <img src="{{asset('user/images/slider/03.jpg')}}" id="blog-feature-image" class="rounded mr-2 mb-1 mb-md-0" width="170" height="110" alt="Blog Featured Image" />
                                                            <div class="media-body">
                                                                <small class="text-muted">Required image resolution 800x400, image size 10mb.</small>
                                                                <p class="my-50">
                                                                    <a href="javascript:void(0);" id="blog-image-text">C:\fakepath\banner.jpg</a>
                                                                </p>
                                                                <div class="d-inline-block">
                                                                    <div class="form-group mb-0">
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" id="blogCustomFile" accept="image/*" />
                                                                            <label class="custom-file-label" for="blogCustomFile">Choose file</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12 col-12">
                                                            <div class="form-group">
                                                                <label for="itemDetail">Proje İçeriği</label><br>
                                                                <textarea required class="form-control" id="detail" aria-describedby="detail" name="description" cols="8" rows="5"></textarea>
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
                                                        <button type="submit" class="btn btn-gradient-success mr-1">Kaydet</button>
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
            <!--/ Blog Edit -->

        </div>
    </div>
    <div class="content-overlay"></div>

@endsection



@section('page-script')

    <script>
        function save(){
            var bodyFormData = new FormData($('#projects-form')[0]);
            axios({
                method: 'post',
                url: '{{route('user.project.save')}}',
                data: bodyFormData,
                config: {headers: {'Content-Type': 'multipart/form-data'}}
            }).then(res => {
                toastr.success('Projeniz Başarıyla Kaydedildi')
                console.log(res)
            }).catch(err => {
                if (err.response.status == 400) {
                    toastr.warning(err.response.data)
                }
                console.log({error: err})
            })
        }
    </script>

    <script src="{{asset('user/vendors/js/extensions/dropzone.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/forms/form-file-uploader.js')}}"></script>
@endsection
@section('vendor-script')
    <script src="{{asset('user/vendors/js/editors/quill/quill.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/vendors.min.js')}}"></script>

    <script src="{{asset('user/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/pickers/flatpickr/l10n/tr.js')}}"></script>
@endsection
