@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link rel="stylesheet" type="text/css" href=".{{asset('user/css/pages/page-blog.css')}}">
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endsection

@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Özgeçmiş</h2>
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
                                <!-- Form -->
                                @php($auth = auth()->user())
                                <form id="resume-form" onsubmit="save();return false" class="mt-2">
                                    <input hidden name="_token" type="text" value="{{ csrf_token() }}"/>

                                    <div class="row">

                                        <div class="col-md-12 col-sm-12">
                                            <div class="form-group mb-2">
                                                <label for="blog-edit-title">Özgeçmiş</label>
                                                <textarea id="summernote" class="form-control" name="resume" cols="30"
                                                          rows="10">{{$auth->resume ? $auth->resume->resume : ''}}</textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12 col-sm-12">
                                            <section class="form-control-repeater">
                                                <div action="#" class="invoice-repeater">
                                                    <div data-repeater-list="invoice">
                                                        <div data-repeater-item>

                                                        </div>
                                                    </div>
                                                </div>
                                            </section>
                                        </div>

                                        <div class="col-md-12 col-sm-12">
                                            <section class="form-control-repeater">
                                                <div class="row">
                                                    <!-- Invoice repeater -->
                                                    <div class="col-12">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h4 class="card-title">Eğitim</h4>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="invoice-repeater">
                                                                    <div data-repeater-list="education">
                                                                        @if($auth->resume)
                                                                            @foreach(json_decode($auth->resume->education) as $edu)
                                                                                <div data-repeater-item>
                                                                                    <hr>
                                                                                    <div class="row d-flex align-items-end">
                                                                                        <div class="col-md-5 col-12">
                                                                                            <div class="form-group">
                                                                                                <label for="itemeducation">Aldığınız
                                                                                                    Eğitim</label>
                                                                                                <input value="{{$edu->education}}" type="text" name="education"
                                                                                                       class="form-control"
                                                                                                       id="itemeducation"
                                                                                                       aria-describedby="itemeducation"
                                                                                                       placeholder="MASTER OF FINE ARTS & GRAPHIC DESIGN"/>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-2 col-12">
                                                                                            <div class="form-group">
                                                                                                <label for="edutime">Zaman
                                                                                                    Aralığı</label>
                                                                                                <input value="{{$edu->edutime}}" type="text" name="edutime"
                                                                                                       class="form-control"
                                                                                                       id="edutime"
                                                                                                       aria-describedby="edutime"
                                                                                                       placeholder="2012-2022"/>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-3 col-12">
                                                                                            <div class="form-group">
                                                                                                <label for="itemeducity">Şehir (Opsiyonel)</label>
                                                                                                <input value="{{$edu->educity}}" type="text" name="educity"
                                                                                                       class="form-control"
                                                                                                       id="itemeducity"
                                                                                                       aria-describedby="itemedutime"
                                                                                                       placeholder="istanbul"/>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-2 col-12 mb-50">
                                                                                            <div class="form-group">
                                                                                                <button
                                                                                                    class="btn btn-outline-danger text-nowrap px-1"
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
                                                                                        <div class="col-10">
                                                                                            <label for="">Açıklama</label>
                                                                                            <textarea placeholder="Delegate tasks to the 7 members of the design team and provide counsel on all aspects of the project." class="form-control" name="edudetail" cols="30"
                                                                                                      rows="10">{{$edu->edudetail}}</textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        @else
                                                                            <div data-repeater-item>
                                                                                <hr>
                                                                                <div class="row d-flex align-items-end">
                                                                                    <div class="col-md-5 col-12">
                                                                                        <div class="form-group">
                                                                                            <label for="itemeducation">Aldığınız
                                                                                                Eğitim</label>
                                                                                            <input type="text" name="education"
                                                                                                   class="form-control"
                                                                                                   id="itemeducation"
                                                                                                   aria-describedby="itemeducation"
                                                                                                   placeholder="MASTER OF FINE ARTS & GRAPHIC DESIGN"/>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-2 col-12">
                                                                                        <div class="form-group">
                                                                                            <label for="edutime">Zaman
                                                                                                Aralığı</label>
                                                                                            <input type="text" name="edutime"
                                                                                                   class="form-control"
                                                                                                   id="edutime"
                                                                                                   aria-describedby="edutime"
                                                                                                   placeholder="2012-2022"/>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-3 col-12">
                                                                                        <div class="form-group">
                                                                                            <label for="itemeducity">Şehir (Opsiyonel)</label>
                                                                                            <input type="text" name="educity"
                                                                                                   class="form-control"
                                                                                                   id="itemeducity"
                                                                                                   aria-describedby="itemedutime"
                                                                                                   placeholder="istanbul"/>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-2 col-12 mb-50">
                                                                                        <div class="form-group">
                                                                                            <button
                                                                                                class="btn btn-outline-danger text-nowrap px-1"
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
                                                                                    <div class="col-10">
                                                                                        <label for="">Açıklama</label>
                                                                                        <textarea placeholder="Delegate tasks to the 7 members of the design team and provide counsel on all aspects of the project." class="form-control" name="edudetail" cols="30"
                                                                                                  rows="10"></textarea>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <hr>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <button class="btn btn-icon btn-primary"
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

                                        <div class="col-md-12 col-sm-12">
                                            <section class="form-control-repeater">
                                                <hr>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h4 class="card-title">İş Deneyimleriniz</h4>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="invoice-repeater">
                                                                    <div data-repeater-list="workexperience">
                                                                       @if($auth->resume)
                                                                           @foreach(json_decode($auth->resume->work_experience) as $work)
                                                                                <div data-repeater-item>
                                                                                    <hr>
                                                                                    <div class="row d-flex align-items-end">
                                                                                        <div class="col-md-5 col-12">
                                                                                            <div class="form-group">
                                                                                                <label for="workposition">İş Pozisyonu</label>
                                                                                                <input value="{{$work->workposition}}" type="text" name="workposition"
                                                                                                       class="form-control"
                                                                                                       id="workposition"
                                                                                                       aria-describedby="workposition"
                                                                                                       placeholder="GRAPHIC DESIGN SPECIALIST"/>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-2 col-12">
                                                                                            <div class="form-group">
                                                                                                <label for="worktime">Zaman
                                                                                                    Aralığı</label>
                                                                                                <input value="{{$work->worktime}}" type="text" name="worktime"
                                                                                                       class="form-control"
                                                                                                       id="worktime"
                                                                                                       aria-describedby="worktime"
                                                                                                       placeholder="2012-2022"/>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-3 col-12">
                                                                                            <div class="form-group">
                                                                                                <label for="workcompany">Şirket (Opsiyonel)</label>
                                                                                                <input value="{{$work->workcompany}}" type="text" name="workcompany"
                                                                                                       class="form-control"
                                                                                                       id="workcompany"
                                                                                                       aria-describedby="workcompany"
                                                                                                       placeholder=""/>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-2 col-12 mb-50">
                                                                                            <div class="form-group">
                                                                                                <button
                                                                                                    class="btn btn-outline-danger text-nowrap px-1"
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
                                                                                        <div class="col-10">
                                                                                            <label for="">Açıklama</label>
                                                                                            <textarea placeholder="Developed numerous marketing programs (logos, brochures,infographics, presentations, and advertisements)." class="form-control" name="workdetail" cols="30"
                                                                                                      rows="10">{{$work->workdetail}}</textarea>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        @else
                                                                            <div data-repeater-item>
                                                                                <hr>
                                                                                <div class="row d-flex align-items-end">
                                                                                    <div class="col-md-5 col-12">
                                                                                        <div class="form-group">
                                                                                            <label for="workposition">İş Pozisyonu</label>
                                                                                            <input type="text" name="workposition"
                                                                                                   class="form-control"
                                                                                                   id="workposition"
                                                                                                   aria-describedby="workposition"
                                                                                                   placeholder="GRAPHIC DESIGN SPECIALIST"/>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-2 col-12">
                                                                                        <div class="form-group">
                                                                                            <label for="worktime">Zaman
                                                                                                Aralığı</label>
                                                                                            <input type="text" name="worktime"
                                                                                                   class="form-control"
                                                                                                   id="worktime"
                                                                                                   aria-describedby="worktime"
                                                                                                   placeholder="2012-2022"/>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-3 col-12">
                                                                                        <div class="form-group">
                                                                                            <label for="workcompany">Şirket (Opsiyonel)</label>
                                                                                            <input type="text" name="workcompany"
                                                                                                   class="form-control"
                                                                                                   id="workcompany"
                                                                                                   aria-describedby="workcompany"
                                                                                                   placeholder=""/>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-md-2 col-12 mb-50">
                                                                                        <div class="form-group">
                                                                                            <button
                                                                                                class="btn btn-outline-danger text-nowrap px-1"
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
                                                                                    <div class="col-10">
                                                                                        <label for="">Açıklama</label>
                                                                                        <textarea placeholder="Developed numerous marketing programs (logos, brochures,infographics, presentations, and advertisements)." class="form-control" name="workdetail" cols="30"
                                                                                                  rows="10"></textarea>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <hr>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <button class="btn btn-icon btn-primary"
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
    <script type="text/javascript">
        // add row
        $("#addRow").click(function () {
            var html = '';
            html += '<div id="inputFormRow">';
            html += '<div class="input-group mb-3">';
            html += '<input type="text" name="matter[]" class="form-control m-input" placeholder="Delegate tasks to the 7 members of the design team and" autocomplete="off">';
            html += '<div class="input-group-append">';
            html += '<button id="removeRow" type="button" class="btn btn-outline-warning">Sil</button>';
            html += '</div>';
            html += '</div>';

            $('#newRow').append(html);
        });

        // remove row
        $(document).on('click', '#removeRow', function () {
            $(this).closest('#inputFormRow').remove();
        });
    </script>
    <script>
        function save() {
            var bodyFormData = new FormData($('#resume-form')[0]);
            axios({
                method: 'post',
                url: '{{route('user.resume.save')}}',
                data: bodyFormData,
                config: {headers: {'Content-Type': 'multipart/form-data'}}
            }).then(res => {
                toastr.success('Özgeçmiş Başarıyla Kaydedildi')
                console.log(res)
            }).catch(err => {
                if (err.response.status == 400) {
                    toastr.warning(err.response.data)
                }
                console.log({error: err})
            })
        }
    </script>
    <script src="{{asset('user/vendors/js/vendors.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/forms/form-repeater.js')}}"></script>
    <script src="{{asset('user/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>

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
