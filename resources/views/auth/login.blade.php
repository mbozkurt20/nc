<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap veya Kaydol</title>
    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{asset('css/content/toastr.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('ui/assets/css/login.css')}}">
</head>

<body>

<div class="container">
    <div class="forms-container">
        <div class="signin-signup">
            <form id="loginForm" onsubmit="login();return false" class="sign-in-form">
                <h2  class="title">Giriş Yap</h2>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" autocomplete="username" placeholder="Kullanıcı Adınız" required="yes">
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" autocomplete="current-password" placeholder="Şifreniz" id="id_password" required="yes">
                    <i class="far fa-eye" id="togglePassword" style="cursor: pointer;"></i>
                </div>
                <a href="#" class="key use-keyboard-input">Sanal Klavye</a>
                <a class="pass" style="text-decoration: none" href="{{route('forget.password.get')}}">Şifrenizi mi unuttunuz?</a>
                <input type="submit" value="Giriş Yap" class="btn solid">
                <p class="social-text">ile giriş yapabilirsiniz:</p>
                <div class="social-media">
                    <a href="#" class="social-icon" aria-label="Register with Google">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="#" class="social-icon" aria-label="Register with Discord">
                        <i class="fab fa-discord"></i>
                    </a>
                    <a href="#" class="social-icon" aria-label="Register with Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook-f" aria-label="Register with Facebook"></i>
                    </a>
                </div>
                <div class="social-media">
                    <a class="icon-mode" onclick="toggleTheme('dark');"><i class="fas fa-moon"></i></a>
                    <a class="icon-mode" onclick="toggleTheme('light');"><i class="fas fa-sun"></i></a>
                </div>
                <p class="text-mode">Tema Modu</p>
            </form>

            <form id="registerForm" onsubmit="Register();return false" class="sign-up-form">
                <h2 class="title">Kaydol</h2>

                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" autocomplete="username" placeholder="Kullanıcı Adı" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" autocomplete="email" placeholder="Email" required>
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" autocomplete="current-password" placeholder="Şifre" id="id_reg" required>
                    <i class="far fa-eye" id="toggleReg" style="cursor: pointer;"></i>
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password_confirmation" autocomplete="current-password" placeholder="Şifre Tekrarı" id="id_reg" required>
                    <i class="far fa-eye" id="toggleReg" style="cursor: pointer;"></i>
                </div>

                <a href="#" class="key use-keyboard-input">Sanal Klavye</a>
                <label class="check">
                    <input type="checkbox" checked="checked">
                    <span class="checkmark"> <a href="terms.html">Şartlar ve hizmetleri </a> kabul ediyorum </span>
                </label>
                <input type="submit" value="Hesap Oluştur" class="btn solid">
                <p class="social-text">ile kayıt olabilirsiniz:</p>
                <div class="social-media">
                    <a href="#" class="social-icon" aria-label="Register with Google">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="#" class="social-icon" aria-label="Register with Discord">
                        <i class="fab fa-discord"></i>
                    </a>
                    <a href="#" class="social-icon" aria-label="Register with Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook-f" aria-label="Register with Facebook"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>
    <div class="panels-container">
        <div class="panel left-panel">
            <div class="content">
                <a title="Anasayfa" href="{{url('/')}}" class="btn transparent " style="padding: 2%;text-decoration: none"><i class="fa fa-home"></i></a>
                <br>
                <br>
                <h3>Hesabınız yok mu?</h3>
                <p>Portföyünü oluşturarak kendini tanıtmaya bir yerden başlamalısın... </p>
                <button class="btn transparent" id="sign-up-btn">Kaydol</button>
            </div>
        </div>

        <div class="panel right-panel">
            <div class="content">
                <a title="Anasayfa" href="{{url('/')}}" class="btn transparent " style="padding: 2%;text-decoration: none"><i class="fa fa-home"></i></a>
                <br>
                <br>
                <h3>Zaten hesabınız var mı?</h3>
                <p>Hesabınızı kontrol etmek ve daha fazlası için</p>
                <button class="btn transparent" id="sign-in-btn">Giriş Yap</button>
            </div>
        </div>
    </div>
</div>


<script src="{{asset('ui/assets/js/login.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://unpkg.com/axios/dist/axios.min.js"></script>
<script src="{{asset('js/scripts/toastr.js')}}"></script>

<script>
    function login() {
        axios({
            method: 'post',
            url: '{{route('login')}}',
            data: $('#loginForm').serialize()
        }).then(res => {
            toastr.success('Giriş Yapılıyor...')
            console.log(res)
            setTimeout(() => {
                location.href = '/'
            }, 1200)
        }).catch(err => {
            if (err.response.status == 400) {
                toastr.warning(err.response.data)
            }
            if (err.response.status == 500) {
                toastr.error('Sistemsel Bir Sorun Meydana Geldi')
            }
            console.log({error: err})
        })
    }
</script>

<script>
    function Register(){
        axios({
            method : 'post',
            url : '{{route('registerr')}}',
            data : $('#registerForm').serialize()
        }).then(res=>{
            toastr.success("Tebrikler! e-postanıza giderek hesabınızı doğrulayınız!")
            document.getElementById('registerForm').reset()
            setTimeout(()=>{
               document.getElementById('sign-in-btn').click()
            },1000)
            console.log(res)
        }).catch(err => {

            if (err.response.status == 400){
                const message = err.response.data;
                console.log({error : err})
                toastr.warning(message)
            }

            if (err.response.status == 500){
                toastr.error('Sistemsel Bir Sorun Meydana Geldi')
            }
            console.log({error : err})
        })
    }
</script>
</body>


