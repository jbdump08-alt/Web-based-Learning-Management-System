<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LMS') }} - @yield('title')</title>
    @php
        $usesDashboardTheme = auth()->check() && (
            (auth()->user()->role === 'student' && request()->routeIs('dashboard', 'dashboard.student', 'dashboard.student.*')) ||
            (auth()->user()->role === 'instructor' && request()->routeIs('dashboard', 'dashboard.instructor', 'dashboard.instructor.*', 'instructor.*')) ||
            (auth()->user()->role === 'admin' && request()->routeIs('dashboard', 'dashboard.admin', 'admin.users.*'))
        );
    @endphp
    @if ($usesDashboardTheme)
        <script>
            (function () {
                try {
                    const theme = localStorage.getItem('lms-dashboard-theme')
                        || localStorage.getItem('student-dashboard-theme');
                    document.documentElement.dataset.theme = theme === 'dark' ? 'dark' : 'light';
                } catch (error) {
                    document.documentElement.dataset.theme = 'light';
                    console.warn('Unable to restore the dashboard theme.', error);
                }
            })();
        </script>
    @endif

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/lms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('styles')
</head>
<body class="bg-light {{ ($isMaintenancePage ?? false) ? 'maintenance-page' : '' }}">
    <nav class="navbar">
        <div class="container-fluid app-navbar-content">
            @if (! ($isMaintenancePage ?? false) && auth()->check() && (
                (auth()->user()->role === 'instructor' && request()->routeIs('dashboard', 'dashboard.instructor', 'instructor.*')) ||
                (auth()->user()->role === 'student' && request()->routeIs('dashboard', 'dashboard.student')) ||
                (auth()->user()->role === 'admin' && request()->routeIs('dashboard', 'dashboard.admin', 'admin.users.*'))
            ))
                <button type="button" class="sidebar-toggle navbar-sidebar-toggle" aria-label="Toggle dashboard sidebar" aria-controls="{{ auth()->user()->role }}-sidebar" aria-expanded="false" title="Toggle sidebar">
                    <i class="fas fa-bars" aria-hidden="true"></i>
                </button>
            @endif
            <span class="navbar-brand">
                <img src="{{ asset('images/ietilogo.png') }}" alt="IETI" class="brand-logo">
            </span>
            <div class="d-flex gap-3 app-navbar-actions">
                @if (auth()->check() && ! request()->routeIs('home'))
                    @if ($usesDashboardTheme && ! ($isMaintenancePage ?? false))
                        <button type="button" class="dashboard-theme-toggle" data-dashboard-theme-toggle aria-label="Switch to dark mode" aria-pressed="false" title="Switch to dark mode">
                            <i class="fas fa-moon" data-theme-icon aria-hidden="true"></i>
                        </button>
                    @endif
                    @if (auth()->user()->role === 'student' && request()->routeIs('dashboard', 'dashboard.student'))
                        @php
                            $notificationCutoff = now()->subDays(3);
                            $recentModules = ($learningModules ?? collect())
                                ->filter(fn ($module) => $module->created_at && $module->created_at->greaterThanOrEqualTo($notificationCutoff))
                                ->take(3);
                            $recentTutorials = ($tutorialVideos ?? collect())
                                ->filter(fn ($tutorial) => $tutorial->created_at && $tutorial->created_at->greaterThanOrEqualTo($notificationCutoff))
                                ->take(3);
                            $recentQuizzes = ($quizzes ?? collect())
                                ->filter(fn ($quiz) => $quiz->updated_at
                                    && $quiz->updated_at->greaterThanOrEqualTo($notificationCutoff)
                                    && ! in_array((int) $quiz->id, $lockedQuizIds ?? [], true)
                                    && ! in_array((int) $quiz->id, $passedQuizIds ?? [], true))
                                ->take(3);
                            $quizDeadlines = collect($deadlines ?? [])->where('type', 'Quiz')->take(3);
                            $notificationCount = $recentModules->count() + $recentTutorials->count() + $recentQuizzes->count() + $quizDeadlines->count();
                        @endphp
                        <details class="header-notifications" data-notifications-expiry-days="3" data-notifications-user="{{ auth()->id() }}">
                            <summary class="header-notification-button" aria-label="Notifications" title="Notifications">
                                <i class="fas fa-bell" aria-hidden="true"></i>
                                @if ($notificationCount > 0)
                                    <span class="header-notification-count" aria-label="{{ $notificationCount }} new notifications">{{ $notificationCount }}</span>
                                @endif
                            </summary>
                            <div class="header-notification-menu">
                                <h2>New modules</h2>
                                <div data-notification-section="modules">
                                    @forelse ($recentModules as $module)
                                        <a href="#course-{{ $module->id }}" data-student-panel="modules" data-notification-id="module-{{ $module->id }}" data-notification-module="{{ $module->id }}">{{ $module->name }}</a>
                                    @empty
                                        <p data-notification-empty>No new modules.</p>
                                    @endforelse
                                </div>

                                <h2>New quizzes</h2>
                                <div data-notification-section="new-quizzes">
                                    @forelse ($recentQuizzes as $quiz)
                                        <a href="#quiz-{{ $quiz->id }}" data-student-panel="quizzes" data-notification-id="new-quiz-{{ $quiz->id }}" data-notification-quiz="{{ $quiz->id }}">{{ $quiz->title }}</a>
                                    @empty
                                        <p data-notification-empty>No new quizzes.</p>
                                    @endforelse
                                </div>

                                <h2>Video tutorials</h2>
                                <div data-notification-section="tutorials">
                                    @forelse ($recentTutorials as $tutorial)
                                        <a href="#tutorial-{{ $tutorial->id }}" data-student-panel="tutorials" data-notification-id="tutorial-{{ $tutorial->id }}" data-notification-tutorial="{{ $tutorial->id }}">{{ $tutorial->title }}</a>
                                    @empty
                                        <p data-notification-empty>No new tutorials.</p>
                                    @endforelse
                                </div>

                                <h2>Upcoming quiz deadlines</h2>
                                <div data-notification-section="quizzes">
                                    @forelse ($quizDeadlines as $deadline)
                                        <a href="#quiz-{{ $deadline->id }}" data-student-panel="quizzes" data-notification-id="quiz-{{ $deadline->id }}" data-notification-quiz="{{ $deadline->id }}">
                                            {{ $deadline->title }} · {{ $deadline->deadline_at->format('M d') }}
                                        </a>
                                    @empty
                                        <p data-notification-empty>No upcoming quiz deadlines.</p>
                                    @endforelse
                                </div>
                            </div>
                        </details>
                    @elseif (! $usesDashboardTheme)
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-yellow">Logout</button>
                        </form>
                    @endif
                @else
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link" name="to_login" value="1">Login</button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    @endauth
                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                @endif
            </div>
        </div>
    </nav>

    <main class="page-container">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer>
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} LMS - Learning Management System</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('[data-dashboard-theme-toggle]').forEach(function (toggle) {
            const icon = toggle.querySelector('[data-theme-icon]');

            function syncThemeToggle() {
                const isDark = document.documentElement.dataset.theme === 'dark';
                const action = isDark ? 'Switch to light mode' : 'Switch to dark mode';

                toggle.setAttribute('aria-label', action);
                toggle.setAttribute('aria-pressed', String(isDark));
                toggle.title = action;
                icon?.classList.toggle('fa-moon', !isDark);
                icon?.classList.toggle('fa-sun', isDark);
            }

            syncThemeToggle();
            toggle.addEventListener('click', function () {
                const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
                document.documentElement.dataset.theme = theme;

                try {
                    localStorage.setItem('lms-dashboard-theme', theme);
                } catch (error) {
                    console.warn('Unable to save the dashboard theme.', error);
                }

                syncThemeToggle();
            });
        });

        document.querySelectorAll('.sidebar-toggle').forEach(function (toggle) {
            const controlledSidebar = document.getElementById(toggle.getAttribute('aria-controls'));
            const shell = toggle.closest('[data-dashboard-shell]')
                || controlledSidebar?.closest('[data-dashboard-shell]');
            if (!shell || shell.dataset.sidebarNavigationReady === 'true') {
                return;
            }

            shell.dataset.sidebarNavigationReady = 'true';
            const desktopSidebar = window.matchMedia('(min-width: 1025px)');
            const sidebar = shell.querySelector('.sidebar');
            const relatedToggles = Array.from(document.querySelectorAll('.sidebar-toggle')).filter(function (candidate) {
                return document.getElementById(candidate.getAttribute('aria-controls')) === sidebar;
            });
            const closeButton = document.createElement('button');
            const backdrop = document.createElement('button');

            closeButton.type = 'button';
            closeButton.className = 'sidebar-close';
            closeButton.setAttribute('aria-label', 'Close navigation sidebar');
            closeButton.innerHTML = '<i class="fas fa-times" aria-hidden="true"></i>';
            sidebar?.prepend(closeButton);

            backdrop.type = 'button';
            backdrop.className = 'sidebar-backdrop';
            backdrop.setAttribute('aria-label', 'Close navigation sidebar');
            backdrop.hidden = true;
            shell.appendChild(backdrop);

            const syncToggleState = function () {
                const isDesktop = desktopSidebar.matches;
                const isExpanded = isDesktop
                    ? !shell.classList.contains('sidebar-collapsed')
                    : shell.classList.contains('sidebar-open');

                relatedToggles.forEach(function (candidate) {
                    candidate.setAttribute('aria-expanded', String(isExpanded));
                });
                backdrop.hidden = isDesktop || !isExpanded;
                document.body.classList.toggle('sidebar-navigation-open', !isDesktop && isExpanded);
                sidebar?.setAttribute('aria-hidden', String(!isDesktop && !isExpanded));
                if (sidebar) {
                    sidebar.inert = !isDesktop && !isExpanded;
                }
            };

            const syncViewport = function () {
                if (desktopSidebar.matches) {
                    shell.classList.remove('sidebar-open');
                } else {
                    shell.classList.remove('sidebar-collapsed');
                }

                syncToggleState();
            };

            const closeSidebar = function (restoreFocus) {
                if (desktopSidebar.matches) {
                    return;
                }

                shell.classList.remove('sidebar-open');
                syncToggleState();
                if (restoreFocus) {
                    const visibleToggle = relatedToggles.find(function (candidate) {
                        return candidate.getClientRects().length > 0;
                    });
                    visibleToggle?.focus();
                }
            };

            syncViewport();
            desktopSidebar.addEventListener('change', syncViewport);
            relatedToggles.forEach(function (candidate) {
                candidate.addEventListener('click', function () {
                    if (desktopSidebar.matches) {
                        shell.classList.toggle('sidebar-collapsed');
                    } else {
                        shell.classList.toggle('sidebar-open');
                        if (shell.classList.contains('sidebar-open')) {
                            window.requestAnimationFrame(function () {
                                closeButton.focus();
                            });
                        }
                    }

                    syncToggleState();
                });
            });

            closeButton.addEventListener('click', function () {
                closeSidebar(true);
            });
            backdrop.addEventListener('click', function () {
                closeSidebar(true);
            });
            sidebar?.querySelectorAll('a, button').forEach(function (control) {
                control.addEventListener('click', function () {
                    window.setTimeout(function () {
                        closeSidebar(false);
                    }, 0);
                });
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && shell.classList.contains('sidebar-open')) {
                    closeSidebar(true);
                }
            });
            new MutationObserver(syncToggleState).observe(shell, {
                attributes: true,
                attributeFilter: ['class']
            });
        });

        (function () {
            const notifications = document.querySelector('.header-notifications');
            if (!notifications) {
                return;
            }

            const STORAGE_KEY = 'studentReadNotifications:' + (notifications.dataset.notificationsUser || 'anonymous');
            const expiryDays = parseInt(notifications.dataset.notificationsExpiryDays || '3', 10);
            const expiryMs = expiryDays * 24 * 60 * 60 * 1000;
            const badge = notifications.querySelector('.header-notification-count');
            const items = notifications.querySelectorAll('[data-notification-id]');

            function loadReadMap() {
                try {
                    const stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
                    if (!stored || typeof stored !== 'object' || Array.isArray(stored)) {
                        return {};
                    }

                    const now = Date.now();
                    const pruned = {};
                    Object.keys(stored).forEach(function (id) {
                        const readAt = Number(stored[id]);
                        if (Number.isFinite(readAt) && now - readAt < expiryMs) {
                            pruned[id] = readAt;
                        }
                    });
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(pruned));

                    return pruned;
                } catch (error) {
                    console.warn('Unable to load saved notification state.', error);
                    return {};
                }
            }

            function saveReadMap(map) {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(map));
                } catch (error) {
                    console.warn('Unable to save notification read state.', error);
                }
            }

            function refreshCounts() {
                const unreadCount = Array.from(items).filter(function (item) {
                    return !item.classList.contains('is-read');
                }).length;

                if (badge) {
                    badge.textContent = unreadCount;
                    badge.style.display = unreadCount > 0 ? '' : 'none';
                }

                notifications.querySelectorAll('[data-notification-section]').forEach(function (section) {
                    const visible = section.querySelectorAll('[data-notification-id]:not(.is-read)').length;
                    const emptyMessage = section.querySelector('[data-notification-empty]');
                    if (emptyMessage) {
                        emptyMessage.style.display = visible > 0 ? 'none' : '';
                    }
                });
            }

            function markRead(item, readMap) {
                const id = item.dataset.notificationId;
                if (!readMap[id]) {
                    readMap[id] = Date.now();
                    saveReadMap(readMap);
                }
                item.classList.add('is-read');
                item.style.display = 'none';
            }

            const readMap = loadReadMap();
            items.forEach(function (item) {
                if (readMap[item.dataset.notificationId]) {
                    item.classList.add('is-read');
                    item.style.display = 'none';
                }
                item.addEventListener('click', function () {
                    markRead(item, readMap);
                    refreshCounts();
                });
            });

            refreshCounts();
        })();
    </script>
    @auth
        <script>
            (function () {
                const idleTimeout = 30 * 60 * 1000;
                const heartbeatInterval = 60 * 1000;
                const loginUrl = @json(route('login'));
                const logoutUrl = @json(route('logout'));
                const activityUrl = @json(route('session.activity'));
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                let lastActivity = Date.now();
                let lastHeartbeat = lastActivity;
                let heartbeatPending = false;
                let logoutStarted = false;
                let timeoutId;

                function redirectToLogin() {
                    if (logoutStarted) {
                        return;
                    }

                    logoutStarted = true;
                    window.location.replace(loginUrl + '?idle_timeout=1');
                }

                function expireSession() {
                    if (logoutStarted) {
                        return;
                    }

                    logoutStarted = true;
                    fetch(logoutUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams({ _token: csrfToken, reason: 'idle' }),
                        keepalive: true
                    })
                        .catch(function (error) {
                            console.error('Unable to complete idle logout request.', error);
                        })
                        .finally(function () {
                            window.location.replace(loginUrl + '?idle_timeout=1');
                        });
                }

                function scheduleTimeout() {
                    window.clearTimeout(timeoutId);
                    timeoutId = window.setTimeout(function () {
                        const remaining = idleTimeout - (Date.now() - lastActivity);
                        if (remaining > 0) {
                            scheduleTimeout();
                            return;
                        }

                        expireSession();
                    }, idleTimeout - (Date.now() - lastActivity));
                }

                function refreshSession() {
                    if (
                        document.visibilityState === 'hidden'
                        || heartbeatPending
                        || Date.now() - lastHeartbeat < heartbeatInterval
                    ) {
                        return;
                    }

                    heartbeatPending = true;
                    fetch(activityUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(function (response) {
                            if (response.status === 204) {
                                lastHeartbeat = Date.now();
                                return;
                            }

                            if (response.redirected || response.status === 401 || response.status === 419) {
                                redirectToLogin();
                                return;
                            }

                            console.error('Session activity request failed with status ' + response.status + '.');
                        })
                        .catch(function (error) {
                            console.error('Unable to refresh the active session.', error);
                        })
                        .finally(function () {
                            heartbeatPending = false;
                        });
                }

                function recordActivity() {
                    if (logoutStarted) {
                        return;
                    }

                    const now = Date.now();
                    if (now - lastActivity < 1000) {
                        return;
                    }

                    lastActivity = now;
                    scheduleTimeout();
                    refreshSession();
                }

                ['pointerdown', 'keydown', 'scroll', 'wheel', 'touchstart', 'click', 'mousemove'].forEach(function (eventName) {
                    document.addEventListener(eventName, recordActivity, { passive: true });
                });

                document.addEventListener('visibilitychange', function () {
                    if (document.visibilityState !== 'visible') {
                        return;
                    }

                    if (Date.now() - lastActivity >= idleTimeout) {
                        expireSession();
                        return;
                    }

                    recordActivity();
                });

                scheduleTimeout();
            })();
        </script>
    @endauth
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
                button.setAttribute('aria-label', 'Hide password');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
                button.setAttribute('aria-label', 'Show password');
            }
        }
    </script>
    @stack('scripts')
    @guest
        <script>
            window.addEventListener('pageshow', function (event) {
                if (event.persisted) {
                    window.location.reload();
                }
            });
        </script>
    @endguest
</body>
</html>
