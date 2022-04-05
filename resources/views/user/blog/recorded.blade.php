@extends('Backend/User/layouts/contentLayoutMaster')
@section('page-style')

@endsection

@section('content')
    <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
            <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-left mb-0">Kaydedilenler</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('home')}}">Anasayfa</a>
                            </li>
                            <li class="breadcrumb-item active">Kaydedilenler
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-body">
        <livewire:recorded />
    </div>
@endsection



@section('page-script')

@endsection
