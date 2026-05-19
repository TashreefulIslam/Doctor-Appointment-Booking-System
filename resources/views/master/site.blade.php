<!DOCTYPE html>
<html lang="en">

@include('common.site.head')

<body>
    @include('common.site.header')

    @yield('content')

    @include('common.site.footer')

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    @include('common.site.script')
</body>

</html>