@extends('user/layouts/contentLayoutMaster')

@section('vendor-style')
    <link rel="stylesheet" type="text/css" href="{{asset('user/vendors/css/forms/select/select2.min.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Yetenekler</h2>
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
                            <!-- Invoice repeater -->
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form id="skills-form" onsubmit="save();return false">
                                            <div class="invoice-repeater">
                                                <div data-repeater-list="ability">
                                                    <div data-repeater-item>
                                                        <div class="row d-flex align-items-end">
                                                            <div class="col-md-3 col-12">
                                                                <div class="form-group">
                                                                    <label for="itemIcon">İkon </label>
                                                                    <select required class="select2 form-control" id="itemIcon" aria-describedby="itemIcon" name="icon" >
                                                                        @foreach(\font\icons() as $icon => $code)
                                                                            <option value="{{$icon}}">{{substr($icon,3)}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-5 col-12">
                                                                <div class="form-group">
                                                                    <label for="itemTitle">Başlık</label>
                                                                    <input name="title" type="text" class="form-control" id="itemTitle" aria-describedby="itemTitle"
                                                                           placeholder="web design"/>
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

                                                        <div class="row">
                                                            <div class="col-md-8 col-8">
                                                                <div class="form-group">
                                                                    <label for="itemDetail">Açıklama</label><br>
                                                                    <textarea class="form-control" id="itemDetail" aria-describedby="itemDetail" name="content" cols="8" rows="5"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <button
                                                            class="btn btn-icon btn-gradient-success"
                                                            type="button" data-repeater-create>
                                                            <i data-feather="plus"
                                                               class="mr-25"></i>
                                                            <span>Yeni Ekle</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 mt-50">
                                                    <hr>
                                                    <div class="form-group">
                                                        <button type="submit" class="btn btn-primary mr-1">Kaydet</button>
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
            axios({
                method : 'post',
                url : '{{route('user.service')}}',
                data : $('#skills-form').serialize()
            }).then(res=>{
                console.log(res)
                toastr.success('Başarıyla Kaydedildi')
            }).catch(err=>{
                console.log({error : err})
            })
        }
    </script>

    <script src="{{asset('user/vendors/js/vendors.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/forms/form-repeater.js')}}"></script>
    <script src="{{asset('user/vendors/js/forms/select/select2.full.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/forms/form-select2.js')}}"></script>
@endsection
