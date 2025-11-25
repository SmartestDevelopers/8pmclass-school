<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'School Management SSystem') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    School Management System
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">
                    <li><a href="{{ route('class') }}">Class</a> &nbsp;&nbsp;&nbsp;&nbsp; </li>
                    <li><a href="{{ route('student') }}">Student</a> &nbsp;&nbsp;&nbsp;&nbsp; </li>
                    <li><a href="{{ route('teacher') }}">Teacher</a> &nbsp;&nbsp;&nbsp;&nbsp; </li>
                    <li><a href="{{ route('subject') }}">Subject</a> &nbsp;&nbsp;&nbsp;&nbsp; </li>
                    <li><a href="{{ route('fees') }}">Fees</a> &nbsp;&nbsp;&nbsp;&nbsp; </li>
                    <li><a href="{{ route('attendance') }}">Attendance</a> &nbsp;&nbsp;&nbsp;&nbsp; </li>

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
    <!-- Footer Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="footer-toast-container" style="position: fixed; bottom: 0; right: 1rem; z-index: 1060; max-width: 360px;">
        <div id="footerToastStack" style="display: flex; flex-direction: column; gap: 0.5rem; padding-bottom: 0.5rem;"></div>
    </div>
</body>
<script>
    window.addEventListener('load', function() {
        var stackEl = document.getElementById('footerToastStack');

        function makeToast(type, message, options) {
            var duration = (options && options.duration) ? options.duration : 5000;
            var titleMap = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Info' };
            var headerClassMap = {
                success: 'bg-success text-white',
                error: 'bg-danger text-white',
                warning: 'bg-warning',
                info: 'bg-info text-white'
            };
            var role = (type === 'error' || type === 'warning') ? 'alert' : 'status';
            var ariaLive = (type === 'error' || type === 'warning') ? 'assertive' : 'polite';

            var toast = document.createElement('div');
            toast.className = 'toast';
            toast.setAttribute('role', role);
            toast.setAttribute('aria-live', ariaLive);
            toast.setAttribute('aria-atomic', 'true');
            toast.setAttribute('data-animation', 'true');
            toast.setAttribute('data-autohide', 'true');

            var header = document.createElement('div');
            header.className = 'toast-header ' + headerClassMap[type];
            var strong = document.createElement('strong');
            strong.className = 'mr-auto';
            strong.textContent = titleMap[type];
            var small = document.createElement('small');
            small.textContent = 'Just now';
            var closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'ml-2 mb-1 close';
            closeBtn.setAttribute('data-dismiss', 'toast');
            closeBtn.setAttribute('aria-label', 'Close');
            var closeSpan = document.createElement('span');
            closeSpan.setAttribute('aria-hidden', 'true');
            closeSpan.textContent = '×';
            closeBtn.appendChild(closeSpan);

            header.appendChild(strong);
            header.appendChild(small);
            header.appendChild(closeBtn);

            var body = document.createElement('div');
            body.className = 'toast-body';
            body.textContent = message;

            toast.appendChild(header);
            toast.appendChild(body);

            stackEl.insertBefore(toast, stackEl.firstChild);

            if (window.$ && typeof window.$(toast).toast === 'function') {
                window.$(toast).toast({ delay: duration }).toast('show');
                window.$(toast).on('hidden.bs.toast', function() {
                    toast.remove();
                });
            } else if (window.bootstrap && window.bootstrap.Toast) {
                var t = new window.bootstrap.Toast(toast, { delay: duration });
                t.show();
                toast.addEventListener('hidden.bs.toast', function () { toast.remove(); });
            } else {
                // Fallback: simple auto-hide without Bootstrap API
                toast.style.opacity = '1';
                setTimeout(function(){ toast.style.transition = 'opacity 300ms'; toast.style.opacity = '0'; }, duration);
                toast.addEventListener('transitionend', function(){ toast.remove(); });
            }

            document.addEventListener('keydown', function escHandler(e) {
                if (e.key === 'Escape') {
                    if (window.$ && typeof window.$(toast).toast === 'function') {
                        window.$(toast).toast('hide');
                    } else {
                        toast.remove();
                    }
                    document.removeEventListener('keydown', escHandler);
                }
            });
        }

        window.footerNotify = makeToast;

        @if(session('status'))
            makeToast('success', @json(session('status')));
        @endif
        @if(session('error'))
            makeToast('error', @json(session('error')));
        @endif
        @if(session('warning'))
            makeToast('warning', @json(session('warning')));
        @endif
        @if(session('info'))
            makeToast('info', @json(session('info')));
        @endif
    });
</script>
</html>
