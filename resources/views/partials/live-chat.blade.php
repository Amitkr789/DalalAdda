{{-- resources/views/partials/live-chat.blade.php --}}
<style>
.lc{display:grid;grid-template-columns:1.15fr .85fr;gap:36px;align-items:center;margin:28px 0;padding:44px;border-radius:28px;color:#fff;
    background:radial-gradient(circle at 90% 5%,rgba(255,46,136,.4),transparent 45%),radial-gradient(circle at 5% 100%,rgba(124,58,237,.5),transparent 50%),#131a2a}
.lc-soon{display:inline-block;border:1px solid rgba(255,255,255,.25);border-radius:50px;padding:7px 14px;font-size:12px;font-weight:700}
.lc h2{font-size:clamp(30px,4vw,46px);font-weight:800;margin:16px 0 10px;color:#fff}
.lc h2 span{color:#ff7ab8}
.lc-copy>p{color:#d1d5db}
.lc-points{list-style:none;padding:0;margin:20px 0 24px;display:grid;gap:12px;font-size:14px}
.lc-points i{width:34px;height:34px;line-height:34px;text-align:center;border-radius:10px;background:rgba(255,255,255,.09);color:#ff7ab8;margin-right:10px}
.lc-wait{display:flex;flex-wrap:wrap;gap:8px}
.lc-wait input{flex:1 1 220px;border:0;border-radius:50px;padding:13px 18px}
.lc-btn{display:inline-block;border:0;border-radius:50px;padding:13px 26px;font-weight:700;color:#fff;background:linear-gradient(45deg,#e91e75,#ff5ca8)}

.lc-phone{justify-self:center;width:100%;max-width:300px;padding:10px;border-radius:46px;background:#05070d;box-shadow:0 0 0 2px #394056,0 30px 60px rgba(0,0,0,.45)}
.lc-screen{display:flex;flex-direction:column;height:560px;border-radius:37px;overflow:hidden;background:#f6f4f9;color:#111827;font-size:13px}
.lc-island{width:90px;height:24px;border-radius:20px;background:#05070d;margin:9px auto 0;flex:none}
.lc-top{display:flex;align-items:center;gap:10px;padding:10px 14px 12px;background:#fff;border-bottom:1px solid #ece9f1}
.lc-screen .lc-top{margin-top:0}
.lc-av{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;color:#fff;font-weight:800;background:linear-gradient(135deg,#7c3aed,#ff2e88)}
.lc-top small{display:block;color:#15803d;font-weight:600}
.lc-body{flex:1;display:flex;flex-direction:column;justify-content:flex-end;gap:8px;padding:14px 12px}
.lc-msg{max-width:82%;padding:9px 13px;border-radius:18px 18px 18px 5px;background:#fff;box-shadow:0 1px 2px rgba(17,24,39,.08)}
.lc-msg.me{align-self:flex-end;border-radius:18px 18px 5px 18px;color:#fff;background:linear-gradient(45deg,#e91e75,#ff5ca8)}
.lc-note{align-self:center;font-size:11.5px;font-weight:700;color:#6d28d9;background:#ede7fb;border-radius:50px;padding:5px 12px}
.lc-dots{display:flex;gap:4px;width:max-content}
.lc-dots b{width:6px;height:6px;border-radius:50%;background:#9ca3af;animation:lcDot 1s infinite}
.lc-dots b:nth-child(2){animation-delay:.15s}.lc-dots b:nth-child(3){animation-delay:.3s}
@keyframes lcDot{50%{transform:translateY(-4px)}}
.lc-input{display:flex;gap:8px;align-items:center;padding:10px 12px 18px;background:#fff}
.lc-input span{flex:1;background:#f3f4f6;border-radius:50px;padding:10px 14px;color:#6b7280}
.lc-input i{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;color:#fff;background:#e91e75}
.lc.is-ready .lc-body>*{opacity:0}
.lc.is-ready.is-on .lc-body>*{animation:lcIn .4s forwards;animation-delay:calc(var(--n)*.8s)}
@keyframes lcIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
@media(prefers-reduced-motion:reduce){.lc.is-ready .lc-body>*{opacity:1;animation:none!important}.lc-dots b{animation:none}}
@media(max-width:768px){.lc{grid-template-columns:1fr;padding:28px 16px;border-radius:20px}}
</style>

<section class="lc" id="live-chat">
    <div class="lc-copy">
        <span class="lc-soon">Launching soon, 18+ only</span>
        <h2>Dalal Adda <span>Live Chat</span></h2>
        <p>Meet new people and chat only when you both agree.</p>
        <ul class="lc-points">
            <li><i class="fa-solid fa-handshake"></i>Chat starts only after the request is accepted</li>
            <li><i class="fa-solid fa-user-shield"></i>Verified members, 18+ only</li>
            <li><i class="fa-solid fa-eye-slash"></i>Your phone number stays private</li>
            <li><i class="fa-solid fa-ban"></i>Block and report in one tap</li>
        </ul>

        @if(session('waitlist'))
            <p class="fw-bold" role="status">{{ session('waitlist') }}</p>
        @elseif(Route::has('chat.waitlist'))
            <form method="POST" action="{{ route('chat.waitlist') }}">
                @csrf
                <div class="lc-wait">
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Your email" aria-label="Email" required>
                    <button type="submit" class="lc-btn">Notify me</button>
                </div>
                <label class="small mt-2 d-block"><input type="checkbox" name="adult" value="1" required> I am 18 years old or above</label>
                @if($errors->has('email') || $errors->has('adult'))
                    <div class="small mt-1 text-warning">{{ $errors->first('email') ?: $errors->first('adult') }}</div>
                @endif
            </form>
        @else
            <span class="lc-btn">Coming Soon</span>
        @endif
    </div>

    <div class="lc-phone" role="img" aria-label="Preview of Live Chat on a phone">
        <div class="lc-screen" aria-hidden="true">
            <div class="lc-island"></div>
            <div class="lc-top">
                <div class="lc-av">P</div>
                <div><strong>Priya</strong><small>Online (preview)</small></div>
            </div>
            <div class="lc-body">
                <div class="lc-note" style="--n:0">Chat request accepted</div>
                <div class="lc-msg" style="--n:1">Hi! Are you from Mumbai too?</div>
                <div class="lc-msg me" style="--n:2">Yes, from Thane. You?</div>
                <div class="lc-msg" style="--n:3">I’m from Panvel 🙂</div>
                <div class="lc-msg me" style="--n:4">Nice! How was your Sunday?</div>
                <div class="lc-msg lc-dots" style="--n:5"><b></b><b></b><b></b></div>
            </div>
            <div class="lc-input"><span>Type a message</span><i class="fa-solid fa-paper-plane"></i></div>
        </div>
    </div>
</section>

<script>
(function () {
    var box = document.getElementById('live-chat');
    if (!('IntersectionObserver' in window)) return;
    box.classList.add('is-ready');
    new IntersectionObserver(function (entries, watcher) {
        if (entries[0].isIntersecting) { box.classList.add('is-on'); watcher.disconnect(); }
    }, { threshold: 0.25 }).observe(box);
})();
</script>
