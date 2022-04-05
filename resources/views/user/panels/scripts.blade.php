{{-- Vendor Scripts --}}
<script src="{{ asset('user/vendors/js/vendors.min.js') }}"></script>
<script src="{{ asset('user/vendors/js/ui/prism.min.js') }}"></script>
@yield('vendor-script')
{{-- Theme Scripts --}}
<script src="{{ asset('user/js/core/app-menu.js') }}"></script>
<script src="{{ asset('user/js/core/app.js') }}"></script>
@if($configData['blankPage'] === false)
    <script src="{{ asset('user/js/scripts/customizer.js') }}"></script>
@endif
{{-- page script --}}
@yield('page-script')
{{-- page script --}}

<script src="{{ asset('user/vendors/js/jquery-confirm/jquery-confirm.js') }}"></script>
<script src="{{ asset('user/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('user/js/scripts/extensions/ext-component-sweet-alerts.js') }}"></script>
@if(!isset($disableCustomJs))
    <script src="{{ asset('user/js/scripts/custom.js') }}"></script>
@endif
