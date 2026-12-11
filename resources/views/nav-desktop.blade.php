<header class="header-desktop hidden-md-down">
    <?php $header = \App\Helpers\TwhlHeader::HeaderInfo(); ?>
    <div class="header-image" style="background-image: url({{asset('/images/header/'.$header['image'])}});">
        <div class="wrapper">
            <a href="{{ url('/') }}">
                <img class="logo-image" src="{{ asset('images/twhl-logo-64.png') }}" alt="">
                <div class="logo-text">
                    <div class="title">The Whole Half-Life</div>
                    <div class="subtitle">Level design resources for GoldSource, Source, and beyond</div>
                </div>
            </a>
            <div class="header-info">
                <span>
                    Featured {{$header['type']}}:
                    <a href="{{$header['name_link']}}">{{$header['name']}}</a>
                    by
                    <a href="{{$header['author_link']}}">{{$header['author']}}</a>
                </span>
            </div>
        </div>
    </div>
    <nav class="header-nav navbar navbar-expand navbar-dark bg-theme">
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="{{ act('forum', 'index') }}">Forums</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ act('wiki', 'index') }}">Wiki</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ act('vault', 'index') }}">Vault</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ act('competition', 'index') }}">Competitions</a></li>
            <li class="nav-item"><a class="nav-link" href="https://discord.gg/jEw8EqD">Discord</a></li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="{{ url('/') }}" data-bs-toggle="dropdown">
                    Community
                </a>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ act('journal', 'index') }}">Journals</a>
                    <a class="dropdown-item" href="{{ act('news', 'index') }}">News</a>
                    <a class="dropdown-item" href="{{ act('poll', 'index') }}">Polls</a>
                    <a class="dropdown-item" href="{{ act('user', 'index') }}">Members</a>
                </div>
            </li>
        </ul>
        <ul class="navbar-nav">
            <li class="nav-item">
                <button type="button" class="nav-link theme-toggle">
                    <span class="far fa-lightbulb"></span>
                </button>
            </li>
            @if (Auth::guest())
                <li class="navbar-login-dropdown nav-item dropdown">
                    <a class="nav-link dropdown-toggle"  href="{{ url('/auth/login') }}" data-bs-toggle="dropdown">
                        Login/Register
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <form method="post" action="{{ act('auth', 'login') }}">
                            @csrf
                            <div class="navbar-form login-form">
                                <?php $login_form_checked = true; ?>
                                <input type="text" class="form-control mb-2" name="email" placeholder="Email or username">
                                <input type="password" class="form-control mb-1" name="password" placeholder="Password" autocomplete="current-password">
                                <x-input.checkbox name="remember" :value="$login_form_checked" label="Remember Me" />
                                <button type="submit" class="btn btn-primary d-block w-100 mb-1">Login</button>
                                <a href="{{ url('/password/email') }}">Forgot Your Password?</a>
                                <hr />
                                <div>New user?</div>
                                <a class="btn btn-success d-block w-100 mt-1" href="{{ url('/auth/register') }}">Create an account</a>
                            </div>
                        </form>
                    </div>
                </li>
            @else
                <?php $unread_count = Auth::user()->unreadPrivateMessageCount(); ?>
                <?php $notify_count = Auth::user()->unreadNotificationCount(); ?>
                <li class="nav-item dropdown {{ $unread_count + $notify_count > 0 ? 'has-notification' : '' }}">
                    <a class="nav-link dropdown-toggle nav-avatar" href="{{ act('panel', 'index') }}" data-bs-toggle="dropdown">
                        <img src="{{ Auth::user()->getAvatarUrl('inline') }}" alt="{{ Auth::user()->name }}"/>
                        @if ($unread_count + $notify_count > 0)
                            <span class="fas fa-triangle-exclamation"></span>
                        @endif
                        <span class="name">{{ Auth::user()->name }}</span>
                        <span class="caret"></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item {{ $notify_count > 0 ? 'has-notification' : '' }}" href="{{ act('panel', 'notifications') }}">
                            <span class="fas fa-bell"></span> {{ $notify_count != 0 ? $notify_count : '' }} Notification{{ $notify_count == 1 ? '' : 's' }}
                        </a>
                        <a class="dropdown-item {{ $unread_count > 0 ? 'has-notification' : '' }}" href="{{ act('message', 'index') }}">
                            <span class="fas fa-envelope"></span> {{ $unread_count != 0 ? $unread_count : '' }} Private Message{{ $unread_count == 1 ? '' : 's' }}
                        </a>
                        <a class="dropdown-item" href="{{ act('user', 'view', Auth::id()) }}"><span class="fas fa-user"></span> My Profile</a>
                        <a class="dropdown-item" href="{{ act('panel', 'index') }}"><span class="fas fa-gears"></span> Control Panel</a>
                        <a class="dropdown-item" href="{{ url('/auth/logout') . '?_token=' . csrf_token() }}"><span class="fas fa-right-from-bracket"></span> Logout</a>
                    </div>
                </li>
            @endif
            <li class="nav-item">
                <form class="navbar-search-inline form-inline" action="{{ url('search/index') }}" method="get">
                    <div class="navbar-form navbar-search-form">
                        <div class="form-group">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text"><span class="fas fa-magnifying-glass"></span></span>
                                <input type="text" class="form-control" name="search" placeholder="Search">
                            </div>
                        </div>
                    </div>
                </form>
            </li>
        </ul>
    </nav>
</header>
