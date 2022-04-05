@extends('user/layouts/contentLayoutMaster')
@section('vendor-style')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/css/all.min.css" integrity="sha512-YWzhKL2whUzgiheMoBFwW8CKV4qpHQAEuvilg9FAn5VJUDwKZZxkJNuGM4XkWuk94WCrrwslk8yWNGmY1EduTA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- Page Css files --}}
    <link rel="stylesheet" href="{{ asset('user/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/vendors/css/tables/datatable/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/vendors/css/tables/datatable/buttons.bootstrap4.min.css') }}">

@endsection


@section('content')
    <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
            <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-left mb-0">Bloglarım</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Anasayfa</a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Blog</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="app-user-list">

        <div class="card">
            <div class="card-datatable">

                <table class="invoice-list-table table" id="blog">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Başlık</th>
                        <th>Görüntülenme</th>
                        <th>Durum</th>
                        <th>Görüntüle</th>
                        <th>Güncelle</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </section>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection

@section('page-script')
    <script>
        let datatableLink ="{{route('datatable')}}?type=blog";
        const editLink = '{{url('/blog/edit')}}'
        const showLink = '{{url('/blog/show')}}'
        $(document).ready(function () {

            let blogDT = $("#blog").DataTable({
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
                    // columns according to JSON
                    {data: 'id'},
                    {data: 'title'},
                    {
                        data : null, name : 'read_count', render:function (data){
                        return '<span>'+ data.read_count+' Kişi</span>'
                        }
                    },
                    {
                        data : null, status : 'status', render:function (data){
                            if (data.status == null)
                            {
                                return '<span>Boş</span>'
                            }
                            if (data.status == 1)
                            {
                                return '<span>Yayında</span>'
                            }
                            if (data.status == 2)
                            {
                                return '<span>Bekliyor</span>'
                            }
                            if (data.status == 3)
                            {
                                return '<span>Taslak</span>'
                            }
                        }
                    },
                    {
                        data: null,name: '', render:function (data){
                            return '<a  class="fa fa-eye btn-sm btn btn-gradient-warning" href="/"><'+ showLink+ '/' + data.slug +'a>'
                        }
                    },
                    {
                        data: null,name: '', render:function (data){
                            return '<a  class="fa fa-edit btn-sm btn btn-gradient-primary" href="/"><'+ editLink+ '/' + data.id +'a>'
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
                    url: "/users/vendors/js/tables/datatable/Turkish.json"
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

@endsection
