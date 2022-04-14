<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.ico')}}">
    <link rel="icon" href="{{asset('ui/assets/images/logo/favicon.ico')}}">
    <title>{{$settings->title}}</title>
    <link href="{{asset('css/content/toastr.css')}}" rel="stylesheet" />
    <!-- CSS Style -->
    <link rel="stylesheet" href="{{asset('ui/assets/css/vendor/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('ui/assets/css/vendor/feather.css')}}">
    <link rel="stylesheet" href="{{asset('ui/assets/css/vendor/aos.css')}}">
    <link rel="stylesheet" href="{{asset('ui/assets/css/style.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('music/dist/css/green-audio-player.css')}}">
    <style>
        /* width */
        ::-webkit-scrollbar {
            width: 8px;
            border-radius: 10%;
        }

        /* Track */
        ::-webkit-scrollbar-track {
            background: #212529;
            border-radius: 10%;
        }

        /* Handle */
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10%;
        }

        /* Handle on hover */
        ::-webkit-scrollbar-thumb:hover {
            background: #888;
            border-radius: 10%;
        }
    </style>

    @livewireStyles
</head>
