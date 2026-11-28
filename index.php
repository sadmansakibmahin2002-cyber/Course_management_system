<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#f2f6f2">
<title>Courseflow  /  plan your semester</title>
<style>
:root {
    --ink:#192923;
    --muted:#728078;
    --line:#e3eae4;
    --paper:#fff;
    --wash:#f4f7f4;
    --green:#197455;
    --deep:#10553e;
    --mint:#e1f2e8;
    --shadow:0 15px 42px #153c2910;
    font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;
    color:var(--ink);
    background:var(--wash)
}
* {
    box-sizing:border-box
}
body {
    margin:0;
    min-height:100vh
}
button,input,select,textarea {
    font:inherit
}
button {
    cursor:pointer
}
.shell {
    min-height:100vh;
    display:grid;
    grid-template-columns:230px minmax(0,1fr)
}
aside {
    background:white;
    border-right:1px solid var(--line);
    padding:25px 17px;
    display:flex;
    flex-direction:column;
    gap:34px
}
.brand {
    display:flex;
    align-items:center;
    gap:10px;
    padding:0 9px;
    font-size:17px;
    font-weight:750;
    letter-spacing:-.4px
}
.mark {
    width:33px;
    height:33px;
    border-radius:11px;
    background:var(--green);
    color:white;
    display:grid;
    place-items:center
}
.nav-label {
    font-size:10px;
    text-transform:uppercase;
    letter-spacing:1.2px;
    color:#9aa69f;
    font-weight:700;
    padding:0 11px 8px
}
.nav {
    display:grid;
    gap:5px
}
.nav button {
    border:0;
    background:transparent;
    text-align:left;
    padding:11px;
    border-radius:9px;
    color:#68766f;
    font-size:12px;
    font-weight:600
}
.nav button.active,.nav button:hover {
    background:#edf5ef;
    color:var(--deep)
}
.tip {
    margin-top:auto;
    border:1px solid var(--line);
    background:#f9fbf9;
    border-radius:13px;
    padding:14px;
    font-size:11px;
    line-height:1.5;
    color:var(--muted)
}
.tip b {
    display:block;
    color:var(--ink);
    margin-bottom:4px
}
main {
    padding:24px clamp(16px,4vw,48px) 48px;
    min-width:0
}
.top {
    height:45px;
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:13px;
    margin-bottom:26px
}
.person {
    display:flex;
    align-items:center;
    gap:9px;
    font-size:12px;
    font-weight:650
}
.avatar {
    width:33px;
    height:33px;
    border-radius:50%;
    background:var(--mint);
    color:var(--deep);
    display:grid;
    place-items:center
}
.role {
    font-size:10px;
    font-weight:450;
    color:var(--muted)
}
.quiet {
    background:transparent;
    border:1px solid var(--line);
    border-radius:8px;
    padding:8px 11px;
    color:#617067;
    font-size:11px
}
.page {
    max-width:1080px;
    margin:auto
}
.hero {
    background:#e8f2ea;
    border-radius:19px;
    padding:29px 32px;
    margin-bottom:19px;
    position:relative;
    overflow:hidden
}
.hero:after {
    content:"";
    position:absolute;
    width:220px;
    height:220px;
    border:1px solid #19745522;
    border-radius:50%;
    right:8%;
    top:-100px;
    box-shadow:0 0 0 28px #19745508,0 0 0 56px #19745505
}
.eyebrow {
    font-size:9px;
    letter-spacing:1.4px;
    text-transform:uppercase;
    color:var(--green);
    font-weight:750;
    margin:0 0 9px;
    position:relative;
    z-index:1
}
.hero h1 {
    font-size:clamp(25px,3vw,35px);
    letter-spacing:-1.2px;
    line-height:1.1;
    margin:0 0 10px;
    max-width:600px;
    position:relative;
    z-index:1
}
.hero p {
    font-size:12px;
    color:#65766c;
    margin:0;
    max-width:570px;
    line-height:1.6;
    position:relative;
    z-index:1
}
.stats {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:12px;
    margin-bottom:28px
}
.stat,.card,.panel {
    background:white;
    border:1px solid var(--line);
    border-radius:14px
}
.stat {
    padding:16px 18px
}
.stat span {
    font-size:10px;
    color:var(--muted)
}
.stat strong {
    display:block;
    font-size:24px;
    letter-spacing:-.7px;
    margin:7px 0 2px
}
.stat small {
    font-size:9px;
    color:#94a098
}
.head {
    display:flex;
    align-items:end;
    justify-content:space-between;
    gap:12px;
    margin:0 0 13px
}
.head h2 {
    font-size:16px;
    margin:0
}
.head p {
    font-size:10px;
    color:var(--muted);
    margin:5px 0 0
}
.link {
    border:0;
    background:none;
    color:var(--green);
    font-size:11px;
    font-weight:700
}
.list {
    display:grid;
    gap:9px
}
.row {
    display:grid;
    grid-template-columns:minmax(0,1.6fr) minmax(120px,1fr) auto;
    gap:12px;
    align-items:center;
    padding:14px 16px
}
.code {
    font-size:9px;
    color:var(--green);
    font-weight:750;
    letter-spacing:.6px
}
.title {
    font-size:12px;
    font-weight:700;
    margin:4px 0
}
.meta {
    font-size:10px;
    color:var(--muted);
    line-height:1.5
}
.pill {
    display:inline-flex;
    background:#eff4f0;
    border-radius:30px;
    padding:6px 9px;
    font-size:9px;
    color:#5f7067;
    font-weight:650;
    white-space:nowrap
}
.titlebar {
    display:flex;
    justify-content:space-between;
    align-items:end;
    margin-bottom:19px;
    gap:12px
}
.titlebar h1 {
    font-size:25px;
    letter-spacing:-.8px;
    margin:0
}
.titlebar p {
    font-size:11px;
    color:var(--muted);
    margin:6px 0 0
}
.input,.select,.area {
    width:100%;
    padding:10px 11px;
    border:1px solid #dae4dc;
    border-radius:8px;
    background:white;
    color:var(--ink);
    font-size:11px;
    outline:0
}
.input:focus,.select:focus,.area:focus {
    border-color:#84b89b;
    box-shadow:0 0 0 3px #19745512
}
.area {
    min-height:72px;
    resize:vertical
}
.filters {
    display:grid;
    grid-template-columns:1fr 155px;
    gap:9px;
    margin-bottom:16px
}
.course {
    padding:17px
}
.coursehead {
    display:flex;
    justify-content:space-between;
    gap:10px
}
.course h3 {
    font-size:14px;
    margin:4px 0
}
.desc {
    font-size:10px;
    color:var(--muted);
    line-height:1.5;
    margin:6px 0
}
.offers {
    border-top:1px solid var(--line);
    margin-top:12px;
    padding-top:7px
}
.offer {
    display:grid;
    grid-template-columns:1fr auto;
    gap:12px;
    align-items:center;
    padding:9px 0
}
.offer b {
    font-size:10px
}
.offer .meta {
    margin-top:4px
}
.btn {
    border:0;
    border-radius:8px;
    padding:9px 12px;
    background:var(--green);
    color:white;
    font-size:10px;
    font-weight:700
}
.btn:hover {
    background:var(--deep)
}
.btn:disabled {
    background:#a5b4aa;
    cursor:not-allowed
}
.btn.soft {
    background:#edf5ef;
    color:var(--deep)
}
.btn.red {
    background:#fff0ed;
    color:#9b4c3c
}
.empty {
    padding:25px;
    text-align:center;
    color:var(--muted);
    font-size:11px;
    line-height:1.5
}
.empty b {
    display:block;
    color:var(--ink);
    font-size:13px;
    margin-bottom:4px
}
.days {
    display:grid;
    grid-template-columns:repeat(6,minmax(130px,1fr));
    gap:9px;
    overflow:auto
}
.day {
    background:white;
    border:1px solid var(--line);
    border-radius:12px;
    padding:11px;
    min-height:145px
}
.day h3 {
    font-size:10px;
    color:var(--green);
    margin:0 0 10px
}
.event {
    padding:9px;
    background:#edf5ef;
    border-left:3px solid var(--green);
    border-radius:7px;
    margin:0 0 7px
}
.event b {
    display:block;
    font-size:9px
}
.event span {
    display:block;
    font-size:9px;
    color:var(--muted);
    line-height:1.45;
    margin-top:4px
}
.auth {
    min-height:100vh;
    display:grid;
    grid-template-columns:1fr 1fr;
    background:#edf4ee
}
.intro {
    padding:clamp(28px,7vw,90px);
    background:#e4f0e6;
    display:flex;
    flex-direction:column;
    justify-content:center;
    position:relative;
    overflow:hidden
}
.intro:after {
    content:"";
    position:absolute;
    width:390px;
    height:390px;
    border:1px solid #19745522;
    border-radius:50%;
    bottom:-260px;
    left:10%;
    box-shadow:0 0 0 42px #19745508,0 0 0 84px #19745506
}
.intro .brand {
    padding:0;
    margin-bottom:52px
}
.intro h1 {
    font-size:clamp(34px,5vw,57px);
    letter-spacing:-2.5px;
    line-height:1.03;
    margin:0;
    max-width:510px;
    position:relative;
    z-index:1
}
.intro p {
    font-size:13px;
    line-height:1.7;
    color:#64766a;
    max-width:420px;
    position:relative;
    z-index:1
}
.authside {
    display:grid;
    place-items:center;
    padding:24px
}
.authcard {
    width:min(100%,380px);
    padding:26px;
    background:white;
    border:1px solid var(--line);
    border-radius:17px;
    box-shadow:var(--shadow)
}
.authcard h2 {
    font-size:20px;
    margin:0 0 6px
}
.authcard>p {
    font-size:11px;
    color:var(--muted);
    margin:0 0 18px
}
.switch {
    display:flex;
    padding:4px;
    background:#f0f4f1;
    border-radius:8px;
    margin-bottom:16px
}
.switch button {
    flex:1;
    border:0;
    background:none;
    padding:8px;
    border-radius:6px;
    font-size:10px;
    color:var(--muted)
}
.switch button.sel {
    background:white;
    color:var(--ink);
    font-weight:700
}
.form {
    display:grid;
    gap:11px
}
.field label {
    display:block;
    font-size:10px;
    font-weight:700;
    margin:0 0 5px;
    color:#56665d
}
.pair {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:9px
}
.panel {
    padding:18px
}
.panel h2 {
    font-size:14px;
    margin:0
}
.panel>p {
    font-size:10px;
    line-height:1.5;
    color:var(--muted);
    margin:5px 0 14px
}
.teachergrid {
    display:grid;
    grid-template-columns:minmax(260px,.9fr) minmax(0,1.2fr);
    gap:14px;
    align-items:start
}
.teachlist {
    display:grid;
    gap:7px
}
.teachrow {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    border-bottom:1px solid var(--line);
    padding:10px 0
}
.teachrow:last-child {
    border:0
}
.teachrow b {
    font-size:10px
}
.teachrow .meta {
    margin-top:4px
}
.minicatalog {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px
}
.mini {
    padding:11px;
    border:1px solid var(--line);
    border-radius:9px
}
.mini b {
    display:block;
    font-size:10px;
    margin-top:4px
}
.mini p {
    font-size:9px;
    line-height:1.4;
    color:var(--muted);
    margin:5px 0 0
}
.daypick {
    display:flex;
    gap:5px;
    flex-wrap:wrap
}
.daypick label {
    font-size:9px;
    border:1px solid var(--line);
    padding:7px;
    border-radius:7px;
    color:var(--muted)
}
.daypick input {
    margin:0 3px 0 0;
    accent-color:var(--green)
}
.toast {
    position:fixed;
    right:18px;
    bottom:18px;
    background:#193c30;
    color:white;
    border-radius:9px;
    padding:11px 14px;
    font-size:11px;
    box-shadow:var(--shadow);
    opacity:0;
    transform:translateY(7px);
    transition:.2s;
    pointer-events:none;
    z-index:9
}
.toast.show {
    opacity:1;
    transform:none
}
.toast.err {
    background:#8c3e33
}
@media(max-width:850px) {
    .shell {
        grid-template-columns:190px minmax(0,1fr)
    }
    .teachergrid {
        grid-template-columns:1fr
    }
    .auth {
        grid-template-columns:.85fr 1.15fr
    }
    .intro {
        padding:32px
    }
}
@media(max-width:620px) {
    .shell {
        display:block
    }
    aside {
        padding:12px 14px;
        border:0;
        border-bottom:1px solid var(--line);
        gap:12px
    }
    .nav-label,.tip {
        display:none
    }
    .nav {
        display:flex;
        overflow:auto
    }
    .nav button {
        white-space:nowrap;
        padding:8px 10px
    }
    main {
        padding:14px 14px 35px
    }
    .top {
        margin-bottom:17px;
        height:38px
    }
    .hero {
        padding:22px 20px
    }
    .stats {
        gap:7px
    }
    .stat {
        padding:12px 9px
    }
    .stat strong {
        font-size:20px
    }
    .stat span,.stat small {
        font-size:8px
    }
    .row {
        grid-template-columns:1fr auto
    }
    .row .meta {
        grid-column:1/-1
    }
    .filters {
        grid-template-columns:1fr
    }
    .auth {
        display:block
    }
    .intro {
        padding:25px 22px 13px
    }
    .intro .brand {
        margin-bottom:24px
    }
    .intro h1 {
        font-size:34px
    }
    .intro p {
        font-size:11px;
        margin:10px 0
    }
    .authside {
        padding:15px
    }
    .authcard {
        padding:21px
    }
    .minicatalog {
        grid-template-columns:1fr
    }
}
</style></head>
<body>
<div id="app">
</div>
<div class="toast" id="toast" role="status" aria-live="polite">
</div><script>
const S= {
    me:null,csrf:'',courses:[],sections:[],enrollments:[],view:'overview',mode:'login',search:''
}
;
const days=['Mon','Tue','Wed','Thu','Fri','Sat'], app=document.getElementById('app');
function esc(x) {
    return String(x==null?'':x).replace(/[&<>"']/g,function(c) {
        return  {
            '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
        }
        [c]
    }
    )
}
function req(action,data) {
    return fetch('api.php?action='+encodeURIComponent(action), {
        method:data===undefined?'GET':'POST',headers:Object.assign( {
            'Accept':'application/json','Content-Type':'application/json'
        }
        ,S.csrf? {
            'X-CSRF-Token':S.csrf
        }
        : {
        }
        ),body:data===undefined?undefined:JSON.stringify(data)
    }
    ).then(function(r) {
        return r.json().then(function(x) {
            if(!r.ok)throw Error(x.error||'Request failed.');
            return x
        }
        )
    }
    )
}
function refresh() {
    return req('bootstrap').then(function(x) {
        if(x.me&&x.me.role==='admin') {
            window.location.href='admin.php';
            return
        }
        S.me=x.me;
        S.csrf=x.csrf;
        S.courses=x.courses||[];
        S.sections=x.sections||[];
        S.enrollments=x.enrollments||[];
        render()
    }
    )
}
let toastTimer;
function notice(text,error) {
    const el=document.getElementById('toast');
    el.textContent=text;
    el.className='toast show'+(error?' err':'');
    clearTimeout(toastTimer);
    toastTimer=setTimeout(function() {
        el.className='toast'
    }
    ,3000)
}
function done(action,data,message) {
    req(action,data).then(refresh).then(function() {
        notice(message)
    }
    ).catch(function(e) {
        notice(e.message,true)
    }
    )
}
function auth() {
    const reg=S.mode==='register';
    app.innerHTML='<div class="auth">' +
        '<section class="intro">' +
        '<div class="brand">' +
        '<span class="mark">C</span>Courseflow</div>' +
        '<div class="eyebrow">A better way to plan your term</div>' +
        '<h1>Build a semester that fits your life.</h1>' +
        '<p>Find courses, compare instructors and meeting times, then keep your week organized in one simple place.</p>' +
        '</section>' +
        '<section class="authside">' +
        '<div class="authcard">' +
        '<h2>'+(reg?'Create your account':'Welcome back')+'</h2>' +
        '<p>'+(reg?'Join as a student or teacher to get started.':'Sign in to plan your courses and class times.')+'</p>' +
        '<div class="switch">' +
        '<button type="button" data-mode="login" class="'+(!reg?'sel':'')+'">Sign in</button>' +
        '<button type="button" data-mode="register" class="'+(reg?'sel':'')+'">Create account</button>' +
        '</div>' +
        '<form id="authform" class="form">'+(reg?'<div class="field">' +
        '<label>Full name</label>' +
        '<input class="input" name="name" required minlength="2" maxlength="120" placeholder="Your name">' +
        '</div>' +
        '<div class="field">' +
        '<label>Account type</label>' +
        '<select class="select" name="role">' +
        '<option value="student">Student</option>' +
        '<option value="teacher">Teacher</option>' +
        '</select>' +
        '</div>':'')+'<div class="field">' +
        '<label>Email</label>' +
        '<input class="input" type="email" name="email" required placeholder="you@college.edu">' +
        '</div>' +
        '<div class="field">' +
        '<label>Password</label>' +
        '<input class="input" type="password" name="password" required minlength="'+(reg?'8':'1')+'" placeholder="'+(reg?'At least 8 characters':'Your password')+'">' +
        '</div>' +
        '<button class="btn" type="submit">'+(reg?'Create account':'Sign in')+'</button>' +
        '</form>' +
        '</div>' +
        '</section>' +
        '</div>';
    document.querySelectorAll('[data-mode]').forEach(function(b) {
        b.onclick=function() {
            S.mode=b.dataset.mode;
            auth()
        }
    }
    );
    document.getElementById('authform').onsubmit=function(e) {
        e.preventDefault();
        const d=Object.fromEntries(new FormData(e.currentTarget).entries());
        req(S.mode,d).then(function() {
            S.view='overview';
            return refresh()
        }
        ).then(function() {
            notice('You are signed in.')
        }
        ).catch(function(x) {
            notice(x.message,true)
        }
        )
    }
}
function txtDays(s) {
    return (s.days||[]).join('  /  ')
}
function tm(v) {
    const p=String(v||'').split(':');
    if(p.length<2)return v||'';
    let h=Number(p[0]);
    const ap=h>=12?'PM':'AM';
    h=h%12||12;
    return h+':'+p[1]+' '+ap
}
function span(s) {
    return tm(s.start_time)+'  /  '+tm(s.end_time)
}
function nav(view,label) {
    return '<button type="button" data-view="'+view+'" class="'+(S.view===view?'active':'')+'">'+label+'</button>'
}
function frame(content) {
    const teacher=S.me.role==='teacher';
    const links=teacher?nav('overview','Teaching')+nav('catalog','Course catalog'):nav('overview','Overview')+nav('explore','Explore classes')+nav('schedule','My schedule');
    const name=esc(S.me.name);
    return '<div class="shell">' +
        '<aside>' +
        '<div class="brand">' +
        '<span class="mark">C</span>Courseflow</div>' +
        '<div>' +
        '<div class="nav-label">Workspace</div>' +
        '<nav class="nav">'+links+'</nav>' +
        '</div>' +
        '<div class="tip">' +
        '<b>'+ (teacher?'Your classes, your way':'A schedule that works')+'</b>'+ (teacher?'Publish class times so students can choose.':'Choose courses and meeting times without overlaps.')+'</div>' +
        '</aside>' +
        '<main>' +
        '<header class="top">' +
        '<div class="person">' +
        '<span class="avatar">'+esc(name.split(/\s+/).map(x=>x[0]).slice(0,2).join('').toUpperCase())+'</span>' +
        '<span>'+name+'<br>' +
        '<span class="role">'+(teacher?'Teacher':'Student')+'</span>' +
        '</span>' +
        '</div>' +
        '<button class="quiet" id="logout">Sign out</button>' +
        '</header>' +
        '<div class="page">'+content+'</div>' +
        '</main>' +
        '</div>';
}
function summary(s) {
    return '<div class="meta">'+esc(s.teacher_name)+'  /  '+esc(txtDays(s))+'  /  '+esc(span(s))+(s.room?'  /  '+esc(s.room):'')+'</div>'
}
function studentHome() {
    const credits=S.enrollments.reduce((n,s)=>n+Number(s.credits),0);
    const rows=S.enrollments.map(s=>'<article class="card row">' +
        '<div>' +
        '<span class="code">'+esc(s.code)+'</span>' +
        '<div class="title">'+esc(s.title)+'</div>'+summary(s)+'</div>' +
        '<div class="meta">'+esc(s.term)+'</div>' +
        '<span class="pill">'+s.credits+' credits</span>' +
        '</article>').join('');
    const open=S.sections.filter(s=>s.status==='open'&&s.enrolled_count<s.capacity).length;
    return '<section class="hero">' +
        '<div class="eyebrow">Your semester, your pace</div>' +
        '<h1>Make room for what matters.</h1>' +
        '<p>Choose the courses, instructors, and class times that fit the week you want.</p>' +
        '</section>' +
        '<div class="stats">' +
        '<div class="stat">' +
        '<span>Enrolled classes</span>' +
        '<strong>'+S.enrollments.length+'</strong>' +
        '<small>Your selected courses</small>' +
        '</div>' +
        '<div class="stat">' +
        '<span>Credits this term</span>' +
        '<strong>'+credits+'</strong>' +
        '<small>Your current course load</small>' +
        '</div>' +
        '<div class="stat">' +
        '<span>Open sections</span>' +
        '<strong>'+open+'</strong>' +
        '<small>Available to explore</small>' +
        '</div>' +
        '</div>' +
        '<div class="head">' +
        '<div>' +
        '<h2>Your enrolled classes</h2>' +
        '<p>Your current choices in one place.</p>' +
        '</div>' +
        '<button class="link" data-view="explore">Browse classes  / </button>' +
        '</div>' +
        '<div class="list">'+(rows||'<div class="card empty">' +
        '<b>Your schedule starts here</b>Explore classes and choose the instructor and time that work for you.</div>')+'</div>';
}
function explore() {
    const q=S.search.trim().toLowerCase();
    const sections=S.sections.filter(s=>s.status==='open'&&s.enrolled_count<s.capacity&&(!q||[s.code,s.title,s.teacher_name,s.term].join(' ').toLowerCase().includes(q)));
    const grouped=new Map();
    sections.forEach(s=> {
        if(!grouped.has(s.course_id))grouped.set(s.course_id,[]);
        grouped.get(s.course_id).push(s)
    }
    );
    const cards=Array.from(grouped.entries()).map(function(entry) {
        const list=entry[1], s=list[0];
        const choices=list.map(x=>'<div class="offer">' +
        '<div>' +
        '<b>'+esc(x.teacher_name)+'  /  '+esc(x.term)+'</b>' +
        '<div class="meta">'+esc(txtDays(x))+'  /  '+esc(span(x))+(x.room?'  /  '+esc(x.room):'')+'<br>'+(x.capacity-x.enrolled_count)+' seats left</div>' +
        '</div>' +
        '<button class="btn" data-enroll="'+x.id+'" '+(x.is_enrolled?'disabled':'')+'>'+(x.is_enrolled?'Enrolled':'Choose class')+'</button>' +
        '</div>').join('');
        return '<article class="card course">' +
        '<div class="coursehead">' +
        '<div>' +
        '<span class="code">'+esc(s.code)+'</span>' +
        '<h3>'+esc(s.title)+'</h3>' +
        '</div>' +
        '<span class="pill">'+s.credits+' credits</span>' +
        '</div>' +
        '<p class="desc">'+esc(s.description)+'</p>' +
        '<div class="offers">'+choices+'</div>' +
        '</article>';
    }
    ).join('');
    return '<div class="titlebar">' +
        '<div>' +
        '<h1>Explore classes</h1>' +
        '<p>Compare teachers and meeting times before enrolling.</p>' +
        '</div>' +
        '<span class="pill">'+sections.length+' open sections</span>' +
        '</div>' +
        '<form class="filters" id="search">' +
        '<input class="input" name="q" value="'+esc(S.search)+'" placeholder="Search course, code, teacher, or term">' +
        '<button class="btn soft">Search classes</button>' +
        '</form>' +
        '<div class="list">'+(cards||'<div class="card empty">' +
        '<b>No open sections found</b>Teachers can publish class times from their Teaching workspace. Check back later.</div>')+'</div>';
}
function schedule() {
    const cols=days.map(d=> {
        const list=S.enrollments.filter(s=>s.days.includes(d)).sort((a,b)=>a.start_time.localeCompare(b.start_time));
        return '<div class="day">' +
        '<h3>'+d+'</h3>'+(list.map(s=>'<div class="event">' +
        '<b>'+esc(s.code)+'  /  '+esc(s.title)+'</b>' +
        '<span>'+esc(span(s))+'<br>'+esc(s.teacher_name)+'</span>' +
        '</div>').join('')||'<span class="meta">No classes</span>')+'</div>'
    }
    ).join('');
    const rows=S.enrollments.map(s=>'<article class="card row">' +
        '<div>' +
        '<span class="code">'+esc(s.code)+'  /  '+esc(s.term)+'</span>' +
        '<div class="title">'+esc(s.title)+'</div>'+summary(s)+'</div>' +
        '<span class="pill">'+s.credits+' credits</span>' +
        '<button class="btn red" data-cancel="'+s.id+'">Drop class</button>' +
        '</article>').join('');
    return '<div class="titlebar">' +
        '<div>' +
        '<h1>My schedule</h1>' +
        '<p>Your classes grouped by meeting day.</p>' +
        '</div>' +
        '</div>' +
        '<div class="days">'+cols+'</div>' +
        '<div class="head" style="margin-top:24px">' +
        '<div>' +
        '<h2>Enrolled classes</h2>' +
        '<p>Drop a class to free the spot.</p>' +
        '</div>' +
        '</div>' +
        '<div class="list">'+(rows||'<div class="card empty">No classes in your schedule yet.</div>')+'</div>';
}
function teacherHome() {
    const mine=S.sections.filter(s=>s.is_mine);
    const students=mine.reduce((n,s)=>n+s.enrolled_count,0);
    const rows=mine.map(s=>'<div class="teachrow">' +
        '<div>' +
        '<b>'+esc(s.code)+'  /  '+esc(s.title)+'</b>' +
        '<div class="meta">'+esc(s.term)+'  /  '+esc(txtDays(s))+'  /  '+esc(span(s))+'</div>' +
        '</div>' +
        '<span class="pill">'+s.enrolled_count+' / '+s.capacity+' seats</span>' +
        '</div>').join('');
    return '<section class="hero">' +
        '<div class="eyebrow">Teacher workspace</div>' +
        '<h1>Set up classes students can choose.</h1>' +
        '<p>Add a course to the catalog, then publish one or more meeting times. Students can compare and choose an open section.</p>' +
        '</section>' +
        '<div class="stats">' +
        '<div class="stat">' +
        '<span>Your sections</span>' +
        '<strong>'+mine.length+'</strong>' +
        '<small>Across all terms</small>' +
        '</div>' +
        '<div class="stat">' +
        '<span>Enrolled students</span>' +
        '<strong>'+students+'</strong>' +
        '<small>Seats currently taken</small>' +
        '</div>' +
        '<div class="stat">' +
        '<span>Catalog courses</span>' +
        '<strong>'+S.courses.length+'</strong>' +
        '<small>Available to schedule</small>' +
        '</div>' +
        '</div>' +
        '<div class="head">' +
        '<div>' +
        '<h2>Your teaching sections</h2>' +
        '<p>Students choose the section that fits their week.</p>' +
        '</div>' +
        '<button class="link" data-view="catalog">Manage catalog  / </button>' +
        '</div>' +
        '<div class="card panel teachlist">'+(rows||'<div class="empty">' +
        '<b>No sections yet</b>Add a class time to make it available to students.</div>')+'</div>';
}
function teacherCatalog() {
    const options=S.courses.map(c=>'<option value="'+c.id+'">'+esc(c.code)+'  /  '+esc(c.title)+'</option>').join('');
    const mine=S.sections.filter(s=>s.is_mine).map(s=>'<div class="teachrow">' +
        '<div>' +
        '<b>'+esc(s.code)+'  /  '+esc(s.title)+'</b>' +
        '<div class="meta">'+esc(s.term)+'  /  '+esc(txtDays(s))+'  /  '+esc(span(s))+'</div>' +
        '</div>' +
        '<span class="pill">'+s.enrolled_count+' / '+s.capacity+'</span>' +
        '</div>').join('');
    const catalog=S.courses.map(c=>'<article class="mini">' +
        '<span class="code">'+esc(c.code)+'  /  '+c.credits+' credits</span>' +
        '<b>'+esc(c.title)+'</b>' +
        '<p>'+esc(c.description)+'</p>' +
        '</article>').join('');
    return '<div class="titlebar">' +
        '<div>' +
        '<h1>Course catalog</h1>' +
        '<p>Add a course or publish one of its class times.</p>' +
        '</div>' +
        '<span class="pill">'+S.courses.length+' courses</span>' +
        '</div>' +
        '<div class="teachergrid">' +
        '<section class="form">' +
        '<div class="card panel">' +
        '<h2>Add a course</h2>' +
        '<p>Courses are shared with all students and teachers.</p>' +
        '<form id="courseform" class="form">' +
        '<div class="field">' +
        '<label>Course code</label>' +
        '<input class="input" name="code" required maxlength="16" placeholder="CSE315">' +
        '</div>' +
        '<div class="field">' +
        '<label>Course title</label>' +
        '<input class="input" name="title" required minlength="3" maxlength="140" placeholder="Web Application Development">' +
        '</div>' +
        '<div class="field">' +
        '<label>Description</label>' +
        '<textarea class="area" name="description" maxlength="500" placeholder="What will students learn?">' +
        '</textarea>' +
        '</div>' +
        '<div class="field">' +
        '<label>Credits</label>' +
        '<input class="input" name="credits" type="number" min="1" max="12" value="3" required>' +
        '</div>' +
        '<button class="btn">Add to catalog</button>' +
        '</form>' +
        '</div>' +
        '<div class="card panel">' +
        '<h2>Publish a class time</h2>' +
        '<p>Students can choose among the sections you offer.</p>' +
        '<form id="sectionform" class="form">' +
        '<div class="field">' +
        '<label>Course</label>' +
        '<select class="select" name="course_id" required>'+(options||'<option value="">Add a course first</option>')+'</select>' +
        '</div>' +
        '<div class="field">' +
        '<label>Term</label>' +
        '<input class="input" name="term" required maxlength="40" placeholder="Spring 2027">' +
        '</div>' +
        '<div class="field">' +
        '<label>Meeting days</label>' +
        '<div class="daypick">'+days.map(d=>'<label>' +
        '<input type="checkbox" name="day" value="'+d+'">'+d+'</label>').join('')+'</div>' +
        '</div>' +
        '<div class="pair">' +
        '<div class="field">' +
        '<label>Starts</label>' +
        '<input class="input" name="start_time" type="time" value="09:00" required>' +
        '</div>' +
        '<div class="field">' +
        '<label>Ends</label>' +
        '<input class="input" name="end_time" type="time" value="10:30" required>' +
        '</div>' +
        '</div>' +
        '<div class="pair">' +
        '<div class="field">' +
        '<label>Room</label>' +
        '<input class="input" name="room" maxlength="80" placeholder="Room 204">' +
        '</div>' +
        '<div class="field">' +
        '<label>Seat limit</label>' +
        '<input class="input" name="capacity" type="number" min="1" max="300" value="30" required>' +
        '</div>' +
        '</div>' +
        '<button class="btn" '+(S.courses.length?'':'disabled')+'>Publish class time</button>' +
        '</form>' +
        '</div>' +
        '</section>' +
        '<section class="form">' +
        '<div class="card panel">' +
        '<h2>Your sections</h2>' +
        '<p>Seat counts and times for classes you teach.</p>' +
        '<div class="teachlist">'+(mine||'<div class="empty">No sections published yet.</div>')+'</div>' +
        '</div>' +
        '<div class="card panel">' +
        '<h2>Shared course catalog</h2>' +
        '<p>Courses currently available to schedule.</p>' +
        '<div class="minicatalog">'+(catalog||'<div class="empty">The catalog is empty.</div>')+'</div>' +
        '</div>' +
        '</section>' +
        '</div>';
}
function render() {
    if(!S.me) {
        auth();
        return
    }
    let content;
    if(S.me.role==='teacher')content=S.view==='catalog'?teacherCatalog():teacherHome();
    else if(S.view==='explore')content=explore();
    else if(S.view==='schedule')content=schedule();
    else content=studentHome();
    app.innerHTML=frame(content);
    document.querySelectorAll('[data-view]').forEach(function(b) {
        b.onclick=function() {
            S.view=b.dataset.view;
            S.search='';
            render()
        }
    }
    );
    document.getElementById('logout').onclick=function() {
        req('logout', {
        }
        ).then(function() {
            S.me=null;
            S.csrf='';
            S.view='overview';
            S.mode='login';
            render()
        }
        ).catch(function(e) {
            notice(e.message,true)
        }
        )
    }
    ;
    const sf=document.getElementById('search');
    if(sf)sf.onsubmit=function(e) {
        e.preventDefault();
        S.search=new FormData(sf).get('q')||'';
        render()
    }
    ;
    document.querySelectorAll('[data-enroll]').forEach(function(b) {
        b.onclick=function() {
            done('enroll', {
                section_id:Number(b.dataset.enroll)
            }
            ,'You are enrolled in this class.')
        }
    }
    );
    document.querySelectorAll('[data-cancel]').forEach(function(b) {
        b.onclick=function() {
            done('cancel', {
                section_id:Number(b.dataset.cancel)
            }
            ,'You dropped the class.')
        }
    }
    );
    const cf=document.getElementById('courseform');
    if(cf)cf.onsubmit=function(e) {
        e.preventDefault();
        const d=Object.fromEntries(new FormData(cf).entries());
        d.credits=Number(d.credits);
        req('create_course',d).then(refresh).then(function() {
            notice('Course added to the catalog.')
        }
        ).catch(function(x) {
            notice(x.message,true)
        }
        )
    }
    ;
    const sectionForm=document.getElementById('sectionform');
    if(sectionForm)sectionForm.onsubmit=function(e) {
        e.preventDefault();
        const d=Object.fromEntries(new FormData(sectionForm).entries());
        d.days=Array.from(sectionForm.querySelectorAll('input[name="day"]:checked')).map(x=>x.value);
        d.course_id=Number(d.course_id);
        d.capacity=Number(d.capacity);
        req('create_section',d).then(refresh).then(function() {
            notice('Class time published for students.')
        }
        ).catch(function(x) {
            notice(x.message,true)
        }
        );
    }
    ;
}
refresh().catch(function (error) {
    const detail = esc(
    error && error.message
    ? error.message
    : 'Courseflow could not load its data. Check the database connection and try again.'
    );
    app.innerHTML =
    '<div class="auth">' +
        '<section class="intro">' +
        '<div class="brand">' +
        '<span class="mark">C</span>Courseflow</div>' +
        '<div class="eyebrow">Getting started</div>' +
        '<h1>Course planner unavailable.</h1>' +
        '<p>Courseflow could not load the course data.</p>' +
        '</section>' +
        '<section class="authside">' +
        '<div class="authcard">' +
        '<h2>Could not load Courseflow</h2>' +
        '<p>' +
    detail +
    '</p>' +
        '<p>Confirm Apache and MySQL are running in XAMPP, then retry.</p>' +
        '<button class="btn" id="retry" type="button">Try again</button>' +
        '</div>' +
        '</section>' +
        '</div>';
    document.getElementById('retry').addEventListener('click', function () {
        window.location.reload();
    }
    );
}
);
</script>
</body>
</html>
