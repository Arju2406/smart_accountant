<!DOCTYPE html>
<html lang="en">

<head>

@include('partials.admin_head')

{{-- Page-level styles --}}
@stack('styles')

</head>
<style>
    .admin-sidebar{
    background:#102542 !important;
}

.admin-sidebar .nav-link,
.admin-sidebar .nav-link i,
.admin-sidebar .nav-text{
    color:#fff !important;
}

.admin-sidebar .nav-link.active{
    background:#14B8A6 !important;
    border-radius:12px;
}
.admin-navbar{
    background:#102542 !important;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

.admin-navbar i{
    color:#fff !important;
}

.admin-navbar .btn-light{
    background:rgba(255,255,255,0.08)!important;
    border:none;
    color:#fff!important;
}
.admin-sidebar .logo-area{
    background: #102542 !important;
    border-bottom: 1px solid rgba(255,255,255,0.08) !important;
    color: #fff !important;
}
.admin-sidebar .logo-area img{
    border-radius: 10px;
}
    </style>
<body>

<div id="overlay" class="overlay"></div>

{{-- Navbar --}}
@include('partials.navbar')

{{-- Sidebar --}}
@include('partials.sidebar')

{{-- Main Content --}}
<main id="content" class="content py-10">

    <div class="container-fluid">

        @yield('content')

    </div>

</main>

{{-- Footer --}}
@include('partials.footer')

{{-- jQuery MUST come before main.js and any DataTables scripts --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="{{ asset('public/js/main.js') }}" type="module"></script>

{{-- Page-level scripts (DataTables etc.) --}}
@stack('scripts')

</body>

</html>