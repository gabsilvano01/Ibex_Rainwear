<nav class="navbar-admin">

    <div class="navbar-left">
        <button
            type="button"
            class="admin-sidebar-toggle"
            id="adminSidebarToggle"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="adminSidebar"
        >
            <i class="bi bi-list"></i>
        </button>

        <div class="navbar-page-info">
            <h1 class="navbar-page-title">@yield('title', 'Dashboard')</h1>
            <p class="navbar-page-subtitle">
                Welcome back,
                {{ Auth::guard('admin')->user()?->name ?? 'Admin' }}
            </p>
        </div>
    </div>

    <div class="navbar-user">
        <div class="admin-notification-wrap" id="adminNotificationWrap">
            <button
                type="button"
                class="admin-notification-button"
                id="adminNotificationButton"
                aria-label="Buka notifikasi pesanan"
                aria-expanded="false"
                aria-controls="adminNotificationDropdown"
            >
                <i class="bi bi-bell"></i>
                <span id="adminNotificationBadge" class="admin-notification-badge" hidden>0</span>
            </button>

            <div class="admin-notification-dropdown" id="adminNotificationDropdown" hidden>
                <div class="admin-notification-heading">
                    <strong>Notifikasi Pesanan</strong>
                    <span id="adminNotificationCount">Memuat...</span>
                </div>

                <div class="admin-notification-list" id="adminNotificationList" aria-live="polite">
                    <div class="admin-notification-empty">Memuat notifikasi...</div>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="admin-notification-footer">
                    Lihat semua pesanan
                </a>
            </div>
        </div>

        <div class="navbar-user-button">
            <span class="navbar-user-icon"><i class="bi bi-person"></i></span>
            <span class="navbar-user-name">
                {{ Auth::guard('admin')->user()?->name ?? 'Admin' }}
            </span>
        </div>
    </div>
</nav>

<div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>

<style>
.admin-notification-wrap {
    position: relative;
    margin-right: 14px;
}

.admin-notification-button {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    color: #252525;
    font-size: 19px;
    cursor: pointer;
    transition: .2s ease;
}

.admin-notification-button:hover,
.admin-notification-button[aria-expanded="true"] {
    color: #c8202e;
    border-color: #f1b7bd;
    background: #fff7f7;
}

.admin-order-notification-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    margin-left: auto;
    border-radius: 20px;
    background: #c8202e;
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    line-height: 1;
}

.admin-order-notification-badge[hidden] {
    display: none !important;
}

.admin-notification-badge {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    border: 2px solid #fff;
    border-radius: 20px;
    background: #c8202e;
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    line-height: 15px;
    text-align: center;
}

.admin-notification-dropdown {
    position: absolute;
    z-index: 1100;
    top: calc(100% + 12px);
    right: 0;
    width: min(360px, calc(100vw - 30px));
    overflow: hidden;
    border: 1px solid #e8e8e8;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 14px 40px rgba(0, 0, 0, .16);
}

.admin-notification-dropdown[hidden],
.admin-notification-badge[hidden] {
    display: none !important;
}

.admin-notification-heading {
    display: flex;
    justify-content: space-between;
    padding: 15px 17px;
    border-bottom: 1px solid #eee;
    color: #202020;
    font-size: 13px;
}

.admin-notification-heading span {
    color: #888;
    font-size: 11px;
}

.admin-notification-list {
    max-height: 350px;
    overflow-y: auto;
}

.admin-notification-item {
    display: block;
    padding: 13px 17px;
    border-bottom: 1px solid #f0f0f0;
    color: #292929;
    text-decoration: none;
}

.admin-notification-item:hover {
    background: #fff6f6;
    color: #292929;
}

.admin-notification-item.is-unread {
    border-left: 3px solid #c8202e;
    background: #fffafa;
}

.admin-notification-item strong {
    display: block;
    margin-bottom: 4px;
    font-size: 12px;
}

.admin-notification-item p {
    margin: 0 0 5px;
    color: #666;
    font-size: 11px;
    line-height: 1.5;
}

.admin-notification-item small {
    color: #999;
    font-size: 10px;
}

.admin-notification-empty {
    padding: 24px 16px;
    color: #888;
    font-size: 12px;
    text-align: center;
}

.admin-notification-footer {
    display: block;
    padding: 12px;
    background: #fafafa;
    color: #c8202e;
    font-size: 12px;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
}

.admin-notification-footer:hover {
    background: #fff1f2;
    color: #a71926;
}

@media (max-width: 575px) {
    .admin-notification-wrap {
        margin-right: 8px;
    }

    .admin-notification-button {
        width: 38px;
        height: 38px;
    }

    .navbar-user-name {
        display: none;
    }
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toggle sidebar admin pada tampilan desktop dan mobile.
    const toggle = document.getElementById('adminSidebarToggle');
    const backdrop = document.getElementById('adminSidebarBackdrop');
    const sidebar = document.querySelector('.admin-sidebar');

    if (toggle && backdrop && sidebar) {
        sidebar.id = 'adminSidebar';

        function openSidebar() {
            document.body.classList.add('admin-sidebar-open');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu navigasi');
            toggle.innerHTML = '<i class="bi bi-x-lg"></i>';
        }

        function closeSidebar() {
            document.body.classList.remove('admin-sidebar-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu navigasi');
            toggle.innerHTML = '<i class="bi bi-list"></i>';
        }

        toggle.addEventListener('click', function () {
            if (document.body.classList.contains('admin-sidebar-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        backdrop.addEventListener('click', closeSidebar);

        sidebar.querySelectorAll('a.admin-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 992) {
                    closeSidebar();
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 992) {
                closeSidebar();
            }
        });
    }

    // Elemen notifikasi pesanan.
    const bell = document.getElementById('adminNotificationButton');
    const dropdown = document.getElementById('adminNotificationDropdown');
    const badge = document.getElementById('adminNotificationBadge');
    const ordersBadge = document.getElementById('adminOrderNotificationBadge');
    const countLabel = document.getElementById('adminNotificationCount');
    const list = document.getElementById('adminNotificationList');
    const wrap = document.getElementById('adminNotificationWrap');

    if (!bell || !dropdown || !badge || !countLabel || !list || !wrap) {
        return;
    }

    const endpoint = @json(route('admin.notifications.index'));
    const readUrlTemplate = @json(route('admin.notifications.read', ['notification' => '__NOTIFICATION_ID__']));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    let previousCount = null;
    let busy = false;

    bell.addEventListener('click', function () {
        dropdown.hidden = !dropdown.hidden;
        bell.setAttribute('aria-expanded', dropdown.hidden ? 'false' : 'true');
    });

    document.addEventListener('click', function (event) {
        if (!wrap.contains(event.target)) {
            dropdown.hidden = true;
            bell.setAttribute('aria-expanded', 'false');
        }
    });

    function soundAlert() {
        try {
            const AudioContextClass = window.AudioContext || window.webkitAudioContext;

            if (!AudioContextClass) {
                return;
            }

            const context = new AudioContextClass();
            const oscillator = context.createOscillator();
            const gain = context.createGain();

            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(880, context.currentTime);
            oscillator.frequency.setValueAtTime(1174, context.currentTime + 0.12);

            gain.gain.setValueAtTime(0.0001, context.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.10, context.currentTime + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.0001, context.currentTime + 0.32);

            oscillator.connect(gain);
            gain.connect(context.destination);
            oscillator.start();
            oscillator.stop(context.currentTime + 0.33);
            oscillator.onended = function () {
                context.close();
            };
        } catch (error) {
            // Suara dapat dibatasi browser sampai ada interaksi pengguna.
        }
    }

    function formatNotificationTime(value) {
        if (!value) {
            return '';
        }

        const date = new Date(value);
        if (Number.isNaN(date.getTime())) {
            return String(value);
        }

        return date.toLocaleString('id-ID', {
            dateStyle: 'short',
            timeStyle: 'short'
        });
    }

    function render(items) {
        list.replaceChildren();

        if (!Array.isArray(items) || items.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'admin-notification-empty';
            empty.textContent = 'Belum ada notifikasi pesanan.';
            list.appendChild(empty);
            return;
        }

        items.forEach(function (item) {
            // Laravel mengirim isi notifikasi database di dalam properti "data".
            const payload = item.data || item;
            const notificationId = item.id;
            const targetUrl = payload.url || @json(route('admin.orders.index'));
            const readUrl = notificationId
                ? readUrlTemplate.replace('__NOTIFICATION_ID__', encodeURIComponent(notificationId))
                : null;

            const link = document.createElement('a');
            link.className = 'admin-notification-item' + (item.read_at ? '' : ' is-unread');
            link.href = targetUrl;

            const title = document.createElement('strong');
            title.textContent = payload.title || 'Pesanan baru';

            const message = document.createElement('p');
            message.textContent = payload.message || 'Ada pesanan baru yang perlu diperiksa.';

            const time = document.createElement('small');
            time.textContent = formatNotificationTime(item.created_at);

            link.append(title, message, time);

            link.addEventListener('click', function (event) {
                if (!readUrl) {
                    return;
                }

                event.preventDefault();

                fetch(readUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                }).catch(function () {
                    // Tetap buka detail pesanan jika penandaan sudah dibaca gagal.
                }).finally(function () {
                    window.location.href = targetUrl;
                });
            });

            list.appendChild(link);
        });
    }

    async function refreshNotifications() {
        if (busy) {
            return;
        }

        busy = true;

        try {
            const response = await fetch(endpoint, {
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            const unread = Number(data.unread_count || 0);

            badge.textContent = unread > 99 ? '99+' : String(unread);
            badge.hidden = unread === 0;

            if (ordersBadge) {
                ordersBadge.textContent = unread > 99 ? '99+' : String(unread);
                ordersBadge.hidden = unread === 0;
            }

            countLabel.textContent = unread + ' belum dibaca';
            render(data.notifications || []);

            if (previousCount !== null && unread > previousCount) {
                soundAlert();
            }

            previousCount = unread;
        } catch (error) {
            // Kegagalan polling tidak boleh mengganggu halaman admin.
        } finally {
            busy = false;
        }
    }

    refreshNotifications();
    window.setInterval(refreshNotifications, 10000);
});
</script>
@endpush
