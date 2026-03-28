<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Sign In - Birdlin</title>
<!-- Bootstrap 5 CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('assets/css/birdlin.css') }}" />
<style>
:root {
  --font: 'Plus Jakarta Sans', sans-serif;
  --ind: #4F46E5;
  --ind-m: #4338CA;
  --ind-l: #EEF2FF;
  --pur: #7C3AED;
  --g200: #E2E8F0;
  --g400: #94A3B8;
  --g500: #64748B;
  --g600: #475569;
  --g700: #334155;
  --g800: #1E293B;
  --g900: #0F172A;
  --red: #EF4444;
}
html, body { font-family: var(--font); background: #F8F9FF; height: 100%; margin: 0; overflow: hidden; }
.lp { width: 440px; flex-shrink: 0; height: 100vh; background: linear-gradient(145deg, #4F46E5 0%, #7C3AED 50%, #6D28D9 100%); position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; padding: 48px 52px; color: #fff; }
.lp::before { content: ''; position: absolute; top: -60px; right: -60px; width: 300px; height: 300px; background: rgba(255,255,255,.06); border-radius: 50%; }
.lp::after { content: ''; position: absolute; bottom: -80px; left: -40px; width: 260px; height: 260px; background: rgba(255,255,255,.04); border-radius: 50%; }
.lp-logo a { display: flex; align-items: center; gap: 10px; color: #fff; text-decoration: none; font-size: 20px; font-weight: 800; z-index: 1; position: relative; }
.lp-lm { width: 36px; height: 36px; background: rgba(255,255,255,.2); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
.lp-lm svg { width: 20px; height: 20px; fill: #fff; }
.lp-main { z-index: 1; position: relative; }
.lp-tag { font-size: 28px; font-weight: 800; line-height: 1.25; margin-bottom: 16px; }
.lp-sub { font-size: 15px; color: rgba(255,255,255,.7); line-height: 1.6; margin-bottom: 32px; }
.feat { display: flex; flex-direction: column; gap: 12px; }
.fi { display: flex; align-items: center; gap: 12px; }
.fi-dot { width: 30px; height: 30px; border-radius: 8px; background: rgba(255,255,255,.15); display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
.fi-text { font-size: 13px; color: rgba(255,255,255,.8); font-weight: 500; }
.lp-quote { font-size: 12px; color: rgba(255,255,255,.5); line-height: 1.6; border-top: 1px solid rgba(255,255,255,.15); padding-top: 16px; z-index: 1; position: relative; }

.role { border: 1.5px solid var(--g200); border-radius: 10px; padding: 14px 12px; text-align: center; cursor: pointer; transition: all .18s; background: #fff; }
.role:hover { border-color: var(--ind-m); background: var(--ind-l); }
.role.sel { border-color: var(--ind); background: var(--ind-l); }
.role.sel .role-label { color: var(--ind); }
.role-ic { font-size: 22px; margin-bottom: 6px; }
.role-label { font-size: 12px; font-weight: 700; color: var(--g700); }
.role-sub { font-size: 10px; color: var(--g400); margin-top: 2px; }
.pw-wrap { position: relative; }
.pw-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 13px; color: var(--g400); padding: 2px; }
.sbtn { width: 100%; background: linear-gradient(135deg, var(--ind), var(--pur)); color: #fff; border: none; border-radius: 9px; padding: 13px; font-size: 14px; font-weight: 700; transition: all .18s; letter-spacing: .2px; }
.sbtn:hover { opacity: .92; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(79,70,229,.35); color: #fff; }
.field-err { font-size: 11px; color: var(--red); display: block; margin-top: 4px; }
.rp-card { background: #fff; border-radius: 18px; box-shadow: 0 4px 32px rgba(79,70,229,.08), 0 1px 4px rgba(0,0,0,.05); padding: 40px 40px; width: 100%; max-width: 460px; }
.rp { flex: 1; height: 100vh; overflow-y: auto; background: #F8F9FF; background-image: radial-gradient(circle, var(--g200) 1px, transparent 1px); background-size: 28px 28px; }
/* ── Mobile overrides ─────────────────────────────── */
@media (max-width: 780px) {
  body { height: auto !important; overflow-y: auto !important; overflow: visible !important; }
  .lp  { display: none !important; }
  .rp  { background: linear-gradient(160deg,#3730A3 0%,#6D28D9 55%,#7C3AED 100%) !important;
         background-image: none !important;
         min-height: 100vh; height: auto !important; overflow-y: auto !important;
         padding: 36px 20px 28px !important; flex-direction: column !important; align-items: center !important; }
  /* brand header on mobile */
  .mob-brand { display: flex !important; }
  /* card */
  .rp-card   { padding: 28px 24px; border-radius: 20px;
               box-shadow: 0 20px 60px rgba(0,0,0,.28);
               margin-top: 0; max-width: 400px; }
  /* tab-style role switcher on mobile */
  .role-tabs { display: flex !important; }
  .role-cards{ display: none !important; }
  .role-tab  { flex: 1; padding: 9px 6px; border: 1.5px solid var(--g200);
               border-radius: 8px; text-align: center; cursor: pointer;
               background: #F8FAFC; font-size: 12px; font-weight: 700;
               color: var(--g500); transition: all .18s; }
  .role-tab.sel { background: var(--ind); border-color: var(--ind); color: #fff; }
  .role-tab:not(.sel):hover { border-color: var(--ind-m); color: var(--ind); }
  .role-tab-ic { font-size: 16px; display: block; margin-bottom: 3px; }
  /* heading */
  .rp-card h1 { font-size: 1.35rem !important; }
}
</style>
</head>
<body class="d-flex">

<div class="lp d-none d-md-flex">
  <div class="lp-logo">
    <a href="{{ route('home') }}">
      <div class="lp-lm"><svg viewBox="0 0 16 16"><path d="M8 2C5.8 2 4 3.8 4 6c0 1.4.7 2.6 1.8 3.4V11h4.4V9.4C11.3 8.6 12 7.4 12 6c0-2.2-1.8-4-4-4z"/><circle cx="5.5" cy="12.5" r="1.2"/><circle cx="10.5" cy="12.5" r="1.2"/></svg></div>
      <span class="lp-ln">Birdlin</span>
    </a>
  </div>
  <div class="lp-main">
    <div class="lp-tag">Your always-on<br/>receptionist team.</div>
    <div class="lp-sub">Handle calls, capture leads, and book appointments automatically for any business.</div>
    <div class="feat">
      <div class="fi"><div class="fi-dot">📞</div><span class="fi-text">Live call handling via Twilio</span></div>
      <div class="fi"><div class="fi-dot">📅</div><span class="fi-text">Google Calendar & Outlook booking sync</span></div>
      <div class="fi"><div class="fi-dot">📊</div><span class="fi-text">Real-time analytics & agent performance</span></div>
      <div class="fi"><div class="fi-dot">💳</div><span class="fi-text">Stripe billing & usage tracking</span></div>
      <div class="fi"><div class="fi-dot">🔗</div><span class="fi-text">Zapier, HubSpot & CRM integrations</span></div>
    </div>
  </div>
  <div class="lp-foot">
    <div class="lp-quote">"Birdlin answered 94% of our calls and booked 3x more appointments than our old voicemail system."<br/><strong class="text-white-50">- Mike T., Mike's Plumbing Co.</strong></div>
  </div>
</div>

<div class="rp d-flex align-items-center justify-content-center w-100 p-4">
<!-- Mobile brand header (visible only on mobile, above the card) -->
<div class="mob-brand" style="display:none; flex-direction:column; align-items:center; margin-bottom:28px; text-align:center;">
  <div style="width:54px;height:54px;background:rgba(255,255,255,.18);border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:12px;backdrop-filter:blur(8px);">
    <svg viewBox="0 0 16 16" style="width:28px;height:28px;fill:#fff"><path d="M8 2C5.8 2 4 3.8 4 6c0 1.4.7 2.6 1.8 3.4V11h4.4V9.4C11.3 8.6 12 7.4 12 6c0-2.2-1.8-4-4-4z"/><circle cx="5.5" cy="12.5" r="1.2"/><circle cx="10.5" cy="12.5" r="1.2"/></svg>
  </div>
  <div style="font-size:22px;font-weight:800;color:#fff;letter-spacing:-.5px">Birdlin</div>
  <div style="font-size:12px;color:rgba(255,255,255,.65);margin-top:4px;">AI-powered receptionist platform</div>
</div>

  <div class="rp-card">
    <div class="mb-4">
      <h1 class="h4 fw-bold mb-1" style="color:var(--g900); letter-spacing:-.5px">Welcome back 👋</h1>
      <p class="text-secondary small mb-0">Sign in to continue to your Birdlin account</p>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger py-2 px-3 small border-0 mb-3" style="border-radius:9px;background:#FEF2F2;color:#DC2626;border:1px solid #FECACA !important;">{{ $errors->first() }}</div>
    @endif

    @if (session('status'))
      <div class="alert alert-success py-2 px-3 small border-0 mb-3" style="border-radius:9px;">{{ session('status') }}</div>
    @endif

    <!-- Desktop: card-style role selector -->
    <div class="role-cards row g-2 mb-4">
      <div class="col-4">
        <div class="role {{ old('role', 'agent') === 'agent' ? 'sel' : '' }}" id="role-agent" onclick="selectRole('agent')" role="button" tabindex="0">
          <div class="role-ic">🎧</div>
          <div class="role-label">Agent</div>
          <div class="role-sub">Receptionist</div>
        </div>
      </div>
      <div class="col-4">
        <div class="role {{ old('role') === 'client' ? 'sel' : '' }}" id="role-client" onclick="selectRole('client')" role="button" tabindex="0">
          <div class="role-ic">🏢</div>
          <div class="role-label">Client</div>
          <div class="role-sub">Business owner</div>
        </div>
      </div>
      <div class="col-4">
        <div class="role {{ old('role') === 'admin' ? 'sel' : '' }}" id="role-admin" onclick="selectRole('admin')" role="button" tabindex="0">
          <div class="role-ic">⚙️</div>
          <div class="role-label">Admin</div>
          <div class="role-sub">Platform admin</div>
        </div>
      </div>
    </div>

    <!-- Mobile: tab-pill role selector -->
    <div class="role-tabs gap-2 mb-4" style="display:none">
      <div class="role-tab {{ old('role', 'agent') === 'agent' ? 'sel' : '' }}" id="tab-agent" onclick="selectRole('agent')" role="button" tabindex="0">
        <span class="role-tab-ic">🎧</span>Agent
      </div>
      <div class="role-tab {{ old('role') === 'client' ? 'sel' : '' }}" id="tab-client" onclick="selectRole('client')" role="button" tabindex="0">
        <span class="role-tab-ic">🏢</span>Client
      </div>
      <div class="role-tab {{ old('role') === 'admin' ? 'sel' : '' }}" id="tab-admin" onclick="selectRole('admin')" role="button" tabindex="0">
        <span class="role-tab-ic">⚙️</span>Admin
      </div>
    </div>

    <form action="{{ route('login.attempt') }}" method="POST" id="loginForm">
      @csrf
      <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'agent') }}" />

      <div class="mb-3">
        <label class="form-label small fw-semibold mb-1" style="color:var(--g600)" for="email">Email Address</label>
        <input class="form-control @error('email') is-invalid @enderror shadow-none" style="border:1.5px solid var(--g200); border-radius:9px; font-size:14px; padding:11px 14px; color:var(--g800);" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="email" />
        @error('email')
          <span class="field-err">{{ $message }}</span>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label small fw-semibold mb-1" style="color:var(--g600)" for="pw">Password</label>
        <div class="pw-wrap">
          <input class="form-control @error('password') is-invalid @enderror shadow-none" style="border:1.5px solid var(--g200); border-radius:9px; font-size:14px; padding:11px 14px; padding-right:60px; color:var(--g800);" type="password" id="pw" name="password" placeholder="••••••••" autocomplete="current-password" />
          <button class="pw-toggle" onclick="togglePw()" id="pwBtn" type="button">Show</button>
        </div>
        @error('password')
          <span class="field-err">{{ $message }}</span>
        @enderror
      </div>

      <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="form-check m-0">
          <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} style="accent-color:var(--ind)" />
          <label class="form-check-label small" style="color:var(--g500)" for="remember">Keep me signed in</label>
        </div>
        <a href="#" class="small text-decoration-none fw-semibold" style="color:var(--ind)">Forgot password?</a>
      </div>

      <button class="btn sbtn fw-bold" id="loginBtn" type="submit">Sign in to Birdlin</button>
    </form>

    <div class="text-center small mt-4 pt-3" style="border-top:1px solid var(--g200); color:var(--g500)">Don't have an account? <a href="#" class="text-decoration-none fw-semibold" style="color:var(--ind)">Request access →</a></div>
  </div>
</div>

<!-- Bootstrap 5 JS Bundle CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<script>
let role = document.getElementById('roleInput').value;

function selectRole(nextRole) {
  role = nextRole;
  document.getElementById('roleInput').value = nextRole;
  // Update card-style selectors
  document.querySelectorAll('.role').forEach((el) => el.classList.remove('sel'));
  const cardEl = document.getElementById(`role-${nextRole}`);
  if (cardEl) { cardEl.classList.add('sel'); }
  // Update tab-style selectors
  document.querySelectorAll('.role-tab').forEach((el) => el.classList.remove('sel'));
  const tabEl = document.getElementById(`tab-${nextRole}`);
  if (tabEl) { tabEl.classList.add('sel'); }
}

function togglePw() {
  const input = document.getElementById('pw');
  const button = document.getElementById('pwBtn');

  if (input.type === 'password') {
    input.type = 'text';
    button.textContent = 'Hide';
  } else {
    input.type = 'password';
    button.textContent = 'Show';
  }
}

document.getElementById('loginForm').addEventListener('submit', () => {
  const button = document.getElementById('loginBtn');
  button.textContent = 'Signing in...';
  button.disabled = true;
});

document.querySelectorAll('.role').forEach((element) => {
  element.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      element.click();
    }
  });
});
</script>
</body>
</html>
