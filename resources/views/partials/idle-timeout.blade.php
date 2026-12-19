@php
    $idleService = app(\App\Services\IdleTimeoutService::class);
    $idleUser = auth()->user();
    $shouldRenderIdle = $idleUser
        && $idleService->isEnabled()
        && ! request()->routeIs('idle.*', 'two-factor.*', 'login', 'register', 'password.*', 'verification.*')
        && ! $idleService->isExcludedRoute(request());
@endphp

@if ($shouldRenderIdle)
    @php
        $idleConfig = $idleService->clientConfig(request(), $idleUser);
    @endphp

    {{-- Peringatan sebelum layar dikunci --}}
    <div id="simrs-idle-warning" class="d-none" style="position: fixed; bottom: 1rem; right: 1rem; z-index: 99990; max-width: 360px;">
        <div class="card card-warning shadow-lg mb-0 border border-warning">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <span class="font-weight-bold text-sm">
                    <i class="fas fa-hourglass-half mr-1"></i> Sesi Akan Dikunci
                </span>
            </div>
            <div class="card-body py-2 px-3 text-xs">
                <p class="mb-2">
                    Tidak ada aktivitas. Layar akan dikunci dalam
                    <strong id="simrs-idle-warn-sec">{{ $idleConfig['warning'] }}</strong> detik.
                </p>
                <button type="button" id="simrs-idle-continue-btn" class="btn btn-warning btn-xs btn-block font-weight-bold">
                    <i class="fas fa-mouse-pointer mr-1"></i> Lanjutkan Bekerja
                </button>
            </div>
        </div>
    </div>

    {{-- Overlay kunci layar (menjaga state & isian form tetap utuh di DOM) --}}
    <div id="simrs-idle-lock-overlay" class="d-none" role="dialog" aria-modal="true" aria-labelledby="simrs-idle-lock-title"
        style="position: fixed; inset: 0; z-index: 99999; background: rgba(15, 23, 42, 0.92); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); display: flex; align-items: center; justify-content: center; padding: 1rem;">
        <div class="card card-outline card-warning shadow-lg mb-0" style="width: 100%; max-width: 380px;">
            <div class="card-header text-center py-3">
                <h5 id="simrs-idle-lock-title" class="mb-1 font-weight-bold text-dark">
                    <i class="fas fa-lock text-warning mr-1"></i> Layar Terkunci (Idle)
                </h5>
                <div class="text-sm font-weight-bold text-primary">{{ $idleUser->name }}</div>
                <div class="text-xs text-muted">{{ $idleUser->username ?? $idleUser->email }}</div>
            </div>
            <div class="card-body pt-3 pb-2">
                <p class="text-xs text-muted text-center mb-2">
                    Halaman dan isian form Anda tetap aman. Masukkan password untuk melanjutkan.
                </p>
                <div class="alert alert-warning py-1 px-2 text-xs text-center mb-3">
                    Logout penuh dalam <strong id="simrs-idle-grace-sec">--:--</strong>
                </div>

                <form id="simrs-idle-unlock-form" autocomplete="off">
                    <div class="input-group input-group-sm mb-2">
                        <input type="password" id="simrs-idle-password" class="form-control"
                            placeholder="Masukkan password Anda" autocomplete="current-password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-key"></span>
                            </div>
                        </div>
                    </div>
                    <div id="simrs-idle-error" class="text-danger text-xs mb-2 d-none"></div>
                    <button type="submit" id="simrs-idle-unlock-btn" class="btn btn-primary btn-sm btn-block">
                        <i class="fas fa-unlock mr-1"></i> Buka Kunci
                    </button>
                </form>
            </div>
            <div class="card-footer text-center py-2 bg-white">
                <form id="simrs-idle-logout-form" action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-link btn-xs text-muted">
                        <i class="fas fa-sign-out-alt mr-1"></i> Keluar / Ganti Akun
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            if (window.__simrsIdleInit) return;
            window.__simrsIdleInit = true;

            var cfg = @json($idleConfig);
            var storageKey = 'simrs_idle_' + cfg.userKey;
            var lastActivityMs = Date.now();
            var lastThrottleMs = 0;
            var lastHeartbeatMs = Date.now();
            var isLocked = Boolean(cfg.locked);
            var lockedAtMs = cfg.lockedAt ? (cfg.lockedAt * 1000) : null;

            var warningEl = document.getElementById('simrs-idle-warning');
            var warnSecEl = document.getElementById('simrs-idle-warn-sec');
            var continueBtn = document.getElementById('simrs-idle-continue-btn');
            var overlayEl = document.getElementById('simrs-idle-lock-overlay');
            var graceSecEl = document.getElementById('simrs-idle-grace-sec');
            var unlockForm = document.getElementById('simrs-idle-unlock-form');
            var passwordInput = document.getElementById('simrs-idle-password');
            var errorEl = document.getElementById('simrs-idle-error');
            var unlockBtn = document.getElementById('simrs-idle-unlock-btn');

            function getCsrfToken() {
                var meta = document.querySelector('meta[name="csrf-token"]');
                return meta ? meta.getAttribute('content') : '';
            }

            function formatMmSs(sec) {
                var s = Math.max(0, Math.floor(sec));
                var m = Math.floor(s / 60);
                var r = s % 60;
                return String(m).padStart(2, '0') + ':' + String(r).padStart(2, '0');
            }

            function broadcast(payload) {
                try {
                    localStorage.setItem(storageKey, JSON.stringify(payload));
                } catch (e) {}
            }

            function hideWarning() {
                if (warningEl) warningEl.classList.add('d-none');
            }

            function showWarning(secondsLeft) {
                if (!warningEl) return;
                if (warnSecEl) warnSecEl.textContent = String(Math.max(0, secondsLeft));
                warningEl.classList.remove('d-none');
            }

            function showLockOverlay(serverLockedAtSec) {
                isLocked = true;
                lockedAtMs = serverLockedAtSec ? (serverLockedAtSec * 1000) : (lockedAtMs || Date.now());
                hideWarning();
                if (errorEl) {
                    errorEl.textContent = '';
                    errorEl.classList.add('d-none');
                }
                if (passwordInput) {
                    passwordInput.value = '';
                }
                if (overlayEl) {
                    overlayEl.classList.remove('d-none');
                    overlayEl.style.display = 'flex';
                }
                if (passwordInput) {
                    setTimeout(function () { passwordInput.focus(); }, 50);
                }
            }

            function hideLockOverlay() {
                isLocked = false;
                lockedAtMs = null;
                lastActivityMs = Date.now();
                lastHeartbeatMs = Date.now();
                hideWarning();
                if (overlayEl) {
                    overlayEl.classList.add('d-none');
                }
            }

            function postJson(url, body) {
                return fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(body || {})
                });
            }

            function lockNow(notifyServer) {
                if (isLocked) return;
                var nowSec = Math.floor(Date.now() / 1000);
                showLockOverlay(nowSec);
                broadcast({ type: 'locked', lockedAt: nowSec, at: Date.now() });

                if (notifyServer) {
                    postJson(cfg.urls.lock, {}).then(function (res) {
                        if (res.status === 401) {
                            window.location.href = cfg.urls.login;
                        }
                    }).catch(function () {});
                }
            }

            function markActive(fromBroadcast) {
                if (isLocked) return;
                var now = Date.now();
                if (!fromBroadcast && (now - lastThrottleMs) < 1000) {
                    return;
                }
                lastThrottleMs = now;
                lastActivityMs = now;
                hideWarning();

                if (!fromBroadcast) {
                    broadcast({ type: 'activity', at: now });
                }
            }

            ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart'].forEach(function (evt) {
                window.addEventListener(evt, function () { markActive(false); }, { passive: true });
            });

            if (continueBtn) {
                continueBtn.addEventListener('click', function () {
                    markActive(false);
                    sendHeartbeat(true);
                });
            }

            window.addEventListener('storage', function (e) {
                if (e.key !== storageKey || !e.newValue) return;
                try {
                    var msg = JSON.parse(e.newValue);
                    if (msg.type === 'activity' && !isLocked) {
                        lastActivityMs = Math.max(lastActivityMs, msg.at || Date.now());
                        hideWarning();
                    } else if (msg.type === 'locked' && !isLocked) {
                        showLockOverlay(msg.lockedAt);
                    } else if (msg.type === 'unlocked' && isLocked) {
                        hideLockOverlay();
                    } else if (msg.type === 'logout') {
                        window.location.href = cfg.urls.login;
                    }
                } catch (err) {}
            });

            function sendHeartbeat(force) {
                if (isLocked) return;
                if (!force && lastActivityMs <= lastHeartbeatMs) return;

                lastHeartbeatMs = Date.now();
                postJson(cfg.urls.heartbeat, {}).then(function (res) {
                    if (res.status === 401) {
                        broadcast({ type: 'logout', at: Date.now() });
                        window.location.href = cfg.urls.login;
                        return;
                    }
                    if (res.status === 423) {
                        return res.json().then(function (data) {
                            showLockOverlay(data.lockedAt);
                        });
                    }
                }).catch(function () {});
            }

            setInterval(sendHeartbeat, cfg.heartbeat * 1000);

            setInterval(function () {
                if (isLocked) {
                    var elapsedLockSec = Math.floor((Date.now() - (lockedAtMs || Date.now())) / 1000);
                    var graceLeft = cfg.grace - elapsedLockSec;
                    if (graceSecEl) {
                        graceSecEl.textContent = formatMmSs(graceLeft);
                    }
                    if (graceLeft <= 0) {
                        postJson(cfg.urls.heartbeat, {}).finally(function () {
                            broadcast({ type: 'logout', at: Date.now() });
                            window.location.href = cfg.urls.login;
                        });
                    }
                    return;
                }

                var idleSec = Math.floor((Date.now() - lastActivityMs) / 1000);
                if (idleSec >= cfg.timeout) {
                    lockNow(true);
                } else if (cfg.warning > 0 && idleSec >= (cfg.timeout - cfg.warning)) {
                    showWarning(cfg.timeout - idleSec);
                } else {
                    hideWarning();
                }
            }, 1000);

            if (unlockForm) {
                unlockForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    if (!passwordInput) return;

                    var pwd = passwordInput.value;
                    if (!pwd) return;

                    if (unlockBtn) unlockBtn.disabled = true;
                    if (errorEl) errorEl.classList.add('d-none');

                    postJson(cfg.urls.unlock, { password: pwd })
                        .then(function (res) {
                            if (res.ok) {
                                hideLockOverlay();
                                broadcast({ type: 'unlocked', at: Date.now() });
                                return;
                            }
                            if (res.status === 401) {
                                broadcast({ type: 'logout', at: Date.now() });
                                window.location.href = cfg.urls.login;
                                return;
                            }
                            if (res.status === 419) {
                                window.location.reload();
                                return;
                            }
                            return res.json().then(function (data) {
                                if (errorEl) {
                                    errorEl.textContent = (data && data.message) ? data.message : 'Password tidak sesuai.';
                                    errorEl.classList.remove('d-none');
                                }
                                passwordInput.select();
                            });
                        })
                        .catch(function () {
                            if (errorEl) {
                                errorEl.textContent = 'Gagal menghubungi server. Coba lagi.';
                                errorEl.classList.remove('d-none');
                            }
                        })
                        .finally(function () {
                            if (unlockBtn) unlockBtn.disabled = false;
                        });
                });
            }

            if (isLocked) {
                showLockOverlay(cfg.lockedAt);
            }
        })();
    </script>
@endif
