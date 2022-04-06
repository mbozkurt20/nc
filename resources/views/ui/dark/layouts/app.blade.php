<!DOCTYPE html>
<html lang="en">

@include('ui.dark.layouts.head')

@livewireStyles

<body>
<div class="gaspar" data-magic-cursor="show" data-color="crimson">

    @include('ui.dark.layouts.header')

    <!-- ======= Main Section ======= -->
    <main id="main">

        @yield('content')


    </main><!-- End main -->

    <a href="#hero" class="back-to-top d-flex align-items-center justify-content-center"><i class="fas fa-arrow-up"></i></a>
    <!-- Mouse-Cursor -->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>
    <!-- Mouse-Cursor End-->
</div>
<!-- Purecounter JS-->

@include('ui.dark.layouts.scripts')

@livewireScripts
</body>

</html>
