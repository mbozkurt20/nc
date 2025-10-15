<!DOCTYPE html>
<html lang="en">

@include('ui.layouts.head')
<body>

@include('ui.layouts.header')
 @yield('content')
@include('ui.layouts.footer')
@include('ui.layouts.scripts')
@livewireScripts
</body>
</html>
