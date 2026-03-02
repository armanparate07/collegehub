<div class='container py-5'>
    <h2>Eligibility Predictor</h2>
    <p>Enter your exam score to find eligible colleges</p>
    <div class='card p-4 mb-4'>
        <form method='post' action='<?= base_url("predictor/check") ?>'>
            <div class='row g-3'>
                <div class='col-md-3'>
                    <label>Select Exam</label>
                    <select name='exam_id' class='form-select' required>
                        <option value=''>Choose exam...</option>
                        <?php foreach($exams as $e): ?>
                        <option value='<?= $e["id"] ?>' <?= (isset($exam_id) && $exam_id==$e['id']) ? 'selected':'' ?>>
                            <?= htmlspecialchars($e['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class='col-md-3'>
                    <label>Your Score / Rank</label>
                    <input type='number' name='score' step='0.01' class='form-control' placeholder='e.g. 85.5' required>
                </div>
                <div class='col-md-3'>
                    <label>Category</label>
                    <select name='category' class='form-select'>
                        <option value='general'>General</option>
                        <option value='obc'>OBC</option>
                        <option value='sc'>SC</option>
                        <option value='st'>ST</option>
                        <option value='ews'>EWS</option>
                    </select>
                </div>
                <div class='col-md-3 d-flex align-items-end'>
                    <button class='btn btn-primary w-100'>Check Eligibility</button>
                </div>
            </div>
        </form>
    </div>
    <?php if(isset($results)): ?>
    <h4><?= count($results) ?> Eligible Colleges Found</h4>
    <?php foreach($results as $r): ?>
    <div class='card mb-2 p-3'>
        <b><?= htmlspecialchars($r['college_name']) ?></b>
        <span class='text-muted ms-2'><?= $r['city'] ?>, <?= $r['state'] ?></span>
        <span class='badge bg-success ms-2'>Rating: <?= $r['rating'] ?></span>
        <?php if($r['course_name']): ?>
        <span class='badge bg-info ms-2'><?= $r['course_name'] ?></span>
        <?php endif; ?>
        <a href='<?= base_url("colleges/detail/".$r['college_id']) ?>' class='btn btn-sm btn-outline-primary ms-auto'>View</a>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>