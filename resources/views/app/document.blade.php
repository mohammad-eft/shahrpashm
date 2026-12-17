
@include('app.header')

<div id="main" class="transition-all duration-300 @if(!Route::is('home')) !mt-12 @endif">
    @yield('content')
</div>
    
@include('app.footer')