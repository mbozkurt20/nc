@extends('user/layouts/contentLayoutMaster')
@section('content')

    <div class="content-overlay"></div>
    <div class="header-navbar-shadow"></div>

    <div class="content-wrapper">
        <div class="content-header row">
            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">Tüm Bloglar</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Anasayfa</a>
                                </li>
                                <li class="breadcrumb-item active">Bloglar
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       <div class="card card-body">
           @if(isset($type) && isset($slug))
               @livewire('user.adult-blog', ['type' => $type,'slug' => $slug])
           @else
               @livewire('user.adult-blog')
           @endif

       </div>
    </div>

@endsection
