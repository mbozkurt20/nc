@extends('user/layouts/contentLayoutMaster')
@section('page-style')
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
@endsection

@section('content')
    <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
            <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-left mb-0">Not Defteri</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Anasayfa</a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Notlar</a>
                            </li>
                            <li class="breadcrumb-item active">Not Ekle
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-gradient-success mb-2" data-toggle="modal" data-target="#working-hours-modal">
        <i data-feather="plus"></i>  Yeni Ekle
    </button>
    <div class="card">
        <div class="card-body">
            <!-- users list start -->
            <section class="app-user-list">

                <div class="card">
                    <div class="card-datatable">
                        <table class="invoice-list-table table" id="note">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Başlık</th>
                                <th>Derece</th>
                                <th>Durum</th>
                                <th>Eklenme Tarihi</th>
                                <th>İşlemler</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>

                <!-- list section end -->
            </section>
        </div>
    </div>
    <!-- users list ends -->

    <div class="modal modal-slide-in fade" id="working-hours-modal">
        <div class="modal-dialog">
            <form id="add-working-hours" class="add-new-user modal-content pt-0" enctype="multipart/form-data"
                  method="post" data-link="{{route('note.store')}}" onsubmit="return false">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                <div class="modal-header mb-1">
                    <h5 class="modal-title" id="exampleModalLabel">Not Ekle</h5>
                </div>
                <div class="modal-body flex-grow-1">

                    <div class="form-group">
                        <label class="form-control-label">Başlık</label>
                        <input type="text" class=" form-control bg-white "
                               name="title" {{old('title')}} required>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">İçerik</label>
                        <textarea required class=" form-control bg-white" {{old('text')}} name="text" id="" cols="30" rows="10"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">Dosya</label>
                        <input type="file" class="form-control bg-white"
                               name="file" {{old('file')}}>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">Önem Derecesi</label>
                        <select required class="form-control" name="task" id="">
                            <option value="1">Yüksek</option>
                            <option value="2">Orta</option>
                            <option value="3">Düşük</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">Hatırlatma Tarihi</label>
                        <input type="text" class="form-control bg-white date-picker"
                               name="start_date" {{old('start_date')}} required>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">Hatırlatma Saati</label>
                        <input type="text" class=" form-control bg-white date-picker-hour" required
                               name="start_time" {{old('start_time')}} >
                    </div>

                    <button type="submit" class="btn btn-primary mr-1 data-submit"
                            onclick="$.validateForm('#add-working-hours')">Ekle
                    </button>
                    <button type="reset" class="btn btn-outline-secondary" data-dismiss="modal">İptal</button>
                </div>
            </form>
        </div>
    </div>



    <div class="modal modal-slide-in  fade" id="modal-edit">
        <div class="modal-dialog">
            <form id="edit-working-hours" class="add-new-user modal-content pt-0" enctype="multipart/form-data"
                  onsubmit="return false">
                @method('put')
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                <div class="modal-header mb-1">
                    <h5 class="modal-title" id="exampleModalLabel">Notu Güncelle</h5>
                </div>
                <div class="modal-body flex-grow-1">
                    <div class="form-group">
                        <label class="form-control-label">Başlık</label>
                        <input id="edit_title" type="text" class=" form-control bg-white "
                               name="title" {{old('title')}} required>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">İçerik</label>
                        <textarea required class=" form-control bg-white" {{old('text')}} name="text" id="edit_text" cols="30" rows="10"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">Dosya</label>
                        <input id="edit_file" type="file" class="form-control bg-white"
                               name="file" {{old('file')}}>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">Önem Derecesi</label>
                        <select required class="form-control" name="task" id="edit_task">
                            <option value="1">Yüksek</option>
                            <option value="2">Orta</option>
                            <option value="3">Düşük</option>
                        </select>
                    </div>



                    <div class="form-group">
                        <label class="form-control-label">Hatırlatma Saati</label>
                        <input type="text" class="date form-control bg-white date-picker" id="edit_start_date"
                               name="start_date" {{old('start_date')}} required>
                    </div>


                    <div class="form-group">
                        <label class="form-control-label">Hatırlatma Saati</label>
                        <input type="text" class=" form-control bg-white date-picker-hour" required
                               id="edit_start_time" name="start_time" {{old('start_time')}} >
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">Durum</label>
                        <select required class="form-control" name="status" id="edit_status">
                            <option value="planned">Bekliyor</option>
                            <option value="done">Tamamlandı</option>
                            <option value="cancel">İptal Et</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary mr-1 data-submit"
                            onclick="$.validateForm('#edit-working-hours')">Güncelle
                    </button>
                    <button type="reset" class="btn btn-outline-secondary" data-dismiss="modal">Kapat</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('vendor-script')
    {{-- Vendor js files --}}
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
    <script>
        let datatableLink = "{{route('datatable')}}?type=notes";
    </script>

    <script>
        $(document).ready(function () {
            let WorkingHoursDT = $("#note").DataTable({
                "processing": true,
                "serverSide": true,
                responsive: true,
                "ajax": {
                    url: datatableLink,
                    type: 'GET'
                },
                autoWidth: false,
                columns: [
                    // columns according to JSON
                    {data: 'id'},
                    {data: 'title'},
                    {
                        data: null, name: 'task',render:function (data){
                            if (data.task == 1){
                                return '<span class="alert-danger">Yüksek</span>'
                            }
                            if (data.task == 2){
                                return '<span class="alert-warning">Orta</span>'
                            }
                            if (data.task == 3){
                                return '<span class="alert-success">Düşük</span>'
                            }

                        }
                    },
                    {
                        data: null, name: 'status',render:function (data){
                            if (data.status == 'cancel'){
                                return '<span class="alert-danger">İptal Edildi</span>'
                            }
                            if (data.status == 'planned'){
                                return '<span class="alert-warning">Bekliyor</span>'
                            }
                            if (data.status == 'done'){
                                return '<span class="alert-success">Tamamlandı</span>'
                            }

                        }
                    },
                    {data: 'created'},

                    {
                        data: null, render: function (data) {
                            return (
                                '<div class="d-inline-flex">' +
                                '<a class="pr-1 dropdown-toggle hide-arrow text-primary" data-toggle="dropdown">' +
                                feather.icons['more-vertical'].toSvg({class: 'font-small-4'}) +
                                '</a>' +
                                '<div class="dropdown-menu dropdown-menu-right">' +
                                '<a type="button" onclick="$.workinghoursUpdate(\'' + data.editLink + '\')" class="dropdown-item">' +
                                feather.icons['edit'].toSvg({class: 'mr-50 font-small-4'}) +
                                'Düzenle</a>' +
                                '<a type="button" onclick="$._dataDelete(' + data.id + ',\'' + data.deleteLink + '\')" class="dropdown-item delete-record">' +
                                feather.icons['trash-2'].toSvg({class: 'mr-50 font-small-4'}) +
                                'Sil</a>' +
                                '</div>' +
                                '</div>'
                            );
                        },
                        "searchable": false,
                        "orderable": false,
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
                buttons: [],
            });

            $.dataTableReload = function () {
                WorkingHoursDT.ajax.reload();
            }

            $.workinghoursUpdate = function (link) {
                let data = $.modalLoadingForm(link, "#modal-edit", [
                    {"dataName": "title", "elementId": "#edit_title", "type": "text"},
                    {"dataName": "text", "elementId": "#edit_text", "type": "textarea"},
                    {"dataName": "file", "elementId": "#edit_file", "type": "file"},
                    {"dataName": "task", "elementId": "#edit_task", "type": "select"},
                    {"dataName": "status", "elementId": "#edit_status", "type": "select"},
                    {"dataName": "start_date", "elementId": "#edit_start_date", "type": "datepickerDateOnly"},
                    {"dataName": "start_time", "elementId": "#edit_start_time", "type": "datepickerHourOnly"},

                ]);
            }

        });
    </script>
@endsection
