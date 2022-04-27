@isset($pageConfigs)
{!! \App\Helpers\Helper::updatePageConfig($pageConfigs) !!}
@endisset

    <!DOCTYPE html>
{{-- {!! Helper::applClasses() !!} --}}
@php
    $configData = \App\Helpers\Helper::applClasses();
@endphp

<html lang="{{isset($user) ?? $user->lang }}"
      data-textdirection="{{ env('MIX_CONTENT_DIRECTION') === 'rtl' ? 'rtl' : 'ltr' }}"
      class="{{ ($configData['theme'] === 'light') ? 'light' : $configData['layoutTheme'] }}">

<head>
    <link rel="icon" type="image/x-icon" href="">
    <link rel="icon" href="{{asset('ui/assets/images/logo/favicon.ico')}}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')  {{$siteData->title}}</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('images/logo/favicon.ico')}}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">

    @livewireStyles
    <style>
        *::-webkit-scrollbar {
            border-radius: 10px;
            width: 10px;               /* width of the entire scrollbar */
        }

        *::-webkit-scrollbar-track {
            border-radius: 20px;
            background: {{auth()->user()->theme == 1 ? '#181c34' : 'white'}} ;        /* color of the tracking area */
        }

        *::-webkit-scrollbar-thumb {
            background-color:  #7367f0;    /* color of the scroll thumb */
            border-radius: 20px;       /* roundness of the scroll thumb */
            border: 2px solid  {{auth()->user()->theme == 1 ? '#181c34' : 'white'}};  /* creates padding around scroll thumb */
        }
    </style>
    @include('user/panels/styles')
</head>

@isset($configData["mainLayoutType"])
    @extends((( $configData["mainLayoutType"] === 'horizontal') ? 'user.layouts.horizontalLayoutMaster' : 'user.layouts.verticalLayoutMaster' ))
@endisset



<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script src="{{asset('user/assets/toast/scripts/toastr.min.js')}}"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
