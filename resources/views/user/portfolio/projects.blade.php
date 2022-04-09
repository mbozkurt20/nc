@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link rel="stylesheet" href="{{asset('user/vendors/css/pickers/flatpickr/flatpickr.min.css')}}">
    <style>
        [type="file"] {
            /* Style the color of the message that says 'No file chosen' */
            color: gray;
        }
        [type="file"]::-webkit-file-upload-button {
            background: linear-gradient(47deg, #7367f0, #9e95f5);

            border: 2px solid #7367f0;
            border-radius: 4px;
            color: #fff;
            cursor: pointer;
            font-size: 8px;
            outline: none;
            padding: 10px 25px;
            text-transform: uppercase;
            transition: all 1s ease;
        }

        [type="file"]::-webkit-file-upload-button:hover {
            background: #fff;
            border: 2px solid #FF014F;
            color: #FF014F;
        }
    </style>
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
                                        @php($auth = auth()->user())
                                        <form id="projects-form" onsubmit="save();return false">
                                            <div class="invoice-repeater">
                                                <div data-repeater-list="projects">
                                                   @if($auth->projects)
                                                       @foreach(json_decode($auth->projects->projects) as $project)
                                                            <div data-repeater-item>
                                                                <div class="row d-flex align-items-end">
                                                                    <div class="col-md-3 col-12">
                                                                        <div class="form-group">
                                                                            <label for="category">Kategori </label>
                                                                            <input value="{{$project->category}}" required name="category" type="text" class="form-control" id="category" aria-describedby="category"
                                                                                   placeholder="web design"/>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 col-12">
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
                                                                    <div class="col-md-3 col-12">
                                                                        <div class="form-group">
                                                                            <label for="date">Proje Tarihi </label>
                                                                            <input value="{{$project->date}}" aria-describedby="date" type="date" class="form-control bg-white"
                                                                                   name="date"  required>
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-md-3 col-3">
                                                                        <div class="form-group">
                                                                            <label for="itemDetail">Proje Sahipliği</label>
                                                                            <input value="{{$project->client}}" class="form-control" aria-describedby="client" placeholder="BKM Company" type="text" name="client">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-3 col-3">
                                                                        <div class="form-group">
                                                                            <label for="itemDetail">Proje Url (Varsa)</label>
                                                                            <input value="{{$project->url}}" class="form-control" aria-describedby="url" type="url" name="url">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 col-3">
                                                                        <div class="form-group">
                                                                            <label for="image">Proje Ana Görseli </label>
                                                                            <input value="{{$project->image}}" aria-describedby="image" type="file" name="image">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 col-3">
                                                                        <div class="form-group">
                                                                            <label for="itemDetail">Projeden Görseller</label>
                                                                            <input value="{{$project->images}}" multiple aria-describedby="images" type="file" name="images">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-3 col-12 mt-2">
                                                                        <div class="form-group">
                                                                            <button
                                                                                class="btn btn-outline-danger btn-sm text-nowrap px-1"
                                                                                data-repeater-delete
                                                                                type="button">
                                                                                <i data-feather="x"
                                                                                   class="mr-25"></i>
                                                                                <span>Projeyi Sil</span>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-8 col-8">
                                                                        <div class="form-group">
                                                                            <label for="itemDetail">Proje İçeriği</label><br>
                                                                            <textarea required class="form-control" id="detail" aria-describedby="detail" name="description" cols="8" rows="5">{{$project->description}}</textarea>
                                                                        </div>
                                                                    </div>
                                                                    <small class="alert-primary">Proje sahipliği : Proje bir şirkete yapılmışsa şirket ismi, kendinizin ise boş bırakabilir veya bir sahiplendirme ismi girebilirsiniz. </small>
                                                                </div>
                                                                <br>
                                                                <hr>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div data-repeater-item>
                                                            <div class="row d-flex align-items-end">
                                                                <div class="col-md-3 col-12">
                                                                    <div class="form-group">
                                                                        <label for="category">Kategori </label>
                                                                        <input required name="category" type="text" class="form-control" id="category" aria-describedby="category"
                                                                               placeholder="web design"/>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3 col-12">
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
                                                                <div class="col-md-3 col-12">
                                                                    <div class="form-group">
                                                                        <label for="date">Proje Tarihi </label>
                                                                        <input aria-describedby="date" type="date" class="form-control bg-white"
                                                                               name="date"  required>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3 col-3">
                                                                    <div class="form-group">
                                                                        <label for="itemDetail">Proje Sahipliği</label>
                                                                        <input class="form-control" aria-describedby="client" placeholder="BKM Company" type="text" name="client">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-3 col-3">
                                                                    <div class="form-group">
                                                                        <label for="itemDetail">Proje Url (Varsa)</label>
                                                                        <input class="form-control" aria-describedby="url" type="url" name="url">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3 col-3">
                                                                    <div class="form-group">
                                                                        <label for="itemDetail">Proje Ana Görseli</label>
                                                                        <input aria-describedby="image" required type="file" name="image">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3 col-3">
                                                                    <div class="form-group">
                                                                        <label for="itemDetail">Projeden Görseller</label>
                                                                        <input multiple aria-describedby="images" required type="file" name="images">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3 col-12 mt-2">
                                                                    <div class="form-group">
                                                                        <button
                                                                            class="btn btn-outline-danger btn-sm text-nowrap px-1"
                                                                            data-repeater-delete
                                                                            type="button">
                                                                            <i data-feather="x"
                                                                               class="mr-25"></i>
                                                                            <span>Projeyi Sil</span>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="row">
                                                                <div class="col-md-8 col-8">
                                                                    <div class="form-group">
                                                                        <label for="itemDetail">Proje İçeriği</label><br>
                                                                        <textarea required class="form-control" id="detail" aria-describedby="detail" name="description" cols="8" rows="5"></textarea>
                                                                    </div>
                                                                </div>
                                                                <small class="alert-primary">Proje sahipliği : Proje bir şirkete yapılmışsa şirket ismi, kendinizin ise boş bırakabilir veya bir sahiplendirme ismi girebilirsiniz. </small>
                                                            </div>
                                                            <br>
                                                            <hr>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <button
                                                            class="btn btn-icon btn-gradient-primary"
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

    <script src="{{asset('user/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('user/js/scripts/forms/form-repeater.js')}}"></script>

@endsection
@section('vendor-script')
    <script src="{{asset('user/vendors/js/pickers/flatpickr/flatpickr.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/pickers/flatpickr/l10n/tr.js')}}"></script>
@endsection
