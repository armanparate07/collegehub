<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Timetable.php — AI Timetable Generator
 * FILE: application/controllers/Timetable.php
 *
 * ROOT CAUSE FIX:
 *   config.php has $config['composer_autoload'] = TRUE
 *   So CI already loads vendor/autoload.php on every request.
 *   The old file had require_once FCPATH.'vendor/autoload.php' which
 *   loaded it a SECOND time → fatal "Cannot declare class" error.
 *   Solution: removed ALL manual require_once calls. Use class_exists() only.
 */
class Timetable extends Web_Controller {

    public function index() {
        $this->load->view('templates/header');
        $this->load->view('timetable/index');
        $this->load->view('templates/footer');
    }

    /* POST /timetable/generate ─ called by JS fetch */
    public function generate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->_json(405, ['error' => 'Method not allowed']); return;
        }

        $b = json_decode(file_get_contents('php://input'), true) ?: [];

        $subjects      = trim($b['subjects']       ?? '');
        $teachers      = trim($b['teachers']        ?? '');
        $rooms         = trim($b['rooms']           ?? '');
        $days          =      $b['days']             ?? [];
        $startTime     = trim($b['start_time']      ?? '09:00');
        $endTime       = trim($b['end_time']        ?? '17:00');
        $duration      =  (int)($b['duration']      ?? 60);
        $numBreaks     =  (int)($b['num_breaks']    ?? 1);
        $breakDuration =  (int)($b['break_duration'] ?? 30);
        $classType     = trim($b['class_type']      ?? 'College');
        $notes         = trim($b['notes']           ?? '');

        if (!$subjects || empty($days)) {
            $this->_json(400, ['error' => 'Subjects and days are required.']); return;
        }

        $daysStr = implode(', ', $days);
        $roomStr = $rooms ?: 'Room 101, Room 102, Room 103, Lab 1';

        $prompt = <<<PROMPT
Generate a weekly {$classType} timetable as a JSON array only.

INPUT:
- Subjects: {$subjects}
- Teachers: {$teachers}
- Rooms available: {$roomStr}
- Working days: {$daysStr}
- School hours: {$startTime} to {$endTime}
- Each lecture duration: {$duration} minutes
- Breaks per day: {$numBreaks} (each {$breakDuration} minutes, label subject as "Break", teacher "—", room "—")
- Extra notes: {$notes}

STRICT RULES:
1. A room CANNOT have two classes at the same time on the same day.
2. A teacher CANNOT teach two classes at the same time on the same day.
3. Every day must include exactly {$numBreaks} break(s) each {$breakDuration} min.
4. Spread subjects evenly across all days. No subject on same day twice unless necessary.
5. All times in HH:MM 24-hour format. End time = start + duration. No overlaps.
6. Use only the rooms listed above.

OUTPUT FORMAT — return ONLY this JSON array, no text before or after:
[{"day":"Monday","subject":"Mathematics","teacher":"Mr. Sharma","room":"Room 101","start":"09:00","end":"10:00"},
{"day":"Monday","subject":"Break","teacher":"—","room":"—","start":"11:00","end":"11:30"}]
PROMPT;

        $result = $this->_hf($prompt, 2000, 0.2);
        if (!$result['ok']) {
            $this->_json(500, ['error' => $result['error']]); return;
        }

        $text  = preg_replace('/```(?:json)?|```/i', '', $result['text']);
        $text  = trim($text);
        $s     = strpos($text, '[');
        $e     = strrpos($text, ']');
        if ($s !== false && $e !== false) $text = substr($text, $s, $e - $s + 1);

        $entries = json_decode($text, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($entries)) {
            $this->_json(500, ['error' => 'AI returned invalid JSON. Please try again.']); return;
        }

        $entries = $this->_fix_conflicts($entries);
        $this->_json(200, ['entries' => $entries]);
    }

    /* Fix room/teacher conflicts after AI response */
    private function _fix_conflicts(array $entries): array {
        $used = []; // "room|day|start" => subject
        $out  = [];
        foreach ($entries as $e) {
            $subj = strtolower($e['subject'] ?? '');
            $room = $e['room'] ?? '—';
            $day  = $e['day']  ?? '';
            $st   = $e['start'] ?? '';

            if ($subj === 'break' || $room === '—' || $room === '') {
                $out[] = $e; continue;
            }

            $key = "{$room}|{$day}|{$st}";
            if (isset($used[$key])) {
                // Bump room number suffix until free
                preg_match('/^(.*?)(\d*)$/', $room, $m);
                $base = rtrim($m[1]);
                $num  = (int)($m[2] ?: 1) + 1;
                do {
                    $newRoom = $base . ' ' . $num;
                    $key     = "{$newRoom}|{$day}|{$st}";
                    $num++;
                } while (isset($used[$key]) && $num < 20);
                $e['room'] = $newRoom;
            }
            $used[$key] = true;
            $out[] = $e;
        }
        return $out;
    }

    /* POST /timetable/download */
    public function download() {
        $entries = $this->input->post('entries');
        $title   = $this->input->post('title',  TRUE) ?: 'My Timetable';
        $format  = $this->input->post('format', TRUE);

        if (empty($entries) || !is_array($entries)) {
            show_error('No timetable data to export.'); return;
        }
        $format === 'pdf' ? $this->_pdf($entries, $title) : $this->_excel($entries, $title);
    }

    private function _pdf(array $entries, string $title): void {
        $order  = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
        $by_day = [];
        foreach ($entries as $e) $by_day[$e['day'] ?? 'Other'][] = $e;

        $rows = '';
        foreach ($order as $day) {
            if (!isset($by_day[$day])) continue;
            foreach ($by_day[$day] as $e) {
                $brk  = strtolower($e['subject'] ?? '') === 'break';
                $bg   = $brk ? '#fff7ed' : '';
                $col  = $brk ? '#ea580c' : '#2563eb';
                $rows .= '<tr style="background:'.$bg.'">
                    <td style="font-weight:700;color:#1e3a5f;background:#e8f4fd">'.htmlspecialchars($day).'</td>
                    <td style="font-weight:600;color:'.$col.'">'.htmlspecialchars($e['subject']??'').'</td>
                    <td>'.htmlspecialchars($e['teacher']??'—').'</td>
                    <td>'.htmlspecialchars($e['room']??'—').'</td>
                    <td style="color:#16a34a;font-weight:600">'.htmlspecialchars($e['start']??'').'</td>
                    <td style="color:#dc2626;font-weight:600">'.htmlspecialchars($e['end']??'').'</td>
                </tr>';
            }
        }

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
body{font-family:Arial,sans-serif;margin:30px;color:#1e293b}
h1{color:#1e3a5f;font-size:20px;border-bottom:3px solid #2563eb;padding-bottom:8px;margin-bottom:6px}
.meta{font-size:11px;color:#94a3b8;margin-bottom:18px}
table{width:100%;border-collapse:collapse;font-size:12px}
th{background:#1e3a5f;color:#fff;padding:9px 11px;text-align:left}
td{padding:8px 11px;border-bottom:1px solid #e2e8f0}
tr:nth-child(even) td{background:#f8fafc}
.foot{margin-top:20px;font-size:10px;color:#94a3b8;text-align:center;border-top:1px solid #e2e8f0;padding-top:8px}
</style></head><body>
<h1>&#128197; '.htmlspecialchars($title).'</h1>
<div class="meta">CollegeInfoHub Timetable &bull; '.date('d M Y, h:i A').'</div>
<table><thead><tr><th>Day</th><th>Subject</th><th>Teacher</th><th>Room</th><th>Start</th><th>End</th></tr></thead>
<tbody>'.$rows.'</tbody></table>
<div class="foot">CollegeInfoHub &mdash; India\'s Trusted College Discovery Platform</div>
</body></html>';

        $safe = preg_replace('/[^a-z0-9_\-]/i', '_', $title);

        /* Dompdf already loaded by CI composer autoload — NO require_once */
        if (class_exists('Dompdf\Dompdf')) {
            $pdf = new \Dompdf\Dompdf();
            $pdf->loadHtml($html);
            $pdf->setPaper('A4', 'landscape');
            $pdf->render();
            $pdf->stream($safe.'.pdf', ['Attachment' => true]);
            exit;
        }

        /* Fallback: HTML — open in browser → Ctrl+P → Save as PDF */
        header('Content-Type: text/html; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$safe.'.html"');
        header('Cache-Control: no-cache');
        echo $html; exit;
    }

    private function _excel(array $entries, string $title): void {
        $safe = preg_replace('/[^a-z0-9_\-]/i', '_', $title);

        /* PhpSpreadsheet already loaded by CI composer autoload — NO require_once */
        if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $wb    = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $wb->getActiveSheet();
            $sheet->setTitle('Timetable');
            foreach (['Day','Subject','Teacher','Room','Start','End'] as $i => $h)
                $sheet->setCellValueByColumnAndRow($i+1, 1, $h);
            $r = 2;
            foreach ($entries as $e) {
                $sheet->setCellValueByColumnAndRow(1,$r,$e['day']??'');
                $sheet->setCellValueByColumnAndRow(2,$r,$e['subject']??'');
                $sheet->setCellValueByColumnAndRow(3,$r,$e['teacher']??'');
                $sheet->setCellValueByColumnAndRow(4,$r,$e['room']??'');
                $sheet->setCellValueByColumnAndRow(5,$r,$e['start']??'');
                $sheet->setCellValueByColumnAndRow(6,$r,$e['end']??'');
                $r++;
            }
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="'.$safe.'.xlsx"');
            header('Cache-Control: max-age=0');
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($wb))->save('php://output');
            exit;
        }

        /* Fallback: CSV */
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="'.$safe.'.csv"');
        echo "\xEF\xBB\xBF";
        echo "Day,Subject,Teacher,Room,Start,End\n";
        foreach ($entries as $e)
            echo '"'.($e['day']??'').'","'.($e['subject']??'').'","'.($e['teacher']??'').'","'.($e['room']??'').'","'.($e['start']??'').'","'.($e['end']??'').'"'."\n";
        exit;
    }

    private function _hf(string $prompt, int $tokens = 1000, float $temp = 0.7): array {
        $payload = json_encode([
            'model'       => 'meta-llama/llama-3.1-8b-instruct',
            'messages'    => [
                ['role'=>'system','content'=>'You output ONLY valid JSON arrays. No explanation. No markdown. No code fences. Start directly with [.'],
                ['role'=>'user',  'content'=>$prompt],
            ],
            'max_tokens'  => $tokens,
            'temperature' => $temp,
            'stream'      => false,
        ]);

        $ch = curl_init('https://router.huggingface.co/novita/v3/openai/chat/completions');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer Your`HuggingFaceAPIKey`Here', // <-- CHANGE THIS
            ],
        ]);

        $raw  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($err)  return ['ok'=>false,'error'=>'cURL: '.$err];
        if (!$raw) return ['ok'=>false,'error'=>'Empty response from AI.'];

        $data = json_decode($raw, true);
        if ($code !== 200) {
            $msg = $data['error']['message'] ?? ('HTTP '.$code);
            return ['ok'=>false,'error'=>'AI API error: '.$msg];
        }

        $text = trim($data['choices'][0]['message']['content'] ?? '');
        return $text ? ['ok'=>true,'text'=>$text] : ['ok'=>false,'error'=>'AI returned empty text.'];
    }

    private function _json(int $code, array $data): void {
        $this->output->set_status_header($code)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}