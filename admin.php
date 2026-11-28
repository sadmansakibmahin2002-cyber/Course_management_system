<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#f4f7f4">
<title>Courseflow Admin</title>
<style>
:root {
    --ink:#192923;
    --muted:#718078;
    --line:#e3eae4;
    --paper:#fff;
    --wash:#f4f7f4;
    --green:#197455;
    --deep:#10553e;
    --mint:#e1f2e8;
    --red:#9b483a;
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
.layout {
    min-height:100vh;
    display:grid;
    grid-template-columns:224px minmax(0,1fr)
}
aside {
    background:#fff;
    border-right:1px solid var(--line);
    padding:23px 16px;
    display:flex;
    flex-direction:column;
    gap:30px
}
.brand {
    display:flex;
    align-items:center;
    gap:10px;
    padding:0 8px;
    font-weight:750;
    font-size:16px
}
.mark {
    width:32px;
    height:32px;
    border-radius:10px;
    background:var(--green);
    color:#fff;
    display:grid;
    place-items:center
}
.label {
    padding:0 10px 8px;
    color:#9aa69f;
    text-transform:uppercase;
    letter-spacing:1px;
    font-size:9px;
    font-weight:750
}
.nav {
    display:grid;
    gap:4px
}
.nav button {
    border:0;
    background:transparent;
    text-align:left;
    padding:10px 11px;
    border-radius:8px;
    color:#65736b;
    font-size:11px;
    font-weight:650
}
.nav button.active,.nav button:hover {
    background:#edf5ef;
    color:var(--deep)
}
.side-note {
    margin-top:auto;
    border:1px solid var(--line);
    background:#f9fbf9;
    border-radius:12px;
    padding:13px;
    color:var(--muted);
    font-size:10px;
    line-height:1.5
}
.side-note b {
    display:block;
    color:var(--ink);
    margin-bottom:4px
}
main {
    min-width:0;
    padding:22px clamp(15px,3vw,38px) 45px
}
.top {
    height:42px;
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:12px;
    margin-bottom:23px
}
.who {
    display:flex;
    gap:9px;
    align-items:center;
    font-size:11px;
    font-weight:700
}
.avatar {
    width:32px;
    height:32px;
    background:var(--mint);
    color:var(--deep);
    border-radius:50%;
    display:grid;
    place-items:center
}
.role {
    font-size:9px;
    color:var(--muted);
    font-weight:450
}
.quiet {
    border:1px solid var(--line);
    background:white;
    border-radius:8px;
    padding:8px 10px;
    font-size:10px;
    color:#607067
}
.page {
    max-width:1150px;
    margin:auto
}
.hero {
    background:#e8f2ea;
    border-radius:17px;
    padding:25px 28px;
    margin-bottom:17px
}
.eyebrow {
    font-size:9px;
    letter-spacing:1.2px;
    text-transform:uppercase;
    color:var(--green);
    font-weight:750
}
.hero h1 {
    font-size:28px;
    letter-spacing:-1px;
    margin:7px 0
}
.hero p,.muted {
    font-size:11px;
    color:var(--muted);
    margin:0;
    line-height:1.55
}
.stats {
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:10px;
    margin-bottom:22px
}
.stat,.panel,.tablecard {
    background:#fff;
    border:1px solid var(--line);
    border-radius:12px
}
.stat {
    padding:15px
}
.stat span {
    font-size:9px;
    color:var(--muted)
}
.stat b {
    display:block;
    font-size:23px;
    margin:6px 0 2px;
    letter-spacing:-.6px
}
.stat small {
    font-size:9px;
    color:#94a098
}
.heading {
    display:flex;
    justify-content:space-between;
    align-items:end;
    gap:12px;
    margin:0 0 12px
}
.heading h2 {
    font-size:15px;
    margin:0
}
.heading p {
    font-size:10px;
    color:var(--muted);
    margin:5px 0 0
}
.panel {
    padding:17px;
    margin-bottom:12px
}
.panel h2 {
    font-size:14px;
    margin:0
}
.panel>p {
    font-size:10px;
    color:var(--muted);
    margin:5px 0 14px
}
.grid2 {
    display:grid;
    grid-template-columns:minmax(240px,.8fr) minmax(0,1.5fr);
    gap:13px;
    align-items:start
}
.form {
    display:grid;
    gap:9px
}
.field label {
    display:block;
    font-size:9px;
    font-weight:700;
    color:#56665d;
    margin:0 0 5px
}
.input,.select,.area {
    width:100%;
    border:1px solid #d9e3db;
    border-radius:8px;
    padding:9px 10px;
    background:#fff;
    color:var(--ink);
    font-size:10px;
    outline:0
}
.area {
    min-height:60px;
    resize:vertical
}
.input:focus,.select:focus,.area:focus {
    border-color:#84b89b;
    box-shadow:0 0 0 3px #19745512
}
.pair {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px
}
.days {
    display:flex;
    flex-wrap:wrap;
    gap:5px
}
.daycheck {
    font-size:9px;
    color:var(--muted);
    border:1px solid var(--line);
    border-radius:6px;
    padding:6px
}
.daycheck input {
    accent-color:var(--green);
    margin:0 3px 0 0
}
.btn {
    border:0;
    border-radius:7px;
    padding:8px 11px;
    background:var(--green);
    color:white;
    font-size:10px;
    font-weight:700
}
.btn:hover {
    background:var(--deep)
}
.btn:disabled {
    background:#aab8af;
    cursor:not-allowed
}
.btn.light {
    background:#edf5ef;
    color:var(--deep)
}
.btn.danger {
    background:#fff0ed;
    color:var(--red)
}
.actions {
    display:flex;
    gap:6px;
    align-items:center
}
.actions .btn {
    padding:7px 9px
}
.badge {
    display:inline-flex;
    border-radius:20px;
    padding:5px 8px;
    background:#eff4f0;
    color:#5f7067;
    font-size:9px;
    font-weight:700
}
.badge.closed {
    background:#fff0ed;
    color:var(--red)
}
.tablewrap {
    overflow:auto
}
.table {
    width:100%;
    border-collapse:collapse;
    min-width:690px
}
.table th {
    text-align:left;
    color:#8b9890;
    text-transform:uppercase;
    letter-spacing:.6px;
    font-size:8px;
    padding:10px 9px;
    border-bottom:1px solid var(--line)
}
.table td {
    padding:10px 9px;
    border-bottom:1px solid #eef1ee;
    vertical-align:middle;
    font-size:10px
}
.table tr:last-child td {
    border-bottom:0
}
.table strong {
    display:block;
    font-size:10px
}
.table small {
    display:block;
    color:var(--muted);
    font-size:9px;
    margin-top:3px
}
.toolbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin-bottom:12px
}
.toolbar h1 {
    font-size:23px;
    margin:0;
    letter-spacing:-.7px
}
.toolbar p {
    font-size:10px;
    color:var(--muted);
    margin:5px 0 0
}
.empty {
    text-align:center;
    padding:20px;
    color:var(--muted);
    font-size:10px
}
.toast {
    position:fixed;
    right:18px;
    bottom:18px;
    background:#183b30;
    color:white;
    border-radius:9px;
    padding:11px 14px;
    font-size:10px;
    opacity:0;
    transform:translateY(6px);
    transition:.2s;
    pointer-events:none
}
.toast.show {
    opacity:1;
    transform:none
}
.toast.error {
    background:#8a3d32
}
.hidden {
    display:none!important
}
@media(max-width:800px) {
    .layout {
        grid-template-columns:180px minmax(0,1fr)
    }
    .grid2 {
        grid-template-columns:1fr
    }
}
@media(max-width:600px) {
    .layout {
        display:block
    }
    aside {
        padding:11px 13px;
        gap:10px;
        border:0;
        border-bottom:1px solid var(--line)
    }
    .label,.side-note {
        display:none
    }
    .nav {
        display:flex;
        overflow:auto
    }
    .nav button {
        white-space:nowrap;
        padding:8px 9px
    }
    main {
        padding:13px 12px 30px
    }
    .stats {
        grid-template-columns:repeat(2,1fr);
        gap:7px
    }
    .stat {
        padding:12px
    }
    .hero {
        padding:20px
    }
    .hero h1 {
        font-size:24px
    }
    .grid2 {
        display:block
    }
    .toolbar h1 {
        font-size:20px
    }
}
</style></head>
<body>
<div id="app">
</div>
<div id="toast" class="toast" role="status" aria-live="polite">
</div><script>
const A= {
    me:null,csrf:'',users:[],courses:[],sections:[],enrollments:[],view:'dashboard',editUser:null,editCourse:null,editSection:null
}
;
const week=['Mon','Tue','Wed','Thu','Fri','Sat'],app=document.getElementById('app');
function esc(v) {
    return String(v==null?'':v).replace(/[&<>"']/g,c=>( {
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }
    [c]))
}
function call(action,data) {
    return fetch('api.php?action='+encodeURIComponent(action), {
        method:data===undefined?'GET':'POST',headers:Object.assign( {
            'Accept':'application/json','Content-Type':'application/json'
        }
        ,A.csrf? {
            'X-CSRF-Token':A.csrf
        }
        : {
        }
        ),body:data===undefined?undefined:JSON.stringify(data)
    }
    ).then(r=>r.json().then(x=> {
        if(!r.ok)throw Error(x.error||'Request failed.');
        return x
    }
    ))
}
function refresh() {
    return call('bootstrap').then(x=> {
        if(!x.me||x.me.role!=='admin') {
            location.href='index.php';
            return
        }
        A.me=x.me;
        A.csrf=x.csrf;
        A.users=x.users||[];
        A.courses=x.courses||[];
        A.sections=x.sections||[];
        A.enrollments=x.admin_enrollments||[];
        render()
    }
    )
}
let toastTimer;
function notice(text,error) {
    const t=document.getElementById('toast');
    t.textContent=text;
    t.className='toast show'+(error?' error':'');
    clearTimeout(toastTimer);
    toastTimer=setTimeout(()=>t.className='toast',3000)
}
function change(action,data,message) {
    call(action,data).then(refresh).then(()=>notice(message)).catch(e=>notice(e.message,true))
}
function dayText(s) {
    return (s.days||[]).join(', ')
}
function clock(t) {
    let p=String(t||'').split(':');
    if(p.length<2)return t||'';
    let h=Number(p[0]),ap=h>=12?'PM':'AM';
    h=h%12||12;
    return h+':'+p[1]+' '+ap
}
function timeText(s) {
    return clock(s.start_time)+' - '+clock(s.end_time)
}
function nav(id,label) {
    return '<button data-view="'+id+'" class="'+(A.view===id?'active':'')+'">'+label+'</button>'
}
function frame(content) {
    const links=nav('dashboard','Dashboard')+nav('users','Users')+nav('courses','Courses')+nav('sections','Class sections')+nav('enrollments','Enrollments');
    const initials=esc(A.me.name.split(/\s+/).map(x=>x[0]).slice(0,2).join('').toUpperCase());
    return '<div class="layout">' +
        '<aside>' +
        '<div class="brand">' +
        '<span class="mark">C</span>Courseflow</div>' +
        '<div>' +
        '<div class="label">Administration</div>' +
        '<nav class="nav">'+links+'</nav>' +
        '</div>' +
        '<div class="side-note">' +
        '<b>Admin console</b>Manage accounts, course catalog, teaching sections, and student enrollment.</div>' +
        '</aside>' +
        '<main>' +
        '<header class="top">' +
        '<div class="who">' +
        '<span class="avatar">'+initials+'</span>' +
        '<span>'+esc(A.me.name)+'<br>' +
        '<span class="role">Administrator</span>' +
        '</span>' +
        '</div>' +
        '<button class="quiet" id="logout">Sign out</button>' +
        '</header>' +
        '<div class="page">'+content+'</div>' +
        '</main>' +
        '</div>';
}
function dashboard() {
    const open=A.sections.filter(s=>s.status==='open').length;
    const recent=A.enrollments.slice(0,8).map(e=>'<tr>' +
        '<td>' +
        '<strong>'+esc(e.student_name)+'</strong>' +
        '<small>'+esc(e.student_email)+'</small>' +
        '</td>' +
        '<td>' +
        '<strong>'+esc(e.code)+' - '+esc(e.title)+'</strong>' +
        '<small>'+esc(e.term)+' / '+esc(e.teacher_name)+'</small>' +
        '</td>' +
        '<td>'+esc(e.enrolled_at)+'</td>' +
        '</tr>').join('');
    return '<section class="hero">' +
        '<div class="eyebrow">Administration</div>' +
        '<h1>Courseflow overview</h1>' +
        '<p>Manage the people, classes, and course choices across your school.</p>' +
        '</section>' +
        '<div class="stats">' +
        '<div class="stat">' +
        '<span>Accounts</span>' +
        '<b>'+A.users.length+'</b>' +
        '<small>Students, teachers, and admins</small>' +
        '</div>' +
        '<div class="stat">' +
        '<span>Courses</span>' +
        '<b>'+A.courses.length+'</b>' +
        '<small>Shared catalog</small>' +
        '</div>' +
        '<div class="stat">' +
        '<span>Class sections</span>' +
        '<b>'+A.sections.length+'</b>' +
        '<small>'+open+' open for enrollment</small>' +
        '</div>' +
        '<div class="stat">' +
        '<span>Enrollments</span>' +
        '<b>'+A.enrollments.length+'</b>' +
        '<small>Active student selections</small>' +
        '</div>' +
        '</div>' +
        '<div class="heading">' +
        '<div>' +
        '<h2>Recent enrollments</h2>' +
        '<p>Latest class selections across all terms.</p>' +
        '</div>' +
        '<button class="btn light" data-view="enrollments">Manage enrollments</button>' +
        '</div>' +
        '<div class="tablecard tablewrap">' +
        '<table class="table">' +
        '<thead>' +
        '<tr>' +
        '<th>Student</th>' +
        '<th>Course and section</th>' +
        '<th>Enrolled</th>' +
        '</tr>' +
        '</thead>' +
        '<tbody>'+(recent||'<tr>' +
        '<td colspan="3" class="empty">No enrollments yet.</td>' +
        '</tr>')+'</tbody>' +
        '</table>' +
        '</div>';
}
function usersPage() {
    const u=A.editUser|| {
        id:'',name:'',email:'',role:'student'
    }
    ;
    const roleOptions=['student','teacher','admin'].map(r=>'<option value="'+r+'" '+(u.role===r?'selected':'')+'>'+r+'</option>').join('');
    const rows=A.users.map(x=>'<tr>' +
        '<td>' +
        '<strong>'+esc(x.name)+'</strong>' +
        '<small>'+esc(x.email)+'</small>' +
        '</td>' +
        '<td>' +
        '<span class="badge">'+esc(x.role)+'</span>' +
        '</td>' +
        '<td>'+esc(x.created_at)+'</td>' +
        '<td>' +
        '<div class="actions">' +
        '<button class="btn light" data-edit-user="'+x.id+'">Edit</button>' +
        '<button class="btn danger" data-delete-user="'+x.id+'">Delete</button>' +
        '</div>' +
        '</td>' +
        '</tr>').join('');
    return '<div class="toolbar">' +
        '<div>' +
        '<h1>Users</h1>' +
        '<p>Create and manage student, teacher, and administrator accounts.</p>' +
        '</div>' +
        '</div>' +
        '<div class="grid2">' +
        '<section class="panel">' +
        '<h2>'+(u.id?'Edit account':'Create account')+'</h2>' +
        '<p>Leave password blank while editing to keep the current password.</p>' +
        '<form id="userform" class="form">' +
        '<input type="hidden" name="id" value="'+esc(u.id)+'">' +
        '<div class="field">' +
        '<label>Name</label>' +
        '<input class="input" name="name" required minlength="2" maxlength="120" value="'+esc(u.name)+'">' +
        '</div>' +
        '<div class="field">' +
        '<label>Email</label>' +
        '<input class="input" name="email" required type="email" value="'+esc(u.email)+'">' +
        '</div>' +
        '<div class="field">' +
        '<label>Role</label>' +
        '<select class="select" name="role">'+roleOptions+'</select>' +
        '</div>' +
        '<div class="field">' +
        '<label>'+(u.id?'New password (optional)':'Password')+'</label>' +
        '<input class="input" name="password" type="password" '+(u.id?'':'required')+' minlength="8" autocomplete="new-password">' +
        '</div>' +
        '<div class="actions">' +
        '<button class="btn">'+(u.id?'Save account':'Create account')+'</button>'+(u.id?'<button class="btn light" type="button" id="clearuser">Cancel edit</button>':'')+'</div>' +
        '</form>' +
        '</section>' +
        '<section class="tablecard tablewrap">' +
        '<table class="table">' +
        '<thead>' +
        '<tr>' +
        '<th>Account</th>' +
        '<th>Role</th>' +
        '<th>Created</th>' +
        '<th>Actions</th>' +
        '</tr>' +
        '</thead>' +
        '<tbody>'+(rows||'<tr>' +
        '<td colspan="4" class="empty">No accounts found.</td>' +
        '</tr>')+'</tbody>' +
        '</table>' +
        '</section>' +
        '</div>';
}
function coursesPage() {
    const c=A.editCourse|| {
        id:'',code:'',title:'',description:'',credits:3
    }
    ;
    const rows=A.courses.map(x=>'<tr>' +
        '<td>' +
        '<strong>'+esc(x.code)+'</strong>' +
        '</td>' +
        '<td>' +
        '<strong>'+esc(x.title)+'</strong>' +
        '<small>'+esc(x.description)+'</small>' +
        '</td>' +
        '<td>'+Number(x.credits)+'</td>' +
        '<td>' +
        '<div class="actions">' +
        '<button class="btn light" data-edit-course="'+x.id+'">Edit</button>' +
        '<button class="btn danger" data-delete-course="'+x.id+'">Delete</button>' +
        '</div>' +
        '</td>' +
        '</tr>').join('');
    return '<div class="toolbar">' +
        '<div>' +
        '<h1>Courses</h1>' +
        '<p>Manage the shared course catalog.</p>' +
        '</div>' +
        '</div>' +
        '<div class="grid2">' +
        '<section class="panel">' +
        '<h2>'+(c.id?'Edit course':'Add course')+'</h2>' +
        '<p>Deleting a course also removes its sections and enrollments.</p>' +
        '<form id="courseform" class="form">' +
        '<input type="hidden" name="id" value="'+esc(c.id)+'">' +
        '<div class="field">' +
        '<label>Course code</label>' +
        '<input class="input" name="code" required maxlength="16" value="'+esc(c.code)+'">' +
        '</div>' +
        '<div class="field">' +
        '<label>Title</label>' +
        '<input class="input" name="title" required minlength="3" maxlength="140" value="'+esc(c.title)+'">' +
        '</div>' +
        '<div class="field">' +
        '<label>Description</label>' +
        '<textarea class="area" name="description" maxlength="500">'+esc(c.description)+'</textarea>' +
        '</div>' +
        '<div class="field">' +
        '<label>Credits</label>' +
        '<input class="input" name="credits" type="number" min="1" max="12" value="'+Number(c.credits)+'" required>' +
        '</div>' +
        '<div class="actions">' +
        '<button class="btn">'+(c.id?'Save course':'Add course')+'</button>'+(c.id?'<button class="btn light" type="button" id="clearcourse">Cancel edit</button>':'')+'</div>' +
        '</form>' +
        '</section>' +
        '<section class="tablecard tablewrap">' +
        '<table class="table">' +
        '<thead>' +
        '<tr>' +
        '<th>Code</th>' +
        '<th>Course</th>' +
        '<th>Credits</th>' +
        '<th>Actions</th>' +
        '</tr>' +
        '</thead>' +
        '<tbody>'+(rows||'<tr>' +
        '<td colspan="4" class="empty">No courses found.</td>' +
        '</tr>')+'</tbody>' +
        '</table>' +
        '</section>' +
        '</div>';
}
function sectionsPage() {
    const s=A.editSection|| {
        id:'',course_id:'',teacher_id:'',term:'',days:[],start_time:'09:00',end_time:'10:30',room:'',capacity:30,status:'open'
    }
    ;
    const courseOpts=A.courses.map(c=>'<option value="'+c.id+'" '+(Number(s.course_id)===Number(c.id)?'selected':'')+'>'+esc(c.code)+' - '+esc(c.title)+'</option>').join('');
    const teachers=A.users.filter(u=>u.role==='teacher').map(u=>'<option value="'+u.id+'" '+(Number(s.teacher_id)===Number(u.id)?'selected':'')+'>'+esc(u.name)+' ('+esc(u.email)+')</option>').join('');
    const rows=A.sections.map(x=>'<tr>' +
        '<td>' +
        '<strong>'+esc(x.code)+' - '+esc(x.title)+'</strong>' +
        '<small>'+esc(x.term)+' / '+esc(dayText(x))+' / '+esc(timeText(x))+'</small>' +
        '</td>' +
        '<td>' +
        '<strong>'+esc(x.teacher_name)+'</strong>' +
        '<small>'+(x.room?esc(x.room):'No room assigned')+'</small>' +
        '</td>' +
        '<td>'+x.enrolled_count+' / '+x.capacity+'</td>' +
        '<td>' +
        '<span class="badge '+(x.status==='closed'?'closed':'')+'">'+esc(x.status)+'</span>' +
        '</td>' +
        '<td>' +
        '<div class="actions">' +
        '<button class="btn light" data-edit-section="'+x.id+'">Edit</button>' +
        '<button class="btn danger" data-delete-section="'+x.id+'">Delete</button>' +
        '</div>' +
        '</td>' +
        '</tr>').join('');
    return '<div class="toolbar">' +
        '<div>' +
        '<h1>Class sections</h1>' +
        '<p>Manage teachers, meeting times, seats, and enrollment status.</p>' +
        '</div>' +
        '</div>' +
        '<div class="grid2">' +
        '<section class="panel">' +
        '<h2>'+(s.id?'Edit section':'Create section')+'</h2>' +
        '<p>Time changes are checked against teacher and student schedules.</p>' +
        '<form id="sectionform" class="form">' +
        '<input type="hidden" name="id" value="'+esc(s.id)+'">' +
        '<div class="field">' +
        '<label>Course</label>' +
        '<select class="select" name="course_id" required>' +
        '<option value="">Choose course</option>'+courseOpts+'</select>' +
        '</div>' +
        '<div class="field">' +
        '<label>Teacher</label>' +
        '<select class="select" name="teacher_id" required>' +
        '<option value="">Choose teacher</option>'+teachers+'</select>' +
        '</div>' +
        '<div class="field">' +
        '<label>Term</label>' +
        '<input class="input" name="term" required maxlength="40" value="'+esc(s.term)+'" placeholder="Spring 2027">' +
        '</div>' +
        '<div class="field">' +
        '<label>Meeting days</label>' +
        '<div class="days">'+week.map(d=>'<label class="daycheck">' +
        '<input type="checkbox" name="day" value="'+d+'" '+(s.days.includes(d)?'checked':'')+'>'+d+'</label>').join('')+'</div>' +
        '</div>' +
        '<div class="pair">' +
        '<div class="field">' +
        '<label>Starts</label>' +
        '<input class="input" type="time" name="start_time" required value="'+esc(s.start_time)+'">' +
        '</div>' +
        '<div class="field">' +
        '<label>Ends</label>' +
        '<input class="input" type="time" name="end_time" required value="'+esc(s.end_time)+'">' +
        '</div>' +
        '</div>' +
        '<div class="pair">' +
        '<div class="field">' +
        '<label>Room</label>' +
        '<input class="input" name="room" maxlength="80" value="'+esc(s.room)+'">' +
        '</div>' +
        '<div class="field">' +
        '<label>Seat limit</label>' +
        '<input class="input" name="capacity" type="number" min="1" max="300" required value="'+Number(s.capacity)+'">' +
        '</div>' +
        '</div>' +
        '<div class="field">' +
        '<label>Status</label>' +
        '<select class="select" name="status">' +
        '<option value="open" '+(s.status==='open'?'selected':'')+'>Open</option>' +
        '<option value="closed" '+(s.status==='closed'?'selected':'')+'>Closed</option>' +
        '</select>' +
        '</div>' +
        '<div class="actions">' +
        '<button class="btn" '+(!A.courses.length||!teachers?'disabled':'')+'>'+(s.id?'Save section':'Create section')+'</button>'+(s.id?'<button class="btn light" type="button" id="clearsection">Cancel edit</button>':'')+'</div>' +
        '</form>' +
        '</section>' +
        '<section class="tablecard tablewrap">' +
        '<table class="table">' +
        '<thead>' +
        '<tr>' +
        '<th>Course and time</th>' +
        '<th>Teacher / room</th>' +
        '<th>Seats</th>' +
        '<th>Status</th>' +
        '<th>Actions</th>' +
        '</tr>' +
        '</thead>' +
        '<tbody>'+(rows||'<tr>' +
        '<td colspan="5" class="empty">No class sections found.</td>' +
        '</tr>')+'</tbody>' +
        '</table>' +
        '</section>' +
        '</div>';
}
function enrollmentsPage() {
    const students=A.users.filter(u=>u.role==='student').map(u=>'<option value="'+u.id+'">'+esc(u.name)+' ('+esc(u.email)+')</option>').join('');
    const sections=A.sections.filter(s=>s.status==='open'&&s.enrolled_count<s.capacity).map(s=>'<option value="'+s.id+'">'+esc(s.code+' - '+s.title+' / '+s.term+' / '+s.teacher_name+' / '+dayText(s)+' '+timeText(s))+'</option>').join('');
    const rows=A.enrollments.map(e=>'<tr>' +
        '<td>' +
        '<strong>'+esc(e.student_name)+'</strong>' +
        '<small>'+esc(e.student_email)+'</small>' +
        '</td>' +
        '<td>' +
        '<strong>'+esc(e.code)+' - '+esc(e.title)+'</strong>' +
        '<small>'+esc(e.term)+' / '+esc(e.teacher_name)+' / '+esc(dayText(e))+' '+esc(timeText(e))+'</small>' +
        '</td>' +
        '<td>'+esc(e.enrolled_at)+'</td>' +
        '<td>' +
        '<button class="btn danger" data-drop-enrollment="'+e.id+'">Remove</button>' +
        '</td>' +
        '</tr>').join('');
    return '<div class="toolbar">' +
        '<div>' +
        '<h1>Enrollments</h1>' +
        '<p>Add students to an open section or remove an enrollment.</p>' +
        '</div>' +
        '</div>' +
        '<div class="panel">' +
        '<form id="enrollform" class="form pair">' +
        '<div class="field">' +
        '<label>Student</label>' +
        '<select class="select" name="student_id" required>' +
        '<option value="">Choose student</option>'+students+'</select>' +
        '</div>' +
        '<div class="field">' +
        '<label>Open section</label>' +
        '<select class="select" name="section_id" required>' +
        '<option value="">Choose section</option>'+sections+'</select>' +
        '</div>' +
        '<button class="btn" '+(!students||!sections?'disabled':'')+'>Add enrollment</button>' +
        '</form>' +
        '</div>' +
        '<div class="tablecard tablewrap">' +
        '<table class="table">' +
        '<thead>' +
        '<tr>' +
        '<th>Student</th>' +
        '<th>Course section</th>' +
        '<th>Enrolled</th>' +
        '<th>Action</th>' +
        '</tr>' +
        '</thead>' +
        '<tbody>'+(rows||'<tr>' +
        '<td colspan="4" class="empty">No enrollments found.</td>' +
        '</tr>')+'</tbody>' +
        '</table>' +
        '</div>';
}
function render() {
    let content;
    if(A.view==='users')content=usersPage();
    else if(A.view==='courses')content=coursesPage();
    else if(A.view==='sections')content=sectionsPage();
    else if(A.view==='enrollments')content=enrollmentsPage();
    else content=dashboard();
    app.innerHTML=frame(content);
    document.querySelectorAll('[data-view]').forEach(b=>b.onclick=()=> {
        A.view=b.dataset.view;
        render()
    }
    );
    document.getElementById('logout').onclick=()=>call('logout', {
    }
    ).then(()=>location.href='index.php').catch(e=>notice(e.message,true));
    document.querySelectorAll('[data-edit-user]').forEach(b=>b.onclick=()=> {
        A.editUser=A.users.find(x=>x.id===Number(b.dataset.editUser));
        render()
    }
    );
    document.querySelectorAll('[data-delete-user]').forEach(b=>b.onclick=()=> {
        const u=A.users.find(x=>x.id===Number(b.dataset.deleteUser));
        if(u&&confirm('Delete '+u.name+'? Their enrollments and any teaching sections will also be removed.'))change('admin_user_delete', {
            id:u.id
        }
        ,'Account deleted.')
    }
    );
    document.querySelectorAll('[data-edit-course]').forEach(b=>b.onclick=()=> {
        A.editCourse=A.courses.find(x=>Number(x.id)===Number(b.dataset.editCourse));
        render()
    }
    );
    document.querySelectorAll('[data-delete-course]').forEach(b=>b.onclick=()=> {
        const c=A.courses.find(x=>Number(x.id)===Number(b.dataset.deleteCourse));
        if(c&&confirm('Delete '+c.code+'? Its class sections and enrollments will also be removed.'))change('admin_course_delete', {
            id:c.id
        }
        ,'Course and its sections deleted.')
    }
    );
    document.querySelectorAll('[data-edit-section]').forEach(b=>b.onclick=()=> {
        A.editSection=A.sections.find(x=>x.id===Number(b.dataset.editSection));
        render()
    }
    );
    document.querySelectorAll('[data-delete-section]').forEach(b=>b.onclick=()=> {
        const s=A.sections.find(x=>x.id===Number(b.dataset.deleteSection));
        if(s&&confirm('Delete this section? Its enrollments will also be removed.'))change('admin_section_delete', {
            id:s.id
        }
        ,'Section deleted.')
    }
    );
    document.querySelectorAll('[data-drop-enrollment]').forEach(b=>b.onclick=()=> {
        if(confirm('Remove this student enrollment?'))change('admin_enrollment_delete', {
            id:Number(b.dataset.dropEnrollment)
        }
        ,'Enrollment removed.')
    }
    );
    const clearUser=document.getElementById('clearuser');
    if(clearUser)clearUser.onclick=()=> {
        A.editUser=null;
        render()
    }
    ;
    const clearCourse=document.getElementById('clearcourse');
    if(clearCourse)clearCourse.onclick=()=> {
        A.editCourse=null;
        render()
    }
    ;
    const clearSection=document.getElementById('clearsection');
    if(clearSection)clearSection.onclick=()=> {
        A.editSection=null;
        render()
    }
    ;
    const uf=document.getElementById('userform');
    if(uf)uf.onsubmit=e=> {
        e.preventDefault();
        const d=Object.fromEntries(new FormData(uf).entries());
        call('admin_user_save',d).then(()=> {
            A.editUser=null;
            return refresh()
        }
        ).then(()=>notice('Account saved.')).catch(x=>notice(x.message,true))
    }
    ;
    const cf=document.getElementById('courseform');
    if(cf)cf.onsubmit=e=> {
        e.preventDefault();
        const d=Object.fromEntries(new FormData(cf).entries());
        d.credits=Number(d.credits);
        call('admin_course_save',d).then(()=> {
            A.editCourse=null;
            return refresh()
        }
        ).then(()=>notice('Course saved.')).catch(x=>notice(x.message,true))
    }
    ;
    const secf=document.getElementById('sectionform');
    if(secf)secf.onsubmit=e=> {
        e.preventDefault();
        const d=Object.fromEntries(new FormData(secf).entries());
        d.days=Array.from(secf.querySelectorAll('input[name="day"]:checked')).map(x=>x.value);
        d.course_id=Number(d.course_id);
        d.teacher_id=Number(d.teacher_id);
        d.capacity=Number(d.capacity);
        call('admin_section_save',d).then(()=> {
            A.editSection=null;
            return refresh()
        }
        ).then(()=>notice('Section saved.')).catch(x=>notice(x.message,true))
    }
    ;
    const en=document.getElementById('enrollform');
    if(en)en.onsubmit=e=> {
        e.preventDefault();
        const d=Object.fromEntries(new FormData(en).entries());
        d.student_id=Number(d.student_id);
        d.section_id=Number(d.section_id);
        change('admin_enroll',d,'Student enrolled.')
    }
    ;
}
refresh().catch(()=> {
    app.innerHTML='<main>' +
        '<section class="hero">' +
        '<div class="eyebrow">Courseflow administration</div>' +
        '<h1>Admin access required</h1>' +
        '<p>Sign in using an administrator account. If this is the first setup, run create_admin.php from the command line after importing database.sql.</p>' +
        '<p style="margin-top:12px">' +
        '<a href="index.php">Go to sign in</a>' +
        '</p>' +
        '</section>' +
        '</main>'
}
);
</script>
</body>
</html>
