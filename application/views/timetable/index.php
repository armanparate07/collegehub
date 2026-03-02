<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
.tt-hero{background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 60%,#0f3460 100%);color:#fff;padding:36px 0 28px}
.tt-hero h1{font-size:1.8rem;font-weight:900;margin-bottom:6px}
.tt-hero p{opacity:.6;font-size:.9rem;margin:0}
.tt-steps{display:flex;gap:0;margin-bottom:28px;border-bottom:2px solid #e2e8f0}
.tt-step{padding:14px 24px;font-size:.82rem;font-weight:700;color:#94a3b8;cursor:pointer;border-bottom:3px solid transparent;margin-bottom:-2px;display:flex;align-items:center;gap:7px;transition:.15s}
.tt-step.active{color:#2563eb;border-bottom-color:#2563eb}
.tt-step.done{color:#16a34a}
.tt-step-num{width:22px;height:22px;border-radius:50%;background:#e2e8f0;color:#64748b;font-size:.72rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.tt-step.active .tt-step-num{background:#2563eb;color:#fff}
.tt-step.done .tt-step-num{background:#16a34a;color:#fff}
.tt-card{background:#fff;border:1.5px solid #e2e8f0;border-radius:16px;padding:28px;margin-bottom:20px}
.tt-card-title{font-size:1rem;font-weight:800;color:#0f172a;margin-bottom:20px;display:flex;align-items:center;gap:8px}
.tt-card-title i{color:#2563eb}
.tt-label{font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.4px;color:#475569;margin-bottom:6px;display:block}
.tt-input,.tt-select,.tt-textarea{width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:10px 14px;font-size:.88rem;color:#1e293b;font-family:inherit;outline:none;transition:.15s;background:#fff}
.tt-input:focus,.tt-select:focus,.tt-textarea:focus{border-color:#2563eb;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
.tt-textarea{resize:vertical;min-height:72px}
.day-chips{display:flex;flex-wrap:wrap;gap:8px}
.day-chip{padding:7px 16px;border-radius:20px;border:2px solid #e2e8f0;background:#fff;font-size:.8rem;font-weight:700;color:#64748b;cursor:pointer;transition:.15s;user-select:none}
.day-chip.selected{border-color:#2563eb;background:#eff6ff;color:#2563eb}
.tt-gen-btn{background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;border:none;border-radius:12px;padding:14px 32px;font-size:.95rem;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:9px;transition:.2s;font-family:inherit}
.tt-gen-btn:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 24px rgba(37,99,235,.35)}
.tt-gen-btn:disabled{opacity:.55;cursor:not-allowed;transform:none}
.tt-loading{display:none;text-align:center;padding:48px 20px}
.tt-loading-ring{width:52px;height:52px;border:4px solid #e2e8f0;border-top-color:#2563eb;border-radius:50%;animation:tt_spin .9s linear infinite;margin:0 auto 16px}
@keyframes tt_spin{to{transform:rotate(360deg)}}
.tt-grid-wrap{overflow-x:auto}
.tt-grid{width:100%;border-collapse:collapse;font-size:.83rem;min-width:620px}
.tt-grid th{background:#1e3a5f;color:#fff;padding:11px 14px;text-align:left;font-size:.78rem;text-transform:uppercase;letter-spacing:.4px}
.tt-grid td{padding:10px 14px;border-bottom:1px solid #f1f5f9;vertical-align:middle}
.tt-grid tr:hover td{background:#f8fafc}
.tt-grid .day-cell{font-weight:800;font-size:.8rem;color:#1e3a5f;background:#eff6ff;border-left:3px solid #2563eb}
.tt-grid .break-row td{background:#fff7ed!important}
.tt-subject{font-weight:700;color:#2563eb}
.tt-break-subj{font-weight:700;color:#ea580c}
.tt-time{color:#16a34a;font-weight:600;font-size:.8rem}
.tt-room-badge{background:#f1f5f9;border-radius:6px;padding:2px 8px;font-size:.75rem;color:#475569}
.tt-export-bar{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;padding:16px 20px;margin-bottom:20px}
.tt-export-btns{display:flex;gap:10px;flex-wrap:wrap}
.tt-btn{padding:9px 20px;border-radius:9px;border:1.5px solid;font-size:.83rem;font-weight:700;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:6px;transition:.15s;background:#fff}
.tt-btn.pdf{border-color:#dc2626;color:#dc2626}.tt-btn.pdf:hover{background:#dc2626;color:#fff}
.tt-btn.xls{border-color:#16a34a;color:#16a34a}.tt-btn.xls:hover{background:#16a34a;color:#fff}
.tt-btn.sec{border-color:#94a3b8;color:#64748b}.tt-btn.sec:hover{background:#f1f5f9}
.tt-btn.blue{border-color:#2563eb;color:#2563eb}.tt-btn.blue:hover{background:#2563eb;color:#fff}
.tt-del-btn{background:none;border:none;color:#fca5a5;cursor:pointer;padding:3px 6px;border-radius:5px;font-size:.85rem;transition:.15s}
.tt-del-btn:hover{color:#dc2626;background:#fee2e2}
.tt-alert{border-radius:10px;padding:12px 16px;font-size:.83rem;font-weight:600;margin-bottom:16px;display:none;align-items:center;gap:8px}
.tt-alert.err{background:#fee2e2;color:#dc2626;border:1px solid #fecaca}
.tt-alert.info{background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe}
.tt-alert.warn{background:#fffbeb;color:#92400e;border:1px solid #fde68a}
/* conflict badge */
.conflict-badge{background:#fee2e2;color:#dc2626;font-size:.68rem;font-weight:700;border-radius:4px;padding:1px 5px;margin-left:4px}
</style>

<!-- Hero -->
<div class="tt-hero">
    <div class="container">
        <div class="d-flex align-items-center gap-3 mb-2">
            <div style="width:48px;height:48px;background:rgba(255,255,255,.12);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.5rem">📅</div>
            <div>
                <h1>AI Timetable Maker</h1>
                <p>Enter your subjects, teachers & timings — AI generates your full weekly schedule instantly</p>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

<!-- Steps -->
<div class="tt-steps">
    <div class="tt-step active" id="st1" onclick="goStep(1)"><span class="tt-step-num">1</span> Setup</div>
    <div class="tt-step"        id="st2" onclick="goStep(2)"><span class="tt-step-num">2</span> Generate</div>
    <div class="tt-step"        id="st3" onclick="goStep(3)"><span class="tt-step-num">3</span> Export</div>
</div>

<div id="tt-alert" class="tt-alert"></div>

<!-- ══ STEP 1 ══════════════════════════════════════════════════════ -->
<div id="s1">
    <div class="row g-4">
        <div class="col-lg-8">

            <!-- Subjects & People -->
            <div class="tt-card">
                <div class="tt-card-title"><i class="bi bi-journal-bookmark-fill"></i> Subjects & Staff</div>
                <div class="mb-3">
                    <label class="tt-label">Subjects <span style="color:#ef4444">*</span></label>
                    <input id="f_subjects" type="text" class="tt-input" placeholder="e.g. Mathematics, Physics, Chemistry, English, Computer Science">
                    <small style="color:#94a3b8;font-size:.75rem;margin-top:4px;display:block">Separate with commas</small>
                </div>
                <div class="mb-3">
                    <label class="tt-label">Teachers / Professors</label>
                    <input id="f_teachers" type="text" class="tt-input" placeholder="e.g. Mr. Sharma, Ms. Gupta, Dr. Verma (leave blank to auto-assign)">
                </div>
                <div>
                    <label class="tt-label">Rooms / Labs</label>
                    <input id="f_rooms" type="text" class="tt-input" placeholder="e.g. Room 101, Lab 3, Seminar Hall, Room 204">
                    <small style="color:#94a3b8;font-size:.75rem;margin-top:4px;display:block">
                        <i class="bi bi-shield-check text-success"></i> AI ensures no two classes share the same room at the same time
                    </small>
                </div>
            </div>

            <!-- Schedule -->
            <div class="tt-card">
                <div class="tt-card-title"><i class="bi bi-clock-fill"></i> Schedule & Timing</div>

                <div class="mb-3">
                    <label class="tt-label">Working Days <span style="color:#ef4444">*</span></label>
                    <div class="day-chips">
                        <?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                        <div class="day-chip <?= in_array($d,['Monday','Tuesday','Wednesday','Thursday','Friday'])?'selected':'' ?>"
                             data-day="<?= $d ?>" onclick="this.classList.toggle('selected')"><?= $d ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3">
                        <label class="tt-label">Start Time</label>
                        <input id="f_start" type="time" class="tt-input" value="09:00">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="tt-label">End Time</label>
                        <input id="f_end" type="time" class="tt-input" value="17:00">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="tt-label">Lecture Duration</label>
                        <select id="f_duration" class="tt-select">
                            <option value="45">45 min</option>
                            <option value="60" selected>1 hour</option>
                            <option value="90">1.5 hours</option>
                            <option value="120">2 hours</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="tt-label">Class Type</label>
                        <select id="f_class_type" class="tt-select">
                            <option value="College">College / University</option>
                            <option value="School">School (1–12)</option>
                            <option value="Coaching">Coaching Institute</option>
                            <option value="Tuition">Private Tuition</option>
                        </select>
                    </div>
                </div>

                <!-- ★ NEW: Breaks section -->
                <div style="background:#f0fdf4;border:1.5px solid #bbf7d0;border-radius:12px;padding:16px 18px;margin-bottom:16px">
                    <div style="font-size:.82rem;font-weight:800;color:#15803d;margin-bottom:12px;display:flex;align-items:center;gap:6px">
                        <i class="bi bi-cup-hot-fill"></i> Break Settings
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="tt-label">Number of Breaks per Day</label>
                            <select id="f_num_breaks" class="tt-select">
                                <option value="0">No breaks</option>
                                <option value="1" selected>1 break</option>
                                <option value="2">2 breaks</option>
                                <option value="3">3 breaks</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="tt-label">Break Duration</label>
                            <select id="f_break_duration" class="tt-select">
                                <option value="15">15 min</option>
                                <option value="20">20 min</option>
                                <option value="30" selected>30 min</option>
                                <option value="45">45 min (Lunch)</option>
                                <option value="60">60 min (Lunch)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="tt-label">Timetable Title</label>
                        <input id="f_title" type="text" class="tt-input" value="My Weekly Timetable">
                    </div>
                    <div class="col-md-6">
                        <label class="tt-label">Extra Notes for AI</label>
                        <input id="f_notes" type="text" class="tt-input" placeholder="e.g. Lab on Tuesday, no class Wednesday PM">
                    </div>
                </div>
            </div>

        </div><!-- col-lg-8 -->

        <div class="col-lg-4">
            <!-- Tips -->
            <div class="tt-card" style="background:linear-gradient(135deg,#eff6ff,#f0fdf4);border-color:#bfdbfe">
                <div class="tt-card-title" style="color:#1e3a5f"><i class="bi bi-stars"></i> AI Tips</div>
                <ul style="font-size:.82rem;color:#475569;line-height:2;padding-left:18px;margin:0">
                    <li>Specify rooms so AI avoids double-booking</li>
                    <li>Add "Lab" sessions separately for 2-hr blocks</li>
                    <li>Use notes for special constraints</li>
                    <li>You can edit/add entries after generation</li>
                    <li>Break slots are auto-placed mid-session</li>
                </ul>
            </div>

            <!-- Presets -->
            <div class="tt-card" style="border-color:#bbf7d0;background:#f0fdf4">
                <div class="tt-card-title" style="color:#15803d"><i class="bi bi-lightning-fill"></i> Quick Presets</div>
                <div class="d-flex flex-column gap-2">
                    <button class="tt-btn" style="border-color:#16a34a;color:#16a34a;justify-content:flex-start" onclick="preset('engg')"><i class="bi bi-cpu"></i> Engineering (B.Tech)</button>
                    <button class="tt-btn" style="border-color:#2563eb;color:#2563eb;justify-content:flex-start" onclick="preset('medical')"><i class="bi bi-heart-pulse"></i> Medical (MBBS)</button>
                    <button class="tt-btn" style="border-color:#7c3aed;color:#7c3aed;justify-content:flex-start" onclick="preset('commerce')"><i class="bi bi-briefcase"></i> Commerce (BBA/BCom)</button>
                    <button class="tt-btn" style="border-color:#ea580c;color:#ea580c;justify-content:flex-start" onclick="preset('school')"><i class="bi bi-book"></i> Class 11–12 Science</button>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-2 mb-5">
        <button class="tt-gen-btn" id="genBtn" onclick="generate()">
            <i class="bi bi-stars"></i> Generate Timetable with AI
        </button>
    </div>
</div><!-- #s1 -->

<!-- ══ STEP 2 ══════════════════════════════════════════════════════ -->
<div id="s2" style="display:none">
    <!-- Loading -->
    <div id="tt-loading" class="tt-loading">
        <div class="tt-loading-ring"></div>
        <h5 style="font-weight:800;color:#1e3a5f;margin-bottom:6px">AI is building your timetable…</h5>
        <p style="color:#64748b;font-size:.85rem">Checking room conflicts & allocating breaks. ~15–25 sec.</p>
    </div>

    <!-- Result -->
    <div id="tt-result" style="display:none">
        <div class="tt-export-bar">
            <div>
                <div style="font-weight:800;font-size:.95rem;color:#0f172a" id="res-title"></div>
                <div style="font-size:.78rem;color:#64748b" id="res-count"></div>
            </div>
            <div class="tt-export-btns">
                <button class="tt-btn sec" onclick="goStep(1)"><i class="bi bi-arrow-left"></i> Edit</button>
                <button class="tt-btn blue" onclick="goStep(3)"><i class="bi bi-download"></i> Export</button>
            </div>
        </div>

        <div class="tt-card" style="padding:0;overflow:hidden">
            <div class="tt-grid-wrap">
                <table class="tt-grid">
                    <thead><tr>
                        <th>Day</th><th>Subject</th><th>Teacher</th><th>Room</th><th>Time</th><th style="width:44px"></th>
                    </tr></thead>
                    <tbody id="tt-tbody"></tbody>
                </table>
            </div>
        </div>

        <!-- Add row -->
        <div class="tt-card mt-3">
            <div class="tt-card-title"><i class="bi bi-plus-circle"></i> Add Entry Manually</div>
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="tt-label">Day</label>
                    <select id="a_day" class="tt-select">
                        <?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
                        <option><?= $d ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="tt-label">Subject</label>
                    <input id="a_subj" type="text" class="tt-input" placeholder="Subject">
                </div>
                <div class="col-md-2">
                    <label class="tt-label">Teacher</label>
                    <input id="a_tchr" type="text" class="tt-input" placeholder="Teacher">
                </div>
                <div class="col-md-1">
                    <label class="tt-label">Room</label>
                    <input id="a_room" type="text" class="tt-input" placeholder="Room">
                </div>
                <div class="col-md-2">
                    <label class="tt-label">Start / End</label>
                    <div class="d-flex gap-1">
                        <input id="a_st" type="time" class="tt-input" style="padding:10px 6px">
                        <input id="a_en" type="time" class="tt-input" style="padding:10px 6px">
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="tt-gen-btn w-100" style="padding:10px;justify-content:center" onclick="addRow()">
                        <i class="bi bi-plus"></i> Add
                    </button>
                </div>
            </div>
        </div>
    </div>
</div><!-- #s2 -->

<!-- ══ STEP 3 ══════════════════════════════════════════════════════ -->
<div id="s3" style="display:none">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="tt-card text-center" style="padding:40px 32px">
                <div style="font-size:3rem;margin-bottom:14px">📤</div>
                <h4 style="font-weight:900;color:#0f172a;margin-bottom:8px">Export Your Timetable</h4>
                <p style="color:#64748b;font-size:.88rem;margin-bottom:26px">Download as PDF to print, or Excel/CSV to edit.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap mb-4">
                    <button class="tt-btn pdf" style="padding:13px 26px;font-size:.9rem" onclick="doExport('pdf')">
                        <i class="bi bi-file-earmark-pdf-fill" style="font-size:1.1rem"></i> Download PDF
                    </button>
                    <button class="tt-btn xls" style="padding:13px 26px;font-size:.9rem" onclick="doExport('excel')">
                        <i class="bi bi-file-earmark-excel-fill" style="font-size:1.1rem"></i> Download Excel
                    </button>
                </div>
                <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:11px 14px;font-size:.79rem;color:#92400e;text-align:left">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    <strong>No PDF library?</strong> It will download as HTML — open in browser → Ctrl+P → Save as PDF.
                </div>
                <div class="mt-4">
                    <button class="tt-btn sec" onclick="goStep(2)" style="padding:9px 18px">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                </div>
            </div>
        </div>
    </div>
</div><!-- #s3 -->

</div><!-- .container -->

<!-- Export form -->
<form id="exp-form" action="<?= base_url('timetable/download') ?>" method="post" style="display:none">
    <input type="hidden" name="title"  id="exp-title">
    <input type="hidden" name="format" id="exp-format">
    <div id="exp-entries"></div>
</form>

<script>
(function(){
'use strict';
var entries = [];
var ttTitle = 'My Weekly Timetable';
var DAYS    = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

/* ── Steps ── */
window.goStep = function(n){
    [1,2,3].forEach(function(i){
        document.getElementById('s'+i).style.display  = i===n?'':'none';
        var t = document.getElementById('st'+i);
        t.classList.remove('active','done');
        if(i===n) t.classList.add('active');
        else if(i<n) t.classList.add('done');
    });
    window.scrollTo({top:0,behavior:'smooth'});
};

/* ── Alert ── */
function alert2(msg,type){
    var el=document.getElementById('tt-alert');
    el.className='tt-alert '+(type||'err');
    el.innerHTML='<i class="bi bi-'+(type==='info'?'info-circle':'exclamation-triangle')+'-fill"></i> '+msg;
    el.style.display='flex';
    setTimeout(function(){el.style.display='none';},6000);
}

/* ── Presets ── */
window.preset = function(k){
    var p={
        engg:{subjects:'Engineering Mathematics, Physics, Chemistry, Computer Programming, Engineering Graphics, English Communication',teachers:'Prof. Sharma, Dr. Verma, Ms. Gupta, Mr. Patil, Dr. Singh',rooms:'Room 101, Room 102, Computer Lab, Drawing Hall, Lab 1',notes:'Computer lab and Drawing Hall sessions are 2 hours'},
        medical:{subjects:'Anatomy, Physiology, Biochemistry, Pathology, Pharmacology, Community Medicine',teachers:'Dr. Mehta, Dr. Rao, Dr. Kapoor, Dr. Sharma, Dr. Verma',rooms:'Lecture Hall A, Dissection Hall, Lab 2, Seminar Room',notes:'Dissection lab sessions 3 hours, clinical posting Friday afternoon'},
        commerce:{subjects:'Financial Accounting, Business Law, Economics, Management Principles, Marketing, Business Statistics',teachers:'Prof. Joshi, Ms. Reddy, Mr. Kumar, Dr. Shah, Prof. Nair',rooms:'Room 301, Room 305, Seminar Hall, Computer Lab',notes:'Computer lab Wednesday, tutorial Saturday morning'},
        school:{subjects:'Physics, Chemistry, Biology, Mathematics, English, Physical Education, Computer Science',teachers:'Mr. Gupta, Ms. Singh, Dr. Rao, Mr. Sharma, Ms. Verma, Coach Patil',rooms:'Classroom 11A, Lab 1, Lab 2, Computer Room, Ground',notes:'PT on Wednesday, assembly Monday, library Friday last period'}
    };
    var v=p[k];
    document.getElementById('f_subjects').value=v.subjects;
    document.getElementById('f_teachers').value=v.teachers;
    document.getElementById('f_rooms').value=v.rooms;
    document.getElementById('f_notes').value=v.notes;
    alert2('Preset loaded! Customize and click Generate.','info');
};

/* ── Generate ── */
window.generate = function(){
    var subj=document.getElementById('f_subjects').value.trim();
    if(!subj){alert2('Please enter at least one subject.');return;}
    var days=[];
    document.querySelectorAll('.day-chip.selected').forEach(function(c){days.push(c.dataset.day);});
    if(!days.length){alert2('Please select at least one working day.');return;}

    ttTitle=document.getElementById('f_title').value.trim()||'My Weekly Timetable';

    var payload={
        subjects:   subj,
        teachers:   document.getElementById('f_teachers').value.trim(),
        rooms:      document.getElementById('f_rooms').value.trim(),
        days:       days,
        start_time: document.getElementById('f_start').value,
        end_time:   document.getElementById('f_end').value,
        duration:   parseInt(document.getElementById('f_duration').value),
        num_breaks:     parseInt(document.getElementById('f_num_breaks').value),
        break_duration: parseInt(document.getElementById('f_break_duration').value),
        class_type: document.getElementById('f_class_type').value,
        notes:      document.getElementById('f_notes').value.trim()
    };

    document.getElementById('s1').style.display='none';
    document.getElementById('s2').style.display='';
    document.getElementById('tt-loading').style.display='block';
    document.getElementById('tt-result').style.display='none';
    document.getElementById('st1').classList.remove('active');
    document.getElementById('st2').classList.add('active');
    window.scrollTo({top:0,behavior:'smooth'});

    fetch('<?= base_url('timetable/generate') ?>',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify(payload)
    })
    .then(function(r){return r.json();})
    .then(function(d){
        document.getElementById('tt-loading').style.display='none';
        if(d.error){
            document.getElementById('s2').style.display='none';
            document.getElementById('s1').style.display='';
            document.getElementById('st2').classList.remove('active');
            document.getElementById('st1').classList.add('active');
            alert2(d.error);return;
        }
        entries=d.entries;
        renderTable();
        document.getElementById('tt-result').style.display='';
        document.getElementById('res-title').textContent=ttTitle;
        var days2=new Set(entries.map(function(e){return e.day;})).size;
        var brks=entries.filter(function(e){return (e.subject||'').toLowerCase()==='break';}).length;
        document.getElementById('res-count').textContent=
            (entries.length-brks)+' classes + '+brks+' breaks across '+days2+' days';
        // Check for any conflict markers
        var conflicts=entries.filter(function(e){return (e.room||'').includes('(shared)');});
        if(conflicts.length) alert2('Some room conflicts were auto-resolved. Check highlighted rows.','warn');
    })
    .catch(function(){
        document.getElementById('tt-loading').style.display='none';
        document.getElementById('s2').style.display='none';
        document.getElementById('s1').style.display='';
        document.getElementById('st2').classList.remove('active');
        document.getElementById('st1').classList.add('active');
        alert2('Network error. Check your connection and try again.');
    });
};

/* ── Render ── */
function esc(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}

function renderTable(){
    var tbody=document.getElementById('tt-tbody');
    tbody.innerHTML='';
    var sorted=entries.slice().sort(function(a,b){
        var di=DAYS.indexOf(a.day)-DAYS.indexOf(b.day);
        return di!==0?di:(a.start||'').localeCompare(b.start||'');
    });
    var prevDay='';
    sorted.forEach(function(e){
        var origIdx=entries.indexOf(e);
        var isBreak=(e.subject||'').toLowerCase()==='break';
        var tr=document.createElement('tr');
        if(isBreak) tr.className='break-row';
        var dayCell=e.day!==prevDay
            ?'<td class="day-cell">'+esc(e.day)+'</td>'
            :'<td style="color:#cbd5e1;font-size:.75rem">↳</td>';
        prevDay=e.day;
        var subjHtml=isBreak
            ?'<span class="tt-break-subj">☕ Break</span>'
            :'<span class="tt-subject">'+esc(e.subject||'')+'</span>';
        var roomHtml=(e.room==='—'||!e.room)
            ?'<span style="color:#cbd5e1">—</span>'
            :'<span class="tt-room-badge">'+esc(e.room)+'</span>';
        tr.innerHTML=dayCell
            +'<td>'+subjHtml+'</td>'
            +'<td style="color:#475569;font-size:.82rem">'+esc(e.teacher||'—')+'</td>'
            +'<td>'+roomHtml+'</td>'
            +'<td><span class="tt-time">'+esc(e.start||'')+' – '+esc(e.end||'')+'</span></td>'
            +'<td><button class="tt-del-btn" onclick="delRow('+origIdx+')" title="Remove"><i class="bi bi-trash3"></i></button></td>';
        tbody.appendChild(tr);
    });
}

window.delRow=function(idx){
    entries.splice(idx,1);
    renderTable();
    var brks=entries.filter(function(e){return(e.subject||'').toLowerCase()==='break';}).length;
    document.getElementById('res-count').textContent=(entries.length-brks)+' classes + '+brks+' breaks';
};

window.addRow=function(){
    var s=document.getElementById('a_subj').value.trim();
    if(!s){alert2('Subject is required.');return;}
    entries.push({
        day:    document.getElementById('a_day').value,
        subject:s,
        teacher:document.getElementById('a_tchr').value.trim()||'—',
        room:   document.getElementById('a_room').value.trim()||'—',
        start:  document.getElementById('a_st').value,
        end:    document.getElementById('a_en').value
    });
    document.getElementById('a_subj').value='';
    document.getElementById('a_tchr').value='';
    document.getElementById('a_room').value='';
    renderTable();
};

/* ── Export ── */
window.doExport=function(fmt){
    if(!entries.length){alert2('No timetable to export.');return;}
    document.getElementById('exp-title').value=ttTitle;
    document.getElementById('exp-format').value=fmt;
    var c=document.getElementById('exp-entries');
    c.innerHTML='';
    entries.forEach(function(e,i){
        ['day','subject','teacher','room','start','end'].forEach(function(k){
            var inp=document.createElement('input');
            inp.type='hidden';
            inp.name='entries['+i+']['+k+']';
            inp.value=e[k]||'';
            c.appendChild(inp);
        });
    });
    document.getElementById('exp-form').submit();
};

}());
</script>