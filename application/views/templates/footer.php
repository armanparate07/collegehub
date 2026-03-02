<footer>
    <div class="container">
        <div class="row g-4">
            <!-- Brand + social -->
            <div class="col-lg-4 col-md-6">
                <div class="fb mb-3">
                    <i class="bi bi-mortarboard-fill me-2"></i>CollegeInfoHub
                </div>
                <p style="font-size:.875rem;line-height:1.75;color:rgba(255,255,255,.5);max-width:300px;margin-bottom:20px">
                    India's most trusted college discovery platform. Compare colleges, read reviews and find the right fit for your career.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="sl"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="sl"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="sl"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="sl"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="sl"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <!-- Explore -->
            <div class="col-lg-2 col-md-3 col-6">
                <div class="ft">Explore</div>
                <a href="<?php echo base_url('colleges'); ?>?category=engineering" class="fl">Engineering</a>
                <a href="<?php echo base_url('colleges'); ?>?category=medical" class="fl">Medical</a>
                <a href="<?php echo base_url('colleges'); ?>?category=management" class="fl">Management</a>
                <a href="<?php echo base_url('colleges'); ?>?category=law" class="fl">Law</a>
                <a href="<?php echo base_url('colleges'); ?>?category=arts" class="fl">Arts &amp; Science</a>
                <a href="<?php echo base_url('colleges'); ?>?category=pharmacy" class="fl">Pharmacy</a>
            </div>

            <!-- Quick links -->
            <div class="col-lg-2 col-md-3 col-6">
                <div class="ft">Quick Links</div>
                <a href="<?php echo base_url(); ?>" class="fl">Home</a>
                <a href="<?php echo base_url('colleges'); ?>" class="fl">All Colleges</a>
                <a href="<?php echo base_url('colleges/post'); ?>" class="fl">Post a College</a>
                <a href="<?php echo base_url('auth/login'); ?>" class="fl">Login</a>
                <a href="<?php echo base_url('auth/signup'); ?>" class="fl">Sign Up Free</a>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-4 col-md-6">
                <div class="ft">Stay Updated</div>
                <p style="font-size:.84rem;color:rgba(255,255,255,.45);margin-bottom:14px">
                    Get college admissions news and exam alerts delivered to your inbox.
                </p>
                <div style="display:flex;gap:8px">
                    <input type="email" placeholder="Enter your email"
                           style="flex:1;border:1.5px solid rgba(255,255,255,.12);background:rgba(255,255,255,.06);border-radius:8px;padding:10px 14px;font-size:.85rem;font-family:inherit;color:#fff;outline:none;">
                    <button style="background:var(--red);color:#fff;border:none;border-radius:8px;padding:10px 16px;font-weight:700;font-size:.85rem;cursor:pointer;white-space:nowrap;font-family:inherit">
                        Subscribe
                    </button>
                </div>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <p style="font-size:.78rem;margin:0;color:rgba(255,255,255,.3)">
                &copy; <?php echo date('Y'); ?> CollegeInfoHub. All rights reserved.
            </p>
            <div style="display:flex;gap:20px">
                <a href="#" style="font-size:.78rem;color:rgba(255,255,255,.3)">Privacy Policy</a>
                <a href="#" style="font-size:.78rem;color:rgba(255,255,255,.3)">Terms of Use</a>
                <a href="#" style="font-size:.78rem;color:rgba(255,255,255,.3)">Contact Us</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php /* ===================================================
   COLLEGEBOT  —  AI Chatbot Widget
   Embedded directly in footer. No extra view files needed.
   Works for ALL users (logged in + guests) on every page.
   =================================================== */ ?>

<!-- ── Floating Button ──────────────────────────────── -->
<button id="cb_fab" onclick="cbToggle()" title="Ask CollegeBot">
    <svg id="cb_ico_chat" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
        <path d="M2 1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h9.586a2 2 0 0 1 1.414.586l2 2V2a1 1 0 0 0-1-1H2zm0-1h12a2 2 0 0 1 2 2v12.793a.5.5 0 0 1-.854.353l-2.853-2.853a1 1 0 0 0-.707-.293H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z"/>
    </svg>
    <svg id="cb_ico_close" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" style="display:none">
        <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
    </svg>
    <span id="cb_dot"></span>
</button>

<!-- ── Chat Window ──────────────────────────────────── -->
<div id="cb_win">

    <!-- Header -->
    <div id="cb_head">
        <div class="cb_head_left">
            <div class="cb_av_hd">&#11088;</div>
            <div>
                <div class="cb_title">CollegeBot <span class="cb_live">&#9679; Live</span></div>
                <div class="cb_sub">AI guidance &bull; Free for all students</div>
            </div>
        </div>
        <div class="cb_head_btns">
            <button class="cb_hbtn" onclick="cbClear()" title="New conversation">&#8635;</button>
            <button class="cb_hbtn" onclick="cbToggle()" title="Close">&times;</button>
        </div>
    </div>

    <!-- Messages -->
    <div id="cb_msgs">

        <!-- Welcome message -->
        <div class="cb_row cb_bot_row">
            <div class="cb_av">&#11088;</div>
            <div class="cb_bub cb_welcome_bub">
                <p style="margin:0 0 6px 0;font-size:.85rem"><strong>Hi! I am CollegeBot &#128075;</strong></p>
                <p style="margin:0 0 11px 0;font-size:.78rem;color:#475569;line-height:1.5">I help students find the right college in India. Ask me anything about admissions, exams, fees, or careers!</p>
                <div id="cb_chips">
                    <button class="cb_chip" onclick="cbQ('What are the best engineering colleges in India?')">&#127891; Top Engineering Colleges</button>
                    <button class="cb_chip" onclick="cbQ('Explain JEE Main exam eligibility and pattern')">&#128221; JEE Main Guide</button>
                    <button class="cb_chip" onclick="cbQ('NEET 2024 cutoff for government medical colleges')">&#127973; NEET Cutoffs</button>
                    <button class="cb_chip" onclick="cbQ('Top MBA colleges in India with fees and placements')">&#128188; MBA Colleges</button>
                    <button class="cb_chip" onclick="cbQ('How do I choose between two colleges?')">&#9878;&#65039; Compare Colleges</button>
                    <button class="cb_chip" onclick="cbQ('What scholarships are available for engineering students?')">&#128176; Scholarships</button>
                </div>
            </div>
        </div>

    </div><!-- #cb_msgs -->

    <!-- Typing indicator -->
    <div id="cb_typing" style="display:none">
        <div class="cb_av">&#11088;</div>
        <div class="cb_typing_dots"><span></span><span></span><span></span></div>
    </div>

    <!-- Input area -->
    <div id="cb_foot">
        <div id="cb_input_wrap">
            <textarea
                id="cb_txt"
                placeholder="Ask about colleges, exams, fees, careers..."
                rows="1"
                maxlength="1000"
                onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();cbSend();}"
                oninput="this.style.height='auto';this.style.height=Math.min(this.scrollHeight,88)+'px'"
            ></textarea>
            <button id="cb_send_btn" onclick="cbSend()">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855H.766l-.452.18a.5.5 0 0 0-.082.887l.41.26.001.002 4.995 3.178 3.178 4.995.002.002.26.41a.5.5 0 0 0 .886-.083l6-15Zm-1.833 1.89L6.637 10.07l-.215-.338a.5.5 0 0 0-.154-.154l-.338-.215 7.494-7.494 1.178-.471-.47 1.178Z"/>
                </svg>
            </button>
        </div>
        <div id="cb_note">Powered by <strong>DeepSeek AI</strong> &nbsp;&bull;&nbsp; Verify fees &amp; cutoffs on official sites</div>
    </div>

</div><!-- #cb_win -->

<!-- ── Styles ────────────────────────────────────────── -->
<style>
/* FAB */
#cb_fab {
    position: fixed;
    bottom: 28px;
    right: 28px;
    z-index: 99990;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 22px rgba(37,99,235,.5), 0 2px 6px rgba(0,0,0,.15);
    transition: transform .22s ease, box-shadow .22s ease;
    animation: cb_pulse 2.6s ease-in-out infinite;
}
#cb_fab:hover {
    transform: scale(1.12);
    box-shadow: 0 10px 30px rgba(37,99,235,.6);
    animation: none;
}
@keyframes cb_pulse {
    0%,100% { box-shadow: 0 6px 22px rgba(37,99,235,.5), 0 0 0 0 rgba(37,99,235,.4); }
    55%      { box-shadow: 0 6px 22px rgba(37,99,235,.5), 0 0 0 12px rgba(37,99,235,.0); }
}
#cb_dot {
    position: absolute;
    top: 7px;
    right: 7px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #ef4444;
    border: 2.5px solid #fff;
    display: none;
    animation: cb_blink 1.4s ease-in-out infinite;
}
#cb_dot.show { display: block; }
@keyframes cb_blink { 0%,100%{opacity:1} 50%{opacity:.25} }

/* Window */
#cb_win {
    position: fixed;
    bottom: 98px;
    right: 28px;
    z-index: 99989;
    width: 370px;
    max-height: 585px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,.2), 0 4px 16px rgba(0,0,0,.1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transform: scale(.86) translateY(16px);
    opacity: 0;
    pointer-events: none;
    transition: transform .3s cubic-bezier(.34,1.56,.64,1), opacity .22s ease;
    transform-origin: bottom right;
}
#cb_win.cb_open {
    transform: scale(1) translateY(0);
    opacity: 1;
    pointer-events: all;
}

/* Header */
#cb_head {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}
.cb_head_left { display: flex; align-items: center; gap: 11px; }
.cb_av_hd {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.cb_title {
    font-size: .9rem;
    font-weight: 800;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 6px;
    font-family: inherit;
}
.cb_live { font-size: .62rem; color: #4ade80; font-weight: 700; }
.cb_sub  { font-size: .69rem; color: rgba(255,255,255,.42); margin-top: 1px; }
.cb_head_btns { display: flex; gap: 5px; }
.cb_hbtn {
    width: 30px;
    height: 30px;
    border-radius: 7px;
    border: 1px solid rgba(255,255,255,.14);
    background: rgba(255,255,255,.08);
    color: rgba(255,255,255,.65);
    cursor: pointer;
    font-size: .95rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: .15s;
    font-family: inherit;
    line-height: 1;
}
.cb_hbtn:hover { background: rgba(255,255,255,.2); color: #fff; }

/* Messages container */
#cb_msgs {
    flex: 1;
    overflow-y: auto;
    padding: 14px 12px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: #f8fafc;
    scroll-behavior: smooth;
}
#cb_msgs::-webkit-scrollbar { width: 3px; }
#cb_msgs::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

/* Message rows */
.cb_row      { display: flex; gap: 8px; align-items: flex-start; }
.cb_user_row { flex-direction: row-reverse; }

/* Avatar */
.cb_av {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: #fff;
    font-size: .72rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 1px;
}

/* Bubbles */
.cb_bub {
    max-width: 84%;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px 14px 14px 4px;
    padding: 10px 13px;
    font-size: .83rem;
    color: #1e293b;
    line-height: 1.62;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}
.cb_bub p        { margin: 0 0 5px 0; }
.cb_bub p:last-child { margin: 0; }
.cb_bub ul, .cb_bub ol { padding-left: 16px; margin: 5px 0; }
.cb_bub li       { margin-bottom: 3px; }
.cb_bub strong   { color: #1e3a5f; }
.cb_bub code     { background: #f1f5f9; padding: 1px 5px; border-radius: 4px; font-size: .79em; }
.cb_welcome_bub  { background: linear-gradient(135deg, #f0f9ff, #eff6ff); border-color: #bfdbfe; }
.cb_user_bub     {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    border: none;
    border-radius: 14px 14px 4px 14px;
    box-shadow: 0 3px 10px rgba(37,99,235,.28);
}
.cb_user_bub p   { color: #fff; }
.cb_err_bub      { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
.cb_time         { font-size: .6rem; color: #94a3b8; margin-top: 3px; }
.cb_user_row .cb_time { text-align: right; }

/* Quick chips */
#cb_chips { display: flex; flex-wrap: wrap; gap: 5px; }
.cb_chip {
    background: #fff;
    border: 1.5px solid #bfdbfe;
    color: #2563eb;
    border-radius: 20px;
    padding: 4px 10px;
    font-size: .72rem;
    font-weight: 600;
    cursor: pointer;
    transition: .15s;
    font-family: inherit;
    line-height: 1.4;
}
.cb_chip:hover { background: #2563eb; color: #fff; border-color: #2563eb; }

/* Typing indicator */
#cb_typing {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 12px 10px 12px;
    background: #f8fafc;
    flex-shrink: 0;
}
.cb_typing_dots {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 9px 13px;
    display: flex;
    gap: 4px;
    align-items: center;
}
.cb_typing_dots span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #94a3b8;
    animation: cb_dots 1.3s ease-in-out infinite;
}
.cb_typing_dots span:nth-child(2) { animation-delay: .2s; }
.cb_typing_dots span:nth-child(3) { animation-delay: .4s; }
@keyframes cb_dots {
    0%,80%,100% { transform: scale(.55); opacity: .4; }
    40%          { transform: scale(1);   opacity: 1;  }
}

/* Input area */
#cb_foot {
    padding: 10px 12px 13px 12px;
    border-top: 1px solid #e2e8f0;
    background: #fff;
    flex-shrink: 0;
}
#cb_input_wrap {
    display: flex;
    align-items: flex-end;
    gap: 7px;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 13px;
    padding: 7px 7px 7px 13px;
    transition: border-color .15s, box-shadow .15s;
}
#cb_input_wrap:focus-within {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    background: #fff;
}
#cb_txt {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    font-size: .85rem;
    color: #1e293b;
    resize: none;
    font-family: inherit;
    line-height: 1.5;
    max-height: 88px;
    min-height: 21px;
}
#cb_txt::placeholder { color: #94a3b8; }
#cb_send_btn {
    width: 35px;
    height: 35px;
    border-radius: 9px;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform .15s, box-shadow .15s;
    flex-shrink: 0;
}
#cb_send_btn:hover:not(:disabled) {
    transform: scale(1.08);
    box-shadow: 0 4px 12px rgba(37,99,235,.4);
}
#cb_send_btn:disabled { opacity: .38; cursor: not-allowed; transform: none; }
#cb_note {
    font-size: .62rem;
    color: #94a3b8;
    text-align: center;
    margin-top: 6px;
    line-height: 1.4;
}

/* Mobile */
@media (max-width: 480px) {
    #cb_win { width: calc(100vw - 18px); right: 9px; bottom: 86px; max-height: 72vh; }
    #cb_fab { bottom: 20px; right: 16px; }
}
</style>

<!-- ── Script ────────────────────────────────────────── -->
<script>
(function () {
    'use strict';

    var isOpen = false;
    var isBusy = false;
    var hist   = [];   /* conversation history */
    var EP     = '<?php echo rtrim(base_url(), "/") . "/chatbot/chat"; ?>';

    /* ── Toggle window ───────────────── */
    window.cbToggle = function () {
        isOpen = !isOpen;
        var win = document.getElementById('cb_win');
        var iO  = document.getElementById('cb_ico_chat');
        var iC  = document.getElementById('cb_ico_close');
        var dot = document.getElementById('cb_dot');

        if (isOpen) {
            win.classList.add('cb_open');
            iO.style.display = 'none';
            iC.style.display = '';
            dot.classList.remove('show');
            setTimeout(function () { document.getElementById('cb_txt').focus(); }, 300);
        } else {
            win.classList.remove('cb_open');
            iO.style.display = '';
            iC.style.display = 'none';
        }
    };

    /* ── Clear chat ──────────────────── */
    window.cbClear = function () {
        hist = [];
        var box     = document.getElementById('cb_msgs');
        var welcome = box.querySelector('.cb_row');
        box.innerHTML = '';
        if (welcome) box.appendChild(welcome);
    };

    /* ── Quick chip ──────────────────── */
    window.cbQ = function (txt) {
        document.getElementById('cb_txt').value = txt;
        cbSend();
    };

    /* ── Escape HTML ─────────────────── */
    function esc(s) {
        return String(s)
            .replace(/&/g,  '&amp;')
            .replace(/</g,  '&lt;')
            .replace(/>/g,  '&gt;')
            .replace(/"/g,  '&quot;');
    }

    /* ── Simple markdown → HTML ──────── */
    function fmt(raw) {
        /* Escape first, then apply markdown */
        var s = esc(raw);

        /* Bold and italic */
        s = s.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        s = s.replace(/\*(.*?)\*/g,     '<em>$1</em>');
        /* Inline code */
        s = s.replace(/`([^`]+)`/g, '<code>$1</code>');

        /* Process line by line for lists */
        var lines  = s.split('\n');
        var out    = [];
        var inUL   = false;
        var inOL   = false;

        for (var i = 0; i < lines.length; i++) {
            var l = lines[i];

            if (/^[-\u2022*]\s/.test(l)) {
                if (inOL) { out.push('</ol>'); inOL = false; }
                if (!inUL) { out.push('<ul>'); inUL = true; }
                out.push('<li>' + l.replace(/^[-\u2022*]\s/, '') + '</li>');
            } else if (/^\d+\.\s/.test(l)) {
                if (inUL) { out.push('</ul>'); inUL = false; }
                if (!inOL) { out.push('<ol>'); inOL = true; }
                out.push('<li>' + l.replace(/^\d+\.\s/, '') + '</li>');
            } else {
                if (inUL) { out.push('</ul>'); inUL = false; }
                if (inOL) { out.push('</ol>'); inOL = false; }
                if (l.trim() === '') {
                    out.push('<br>');
                } else {
                    out.push('<p>' + l + '</p>');
                }
            }
        }

        if (inUL) out.push('</ul>');
        if (inOL) out.push('</ol>');

        return out.join('');
    }

    /* ── Append a message bubble ─────── */
    function addMsg(role, html, isErr) {
        var box   = document.getElementById('cb_msgs');
        var now   = (function () {
            var d = new Date();
            var h = d.getHours(), m = d.getMinutes();
            var ampm = h >= 12 ? 'PM' : 'AM';
            h = h % 12 || 12;
            return h + ':' + (m < 10 ? '0' : '') + m + ' ' + ampm;
        }());

        var div = document.createElement('div');

        if (role === 'user') {
            div.className = 'cb_row cb_user_row';
            div.innerHTML =
                '<div>'
                + '<div class="cb_bub cb_user_bub">' + html + '</div>'
                + '<div class="cb_time">' + now + '</div>'
                + '</div>';
        } else {
            var bubClass = 'cb_bub' + (isErr ? ' cb_err_bub' : '');
            div.className = 'cb_row cb_bot_row';
            div.innerHTML =
                '<div class="cb_av">&#11088;</div>'
                + '<div>'
                + '<div class="' + bubClass + '">' + html + '</div>'
                + '<div class="cb_time">' + now + '</div>'
                + '</div>';
        }

        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }

    /* ── Send message ────────────────── */
    window.cbSend = function () {
        var inp = document.getElementById('cb_txt');
        var msg = inp.value.trim();
        if (!msg || isBusy) return;

        /* Reset input */
        inp.value = '';
        inp.style.height = 'auto';

        /* Show user bubble */
        addMsg('user', '<p>' + esc(msg) + '</p>', false);
        hist.push({ role: 'user', content: msg });

        /* Lock UI */
        isBusy = true;
        document.getElementById('cb_send_btn').disabled = true;

        /* Show typing */
        var typing = document.getElementById('cb_typing');
        typing.style.display = 'flex';
        document.getElementById('cb_msgs').scrollTop = 999999;

        /* POST to Chatbot controller */
        fetch(EP, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ message: msg, history: hist.slice(-10) }),
        })
        .then(function (r) { return r.json(); })
        .then(function (d) {
            typing.style.display = 'none';

            if (d.reply) {
                addMsg('bot', fmt(d.reply), false);
                hist.push({ role: 'assistant', content: d.reply });
                /* Keep only last 20 exchanges */
                if (hist.length > 20) hist = hist.slice(-20);
            } else {
                var errMsg = d.error ? esc(d.error) : 'Something went wrong. Please try again.';
                addMsg('bot', '<p>&#9888;&#65039; ' + errMsg + '</p>', true);
            }
        })
        .catch(function () {
            typing.style.display = 'none';
            addMsg('bot', '<p>&#9888;&#65039; Network error. Check your internet connection and try again.</p>', true);
        })
        .finally(function () {
            isBusy = false;
            document.getElementById('cb_send_btn').disabled = false;
            document.getElementById('cb_txt').focus();
        });
    };

    /* Show notification dot after 7s if user hasn't opened chat */
    setTimeout(function () {
        if (!isOpen) {
            document.getElementById('cb_dot').classList.add('show');
        }
    }, 7000);

}());
</script>

</body>
</html>