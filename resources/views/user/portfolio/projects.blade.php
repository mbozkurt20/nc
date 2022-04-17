@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <style>
        [type="file"] {
            /* Style the color of the message that says 'No file chosen' */
            color: #878787;
        }
        [type="file"]::-webkit-file-upload-button {
            background: #7367F0;
            border: 2px solid #7367F0;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            font-size: 10px;
            outline: none;
            padding: 10px 25px;
            text-transform: uppercase;
            transition: all 1s ease;
        }

        [type="file"]::-webkit-file-upload-button:hover {
            background: #fff;
            border: 2px solid #ff0084;
            color: #FF014F;
        }

        /* GENERAL STYLING OF PAGE — NOT APPLICABLE TO EXAMPLE */
        body {
            padding: 20px;
        }
    </style>
    <link rel="stylesheet" type="text/css" href="{{asset('user/vendors/css/file-uploaders/dropzone.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('user/css/plugins/forms/form-file-uploader.css')}}">
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection
@section('vendor-style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('user/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/vendors/css/tables/datatable/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/vendors/css/tables/datatable/buttons.bootstrap4.min.css') }}">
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
            <div class="col-md-12 col-sm-12">
                <section class="form-control-repeater">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <section class="app-user-list">
                                        <div class="card">
                                            <div class="card-datatable">
                                                <table class="invoice-list-table table" id="project">
                                                    <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Kategori/Başlık</th>
                                                        <th>Alan</th>
                                                        <th>Proje Tarihi</th>
                                                        <th>Durum</th>
                                                        <th>Görüntüle</th>
                                                        <th>Düzenle</th>
                                                    </tr>
                                                    </thead>
                                                </table>
                                            </div>
                                        </div>
                                    </section>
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

                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <form id="projects-form" onsubmit="save();return false">
                                        <div class="invoice-repeater">
                                            <div data-repeater-list="projects">
                                                <div class="row d-flex align-items-end">
                                                    <div class="col-md-4 col-12">
                                                        <div class="form-group card ">
                                                            <label for="category"> Kategori / Başlık </label>
                                                            <input required name="category" type="text" class="form-control" id="category" aria-describedby="category"
                                                                   placeholder="web design"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4 col-12">
                                                        <div class="form-group card">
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
                                                        <div class="form-group card">
                                                            <label for="date">Proje Tarihi </label>
                                                            <input  type="text" class="form-control bg-white date-picker"
                                                                    name="date"  required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 col-3">
                                                        <div class="form-group card">
                                                            <label for="itemDetail">Proje Url (Varsa)</label>
                                                            <input class="form-control" aria-describedby="url" type="url" name="url">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-3">
                                                        <div class="form-group card">
                                                            <label for="itemDetail">Proje Sahipliği</label>
                                                            <input required class="form-control" aria-describedby="client" placeholder="BKM Company" type="text" name="client">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12 mb-2">
                                                        <div class="border rounded p-2">
                                                            <h4 class="mb-1">Vitrin Görseli</h4>
                                                            <div class="media flex-column flex-md-row">
                                                                <img src="{{asset('assets/img/portfolio/portfolio-1.jpg')}}"
                                                                     id="blog-feature-image" class="rounded mr-2 mb-1 mb-md-0"
                                                                     width="170" height="110" alt="Blog Featured Image"/>
                                                                <div class="media-body">
                                                                    <small class="text-muted">Gerekli görüntü çözünürlüğü 800x400,
                                                                        görüntü boyutu 10mb.</small>
                                                                    <p class="my-50">
                                                                        <a href="javascript:void(0);" id="blog-image-text">C:\fakepath\proje.jpg</a>
                                                                    </p>
                                                                    <div class="d-inline-block">
                                                                        <div class="form-group mb-0">
                                                                            <div class="custom-file">
                                                                                <input name="image" type="file"
                                                                                       class="custom-file-input" id="blogCustomFile"
                                                                                       accept="image/*"/>
                                                                                <label class="custom-file-label"
                                                                                       for="blogCustomFile">Görseli Seç</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="itemDetail">Proje Görselleri</label><br>
                                                            <input multiple type="file" name="images[]" >
                                                        </div>
                                                        <hr>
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
    </div>
    <div class="content-overlay"></div>

@endsection


@section('vendor-script')
    <script src="{{ asset('user/vendors/js/tables/datatable/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('user/vendors/js/tables/datatable/datatables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('user/vendors/js/tables/datatable/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('user/vendors/js/tables/datatable/responsive.bootstrap4.js') }}"></script>
    <script src="{{ asset('user/vendors/js/tables/datatable/datatables.buttons.min.js') }}"></script>
    <script src="{{ asset('user/vendors/js/tables/datatable/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('user/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>

    <script src="{{asset('user/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/pickers/flatpickr/l10n/tr.js')}}"></script>


@endsection

@section('page-script')

    <script src="{{asset('user/js/scripts/pages/page-blog-edit.js')}}"></script>

    <script>
        let datatableLink ="{{route('datatable')}}?type=projects";

        $(document).ready(function () {
            let blogDT = $("#project").DataTable({
                "destroy": true,
                "processing": true,
                "serverSide": true,
                // responsive: true,
                "ajax": {
                    url: datatableLink,
                    type: 'GET'
                },
                autoWidth: false,
                columns: [
                    {data: 'id'},
                    {data: 'category'},
                    {data: 'domain'},
                    {data: 'date'},
                    {
                        data : null, status : 'status', render:function (data){
                            if (data.status == 1)
                            {
                                return '<span class="text-success">Aktif</span>'
                            }
                            if (data.status == 0)
                            {
                                return '<span class="text-danger">Pasif</span>'
                            }
                        }
                    },
                    {
                        data: null,name: '', render:function (data){
                            return '<a  class="fa fa-eye btn-sm btn btn-gradient-warning" href="'+ data.showLink +'"><a>'
                        }
                    },
                    {
                        data: null,name: '', render:function (data){
                            return '<a  class="fa fa-edit btn-sm btn btn-gradient-primary" href="'+ data.editLink +'"><a>'
                        }
                    }
                ],

                order: [[0, 'desc']],
                dom:
                    '<"d-flex justify-content-between align-items-center header-actions mx-1 row mt-75"' +
                    '<"col-lg-12 col-xl-6" l>' +
                    '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1"<"mr-1"f>B>>' +
                    '>t' +
                    '<"d-flex justify-content-between mx-2 row mb-1"' +
                    '<"col-sm-12 col-md-6"i>' +
                    '<"col-sm-12 col-md-6"p>' +
                    '>',
                language: {
                    url: "/user/vendors/js/tables/datatable/Turkish.json"
                },
                // Buttons with Dropdown
                buttons: [

                ],


            });

            $.dataTableReload = function () {
                blogDT.ajax.reload();
            }
        });
    </script>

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


