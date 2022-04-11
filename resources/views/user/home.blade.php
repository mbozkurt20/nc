@extends('user/layouts/contentLayoutMaster')

@section('page-style')
    <link rel="stylesheet" type="text/css" href="{{asset('user/css/pages/page-faq.css')}}">
@endsection

@section('content')

    <div class="content-wrapper">
        <div class="content-body">
            <!-- search header -->
            <section id="faq-search-filter">
                <div class="card faq-search" style="background-image: url('{{asset('user/images/banner/banner.png')}}')">
                    <div class="card-body text-center">
                        <!-- main title -->
                        <h2 class="text-primary">Ben Kim Miyim? </h2>

                        <!-- subtitle -->
                        <p class="card-text mb-2"></p>

                        <!-- search input -->
                        <h4>Hoşgeldiniz Sn. <strong>{{auth()->user()->full_name}}</strong></h4>
                    </div>
                </div>
            </section>
            <!-- /search header -->

            <!-- frequently asked questions tabs pills -->
            <section id="faq-tabs">
                <!-- vertical tab pill -->
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <div class="faq-navigation d-flex justify-content-between flex-column mb-2 mb-md-0">
                            <!-- pill tabs navigation -->
                            <ul class="nav nav-pills nav-left flex-column" role="tablist">
                                <!-- payment -->
                                <li class="nav-item">
                                    <a class="nav-link active" id="blog" data-toggle="pill" href="#faq-info" aria-expanded="true" role="tab">
                                        <i data-feather="info" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Blog</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" id="blog" data-toggle="pill" href="#faq-blog" aria-expanded="true" role="tab">
                                        <i data-feather="book-open" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Blog</span>
                                    </a>
                                </li>

                                <!-- delivery -->
                                <li class="nav-item">
                                    <a class="nav-link" id="delivery" data-toggle="pill" href="#faq-delivery" aria-expanded="false" role="tab">
                                        <i data-feather="clipboard" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Hakkımda</span>
                                    </a>
                                </li>

                                <!-- cancellation and return -->
                                <li class="nav-item">
                                    <a class="nav-link" id="cancellation-return" data-toggle="pill" href="#faq-cancellation-return" aria-expanded="false" role="tab">
                                        <i data-feather="pen-tool" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Özgeçmiş</span>
                                    </a>
                                </li>

                                <!-- my order -->
                                <li class="nav-item">
                                    <a class="nav-link" id="my-order" data-toggle="pill" href="#faq-my-order" aria-expanded="false" role="tab">
                                        <i data-feather="award" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Yeteneklerim</span>
                                    </a>
                                </li>

                                <!-- product and services-->
                                <li class="nav-item">
                                    <a class="nav-link" id="product-services" data-toggle="pill" href="#faq-product-services" aria-expanded="false" role="tab">
                                        <i data-feather="paperclip" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Projelerim</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="adult-informations" data-toggle="pill" href="#faq-adult-informations" aria-expanded="false" role="tab">
                                        <i data-feather="activity" class="font-medium-3 mr-1"></i>
                                        <span class="font-weight-bold">Diğer Bilgiler</span>
                                    </a>
                                </li>
                            </ul>

                            <!-- FAQ image -->
                            <img src="{{asset('user/images/illustration/faq-illustrations.svg')}}" class="img-fluid d-none d-md-block" alt="demand img" />
                        </div>
                    </div>

                    <div class="col-lg-9 col-md-8 col-sm-12">
                        <!-- pill tabs tab content -->
                        <div class="tab-content">
                            <!-- payment panel -->
                            <div role="tabpanel" class="tab-pane active" id="faq-info" aria-labelledby="info" aria-expanded="true">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="info" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Genel Bilgilendirme</h4>
                                        <span>Neler yapmam gerekiyor?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-info-qna">
                                    <div class="card">
                                        <div class="card-header" id="paymentInfo" data-toggle="collapse" role="button" data-target="#faq-payment-info" aria-expanded="false" aria-controls="faq-payment-info">
                                                <span class="lead collapse-title">
                                                   Kayıt yapıldıktan sonra neler yapılmalıdır ?
                                                </span>
                                        </div>
                                        <div id="faq-payment-info" class="collapse" aria-labelledby="paymentInfo" data-parent="#faq-info-qna">
                                            <div class="card-body">
                                               <ul>
                                                   <li>1.Adım <a target="_blank" href="{{url('profile/edit/page')}}">Profil Düzenle</a> giderek profil bilgilerinizi güncellemeniz gerekmektedir.</li>
                                                   <br>
                                                   <li>2.Adım <a target="_blank" href="{{url('portfolio/about')}}">Hakkımda</a> alanına giderek portföyünüzün temel alanlarını güncellemeniz gerekmektedir.</li>
                                                   <br>
                                                   <li>3.adım <a target="_blank" href="{{url('portfolio/adult-information')}}">Diğer Bilgiler</a> alanına giderek portföyünüzün genel bilgilerini güncellemeniz gerekmektedir.</li>
                                               </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- delivery panel -->
                            <div class="tab-pane" id="faq-delivery" role="tabpanel" aria-labelledby="delivery" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="clipboard" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Hakkımda</h4>
                                        <span>Which license do I need?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-delivery-qna">
                                    <div class="card">
                                        <div class="card-header" id="deliveryOne" data-toggle="collapse" role="button" data-target="#faq-delivery-one" aria-expanded="false" aria-controls="faq-delivery-one">
                                            <span class="lead collapse-title">Hakkımda alanı neyi amaçlıyor?</span>
                                        </div>

                                        <div id="faq-delivery-one" class="collapse" aria-labelledby="deliveryOne" data-parent="#faq-delivery-qna">
                                            <div class="card-body">
                                                Kendinizin kişisel bazı bilgileri ve iş hayatınızdaki seviye ve yetkinlik seviyelerinin gözetilebilmesi amaçlanıyor.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="deliveryTwo" data-toggle="collapse" role="button" data-target="#faq-delivery-two" aria-expanded="false" aria-controls="faq-delivery-two">
                                                <span class="lead collapse-title">
                                                    Hakkımda alanını güncellemezsem ne olur?
                                                </span>
                                        </div>
                                        <div id="faq-delivery-two" class="collapse" aria-labelledby="deliveryTwo" data-parent="#faq-delivery-qna">
                                            <div class="card-body">
                                                <ul>
                                                    <li> Bu alanda ki bilgiler sizlerin temel bilgileridir.</li>
                                                    <li> Bu bilgilerin eksikliğinden sebeple portföyünüz kullanıcılara sunulmuyor.</li>
                                                    <li>Kullanıcı etkileşiminde yerinizi alabilmeniz için kayıt olduktan hemen sonra bu alanı
                                                        güncellemeniz önem arz etmektedir.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="deliveryThree" data-toggle="collapse" role="button" data-target="#faq-delivery-three" aria-expanded="false" aria-controls="faq-delivery-three">
                                            <span class="lead collapse-title">Şehir bilgisini boş bırakınca ne olur?</span>
                                        </div>
                                        <div id="faq-delivery-three" class="collapse" aria-labelledby="deliveryThree" data-parent="#faq-delivery-qna">
                                            <div class="card-body">
                                                Şehir bilgisini girmeniz zorunlu değildir boş bırakıldığı durumda bulunduğunuz ülke ismi belirtilecektir.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- cancellation return  -->
                            <div class="tab-pane" id="faq-cancellation-return" role="tabpanel" aria-labelledby="cancellation-return" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="refresh-cw" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Özgeçmiş</h4>
                                        <span>Bu alan neyi temsil ediyor?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-cancellation-qna">
                                    <div class="card">
                                        <div class="card-header" id="cancellationOne" data-toggle="collapse" role="button" data-target="#faq-cancellation-one" aria-expanded="false" aria-controls="faq-cancellation-one">
                                                <span class="lead collapse-title">
                                                    Özgeçmiş alanında neler yapılmalıdır?
                                                </span>
                                        </div>

                                        <div id="faq-cancellation-one" class="collapse" aria-labelledby="cancellationOne" data-parent="#faq-cancellation-qna">
                                            <div class="card-body">
                                                <ul>
                                                    <li>
                                                        Kendinizi özetleyecek bir özgeçmiş yazmanız; hem okur kolaylığı hemde kullanıcıların sizi net şekilde tanıyabilmesi için önem arz etmektedir.
                                                    </li>
                                                    <br>
                                                    <li>
                                                        Aldığınız eğitimlerin <strong>(online eğitim,sertifika,diploma,konferans vs.)</strong>  düşük veya yüksek seviye diye düşünmeden paylaşınız unutmayın ki sizin için önemsiz olan bir
                                                        detay başkaları için çok büyük bir önem arz edebilmektedir.
                                                    </li>
                                                    <br>
                                                    <li>İş deneyimleriniz, <strong>freelance, hybrid, remote</strong> kısaca yaptığınız en küçük işi dahi deneyim olarak eklemelisiniz çünkü bir konuda
                                                        yapılan basit bir iş yeni fikirleri ortaya çıkarabiliyor.
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- my order -->
                            <div class="tab-pane" id="faq-my-order" role="tabpanel" aria-labelledby="my-order" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="package" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Yeteneklerim</h4>
                                        <span>Bu alan neyi temsil ediyor.?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-my-order-qna">
                                    <div class="card">
                                        <div class="card-header" id="myOrderOne" data-toggle="collapse" role="button" data-target="#faq-my-order-one" aria-expanded="false" aria-controls="faq-my-order-one">
                                            <span class="lead collapse-title">Yetenekler derken neler kastediliyor?</span>
                                        </div>

                                        <div id="faq-my-order-one" class="collapse" aria-labelledby="myOrderOne" data-parent="#faq-my-order-qna">
                                            <div class="card-body">
                                                <ul>
                                                    <li> Yetenekler kısmında iş alanınız veya ilgi alanınızda olan bilgilerinizi eklemelisiniz.</li>
                                                    <br>
                                                    <li>Photoshop bir yetenek başlığın olabilir ve photoshopta neler yapabildiğini kısaca açıklaman bu alan için fazlasıyla yeterli olucaktır.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- product services -->
                            <div class="tab-pane" id="faq-product-services" role="tabpanel" aria-labelledby="product-services" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="settings" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Projelerim</h4>
                                        <span>Bu alan neyi temsil ediyor?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-product-qna">
                                    <div class="card">
                                        <div class="card-header" id="productOne" data-toggle="collapse" role="button" data-target="#faq-product-one" aria-expanded="false" aria-controls="faq-product-one">
                                                <span class="lead collapse-title">
                                                   Sizce projeler olarak neler paylaşılmalı?
                                                </span>
                                        </div>

                                        <div id="faq-product-one" class="collapse" aria-labelledby="productOne" data-parent="#faq-product-qna">
                                            <div class="card-body">
                                                <ul>
                                                    <li>Bu alanda kendi dalınıza göre paylaşımlar yapabilmelisiniz çünkü bu alan keskin olarak bir uygulama veya bir prototip çıkarılması
                                                        anlamına gelmemektedir.</li>
                                                    <br>
                                                    <li>Bir ressam iseniz yaptığınız bir çizim sizin projenizdir.</li>
                                                    <br>
                                                    <li>En önemlisi projelerinizi iyi kötü diye filtreleyip paylaşmamanızı öneririz çünkü yapılan her eser
                                                        bazı kişiler için mantıksız gelebilir ancak tam aksine bazı kişiler için de çok mantıklı gelebilir.
                                                    </li>
                                                    <br>
                                                    <li>Proje paylaşımı ile ilgili bir tavsiye verecek olursak fazla mükemmeliyetçi olmamalısınız,
                                                        <br>
                                                        unutmayın ki en önemli projeler basit fikirlerden türeyerek ortaya çıkmıştır.
                                                    </li>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="faq-adult-informations" role="tabpanel" aria-labelledby="adult-informations" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="settings" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Diğer Bilgiler</h4>
                                        <span>Bu alan neyi temsil ediyor?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-product-qna">
                                    <div class="card">
                                        <div class="card-header" id="productOne" data-toggle="collapse" role="button" data-target="#faq-product-one" aria-expanded="false" aria-controls="faq-product-one">
                                                <span class="lead collapse-title">
                                                    Genel olarak ne için kullanılıyor?
                                                </span>
                                        </div>

                                        <div id="faq-product-one" class="collapse" aria-labelledby="productOne" data-parent="#faq-product-qna">
                                            <div class="card-body">
                                                <ul>
                                                    <li>Bu alanda genel olarak sizi temsil eden kısa cümleler yer almaktadır.</li>
                                                    <br>
                                                    <li>Sizin yetkinlikleriniz, yetenekleriniz nelerdir, karşılama ekranında gösterimi için önem arz etmektedir.</li>
                                                    <br>
                                                    <li>Tüm alanları siz nasıl kullanıyosunuz, bununla alakalı kısa cümleler yazabilirsiniz.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-9 col-md-8 col-sm-12">
                        <!-- pill tabs tab content -->
                        <div class="tab-content">
                            <!-- payment panel -->
                            <div role="tabpanel" class="tab-pane" id="faq-blog" aria-labelledby="blog" aria-expanded="true">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="book-open" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Blog Paylaşımları</h4>
                                        <span>Ne amaçla kullanılıyor?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-payment-qna">
                                    <div class="card">
                                        <div class="card-header" id="paymentThree" data-toggle="collapse" role="button" data-target="#faq-payment-three" aria-expanded="false" aria-controls="faq-payment-seven">
                                                <span class="lead collapse-title">
                                                   Yeni Blog
                                                </span>
                                        </div>
                                        <div id="faq-payment-three" class="collapse" aria-labelledby="paymentThree" data-parent="#faq-payment-qna">
                                            <div class="card-body">
                                                Blog paylaşımlarınızla kendi tarzınızı karşı tarafa göstermiş olursunuz, aramalarda isminizin daha yaygın
                                                olmasınada bir etken oluyor bu yüzden blog paylaşımlarınızın
                                                kendiniz için önem arz ettiğini düşünüyoruz.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="paymentOne" data-toggle="collapse" role="button" data-target="#faq-payment-one" aria-expanded="false" aria-controls="faq-payment-one">
                                                <span class="lead collapse-title">
                                                    Bloglarım
                                                </span>
                                        </div>
                                        <div id="faq-payment-one" class="collapse" aria-labelledby="paymentOne" data-parent="#faq-payment-qna">
                                            <div class="card-body">
                                               Bu alandan bloglarınızı güncelleyebilir, ve bloga ait verilere erişebilirsiniz.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="paymentTwo" data-toggle="collapse" role="button" data-target="#faq-payment-two" aria-expanded="false" aria-controls="faq-payment-two">
                                                <span class="lead collapse-title">
                                                    Diğer Bloglar
                                                </span>
                                        </div>
                                        <div id="faq-payment-two" class="collapse" aria-labelledby="paymentTwo" data-parent="#faq-payment-qna">
                                            <div class="card-body">
                                               Diğer kullanıcıların paylaştığı blogları gözatabilir ve inceleyebilirsiniz.
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- delivery panel -->
                            <div class="tab-pane" id="faq-delivery" role="tabpanel" aria-labelledby="delivery" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="clipboard" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Hakkımda</h4>
                                        <span>Which license do I need?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-delivery-qna">
                                    <div class="card">
                                        <div class="card-header" id="deliveryOne" data-toggle="collapse" role="button" data-target="#faq-delivery-one" aria-expanded="false" aria-controls="faq-delivery-one">
                                            <span class="lead collapse-title">Hakkımda alanı neyi amaçlıyor?</span>
                                        </div>

                                        <div id="faq-delivery-one" class="collapse" aria-labelledby="deliveryOne" data-parent="#faq-delivery-qna">
                                            <div class="card-body">
                                                Kendinizin kişisel bazı bilgileri ve iş hayatınızdaki seviye ve yetkinlik seviyelerinin gözetilebilmesi amaçlanıyor.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="deliveryTwo" data-toggle="collapse" role="button" data-target="#faq-delivery-two" aria-expanded="false" aria-controls="faq-delivery-two">
                                                <span class="lead collapse-title">
                                                    Hakkımda alanını güncellemezsem ne olur?
                                                </span>
                                        </div>
                                        <div id="faq-delivery-two" class="collapse" aria-labelledby="deliveryTwo" data-parent="#faq-delivery-qna">
                                            <div class="card-body">
                                                <ul>
                                                    <li> Bu alanda ki bilgiler sizlerin temel bilgileridir.</li>
                                                    <li> Bu bilgilerin eksikliğinden sebeple portföyünüz kullanıcılara sunulmuyor.</li>
                                                    <li>Kullanıcı etkileşiminde yerinizi alabilmeniz için kayıt olduktan hemen sonra bu alanı
                                                        güncellemeniz önem arz etmektedir.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header" id="deliveryThree" data-toggle="collapse" role="button" data-target="#faq-delivery-three" aria-expanded="false" aria-controls="faq-delivery-three">
                                            <span class="lead collapse-title">Şehir bilgisini boş bırakınca ne olur?</span>
                                        </div>
                                        <div id="faq-delivery-three" class="collapse" aria-labelledby="deliveryThree" data-parent="#faq-delivery-qna">
                                            <div class="card-body">
                                                Şehir bilgisini girmeniz zorunlu değildir boş bırakıldığı durumda bulunduğunuz ülke ismi belirtilecektir.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- cancellation return  -->
                            <div class="tab-pane" id="faq-cancellation-return" role="tabpanel" aria-labelledby="cancellation-return" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="refresh-cw" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Özgeçmiş</h4>
                                        <span>Bu alan neyi temsil ediyor?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-cancellation-qna">
                                    <div class="card">
                                        <div class="card-header" id="cancellationOne" data-toggle="collapse" role="button" data-target="#faq-cancellation-one" aria-expanded="false" aria-controls="faq-cancellation-one">
                                                <span class="lead collapse-title">
                                                    Özgeçmiş alanında neler yapılmalıdır?
                                                </span>
                                        </div>

                                        <div id="faq-cancellation-one" class="collapse" aria-labelledby="cancellationOne" data-parent="#faq-cancellation-qna">
                                            <div class="card-body">
                                             <ul>
                                                 <li>
                                                     Kendinizi özetleyecek bir özgeçmiş yazmanız; hem okur kolaylığı hemde kullanıcıların sizi net şekilde tanıyabilmesi için önem arz etmektedir.
                                                 </li>
                                                 <br>
                                                 <li>
                                                     Aldığınız eğitimlerin <strong>(online eğitim,sertifika,diploma,konferans vs.)</strong>  düşük veya yüksek seviye diye düşünmeden paylaşınız unutmayın ki sizin için önemsiz olan bir
                                                     detay başkaları için çok büyük bir önem arz edebilmektedir.
                                                 </li>
                                                 <br>
                                                 <li>İş deneyimleriniz, <strong>freelance, hybrid, remote</strong> kısaca yaptığınız en küçük işi dahi deneyim olarak eklemelisiniz çünkü bir konuda
                                                 yapılan basit bir iş yeni fikirleri ortaya çıkarabiliyor.
                                                 </li>
                                             </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- my order -->
                            <div class="tab-pane" id="faq-my-order" role="tabpanel" aria-labelledby="my-order" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="package" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Yeteneklerim</h4>
                                        <span>Bu alan neyi temsil ediyor.?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-my-order-qna">
                                    <div class="card">
                                        <div class="card-header" id="myOrderOne" data-toggle="collapse" role="button" data-target="#faq-my-order-one" aria-expanded="false" aria-controls="faq-my-order-one">
                                            <span class="lead collapse-title">Yetenekler derken neler kastediliyor?</span>
                                        </div>

                                        <div id="faq-my-order-one" class="collapse" aria-labelledby="myOrderOne" data-parent="#faq-my-order-qna">
                                            <div class="card-body">
                                               <ul>
                                                   <li> Yetenekler kısmında iş alanınız veya ilgi alanınızda olan bilgilerinizi eklemelisiniz.</li>
                                                   <br>
                                                   <li>Photoshop bir yetenek başlığın olabilir ve photoshopta neler yapabildiğini kısaca açıklaman bu alan için fazlasıyla yeterli olucaktır.</li>
                                               </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- product services -->
                            <div class="tab-pane" id="faq-product-services" role="tabpanel" aria-labelledby="product-services" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="settings" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Projelerim</h4>
                                        <span>Bu alan neyi temsil ediyor?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-product-qna">
                                    <div class="card">
                                        <div class="card-header" id="productOne" data-toggle="collapse" role="button" data-target="#faq-product-one" aria-expanded="false" aria-controls="faq-product-one">
                                                <span class="lead collapse-title">
                                                   Sizce projeler olarak neler paylaşılmalı?
                                                </span>
                                        </div>

                                        <div id="faq-product-one" class="collapse" aria-labelledby="productOne" data-parent="#faq-product-qna">
                                            <div class="card-body">
                                                <ul>
                                                    <li>Bu alanda kendi dalınıza göre paylaşımlar yapabilmelisiniz çünkü bu alan keskin olarak bir uygulama veya bir prototip çıkarılması
                                                        anlamına gelmemektedir.</li>
                                                    <br>
                                                    <li>Bir ressam iseniz yaptığınız bir çizim sizin projenizdir.</li>
                                                    <br>
                                                    <li>En önemlisi projelerinizi iyi kötü diye filtreleyip paylaşmamanızı öneririz çünkü yapılan her eser
                                                    bazı kişiler için mantıksız gelebilir ancak tam aksine bazı kişiler için de çok mantıklı gelebilir.
                                                    </li>
                                                    <br>
                                                    <li>Proje paylaşımı ile ilgili bir tavsiye verecek olursak fazla mükemmeliyetçi olmamalısınız,
                                                        <br>
                                                        unutmayın ki en önemli projeler basit fikirlerden türeyerek ortaya çıkmıştır.
                                                    </li>
                                                </ul>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane" id="faq-adult-informations" role="tabpanel" aria-labelledby="adult-informations" aria-expanded="false">
                                <!-- icon and header -->
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-tag bg-light-primary mr-1">
                                        <i data-feather="settings" class="font-medium-4"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-0">Diğer Bilgiler</h4>
                                        <span>Bu alan neyi temsil ediyor?</span>
                                    </div>
                                </div>

                                <!-- frequent answer and question  collapse  -->
                                <div class="collapse-margin collapse-icon mt-2" id="faq-product-qna">
                                    <div class="card">
                                        <div class="card-header" id="productOne" data-toggle="collapse" role="button" data-target="#faq-product-one" aria-expanded="false" aria-controls="faq-product-one">
                                                <span class="lead collapse-title">
                                                    Genel olarak ne için kullanılıyor?
                                                </span>
                                        </div>

                                        <div id="faq-product-one" class="collapse" aria-labelledby="productOne" data-parent="#faq-product-qna">
                                            <div class="card-body">
                                                <ul>
                                                    <li>Bu alanda genel olarak sizi temsil eden kısa cümleler yer almaktadır.</li>
                                                    <br>
                                                    <li>Sizin yetkinlikleriniz, yetenekleriniz nelerdir, karşılama ekranında gösterimi için önem arz etmektedir.</li>
                                                    <br>
                                                    <li>Tüm alanları siz nasıl kullanıyosunuz, bununla alakalı kısa cümleler yazabilirsiniz.</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- / frequently asked questions tabs pills -->

            <!-- contact us -->
            <section class="faq-contact">
                <div class="row mt-5 pt-75">
                    <div class="col-12 text-center">
                        <h2></h2>
                        <p class="mb-3">
                            SSS'mizde bir sorunuzun cevabını bulamazsanız, her zaman bizimle iletişime geçebilirsiniz. Kısa süre içinde size cevap vereceğiz!
                        </p>
                    </div>

                    <div class="col-sm-12">
                        <div class="card text-center faq-contact-card shadow-none py-1">
                            <div class="card-body">
                                <div class="avatar avatar-tag bg-light-primary mb-2 mx-auto">
                                    <i data-feather="mail" class="font-medium-3"></i>
                                </div>
                                <h4>help@benkimmiyim.com</h4>
                                <span class="text-body">Daha hızlı yanıt almanın en iyi yolu!</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!--/ contact us -->

        </div>
    </div>
@endsection


@section('page-script')
    <script src="{{asset('user/js/scripts/pages/dashboard-analytics.js')}}"></script>
    <script src="{{asset('user/vendors/js/charts/apexcharts.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/extensions/toastr.min.js')}}"></script>
    <script src="{{asset('user/vendors/js/extensions/moment.min.js')}}"></script>
@endsection
