<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<div id="preloader">
    <div class="loader_line"></div>
</div>

<div class="style-switch-wrapper">
    <div class="style-switch-button">
        <i class="fa fa-cog" aria-hidden="true"></i>
    </div>
    <h4>Sınırsız Renkler</h4>
    <ul class="">
        <li id="preset1" class=""><img
                src="{{asset('assets/img/colors/orange.png')}}" alt="orange" /></li>
        <li id="preset2" class=""><img
                src="{{asset('assets/img/colors/purple.png')}}" alt="purple" /></li>
        <li id="preset3" class=""><img
                src="{{asset('assets/img/colors/red.png')}}" alt="red" /></li>
        <li id="preset4" class=""><img
                src="{{asset('assets/img/colors/violet.png')}}" alt="violet" /></li>
        <li id="preset5" class=""><img
                src="{{asset('assets/img/colors/blue.png')}}" alt="blue" /></li>
        <li id="preset6" class=""><img
                src="{{asset('assets/img/colors/golden.png')}}" alt="golden" /></li>
        <li id="preset7" class=""><img
                src="{{asset('assets/img/colors/magenta.png')}}" alt="magenta" /></li>
        <li id="preset8" class=""><img
                src="{{asset('assets/img/colors/yellowgreen.png')}}" alt="yellowgreen" /></li>
        <li id="preset9" class=""><img
                src="{{asset('assets/img/colors/green.png')}}" alt="green" /></li>
        <li id="preset10" class=""><img
                src="{{asset('assets/img/colors/yellow.png')}}" alt="yellow" /></li>
    </ul>
    <h4>Gündüz Modu</h4>
    <div class="switch" id="switcherrr">
        <a href="#"><i class="fas fa-sun open"></i></a>
    </div>
    <h4 class="title">Sihirli İmleç</h4>
    <ul class="cursor">
        <li><a class="showme show" href="#"></a></li>
        <li><a class="hide" href="#"><svg xmlns="http://www.w3.org/2000/svg" class="svg" id="Capa_1"
                                          enable-background="new 0 0 512 512" height="512" viewBox="0 0 512 512" width="512"
                >
                    <g>
                        <path d="m451.002 183.574h29.997v84.853h-29.997z"
                              transform="matrix(.707 -.707 .707 .707 -23.318 395.706)"></path>
                        <path d="m271.002 3.574h29.997v84.853h-29.997z"
                              transform="matrix(.707 -.707 .707 .707 51.241 215.706)"></path>
                        <path d="m423.574 31.002h84.853v29.997h-84.853z"
                              transform="matrix(.707 -.707 .707 .707 103.961 342.985)"></path>
                        <path
                            d="m42.422 512 150.458-150.458 42.114 125.464 152.988-362.988-362.988 152.988 125.464 42.114-150.458 150.458z">
                        </path>
                        <path d="m361 0h30v61h-30z"></path>
                        <path d="m451 121h61v30h-61z"></path>
                    </g>
                </svg></a></li>
    </ul>
</div>

<header id="header" class="header-transparent">
    <div class="profile">
        <a data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
            <img src="{{\App\Helpers\UserHelper::profileImage2(isset($user) ? $user->id : null)}}" alt="" class="img-fluid">
        </a>
        <div class="collapse" id="collapseExample">
            <ul style="list-style-type: none;">
                <li >
                    <a style="text-decoration: none" href="{{url('/')}}"> <i class="fa fa-home"></i> &nbsp;Anasayfa</a><br>
                </li>
                <li >
                    <a  style="text-decoration: none" href="{{route('logout')}}"> <i class="fa fa-sign-out-alt"></i> &nbsp;Çıkış Yap</a>
                </li>
            </ul>
        </div>
        <h1 style="font-size: medium">{{isset($user) ? $user->full_name: 'Alex Smith'}}</h1>
    </div>
    <nav id="navbar" class="navbar">
        <ul>
            <li><a class="nav-link scrollto" href="{{route('portfolio',isset($user) ? $user->username : '')}}#hero"><i class="fas fa-house-user"></i>Anasayfa</a></li>
            <li><a class="nav-link scrollto" href="{{route('portfolio',isset($user) ? $user->username : '')}}#about"><i class="fas fa-user-alt"></i>Hakkımda</a></li>
            <li><a class="nav-link scrollto" href="{{route('portfolio',isset($user) ? $user->username : '')}}#services"><i class="fas fa-poll"></i>Yetenekler</a></li>
            <li><a class="nav-link scrollto" href="{{route('portfolio',isset($user) ? $user->username : '')}}#portfolio"> <i class="fas fa-briefcase"></i>Portföy</a></li>
            <li><a class="nav-link scrollto active" href="{{route('portfolio',isset($user) ? $user->username : '')}}#blog"><i class="fas fa-file"></i>Blog</a></li>
            <li><a class="nav-link scrollto" href="{{route('portfolio',isset($user) ? $user->username : '')}}#contact"><i class="fas fa-envelope"></i>İletişim</a></li>
        </ul>
        <i class="fas fa-bars mobile-nav-toggle"></i>
    </nav><!-- .navbar -->
    <div class="social-links">
        <a target="_blank" href="{{isset($user) ? $user->userDetail->twitter : ''}}" class="twitter"><i class="fab fa-twitter"></i></a>
        <a target="_blank" href="{{isset($user) ?$user->userDetail->facebook : ''}}" class="facebook"><i class="fab fa-facebook-f"></i></a>
        <a target="_blank" href="{{isset($user) ?$user->userDetail->instagram : ''}}" class="instagram"><i class="fab fa-instagram"></i></a>
        <a target="_blank" href="{{isset($user) ?$user->userDetail->skype : ''}}" class="google-plus"><i class="fab fa-skype"></i></a>
    </div>
</header><!-- End Header -->

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
