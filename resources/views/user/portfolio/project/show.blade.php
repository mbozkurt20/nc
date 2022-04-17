@extends('user/layouts/contentLayoutMaster')

@section('content')
    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Proje Detayı</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Anasayfa</a>
                                </li>
                                <li class="breadcrumb-item"><a href="{{url('portfolio/projects')}}">Projeler</a>
                                </li>
                                <li class="breadcrumb-item active">İçerik Görüntüle
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-body">
            <div class="col-md-12 col-sm-12">
                <section id="carousel-options">
                    <div class="row match-height">
                        <!-- Interval Option starts -->
                        <div class="col-md-6 col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Proje Görselleri</h4>
                                </div>
                                <div class="card-body">
                                    <div id="carousel-interval" class="carousel slide" data-ride="carousel" data-interval="5000">
                                        <ol class="carousel-indicators">
                                            <li data-target="#carousel-interval" data-slide-to="0" class="active"></li>
                                            <li data-target="#carousel-interval" data-slide-to="1"></li>
                                            <li data-target="#carousel-interval" data-slide-to="2"></li>
                                        </ol>
                                        <div class="carousel-inner" role="listbox">
                                            @foreach(json_decode($project->images) as $k => $img)
                                                <div class="carousel-item {{$k==0 ? 'active' : ''}}">
                                                    <img class="img-fluid" src="{{asset('storage/projects/'.$img)}}" alt="First slide" />
                                                </div>
                                            @endforeach
                                        </div>
                                        <a class=" carousel-control-prev" href="#carousel-interval" role="button" data-slide="prev">
                                            <span class="bg-dark carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class=" sr-only">Previous</span>
                                        </a>
                                        <a class="carousel-control-next" href="#carousel-interval" role="button" data-slide="next">
                                            <span class="bg-dark carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="sr-only">Next</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Proje Görseli</h4>
                                </div>
                                <div class="card-body">
                                    <img class="img-fluid" src="{{asset('storage/projects/'.$project->image)}}" alt="First slide" />
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="card card-body">
            <div data-repeater-list="projects">
                <div class="row d-flex align-items-end">
                    <div class="col-md-4 col-12">
                        <div class="form-group">
                            <label for="category"> Kategori / Başlık </label>
                            <input disabled value="{{$project->category}}" required name="category" type="text" class="form-control" id="category" aria-describedby="category"
                                   placeholder="web design"/>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="form-group">
                            <label for="category">Bu proje hangi alanı içeriyor? </label>
                            <select disabled required class="form-control" aria-describedby="domain" name="domain" id="">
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
                            <input disabled value="{{$project->date}}" type="text" class="form-control bg-white date-picker">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-3">
                        <div class="form-group">
                            <label for="itemDetail">Proje Url (Varsa)</label>
                            <input disabled value="{{$project->url}}" class="form-control" aria-describedby="url" type="url">
                        </div>
                    </div>
                    <div class="col-md-6 col-3">
                        <div class="form-group">
                            <label for="itemDetail">Proje Sahipliği</label>
                            <input disabled value="{{$project->client}}" required class="form-control" aria-describedby="client" placeholder="BKM Company" type="text" name="client">
                        </div>
                    </div>
                </div>
               <div class="row">
                   <div class="col-md-12 col-12">
                       <div class="form-group">
                           <label for="itemDetail">Proje İçeriği</label><br>
                           <textarea disabled required class="form-control" id="detail" aria-describedby="detail" name="description" cols="8" rows="5">{{$project->description}}</textarea>
                       </div>
                   </div>

                   <div class="col-12">
                       <hr>
                      <h5> Paylaşım Tarihi : {{\Date\formatDate($project->created_at)}}</h5>
                       <br>
                      <h5> Durum :</h5> {!!  $project->status == 1 ? '<button class="btn btn-gradient-success btn-sm">Aktif</button>' : '<button class="btn btn-gradient-danger btn-sm">Pasif</button>'!!}
                   </div>
               </div>
            </div>
        </div>
    </div>
    <div class="content-overlay"></div>

@endsection



