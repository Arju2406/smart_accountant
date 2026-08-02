{{-- topbar.blade.php --}}
<style>
    .btn { border-radius: 8px; }

    body.no-scroll {
        overflow: hidden;
    }

    .notif-item:hover .delete-btn {
        opacity: 1 !important;
    }

    .toast-container-custom {
        position: fixed;
        top: 72px;
        right: 20px;
        z-index: 2000;
        min-width: 320px;
    }

    .toast-custom {
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        margin-bottom: 10px;
    }

    #notif-list-loader,
    #notif-scroll-loader {
        padding: 16px;
        text-align: center;
        color: #6c757d;
        font-size: 13px;
    }
</style>

@php
    $user = auth()->user();
    $isManager = $user->user_type === 'MANAGER';
@endphp

<!-- <nav id="topbar" class="navbar bg-white border-bottom fixed-top topbar px-3"> -->
    @php
    $user = auth()->user();
    $isAdmin = ($user->user_type ?? null) === 'ADMIN';
@endphp

<nav id="topbar"
     class="navbar fixed-top topbar px-3 {{ $isAdmin ? 'admin-navbar' : 'bg-white border-bottom' }}">

    <button id="toggleBtn" class="d-none d-lg-inline-flex btn btn-light btn-icon btn-sm">
        <i class="ti ti-layout-sidebar-left-expand"></i>
    </button>

    <button id="mobileBtn" class="btn btn-light btn-icon btn-sm d-lg-none me-2">
        <i class="ti ti-layout-sidebar-left-expand"></i>
    </button>

    <div class="ms-auto">
        <ul class="list-unstyled d-flex align-items-center mb-0 gap-3">

            @if($isManager)
                <li class="d-flex align-items-center">
                    <button id="notifBtn"
                            type="button"
                            class="btn btn-light btn-icon btn-sm position-relative"
                            onclick="openNotifPanel()">
                        <i class="ti ti-bell fs-5"></i>
                        <span id="notif-badge"
                              class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                              style="display:none;">
                            0
                        </span>
                    </button>
                </li>
            @endif

            <li class="dropdown">
                <a href="#" data-bs-toggle="dropdown">
                <img 
                    src="{{ 
                        $user->user_type === 'MANAGER'
                            ? ($user->profile_image 
                                ? asset('public/uploads/profiles/'.$user->profile_image) 
                                : asset('public/images/avatar/avatar-5.jpg'))
                            : match($user->user_type) {
                                'ADMIN'       => asset('public/images/avatar/image.png'),
                                'SUB_MANAGER' => asset('public/images/avatar/image2.png'),
                                'HR'          => asset('public/images/avatar/image1.png'),
                                default       => asset('public/images/avatar/avatar-5.jpg'),
                            }
                    }}"
                    class="avatar avatar-sm rounded-circle"
                    style="object-fit: cover;"
                >
            </a>

                <div class="dropdown-menu dropdown-menu-end p-0">
                    <div class="p-3">
                        <h6 class="mb-0">{{ $user->name }}</h6>
                        <small>{{ $user->email }}</small>
                    </div>

                    <div class="dropdown-divider"></div>

                    @if($user->user_type === 'MANAGER')
                        <a class="dropdown-item" href="{{ route('manager.profile') }}">
                            <i class="ti ti-user-circle me-2"></i> Profile
                        </a>
                        <a class="dropdown-item" href="{{ route('manager.settings') }}">
                            <i class="ti ti-settings me-2"></i> Settings
                        </a>
                    @endif

                    @if($user->user_type === 'ADMIN')
                        <a class="dropdown-item" href="{{ route('admin.maintenance') }}">
                            <i class="ti ti-settings me-2"></i> Settings
                        </a>
                    @endif
                </div>
            </li>

            @php
                $logoutRoute = $user->user_type === 'ADMIN'
                    ? route('admin.logout')
                    : route('manager.logout');
            @endphp

            <li class="d-flex align-items-center">
                <form id="logout-form" action="{{ $logoutRoute }}" method="POST" class="m-0">
                    @csrf
                    <button type="button"
                    class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1"
                    data-bs-toggle="modal"
                    data-bs-target="#logoutModal">
                <i class="ti ti-logout"></i> Logout
            </button>
                </form>
            </li>

        </ul>
    </div>
</nav>
    <!-- Logout Confirmation Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ti ti-alert-circle text-warning me-2"></i>
                    Confirm Logout
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center">
                <p class="mb-0">Are you sure you want to logout?</p>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button" class="btn btn-danger btn-sm" id="confirmLogoutBtn">
                    <i class="ti ti-logout me-1"></i> Yes, Logout
                </button>
            </div>

        </div>
    </div>
</div>
@if($isManager)

    {{-- Toast --}}
    <div class="toast-container-custom" id="notif-toast-wrap"></div>

    {{-- Overlay --}}
    <div id="notif-overlay"
         onclick="closeNotifPanel()"
         style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.35); z-index:1040;">
    </div>

    {{-- Panel --}}
    <div id="notif-panel"
         style="
            position:fixed;
            top:0;
            right:0;
            width:400px;
            max-width:100%;
            height:100vh;
            background:#fff;
            border-left:1px solid #dee2e6;
            z-index:1050;
            transform:translateX(100%);
            transition:transform .28s cubic-bezier(0.4,0,.2,1);
            display:flex;
            flex-direction:column;
            box-shadow:-5px 0 20px rgba(0,0,0,0.08);
         ">

        <div style="padding:16px 20px; border-bottom:1px solid #dee2e6; display:flex; align-items:center; justify-content:space-between; flex-shrink:0;">
            <h6 class="mb-0 fw-semibold">Notifications</h6>
            <button type="button" class="btn-close" onclick="closeNotifPanel()"></button>
        </div>

        <div id="notif-list" style="flex:1; overflow-y:auto;">
            <div id="notif-list-loader">Loading notifications...</div>
        </div>

        <div id="notif-scroll-loader" style="display:none;">Loading more...</div>
    </div>






    <script>
        const CSRF_TOKEN = '{{ csrf_token() }}';
        const LIST_URL   = '{{ route('manager.notifications.list') }}';
        const DELETE_URL = '{{ route('manager.notifications.delete') }}';
        const COUNT_URL  = '{{ route('manager.notifications.count') }}';

        let notifOffset = 0;
        let notifLimit = 10;
        let notifHasMore = true;
        let notifLoading = false;
        let notifInitialized = false;

        function openNotifPanel() {
            document.getElementById('notif-panel').style.transform = 'translateX(0)';
            document.getElementById('notif-overlay').style.display = 'block';
            document.body.classList.add('no-scroll');

            if (!notifInitialized) {
                resetNotifications();
                fetchNotifications();
                notifInitialized = true;
            }
        }

        function closeNotifPanel() {
            document.getElementById('notif-panel').style.transform = 'translateX(100%)';
            document.getElementById('notif-overlay').style.display = 'none';
            document.body.classList.remove('no-scroll');
        }

        function resetNotifications() {
            notifOffset = 0;
            notifHasMore = true;
            notifLoading = false;
            document.getElementById('notif-list').innerHTML = '<div id="notif-list-loader">Loading notifications...</div>';
        }

        function fetchNotifications() {
            if (notifLoading || !notifHasMore) return;

            notifLoading = true;

            if (notifOffset > 0) {
                document.getElementById('notif-scroll-loader').style.display = 'block';
            }

            fetch(`${LIST_URL}?offset=${notifOffset}&limit=${notifLimit}`, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(async response => {
                const data = await response.json();

                if (!response.ok || data.status !== 1) {
                    throw new Error(data.message || 'Failed to load notifications');
                }

                renderNotifications(data.data, notifOffset === 0);
                notifOffset += data.data.length;
                notifHasMore = data.has_more;
                updateBadge(data.unread_count);
            })
            .catch(error => {
                if (notifOffset === 0) {
                    document.getElementById('notif-list').innerHTML = `
                        <div class="text-center text-danger py-5">${error.message}</div>
                    `;
                }
            })
            .finally(() => {
                notifLoading = false;
                document.getElementById('notif-scroll-loader').style.display = 'none';
            });
        }

        function renderNotifications(items, replace = false) {
            const list = document.getElementById('notif-list');

            if (replace) {
                list.innerHTML = '';
            }

            if (replace && items.length === 0) {
                list.innerHTML = `
                    <div id="empty-notif" class="text-center text-muted py-5">
                        <i class="ti ti-bell-off fs-2 d-block mb-2"></i>
                        No notifications
                    </div>
                `;
                return;
            }

            items.forEach(notif => {
                const row = document.createElement('div');
                row.className = 'notif-item';
                row.id = 'nrow-' + notif.id;
                row.style.cssText = `
                    padding:14px 20px;
                    border-bottom:1px solid #f1f3f5;
                    display:flex;
                    align-items:flex-start;
                    gap:12px;
                `;

                row.innerHTML = `
                    <div style="
                        width:36px;
                        height:36px;
                        border-radius:50%;
                        background:#dbeafe;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        flex-shrink:0;
                    ">
                        <i class="ti ti-bell text-primary"></i>
                    </div>

                    <div style="flex:1; min-width:0;">
                        <div class="fw-semibold small">${escapeHtml(notif.title ?? '')}</div>
                        <div class="text-muted" style="font-size:12px; margin-top:2px;">
                            ${escapeHtml(notif.message ?? '')}
                        </div>
                        <div class="text-muted" style="font-size:11px; margin-top:4px;">
                            ${escapeHtml(notif.created_at ?? '')}
                        </div>
                    </div>

                    <button type="button"
                            class="btn btn-sm btn-outline-danger delete-btn"
                            style="opacity:0; transition:0.2s;"
                            onclick="deleteNotif(${notif.id})">
                        <i class="ti ti-trash"></i>
                    </button>
                `;

                list.appendChild(row);
            });
        }

        function deleteNotif(id) {
            if (!confirm('Delete this notification?')) return;

            fetch(DELETE_URL, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(async response => {
                const data = await response.json();

                if (!response.ok || data.status !== 1) {
                    throw new Error(data.message || 'Delete failed');
                }

                const row = document.getElementById('nrow-' + id);
                if (row) row.remove();

                const currentItems = document.querySelectorAll('.notif-item').length;
                if (currentItems === 0) {
                    document.getElementById('notif-list').innerHTML = `
                        <div id="empty-notif" class="text-center text-muted py-5">
                            <i class="ti ti-bell-off fs-2 d-block mb-2"></i>
                            No notifications
                        </div>
                    `;
                }

                showNotifToast('success', data.message);
                refreshNotificationCount();
            })
            .catch(error => {
                showNotifToast('error', error.message);
                console.error(error);
            });
        }

        function refreshNotificationCount() {
            fetch(COUNT_URL, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(async response => {
                const data = await response.json();
                if (response.ok && data.status === 1) {
                    updateBadge(data.count);
                }
            })
            .catch(error => console.error('Count refresh failed:', error));
        }

        function updateBadge(count) {
            const badge = document.getElementById('notif-badge');
            if (!badge) return;

            if (count > 0) {
                badge.innerText = count;
                badge.style.display = '';
            } else {
                badge.style.display = 'none';
            }
        }

        function showNotifToast(type, message) {
            const wrap = document.getElementById('notif-toast-wrap');
            const toastId = 'toast-' + Date.now();

            const toastHtml = `
                <div id="${toastId}" class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show toast-custom d-flex align-items-center">
                    <i class="ti ${type === 'success' ? 'ti-circle-check' : 'ti-alert-circle'} fs-5 me-2"></i>
                    <div>${escapeHtml(message)}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            `;

            wrap.insertAdjacentHTML('beforeend', toastHtml);

            setTimeout(() => {
                const el = document.getElementById(toastId);
                if (el) {
                    el.remove();
                }
            }, 3000);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.innerText = text;
            return div.innerHTML;
        }

        document.getElementById('notif-list').addEventListener('scroll', function () {
            const list = this;
            if (list.scrollTop + list.clientHeight >= list.scrollHeight - 50) {
                fetchNotifications();
            }
        });

        setInterval(() => {
            refreshNotificationCount();

            const panelOpen = document.getElementById('notif-panel').style.transform === 'translateX(0px)' ||
                              document.getElementById('notif-panel').style.transform === 'translateX(0)';

            if (panelOpen) {
                resetNotifications();
                fetchNotifications();
            }
        }, 10000);

        refreshNotificationCount();
    </script>
@endif
<script>
document.getElementById('confirmLogoutBtn').addEventListener('click', function () {
    document.getElementById('logout-form').submit();
});
</script>