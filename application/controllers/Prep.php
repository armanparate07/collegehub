<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Prep.php — AI Aptitude Practice Generator
 * FILE: application/controllers/Prep.php
 *
 * Uses Hugging Face Inference API (same as Chatbot/Timetable)
 * Topics: English, Maths, Computer, Logical Reasoning
 * Downloads: PDF (Dompdf) + Excel (PhpSpreadsheet) with Q&A
 * 
 * IMPORTANT: Replace the API key below with your own Hugging Face key.
 */
class Prep extends Web_Controller {

    private $api_url = 'https://router.huggingface.co/novita/v3/openai/chat/completions';
    private $api_key = 'your-huggingface-api-key-here';  // <-- CHANGE THIS
    private $model   = 'meta-llama/llama-3.1-8b-instruct';

    public function index() {
        $this->load->view('templates/header');
        $this->load->view('prep/index');
        $this->load->view('templates/footer');
    }

    /**
     * POST /prep/generate
     * JSON body: { topic, difficulty, num_questions }
     * Returns JSON: { questions: [{q, options:[A..D], answer, explanation}] }
     */
    public function generate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->_json(405, ['error' => 'Method not allowed']);
            return;
        }

        $body       = json_decode(file_get_contents('php://input'), true) ?: [];
        $topic      = trim($body['topic']        ?? 'Logical Reasoning');
        $difficulty = trim($body['difficulty']   ?? 'Medium');
        $num        = max(5, min(30, (int)($body['num_questions'] ?? 10)));

        $allowed_topics = ['English', 'Mathematics', 'Computer Awareness', 'Logical Reasoning', 'General Aptitude'];
        if (!in_array($topic, $allowed_topics)) {
            $topic = 'Logical Reasoning';
        }

        $prompt = <<<PROMPT
Generate exactly {$num} multiple choice aptitude questions on the topic "{$topic}" at {$difficulty} difficulty.
These are for Indian competitive exam preparation (IBPS, SSC, CAT, placement tests).

STRICT OUTPUT RULES:
1. Return ONLY a valid JSON array. No text before or after. No markdown. No code fences.
2. Each object must have exactly these keys: "q", "options" (array of 4 strings A-D format), "answer" (e.g. "A"), "explanation" (1 sentence)
3. Options must be prefixed: "A) ...", "B) ...", "C) ...", "D) ..."
4. Questions must be clear, unambiguous, and appropriate for competitive exams.

Example format:
[{"q":"What is 15% of 200?","options":["A) 25","B) 30","C) 35","D) 40"],"answer":"B","explanation":"15/100 × 200 = 30"}]

Now generate {$num} questions on {$topic} at {$difficulty} level. Return ONLY the JSON array:
PROMPT;

        $result = $this->_hf($prompt, 3000, 0.3);

        if (!$result['ok']) {
            $this->_json(500, ['error' => $result['error']]);
            return;
        }

        // Clean and parse
        $text = preg_replace('/```(?:json)?|```/i', '', $result['text']);
        $text = trim($text);
        $s    = strpos($text, '[');
        $e    = strrpos($text, ']');
        if ($s !== false && $e !== false) {
            $text = substr($text, $s, $e - $s + 1);
        }

        $questions = json_decode($text, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($questions)) {
            $this->_json(500, ['error' => 'AI returned invalid JSON. Please try again.']);
            return;
        }

        // Sanitize
        $clean = [];
        foreach ($questions as $q) {
            if (empty($q['q']) || empty($q['options']) || empty($q['answer'])) continue;
            $clean[] = [
                'q'           => (string)$q['q'],
                'options'     => array_slice((array)$q['options'], 0, 4),
                'answer'      => strtoupper(substr((string)$q['answer'], 0, 1)),
                'explanation' => (string)($q['explanation'] ?? ''),
            ];
        }

        $this->_json(200, [
            'questions' => $clean,
            'topic'     => $topic,
            'difficulty'=> $difficulty,
            'count'     => count($clean),
        ]);
    }

    /**
     * POST /prep/download
     * Form fields: questions (JSON), topic, difficulty, score, format (pdf|excel)
     */
    public function download() {
        $raw        = $this->input->post('questions');
        $topic      = $this->input->post('topic', TRUE)      ?: 'Aptitude';
        $difficulty = $this->input->post('difficulty', TRUE) ?: 'Medium';
        $score      = $this->input->post('score', TRUE)      ?: '0/0';
        $format     = $this->input->post('format', TRUE)     ?: 'pdf';

        $questions = json_decode($raw, true);
        if (!is_array($questions) || empty($questions)) {
            show_error('No questions data provided.'); return;
        }

        $answers  = (array)json_decode($this->input->post('user_answers') ?: '{}', true);

        if ($format === 'excel') {
            $this->_excel($questions, $answers, $topic, $difficulty, $score);
        } else {
            $this->_pdf($questions, $answers, $topic, $difficulty, $score);
        }
    }

    // ─── PDF Download ───────────────────────────────────────────
    private function _pdf(array $qs, array $ua, string $topic, string $difficulty, string $score): void {
        $rows = '';
        foreach ($qs as $i => $q) {
            $n       = $i + 1;
            $correct = strtoupper($q['answer'] ?? '');
            $user    = strtoupper($ua[$i] ?? '');
            $isRight = ($user && $user === $correct);
            $bg      = $user ? ($isRight ? '#f0fdf4' : '#fef2f2') : '#fff';
            $border  = $user ? ($isRight ? '#86efac' : '#fca5a5') : '#e2e8f0';

            $opts = '';
            foreach ((array)$q['options'] as $opt) {
                $letter = strtoupper(substr($opt, 0, 1));
                $oc     = ($letter === $correct) ? 'color:#16a34a;font-weight:700' : '';
                $uc     = ($letter === $user && $user !== $correct) ? 'color:#dc2626;text-decoration:line-through' : '';
                $opts  .= '<div style="' . $oc . $uc . ';margin:2px 0;font-size:11px">' . htmlspecialchars($opt) . '</div>';
            }

            $rows .= '<tr style="background:' . $bg . ';border:1px solid ' . $border . '">
                <td style="padding:10px 12px;font-weight:700;color:#1e3a5f;vertical-align:top;font-size:11px">' . $n . '</td>
                <td style="padding:10px 12px;vertical-align:top">
                    <div style="font-size:11.5px;font-weight:600;color:#1e293b;margin-bottom:6px">' . htmlspecialchars($q['q']) . '</div>
                    ' . $opts . '
                </td>
                <td style="padding:10px 12px;vertical-align:top;text-align:center;font-size:12px;font-weight:800;color:#16a34a">' . htmlspecialchars($correct) . '</td>
                <td style="padding:10px 12px;vertical-align:top;font-size:10.5px;color:#475569">' . htmlspecialchars($q['explanation'] ?? '') . '</td>
            </tr>';
        }

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
body{font-family:Arial,sans-serif;margin:30px;color:#1e293b;font-size:12px}
h1{color:#1e3a5f;font-size:18px;border-bottom:3px solid #2563eb;padding-bottom:8px}
.meta{font-size:11px;color:#94a3b8;margin-bottom:18px;display:flex;gap:20px}
.meta span{background:#f1f5f9;padding:4px 10px;border-radius:4px}
table{width:100%;border-collapse:collapse}
th{background:#1e3a5f;color:#fff;padding:9px 12px;font-size:11px;text-align:left}
.foot{margin-top:20px;font-size:10px;color:#94a3b8;text-align:center;border-top:1px solid #e2e8f0;padding-top:8px}
</style></head><body>
<h1>&#127891; Aptitude Practice Report</h1>
<div class="meta">
<span>Topic: <strong>' . htmlspecialchars($topic) . '</strong></span>
<span>Difficulty: <strong>' . htmlspecialchars($difficulty) . '</strong></span>
<span>Score: <strong>' . htmlspecialchars($score) . '</strong></span>
<span>Date: <strong>' . date('d M Y, h:i A') . '</strong></span>
</div>
<table>
<thead><tr><th style="width:4%">#</th><th style="width:50%">Question & Options</th><th style="width:8%">Answer</th><th>Explanation</th></tr></thead>
<tbody>' . $rows . '</tbody>
</table>
<div class="foot">CollegeInfoHub Aptitude Prep &mdash; India\'s Trusted College Discovery Platform</div>
</body></html>';

        $safe = preg_replace('/[^a-z0-9_\-]/i', '_', $topic . '_aptitude');

        if (class_exists('Dompdf\Dompdf')) {
            $pdf = new \Dompdf\Dompdf();
            $pdf->loadHtml($html);
            $pdf->setPaper('A4', 'landscape');
            $pdf->render();
            $pdf->stream($safe . '.pdf', ['Attachment' => true]);
            exit;
        }

        // Fallback to HTML
        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $safe . '.html"');
        echo $html; exit;
    }

    // ─── Excel Download ─────────────────────────────────────────
    private function _excel(array $qs, array $ua, string $topic, string $difficulty, string $score): void {
        $safe = preg_replace('/[^a-z0-9_\-]/i', '_', $topic . '_aptitude');

        if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $wb    = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $wb->getActiveSheet();
            $sheet->setTitle('Aptitude Results');

            // Header row
            $headers = ['#', 'Question', 'Option A', 'Option B', 'Option C', 'Option D', 'Correct Answer', 'Your Answer', 'Result', 'Explanation'];
            foreach ($headers as $col => $h) {
                $sheet->setCellValueByColumnAndRow($col + 1, 1, $h);
            }

            // Style header
            $sheet->getStyle('A1:J1')->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF1E3A5F']],
                'alignment' => ['horizontal' => 'center'],
            ]);

            // Data rows
            foreach ($qs as $i => $q) {
                $r       = $i + 2;
                $correct = strtoupper($q['answer'] ?? '');
                $user    = strtoupper($ua[$i] ?? '');
                $result  = $user ? ($user === $correct ? 'Correct ✓' : 'Wrong ✗') : 'Not Answered';
                $opts    = array_values((array)$q['options']);

                $sheet->setCellValueByColumnAndRow(1,  $r, $i + 1);
                $sheet->setCellValueByColumnAndRow(2,  $r, $q['q']);
                $sheet->setCellValueByColumnAndRow(3,  $r, $opts[0] ?? '');
                $sheet->setCellValueByColumnAndRow(4,  $r, $opts[1] ?? '');
                $sheet->setCellValueByColumnAndRow(5,  $r, $opts[2] ?? '');
                $sheet->setCellValueByColumnAndRow(6,  $r, $opts[3] ?? '');
                $sheet->setCellValueByColumnAndRow(7,  $r, $correct);
                $sheet->setCellValueByColumnAndRow(8,  $r, $user ?: '-');
                $sheet->setCellValueByColumnAndRow(9,  $r, $result);
                $sheet->setCellValueByColumnAndRow(10, $r, $q['explanation'] ?? '');

                // Color result cell
                $color = $user === $correct ? 'FFD1FAE5' : ($user ? 'FFFEE2E2' : 'FFFEF9C3');
                $sheet->getStyle('I' . $r)->applyFromArray([
                    'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => $color]],
                ]);
            }

            // Add summary at bottom
            $lastRow = count($qs) + 3;
            $sheet->setCellValueByColumnAndRow(1, $lastRow, 'Summary');
            $sheet->setCellValueByColumnAndRow(2, $lastRow, 'Topic: ' . $topic . ' | Difficulty: ' . $difficulty . ' | Score: ' . $score . ' | Date: ' . date('d M Y'));

            // Auto width
            foreach (range('A', 'J') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $safe . '.xlsx"');
            header('Cache-Control: max-age=0');
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($wb))->save('php://output');
            exit;
        }

        // Fallback: CSV
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $safe . '.csv"');
        echo "\xEF\xBB\xBF";
        echo "No,Question,Options,Correct,Your Answer,Result,Explanation\n";
        foreach ($qs as $i => $q) {
            $correct = $q['answer'] ?? '';
            $user    = $ua[$i] ?? '';
            $result  = $user ? ($user === $correct ? 'Correct' : 'Wrong') : 'Not Answered';
            echo '"' . ($i+1) . '","' . str_replace('"','""',$q['q']) . '","' . implode(' | ', (array)$q['options']) . '","' . $correct . '","' . $user . '","' . $result . '","' . str_replace('"','""',$q['explanation']??'') . '"' . "\n";
        }
        exit;
    }

    // ─── HuggingFace API ────────────────────────────────────────
    private function _hf(string $prompt, int $tokens = 2000, float $temp = 0.3): array {
        $payload = json_encode([
            'model'       => $this->model,
            'messages'    => [
                ['role' => 'system', 'content' => 'You are an expert aptitude question generator for Indian competitive exams. Output ONLY valid JSON arrays, no markdown, no explanations, no code fences.'],
                ['role' => 'user',   'content' => $prompt],
            ],
            'max_tokens'  => $tokens,
            'temperature' => $temp,
            'stream'      => false,
        ]);

        $ch = curl_init($this->api_url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_TIMEOUT        => 90,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->api_key,
            ],
        ]);

        $raw  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($err)  return ['ok' => false, 'error' => 'cURL error: ' . $err];
        if (!$raw) return ['ok' => false, 'error' => 'Empty response from AI.'];

        $data = json_decode($raw, true);
        if ($code !== 200) {
            return ['ok' => false, 'error' => 'AI API error (HTTP ' . $code . '): ' . ($data['error']['message'] ?? $raw)];
        }

        $text = trim($data['choices'][0]['message']['content'] ?? '');
        return $text ? ['ok' => true, 'text' => $text] : ['ok' => false, 'error' => 'AI returned empty text.'];
    }

    private function _json(int $code, array $data): void {
        $this->output
            ->set_status_header($code)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}