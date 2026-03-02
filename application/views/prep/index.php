<?php /* application/views/prep/index.php — AI Aptitude Practice */ ?>

<!-- HERO -->
<div class="prep-hero">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="prep-badge mb-3"><i class="bi bi-mortarboard-fill me-2" style="color:#f59e0b"></i>AI-Powered Practice</div>
                <h1 class="prep-title">Aptitude <span class="prep-highlight">Practice</span> Zone</h1>
                <p class="prep-sub">Generate custom aptitude questions on English, Maths, Reasoning & more. Practice, check results, and download your report — powered by AI.</p>
                <div class="prep-topics-preview">
                    <span class="prep-topic-chip"><i class="bi bi-alphabet me-1"></i>English</span>
                    <span class="prep-topic-chip"><i class="bi bi-calculator me-1"></i>Mathematics</span>
                    <span class="prep-topic-chip"><i class="bi bi-pc-display me-1"></i>Computer</span>
                    <span class="prep-topic-chip"><i class="bi bi-puzzle me-1"></i>Logical Reasoning</span>
                    <span class="prep-topic-chip"><i class="bi bi-lightbulb me-1"></i>General Aptitude</span>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div class="prep-hero-art">
                    <div class="prep-art-ring prep-ring1"></div>
                    <div class="prep-art-ring prep-ring2"></div>
                    <div class="prep-art-icon"><i class="bi bi-mortarboard-fill"></i></div>
                    <div class="prep-art-float f1"><i class="bi bi-check-circle-fill"></i></div>
                    <div class="prep-art-float f2"><i class="bi bi-star-fill"></i></div>
                    <div class="prep-art-float f3"><i class="bi bi-lightning-fill"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="container py-5">
    <div class="row g-4">

        <!-- SETUP PANEL -->
        <div class="col-lg-4">
            <div class="prep-setup-card" id="setupPanel">
                <h4 class="prep-setup-title"><i class="bi bi-sliders me-2 text-primary"></i>Configure Practice</h4>

                <!-- Topic -->
                <div class="prep-field">
                    <label class="prep-label">Select Topic</label>
                    <div class="prep-topic-grid">
                        <?php
                        $topics = [
                            ['val' => 'English',            'icon' => 'bi-alphabet',      'color' => '#2563eb', 'bg' => '#eff6ff'],
                            ['val' => 'Mathematics',        'icon' => 'bi-calculator',    'color' => '#dc2626', 'bg' => '#fef2f2'],
                            ['val' => 'Computer Awareness', 'icon' => 'bi-pc-display',    'color' => '#7c3aed', 'bg' => '#f5f3ff'],
                            ['val' => 'Logical Reasoning',  'icon' => 'bi-puzzle',        'color' => '#059669', 'bg' => '#ecfdf5'],
                            ['val' => 'General Aptitude',   'icon' => 'bi-lightbulb',     'color' => '#d97706', 'bg' => '#fffbeb'],
                        ];
                        foreach ($topics as $t):
                        ?>
                        <button type="button" class="prep-topic-btn" data-topic="<?= $t['val'] ?>"
                                style="--tc:<?= $t['color'] ?>;--tb:<?= $t['bg'] ?>"
                                onclick="selectTopic(this)">
                            <i class="bi <?= $t['icon'] ?>"></i>
                            <span><?= $t['val'] ?></span>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="selectedTopic" value="Logical Reasoning">
                </div>

                <!-- Difficulty -->
                <div class="prep-field">
                    <label class="prep-label">Difficulty Level</label>
                    <div class="prep-diff-row">
                        <?php foreach (['Easy', 'Medium', 'Hard'] as $d): ?>
                        <button type="button" class="prep-diff-btn <?= $d === 'Medium' ? 'active' : '' ?>"
                                data-diff="<?= $d ?>" onclick="selectDiff(this)">
                            <?= $d ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="selectedDiff" value="Medium">
                </div>

                <!-- Number of Questions -->
                <div class="prep-field">
                    <label class="prep-label">Number of Questions: <strong id="numLabel">10</strong></label>
                    <input type="range" id="numQuestions" min="5" max="25" step="5" value="10"
                           class="prep-range" oninput="document.getElementById('numLabel').textContent = this.value">
                    <div class="prep-range-labels">
                        <span>5</span><span>10</span><span>15</span><span>20</span><span>25</span>
                    </div>
                </div>

                <!-- Generate Button -->
                <button id="generateBtn" class="prep-generate-btn" onclick="generateQuiz()">
                    <span id="generateBtnText"><i class="bi bi-magic me-2"></i>Generate Questions</span>
                    <span id="generateBtnLoading" style="display:none">
                        <span class="prep-spinner"></span> AI is generating...
                    </span>
                </button>

                <!-- Tips -->
                <div class="prep-tips mt-4">
                    <div class="prep-tips-title"><i class="bi bi-info-circle me-2 text-primary"></i>Tips</div>
                    <ul class="prep-tips-list">
                        <li>Questions are tailored for SSC, IBPS, CAT, placement exams</li>
                        <li>Submit your answers to see detailed explanations</li>
                        <li>Download results as PDF or Excel for revision</li>
                        <li>Try all topics for comprehensive prep</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- QUIZ AREA -->
        <div class="col-lg-8">

            <!-- Loading State -->
            <div id="loadingState" style="display:none">
                <div class="prep-loading">
                    <div class="prep-loading-spinner"></div>
                    <div class="prep-loading-text">AI is crafting your questions...</div>
                    <div class="prep-loading-sub">This may take 15–30 seconds</div>
                    <div class="prep-loading-bar"><div id="loadingBar"></div></div>
                </div>
            </div>

            <!-- Empty State -->
            <div id="emptyState">
                <div class="prep-empty">
                    <div class="prep-empty-icon"><i class="bi bi-mortarboard"></i></div>
                    <h4 class="prep-empty-title">Ready to Practice?</h4>
                    <p class="prep-empty-sub">Choose your topic, difficulty and number of questions, then click <strong>Generate Questions</strong> to start your AI-powered aptitude session.</p>
                    <div class="prep-empty-feats">
                        <div class="prep-empty-feat"><i class="bi bi-check-circle-fill text-success me-2"></i>Instant AI generation</div>
                        <div class="prep-empty-feat"><i class="bi bi-check-circle-fill text-success me-2"></i>Detailed explanations</div>
                        <div class="prep-empty-feat"><i class="bi bi-check-circle-fill text-success me-2"></i>PDF & Excel download</div>
                        <div class="prep-empty-feat"><i class="bi bi-check-circle-fill text-success me-2"></i>Track your score</div>
                    </div>
                </div>
            </div>

            <!-- Quiz Questions -->
            <div id="quizArea" style="display:none">

                <!-- Quiz Header -->
                <div class="prep-quiz-header">
                    <div class="prep-quiz-info">
                        <span id="quizTopicBadge" class="prep-quiz-badge"></span>
                        <span id="quizDiffBadge" class="prep-quiz-badge prep-quiz-diff-badge"></span>
                        <span id="quizCountBadge" class="prep-quiz-count-badge"></span>
                    </div>
                    <div class="prep-quiz-timer" id="quizTimer">
                        <i class="bi bi-stopwatch me-1"></i><span id="timerDisplay">00:00</span>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="prep-progress-wrap">
                    <div class="prep-progress-bar">
                        <div id="quizProgress" style="width:0%"></div>
                    </div>
                    <div class="prep-progress-text"><span id="answeredCount">0</span> / <span id="totalCount">0</span> answered</div>
                </div>

                <!-- Questions List -->
                <div id="questionsList"></div>

                <!-- Submit Button -->
                <div class="prep-submit-wrap">
                    <button class="prep-submit-btn" onclick="submitQuiz()">
                        <i class="bi bi-send-check me-2"></i>Submit & Check Results
                    </button>
                    <button class="btn btn-outline-secondary" onclick="resetQuiz()">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>New Quiz
                    </button>
                </div>
            </div>

            <!-- Results Area -->
            <div id="resultsArea" style="display:none">

                <!-- Score Card -->
                <div class="prep-score-card">
                    <div class="prep-score-inner">
                        <div id="scoreMeter" class="prep-score-meter">
                            <svg viewBox="0 0 120 120" width="120" height="120">
                                <circle cx="60" cy="60" r="50" fill="none" stroke="#e2e8f0" stroke-width="10"/>
                                <circle id="scoreCircle" cx="60" cy="60" r="50" fill="none" stroke="#2563eb" stroke-width="10"
                                        stroke-linecap="round" stroke-dasharray="314" stroke-dashoffset="314"
                                        transform="rotate(-90 60 60)" style="transition:stroke-dashoffset 1.2s ease"/>
                            </svg>
                            <div class="prep-score-text" id="scoreText">0%</div>
                        </div>
                        <div class="prep-score-details">
                            <div class="prep-score-stat prep-correct"><i class="bi bi-check-circle-fill"></i><span id="correctCount">0</span><small>Correct</small></div>
                            <div class="prep-score-stat prep-wrong"><i class="bi bi-x-circle-fill"></i><span id="wrongCount">0</span><small>Wrong</small></div>
                            <div class="prep-score-stat prep-skipped"><i class="bi bi-dash-circle-fill"></i><span id="skippedCount">0</span><small>Skipped</small></div>
                        </div>
                        <div class="prep-score-message" id="scoreMessage"></div>
                    </div>
                </div>

                <!-- Review + Download -->
                <div class="prep-review-header">
                    <h4 class="prep-review-title"><i class="bi bi-list-check me-2 text-primary"></i>Detailed Review</h4>
                    <div class="prep-download-btns">
                        <button class="prep-dl-btn prep-dl-pdf" onclick="downloadResults('pdf')">
                            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Download PDF
                        </button>
                        <button class="prep-dl-btn prep-dl-excel" onclick="downloadResults('excel')">
                            <i class="bi bi-file-earmark-excel-fill me-2"></i>Download Excel
                        </button>
                    </div>
                </div>

                <div id="reviewList"></div>

                <div class="text-center mt-4">
                    <button class="prep-generate-btn" onclick="resetQuiz()" style="max-width:280px">
                        <i class="bi bi-arrow-repeat me-2"></i>Practice Again
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- DOWNLOAD FORM (hidden) -->
<form id="downloadForm" action="<?= base_url('prep/download') ?>" method="post" style="display:none">
    <input type="hidden" name="questions"    id="dlQuestions">
    <input type="hidden" name="user_answers" id="dlAnswers">
    <input type="hidden" name="topic"        id="dlTopic">
    <input type="hidden" name="difficulty"   id="dlDifficulty">
    <input type="hidden" name="score"        id="dlScore">
    <input type="hidden" name="format"       id="dlFormat">
</form>

<style>
/* ══════════ PREP STYLES ══════════ */
.prep-hero {
    background: linear-gradient(135deg,#0f172a 0%,#1e3a5f 55%,#0f3460 100%);
    color:#fff; padding:60px 0 50px; position:relative; overflow:hidden;
}
.prep-badge {
    display:inline-flex;align-items:center;
    background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);
    border-radius:50px;padding:7px 16px;font-size:.8rem;font-weight:700;
}
.prep-title {font-size:clamp(1.7rem,3.5vw,2.5rem);font-weight:900;margin:12px 0 16px;line-height:1.2}
.prep-highlight {
    background:linear-gradient(135deg,#f59e0b,#ef4444);
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.prep-sub {font-size:.9rem;color:rgba(255,255,255,.65);line-height:1.7;max-width:480px;margin-bottom:20px}
.prep-topics-preview {display:flex;flex-wrap:wrap;gap:8px}
.prep-topic-chip {
    background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);
    color:rgba(255,255,255,.85);border-radius:50px;padding:5px 14px;
    font-size:.75rem;font-weight:700;
}

/* Hero art */
.prep-hero-art {
    position:relative;width:240px;height:240px;
    display:flex;align-items:center;justify-content:center;
}
.prep-art-ring {
    position:absolute;border-radius:50%;border:2px solid rgba(255,255,255,.1);
}
.prep-ring1 {width:220px;height:220px;}
.prep-ring2 {width:160px;height:160px;border-color:rgba(255,255,255,.07);}
.prep-art-icon {
    width:90px;height:90px;border-radius:22px;
    background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);
    display:flex;align-items:center;justify-content:center;
    font-size:2.5rem;color:#f59e0b;
}
.prep-art-float {
    position:absolute;width:38px;height:38px;border-radius:10px;
    background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
    display:flex;align-items:center;justify-content:center;font-size:1rem;
}
.f1 {top:10px;right:20px;color:#4ade80;}
.f2 {bottom:20px;right:10px;color:#f59e0b;}
.f3 {bottom:30px;left:10px;color:#60a5fa;}

/* Setup Card */
.prep-setup-card {
    background:#fff;border:1.5px solid #e2e8f0;border-radius:20px;
    padding:24px;position:sticky;top:20px;
    box-shadow:0 4px 16px rgba(0,0,0,.06);
}
.prep-setup-title {font-size:1rem;font-weight:900;color:#0f172a;margin-bottom:20px;display:flex;align-items:center}
.prep-field {margin-bottom:20px}
.prep-label {font-size:.72rem;font-weight:800;text-transform:uppercase;letter-spacing:.4px;color:#64748b;display:block;margin-bottom:8px}

.prep-topic-grid {display:flex;flex-direction:column;gap:6px}
.prep-topic-btn {
    display:flex;align-items:center;gap:10px;
    background:var(--tb);color:var(--tc);
    border:1.5px solid transparent;border-radius:10px;
    padding:9px 14px;font-size:.82rem;font-weight:700;
    cursor:pointer;text-align:left;transition:.2s;font-family:inherit;
}
.prep-topic-btn:hover,.prep-topic-btn.active {border-color:var(--tc);box-shadow:0 0 0 3px color-mix(in srgb,var(--tc) 10%,transparent);}
.prep-topic-btn.active {background:var(--tc);color:#fff;}
.prep-topic-btn i {font-size:1rem;flex-shrink:0}

.prep-diff-row {display:flex;gap:8px}
.prep-diff-btn {
    flex:1;border:1.5px solid #e2e8f0;border-radius:8px;
    padding:8px;font-size:.8rem;font-weight:700;color:#64748b;
    background:#fff;cursor:pointer;transition:.2s;font-family:inherit;
}
.prep-diff-btn.active.easy   {background:#dcfce7;border-color:#86efac;color:#16a34a}
.prep-diff-btn.active.medium {background:#fef9c3;border-color:#fde047;color:#854d0e}
.prep-diff-btn.active.hard   {background:#fee2e2;border-color:#fca5a5;color:#dc2626}
.prep-diff-btn.active {background:#1e3a5f;border-color:#1e3a5f;color:#fff}

.prep-range {width:100%;accent-color:#2563eb;cursor:pointer;}
.prep-range-labels {display:flex;justify-content:space-between;font-size:.7rem;color:#94a3b8;margin-top:4px}

.prep-generate-btn {
    width:100%;background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:#fff;border:none;border-radius:12px;padding:14px;
    font-weight:900;font-size:.92rem;cursor:pointer;
    display:flex;align-items:center;justify-content:center;gap:6px;
    transition:.2s;font-family:inherit;
}
.prep-generate-btn:hover:not(:disabled) {transform:translateY(-1px);box-shadow:0 6px 20px rgba(37,99,235,.4)}
.prep-generate-btn:disabled {opacity:.5;cursor:not-allowed;transform:none}
.prep-spinner {
    width:16px;height:16px;border:2.5px solid rgba(255,255,255,.3);
    border-top-color:#fff;border-radius:50%;
    animation:prep-spin .7s linear infinite;display:inline-block;
}
@keyframes prep-spin {to{transform:rotate(360deg)}}

.prep-tips {background:#f8fafc;border-radius:12px;padding:14px;border:1px solid #e2e8f0}
.prep-tips-title {font-size:.78rem;font-weight:800;color:#1e293b;margin-bottom:8px;display:flex;align-items:center}
.prep-tips-list {margin:0;padding-left:16px;list-style:disc}
.prep-tips-list li {font-size:.75rem;color:#64748b;margin-bottom:4px;line-height:1.5}

/* Loading */
.prep-loading {
    background:#fff;border:1.5px solid #e2e8f0;border-radius:20px;
    padding:60px 40px;text-align:center;
}
.prep-loading-spinner {
    width:56px;height:56px;border:4px solid #e2e8f0;border-top-color:#2563eb;
    border-radius:50%;animation:prep-spin .9s linear infinite;margin:0 auto 20px;
}
.prep-loading-text {font-size:1rem;font-weight:800;color:#1e293b;margin-bottom:6px}
.prep-loading-sub {font-size:.82rem;color:#94a3b8;margin-bottom:20px}
.prep-loading-bar {
    height:4px;background:#e2e8f0;border-radius:4px;overflow:hidden;max-width:280px;margin:0 auto;
}
.prep-loading-bar #loadingBar {
    height:100%;width:0%;background:linear-gradient(90deg,#2563eb,#7c3aed);
    border-radius:4px;transition:width 0.3s ease;
}

/* Empty state */
.prep-empty {
    background:#fff;border:1.5px dashed #e2e8f0;border-radius:20px;
    padding:60px 32px;text-align:center;
}
.prep-empty-icon {
    width:80px;height:80px;background:#eff6ff;border-radius:20px;
    display:flex;align-items:center;justify-content:center;
    font-size:2.5rem;color:#2563eb;margin:0 auto 20px;
}
.prep-empty-title {font-size:1.1rem;font-weight:900;color:#0f172a;margin-bottom:8px}
.prep-empty-sub {font-size:.88rem;color:#64748b;max-width:400px;margin:0 auto 20px;line-height:1.6}
.prep-empty-feats {display:flex;flex-direction:column;gap:6px;display:inline-block;text-align:left}
.prep-empty-feat {font-size:.82rem;color:#374151;margin-bottom:5px}

/* Quiz header */
.prep-quiz-header {
    background:#fff;border:1.5px solid #e2e8f0;border-radius:16px;
    padding:16px 20px;margin-bottom:16px;
    display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;
}
.prep-quiz-badge {
    background:#eff6ff;color:#2563eb;border-radius:50px;
    padding:4px 14px;font-size:.75rem;font-weight:800;margin-right:6px;
}
.prep-quiz-diff-badge {background:#fef9c3;color:#854d0e}
.prep-quiz-count-badge {
    background:#f0fdf4;color:#16a34a;border-radius:50px;
    padding:4px 14px;font-size:.75rem;font-weight:800;
}
.prep-quiz-timer {
    font-size:.88rem;font-weight:800;color:#1e293b;
    background:#f8fafc;border:1px solid #e2e8f0;
    border-radius:8px;padding:6px 12px;
}

/* Progress */
.prep-progress-wrap {display:flex;align-items:center;gap:12px;margin-bottom:20px}
.prep-progress-bar {flex:1;height:6px;background:#e2e8f0;border-radius:4px;overflow:hidden}
.prep-progress-bar #quizProgress {height:100%;background:linear-gradient(90deg,#2563eb,#7c3aed);border-radius:4px;transition:.3s}
.prep-progress-text {font-size:.75rem;color:#64748b;white-space:nowrap;font-weight:700}

/* Question Cards */
.prep-question-card {
    background:#fff;border:1.5px solid #e2e8f0;border-radius:16px;
    padding:22px;margin-bottom:14px;transition:.2s;
}
.prep-q-header {display:flex;align-items:flex-start;gap:12px;margin-bottom:16px}
.prep-q-num {
    background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;
    width:30px;height:30px;border-radius:8px;
    display:flex;align-items:center;justify-content:center;
    font-size:.8rem;font-weight:900;flex-shrink:0;
}
.prep-q-text {font-size:.92rem;font-weight:700;color:#1e293b;line-height:1.6}
.prep-options {display:flex;flex-direction:column;gap:8px}
.prep-option {
    display:flex;align-items:center;gap:10px;
    border:1.5px solid #e2e8f0;border-radius:10px;
    padding:10px 14px;cursor:pointer;transition:.2s;
    font-size:.86rem;color:#374151;font-weight:600;
}
.prep-option:hover {border-color:#93c5fd;background:#eff6ff}
.prep-option.selected {border-color:#2563eb;background:#eff6ff;color:#2563eb}
.prep-option-letter {
    width:26px;height:26px;border-radius:7px;
    border:1.5px solid currentColor;
    display:flex;align-items:center;justify-content:center;
    font-size:.72rem;font-weight:900;flex-shrink:0;
}
/* Review states */
.prep-option.correct-ans {border-color:#16a34a!important;background:#dcfce7!important;color:#16a34a!important}
.prep-option.wrong-ans   {border-color:#dc2626!important;background:#fee2e2!important;color:#dc2626!important}
.prep-explanation {
    background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;
    padding:12px 16px;margin-top:14px;font-size:.82rem;color:#0369a1;line-height:1.6;
}
.prep-explanation i {color:#0ea5e9}

/* Submit */
.prep-submit-wrap {display:flex;gap:12px;margin-top:24px;flex-wrap:wrap}
.prep-submit-btn {
    flex:1;background:linear-gradient(135deg,#059669,#047857);
    color:#fff;border:none;border-radius:12px;padding:14px;
    font-weight:900;font-size:.92rem;cursor:pointer;
    display:flex;align-items:center;justify-content:center;
    transition:.2s;font-family:inherit;
}
.prep-submit-btn:hover {transform:translateY(-1px);box-shadow:0 6px 20px rgba(5,150,105,.4)}

/* Results */
.prep-score-card {
    background:linear-gradient(135deg,#1e3a5f,#2563eb);
    border-radius:20px;padding:32px;margin-bottom:20px;color:#fff;
}
.prep-score-inner {display:flex;align-items:center;gap:28px;flex-wrap:wrap;justify-content:center}
.prep-score-meter {position:relative;width:120px;height:120px;flex-shrink:0}
.prep-score-text {
    position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);
    font-size:1.3rem;font-weight:900;color:#fff;
}
.prep-score-details {display:flex;gap:20px;flex-wrap:wrap;justify-content:center}
.prep-score-stat {display:flex;flex-direction:column;align-items:center;gap:4px;min-width:70px}
.prep-score-stat i {font-size:1.4rem}
.prep-score-stat span {font-size:1.5rem;font-weight:900;line-height:1}
.prep-score-stat small {font-size:.7rem;color:rgba(255,255,255,.7)}
.prep-correct i {color:#4ade80} .prep-wrong i {color:#f87171} .prep-skipped i {color:#fbbf24}
.prep-score-message {
    background:rgba(255,255,255,.1);border-radius:12px;
    padding:12px 20px;font-size:.88rem;font-weight:700;
    border:1px solid rgba(255,255,255,.2);text-align:center;min-width:200px;
}

/* Review */
.prep-review-header {
    display:flex;align-items:center;justify-content:space-between;
    margin-bottom:16px;flex-wrap:wrap;gap:10px;
}
.prep-review-title {font-size:1rem;font-weight:900;color:#0f172a;margin:0;display:flex;align-items:center}
.prep-download-btns {display:flex;gap:8px}
.prep-dl-btn {
    border:none;border-radius:10px;padding:9px 16px;
    font-size:.78rem;font-weight:800;cursor:pointer;
    display:flex;align-items:center;gap:5px;font-family:inherit;transition:.2s;
}
.prep-dl-pdf   {background:#fee2e2;color:#dc2626} .prep-dl-pdf:hover   {background:#dc2626;color:#fff}
.prep-dl-excel {background:#dcfce7;color:#16a34a} .prep-dl-excel:hover {background:#16a34a;color:#fff}

/* Review question */
.prep-review-card {
    background:#fff;border:1.5px solid #e2e8f0;border-radius:16px;
    padding:20px;margin-bottom:12px;
}
.prep-review-card.all-correct {border-color:#86efac;background:#f0fdf4}
.prep-review-card.has-wrong   {border-color:#fca5a5;background:#fef2f2}

@media(max-width:768px) {
    .prep-score-inner {flex-direction:column}
    .prep-download-btns {flex-direction:column;width:100%}
    .prep-submit-wrap {flex-direction:column}
}
</style>

<script>
(function () {
    'use strict';

    var currentQuestions = [];
    var userAnswers      = {};
    var timerInterval    = null;
    var timerSeconds     = 0;
    var isSubmitted      = false;

    // ── Topic selection ──────────────────────────────────────────
    window.selectTopic = function(btn) {
        document.querySelectorAll('.prep-topic-btn').forEach(function(b) { b.classList.remove('active'); });
        btn.classList.add('active');
        document.getElementById('selectedTopic').value = btn.dataset.topic;
    };

    // Auto-select first topic
    var firstTopic = document.querySelector('.prep-topic-btn[data-topic="Logical Reasoning"]');
    if (firstTopic) firstTopic.classList.add('active');

    // ── Difficulty selection ─────────────────────────────────────
    window.selectDiff = function(btn) {
        document.querySelectorAll('.prep-diff-btn').forEach(function(b) { b.classList.remove('active'); });
        btn.classList.add('active');
        document.getElementById('selectedDiff').value = btn.dataset.diff;
    };

    // ── Generate Quiz ────────────────────────────────────────────
    window.generateQuiz = function() {
        var topic  = document.getElementById('selectedTopic').value || 'Logical Reasoning';
        var diff   = document.getElementById('selectedDiff').value  || 'Medium';
        var num    = parseInt(document.getElementById('numQuestions').value) || 10;

        if (!topic) { alert('Please select a topic!'); return; }

        // Show loading
        document.getElementById('emptyState').style.display    = 'none';
        document.getElementById('quizArea').style.display      = 'none';
        document.getElementById('resultsArea').style.display   = 'none';
        document.getElementById('loadingState').style.display  = 'block';

        // Animate loading bar
        var bar = document.getElementById('loadingBar');
        var pct = 0;
        var barInterval = setInterval(function() {
            pct = Math.min(pct + (Math.random() * 3 + 0.5), 85);
            bar.style.width = pct + '%';
        }, 400);

        // Disable generate button
        var btn = document.getElementById('generateBtn');
        btn.disabled = true;
        document.getElementById('generateBtnText').style.display    = 'none';
        document.getElementById('generateBtnLoading').style.display = 'flex';

        fetch('<?= base_url('prep/generate') ?>', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ topic: topic, difficulty: diff, num_questions: num })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            clearInterval(barInterval);
            bar.style.width = '100%';
            setTimeout(function() {
                document.getElementById('loadingState').style.display = 'none';
                btn.disabled = false;
                document.getElementById('generateBtnText').style.display    = 'inline-flex';
                document.getElementById('generateBtnLoading').style.display = 'none';

                if (data.error) {
                    alert('Error: ' + data.error);
                    document.getElementById('emptyState').style.display = 'block';
                    return;
                }

                currentQuestions = data.questions || [];
                userAnswers      = {};
                isSubmitted      = false;

                if (!currentQuestions.length) {
                    alert('No questions returned. Please try again.');
                    document.getElementById('emptyState').style.display = 'block';
                    return;
                }

                renderQuiz(topic, diff, currentQuestions);
            }, 300);
        })
        .catch(function(err) {
            clearInterval(barInterval);
            document.getElementById('loadingState').style.display = 'none';
            btn.disabled = false;
            document.getElementById('generateBtnText').style.display    = 'inline-flex';
            document.getElementById('generateBtnLoading').style.display = 'none';
            document.getElementById('emptyState').style.display = 'block';
            alert('Network error. Please check your connection and try again.\n' + err);
        });
    };

    // ── Render Quiz ──────────────────────────────────────────────
    function renderQuiz(topic, diff, questions) {
        document.getElementById('quizTopicBadge').textContent  = topic;
        document.getElementById('quizDiffBadge').textContent   = diff;
        document.getElementById('quizCountBadge').textContent  = questions.length + ' Questions';
        document.getElementById('totalCount').textContent      = questions.length;
        document.getElementById('answeredCount').textContent   = '0';
        document.getElementById('quizProgress').style.width   = '0%';

        var list = document.getElementById('questionsList');
        list.innerHTML = '';

        questions.forEach(function(q, i) {
            var optHtml = '';
            var letters = ['A','B','C','D'];
            (q.options || []).forEach(function(opt, j) {
                var ltr = letters[j] || String.fromCharCode(65 + j);
                optHtml += '<div class="prep-option" data-q="' + i + '" data-ans="' + ltr + '" onclick="selectAnswer(this,' + i + ',\'' + ltr + '\')">'
                    + '<div class="prep-option-letter">' + ltr + '</div>'
                    + '<span>' + esc(opt) + '</span>'
                    + '</div>';
            });

            list.innerHTML += '<div class="prep-question-card" id="qcard-' + i + '">'
                + '<div class="prep-q-header">'
                + '<div class="prep-q-num">' + (i+1) + '</div>'
                + '<div class="prep-q-text">' + esc(q.q) + '</div>'
                + '</div>'
                + '<div class="prep-options" id="opts-' + i + '">' + optHtml + '</div>'
                + '</div>';
        });

        startTimer();
        document.getElementById('quizArea').style.display = 'block';
        document.getElementById('quizArea').scrollIntoView({ behavior:'smooth', block:'start' });
    }

    // ── Select Answer ────────────────────────────────────────────
    window.selectAnswer = function(el, qIdx, letter) {
        if (isSubmitted) return;
        var container = document.getElementById('opts-' + qIdx);
        container.querySelectorAll('.prep-option').forEach(function(o) { o.classList.remove('selected'); });
        el.classList.add('selected');
        userAnswers[qIdx] = letter;
        updateProgress();
    };

    function updateProgress() {
        var total    = currentQuestions.length;
        var answered = Object.keys(userAnswers).length;
        document.getElementById('answeredCount').textContent = answered;
        document.getElementById('quizProgress').style.width = (total ? (answered/total*100) : 0) + '%';
    }

    // ── Timer ────────────────────────────────────────────────────
    function startTimer() {
        timerSeconds = 0;
        clearInterval(timerInterval);
        timerInterval = setInterval(function() {
            timerSeconds++;
            var m = Math.floor(timerSeconds/60);
            var s = timerSeconds % 60;
            document.getElementById('timerDisplay').textContent =
                (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        }, 1000);
    }

    // ── Submit Quiz ──────────────────────────────────────────────
    window.submitQuiz = function() {
        clearInterval(timerInterval);
        isSubmitted = true;

        var correct = 0, wrong = 0, skipped = 0;
        currentQuestions.forEach(function(q, i) {
            var ua = (userAnswers[i] || '').toUpperCase();
            var ca = (q.answer || '').toUpperCase();
            if (!ua)           skipped++;
            else if (ua === ca) correct++;
            else                wrong++;
        });

        var total = currentQuestions.length;
        var pct   = total ? Math.round(correct/total*100) : 0;

        // Show review in question cards
        currentQuestions.forEach(function(q, i) {
            var container = document.getElementById('opts-' + i);
            if (!container) return;
            var ca = (q.answer || '').toUpperCase();
            var ua = (userAnswers[i] || '').toUpperCase();

            container.querySelectorAll('.prep-option').forEach(function(opt) {
                var ltr = (opt.dataset.ans || '').toUpperCase();
                if (ltr === ca) opt.classList.add('correct-ans');
                else if (ltr === ua && ua !== ca) opt.classList.add('wrong-ans');
                opt.classList.remove('selected');
                opt.style.cursor = 'default';
            });

            if (q.explanation) {
                var card = document.getElementById('qcard-' + i);
                var expDiv = document.createElement('div');
                expDiv.className = 'prep-explanation';
                expDiv.innerHTML = '<i class="bi bi-lightbulb-fill me-1"></i><strong>Explanation:</strong> ' + esc(q.explanation);
                card.appendChild(expDiv);
            }
        });

        // Show results
        showResults(correct, wrong, skipped, pct, total);
    };

    function showResults(correct, wrong, skipped, pct, total) {
        document.getElementById('correctCount').textContent = correct;
        document.getElementById('wrongCount').textContent   = wrong;
        document.getElementById('skippedCount').textContent = skipped;
        document.getElementById('scoreText').textContent    = pct + '%';

        // Animate circle
        var circumference = 314;
        var offset = circumference - (pct / 100 * circumference);
        var scoreCircle = document.getElementById('scoreCircle');
        scoreCircle.style.strokeDashoffset = offset;
        var strokeColor = pct >= 80 ? '#4ade80' : pct >= 60 ? '#fbbf24' : '#f87171';
        scoreCircle.style.stroke = strokeColor;

        // Message
        var msgs = {
            90: '🏆 Outstanding! You nailed it!',
            75: '🌟 Excellent performance!',
            60: '👍 Good job! Keep practicing.',
            40: '📚 Keep at it — practice makes perfect!',
             0: '💪 Don\'t give up! Every attempt builds knowledge.'
        };
        var msg = msgs[0];
        Object.keys(msgs).sort(function(a,b){return b-a}).forEach(function(k){
            if (pct >= parseInt(k)) msg = msg === msgs[0] ? msgs[k] : msg;
        });
        // Simplified
        if (pct >= 90) msg = '🏆 Outstanding! You nailed it!';
        else if (pct >= 75) msg = '🌟 Excellent performance!';
        else if (pct >= 60) msg = '👍 Good job! Keep practicing.';
        else if (pct >= 40) msg = '📚 Keep at it — practice makes perfect!';
        else msg = '💪 Don\'t give up! Every attempt builds knowledge.';

        document.getElementById('scoreMessage').textContent = msg + ' Score: ' + correct + '/' + total;

        // Build detailed review
        var rev = document.getElementById('reviewList');
        rev.innerHTML = '';
        currentQuestions.forEach(function(q, i) {
            var ua = (userAnswers[i] || '').toUpperCase();
            var ca = (q.answer || '').toUpperCase();
            var isCorrect = (ua === ca);
            var cls = ua ? (isCorrect ? 'all-correct' : 'has-wrong') : '';
            var optHtml = (q.options||[]).map(function(o) {
                var ltr = (o[0]||'').toUpperCase();
                var s = '';
                if (ltr === ca) s = 'font-weight:700;color:#16a34a';
                else if (ltr === ua && !isCorrect) s = 'color:#dc2626;text-decoration:line-through';
                return '<div style="' + s + ';font-size:.82rem">' + esc(o) + '</div>';
            }).join('');

            rev.innerHTML += '<div class="prep-review-card ' + cls + '">'
                + '<div style="display:flex;gap:10px;align-items:flex-start">'
                + '<div class="prep-q-num" style="' + (isCorrect?'background:#16a34a':ua?'background:#dc2626':'background:#94a3b8') + '">' + (i+1) + '</div>'
                + '<div style="flex:1">'
                + '<div style="font-size:.9rem;font-weight:700;color:#1e293b;margin-bottom:10px">' + esc(q.q) + '</div>'
                + '<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:8px">' + optHtml + '</div>'
                + '<div style="font-size:.78rem;display:flex;gap:14px">'
                + '<span>✅ Correct: <strong style="color:#16a34a">' + ca + '</strong></span>'
                + '<span>📝 Your answer: <strong style="color:' + (isCorrect?'#16a34a':ua?'#dc2626':'#94a3b8') + '">' + (ua||'Skipped') + '</strong></span>'
                + '</div>'
                + (q.explanation ? '<div class="prep-explanation mt-2"><i class="bi bi-lightbulb-fill me-1"></i>' + esc(q.explanation) + '</div>' : '')
                + '</div></div></div>';
        });

        document.getElementById('quizArea').style.display    = 'none';
        document.getElementById('resultsArea').style.display = 'block';
        document.getElementById('resultsArea').scrollIntoView({ behavior:'smooth', block:'start' });
    }

    // ── Download ─────────────────────────────────────────────────
    window.downloadResults = function(format) {
        var topic  = document.getElementById('selectedTopic').value || 'Aptitude';
        var diff   = document.getElementById('selectedDiff').value  || 'Medium';
        var total  = currentQuestions.length;
        var correct= 0;
        currentQuestions.forEach(function(q,i){
            if ((userAnswers[i]||'').toUpperCase()===(q.answer||'').toUpperCase()) correct++;
        });

        document.getElementById('dlQuestions').value   = JSON.stringify(currentQuestions);
        document.getElementById('dlAnswers').value     = JSON.stringify(userAnswers);
        document.getElementById('dlTopic').value       = topic;
        document.getElementById('dlDifficulty').value  = diff;
        document.getElementById('dlScore').value       = correct + '/' + total;
        document.getElementById('dlFormat').value      = format;
        document.getElementById('downloadForm').submit();
    };

    // ── Reset ────────────────────────────────────────────────────
    window.resetQuiz = function() {
        clearInterval(timerInterval);
        currentQuestions = [];
        userAnswers      = {};
        isSubmitted      = false;
        document.getElementById('quizArea').style.display    = 'none';
        document.getElementById('resultsArea').style.display = 'none';
        document.getElementById('emptyState').style.display  = 'block';
        document.getElementById('questionsList').innerHTML   = '';
        document.getElementById('reviewList').innerHTML      = '';
        document.getElementById('timerDisplay').textContent  = '00:00';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    function esc(s) {
        return String(s||'')
            .replace(/&/g,'&amp;')
            .replace(/</g,'&lt;')
            .replace(/>/g,'&gt;')
            .replace(/"/g,'&quot;');
    }

}());
</script>