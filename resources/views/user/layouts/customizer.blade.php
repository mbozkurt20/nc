{{-- BEGIN: Customizer --}}
<div class="customizer d-none d-md-block">

    <a class="customizer-toggle d-flex align-items-center justify-content-center" href="javascript:void(0);">
        <i class="spinner" data-feather="settings">
        </i>
    </a>

    <div class="customizer-content">
        <!-- Customizer header -->
        <div class="customizer-header px-2 pt-1 pb-0 position-relative">
            <h4 class="mb-0">{{__('locale.Theme Customizer')}}</h4>
            <p class="m-0">{{__('locale.Customize & Preview in Real Time')}}</p>

            <a class="customizer-close" href="javascript:void(0);"><i data-feather="x"></i></a>
        </div>

        <hr />

        <!-- Styling & Text Direction -->
        <div class="customizer-styling-direction px-2">
            <p class="font-weight-bold">{{__('locale.Skin')}}</p>
            <div class="d-flex">
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="skinlight" name="skinradio" class="custom-control-input layout-name" checked data-layout="" />
                    <label class="custom-control-label" for="skinlight">{{__('locale.Light')}}</label>
                </div>
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="skinbordered" name="skinradio" class="custom-control-input layout-name" data-layout="bordered-layout" />
                    <label class="custom-control-label" for="skinbordered">{{__('locale.Bordered')}}</label>
                </div>
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="skindark" name="skinradio" class="custom-control-input layout-name" data-layout="dark-layout" />
                    <label class="custom-control-label" for="skindark">{{__('locale.Dark')}}</label>
                </div>
                <div class="custom-control custom-radio">
                    <input type="radio" id="skinsemidark" name="skinradio" class="custom-control-input layout-name" data-layout="semi-dark-layout" />
                    <label class="custom-control-label" for="skinsemidark">{{__('locale.Semi Dark')}}</label>
                </div>

            </div>
        </div>

        <hr />

        <!-- Menu -->
        <div class="customizer-menu px-2">
            <div id="customizer-menu-collapsible" class="d-flex">
                <p class="font-weight-bold mr-auto m-0">{{__('locale.Menu Collapsed')}}</p>
                <div class="custom-control custom-control-primary custom-switch">
                    <input type="checkbox" class="custom-control-input" id="collapse-sidebar-switch" />
                    <label class="custom-control-label" for="collapse-sidebar-switch"></label>
                </div>
            </div>
        </div>
        <hr />

        <!-- Layout Width -->
        <div class="customizer-footer px-2">
            <p class="font-weight-bold">{{__('locale.Layout Width')}}</p>
            <div class="d-flex">
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="layout-width-full" name="layoutWidth" class="custom-control-input" checked />
                    <label class="custom-control-label" for="layout-width-full">{{__('locale.Full Width')}}</label>
                </div>
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="layout-width-boxed" name="layoutWidth" class="custom-control-input" />
                    <label class="custom-control-label" for="layout-width-boxed">{{__('locale.Boxed')}}</label>
                </div>
            </div>
        </div>
        <hr />

        <!-- Navbar -->
        <div class="customizer-navbar px-2">
            <div id="customizer-navbar-colors">
                <p class="font-weight-bold">{{__('locale.Navbar Color')}}</p>
                <ul class="list-inline unstyled-list">
                    <li class="color-box bg-white border selected" data-navbar-default=""></li>
                    <li class="color-box bg-primary" data-navbar-color="bg-primary"></li>
                    <li class="color-box bg-secondary" data-navbar-color="bg-secondary"></li>
                    <li class="color-box bg-success" data-navbar-color="bg-success"></li>
                    <li class="color-box bg-danger" data-navbar-color="bg-danger"></li>
                    <li class="color-box bg-info" data-navbar-color="bg-info"></li>
                    <li class="color-box bg-warning" data-navbar-color="bg-warning"></li>
                    <li class="color-box bg-dark" data-navbar-color="bg-dark"></li>
                </ul>
            </div>

            <p class="navbar-type-text font-weight-bold">{{__('locale.Navbar Type')}}</p>
            <div class="d-flex">
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="nav-type-floating" name="navType" class="custom-control-input" checked />
                    <label class="custom-control-label" for="nav-type-floating">{{__('locale.Floating')}}</label>
                </div>
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="nav-type-sticky" name="navType" class="custom-control-input" />
                    <label class="custom-control-label" for="nav-type-sticky">{{__('locale.Sticky')}}</label>
                </div>
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="nav-type-static" name="navType" class="custom-control-input" />
                    <label class="custom-control-label" for="nav-type-static">{{__('locale.Static')}}</label>
                </div>
                <div class="custom-control custom-radio">
                    <input type="radio" id="nav-type-hidden" name="navType" class="custom-control-input" />
                    <label class="custom-control-label" for="nav-type-hidden">{{__('locale.Hidden')}}</label>
                </div>
            </div>
        </div>
        <hr />

        <!-- Footer -->
        <div class="customizer-footer px-2">
            <p class="font-weight-bold">{{__('locale.Footer Type')}}</p>
            <div class="d-flex">
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="footer-type-sticky" name="footerType" class="custom-control-input" />
                    <label class="custom-control-label" for="footer-type-sticky">{{__('locale.Sticky')}}</label>
                </div>
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="footer-type-static" name="footerType" class="custom-control-input" checked />
                    <label class="custom-control-label" for="footer-type-static">{{__('locale.Static')}}</label>
                </div>
                <div class="custom-control custom-radio mr-1">
                    <input type="radio" id="footer-type-hidden" name="footerType" class="custom-control-input" />
                    <label class="custom-control-label" for="footer-type-hidden">{{__('locale.Hidden')}}</label>
                </div>
            </div>
        </div>
    </div>

</div>
{{-- End: Customizer --}}
