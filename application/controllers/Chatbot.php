<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Chatbot.php — CollegeHub AI Assistant
 * Powered by Hugging Face Inference API
 * FILE LOCATION: application/controllers/Chatbot.php
 * 
 * IMPORTANT: Replace the API key below with your own Hugging Face key.
 * Get one from https://huggingface.co/settings/tokens
 */
class Chatbot extends CI_Controller {

    private $api_key = 'your-huggingface-api-key-here';  // <-- CHANGE THIS
    private $api_url = 'https://router.huggingface.co/novita/v3/openai/chat/completions';
    private $model   = 'meta-llama/llama-3.1-8b-instruct';

    public function __construct() {
        parent::__construct();
    }

    /* POST /chatbot/chat  —  Body: { "message": "...", "history": [...] } */
    public function chat() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->_json(405, array('error' => 'Method not allowed'));
            return;
        }

        $body    = json_decode(file_get_contents('php://input'), true);
        $message = isset($body['message']) ? trim((string)$body['message']) : '';
        $history = isset($body['history']) && is_array($body['history']) ? $body['history'] : array();

        if ($message === '') {
            $this->_json(400, array('error' => 'Message cannot be empty.'));
            return;
        }
        if (mb_strlen($message) > 1000) {
            $this->_json(400, array('error' => 'Message too long (max 1000 characters).'));
            return;
        }

        /* Rate limit: 20 messages per minute per session */
        $rk   = 'cb_' . date('YmdHi');
        $hits = (int) $this->session->userdata($rk);
        if ($hits >= 20) {
            $this->_json(429, array('error' => 'Too many messages. Please wait a minute.'));
            return;
        }
        $this->session->set_userdata($rk, $hits + 1);

        /* System prompt */
        $sys  = 'You are CollegeBot, a warm and knowledgeable AI assistant for CollegeInfoHub, India\'s trusted college discovery platform.';
        $sys .= ' Help students with: choosing colleges (Engineering, Medical, MBA, Law, Arts & Science, Pharmacy),';
        $sys .= ' entrance exams (JEE Main, JEE Advanced, NEET, CAT, CLAT, GATE, XAT, MAT, SNAP, GMAT),';
        $sys .= ' admission processes, eligibility, cutoff ranges, deadlines, fees, scholarships,';
        $sys .= ' hostel life, placements, NIRF rankings, NAAC grades, career guidance after 10th and 12th,';
        $sys .= ' and reservation categories (General, OBC, SC, ST, EWS).';
        $sys .= ' Always be warm and encouraging. Use Indian context (INR, CBSE/State boards, Indian states).';
        $sys .= ' Use bullet points for lists. Never invent exact cutoffs or fees — give ranges.';
        $sys .= ' End every answer with a clear next step or helpful tip.';

        /* Build messages */
        $msgs   = array();
        $msgs[] = array('role' => 'system', 'content' => $sys);

        foreach (array_slice($history, -10) as $h) {
            if (!isset($h['role'], $h['content'])) continue;
            $msgs[] = array(
                'role'    => ($h['role'] === 'assistant') ? 'assistant' : 'user',
                'content' => mb_substr((string)$h['content'], 0, 500),
            );
        }

        $msgs[] = array('role' => 'user', 'content' => $message);

        $result = $this->_call($msgs);

        if ($result['ok']) {
            $this->_json(200, array('reply' => $result['text']));
        } else {
            $this->_json(500, array('error' => $result['error']));
        }
    }

    private function _call($messages) {
        $payload = json_encode(array(
            'model'       => $this->model,
            'messages'    => $messages,
            'max_tokens'  => 700,
            'temperature' => 0.75,
            'stream'      => false,
        ));

        $ch = curl_init($this->api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST,           true);
        curl_setopt($ch, CURLOPT_POSTFIELDS,     $payload);
        curl_setopt($ch, CURLOPT_TIMEOUT,        60);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->api_key,
        ));

        $raw  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $cerr = curl_error($ch);
        curl_close($ch);

        if ($cerr) {
            return array('ok' => false, 'error' => 'Connection failed: ' . $cerr . ' — Enable extension=curl in php.ini');
        }

        if ($raw === false || $raw === '') {
            return array('ok' => false, 'error' => 'Empty response from API server.');
        }

        $data = json_decode($raw, true);

        if ($code !== 200) {
            $msg = 'Unknown error';
            if (isset($data['error']['message'])) {
                $msg = $data['error']['message'];
            } elseif (isset($data['error'])) {
                $msg = is_string($data['error']) ? $data['error'] : json_encode($data['error']);
            }
            log_message('error', '[Chatbot] HuggingFace error. HTTP ' . $code . ' — Raw: ' . $raw);
            return array('ok' => false, 'error' => 'API error (HTTP ' . $code . '): ' . $msg);
        }

        $text = isset($data['choices'][0]['message']['content'])
              ? trim((string)$data['choices'][0]['message']['content'])
              : '';

        if ($text === '') {
            return array('ok' => false, 'error' => 'Empty response from AI. Try again.');
        }

        return array('ok' => true, 'text' => $text);
    }

    private function _json($status, $data) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}