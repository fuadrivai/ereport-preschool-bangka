<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Survey_results_model extends CI_Model
{
    public function build($survey, $tahun, $grade, $class_id)
    {
        $questions = $this->db->where('survey_id', (int) $survey['id'])->where('is_active', 'Y')
            ->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('stakeholder_survey_questions')->result_array();
        $classes = $this->db->order_by('tingkat', 'ASC')->order_by('nama', 'ASC')->get('m_kelas')->result_array();
        $roster = $this->db->select('ks.id, ks.id_siswa, ks.id_kelas, s.nis, s.nama, c.tingkat, c.nama AS kelas')
            ->from('t_kelas_siswa ks')->join('m_siswa s', 's.id = ks.id_siswa')
            ->join('m_kelas c', 'c.id = ks.id_kelas', 'left')
            ->where('ks.ta', (int) substr($tahun['tahun'], 0, 4))->order_by('ks.id', 'DESC')->get()->result_array();
        $responses = $this->db->where('survey_id', (int) $survey['id'])->get('stakeholder_survey_responses')->result_array();
        $question_ids = array_map('intval', array_column($questions, 'id'));
        $options = $items = $targets = $answers = $matrix = array();
        if ($question_ids) {
            $options = $this->db->where_in('question_id', $question_ids)->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('stakeholder_survey_question_options')->result_array();
            $items = $this->db->where_in('question_id', $question_ids)->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('stakeholder_survey_question_items')->result_array();
            $targets = $this->db->where_in('question_id', $question_ids)->get('stakeholder_survey_question_classes')->result_array();
        }
        $response_ids = array_map('intval', array_column($responses, 'id'));
        if ($response_ids && $question_ids) {
            $answers = $this->db->where_in('response_id', $response_ids)->where_in('question_id', $question_ids)->get('stakeholder_survey_answers')->result_array();
            $matrix = $this->db->select('ma.*, qi.question_id')->from('stakeholder_survey_matrix_answers ma')
                ->join('stakeholder_survey_question_items qi', 'qi.id = ma.question_item_id')
                ->where_in('ma.response_id', $response_ids)->where_in('qi.question_id', $question_ids)->get()->result_array();
        }
        return $this->aggregate($questions, $classes, $roster, $responses, $options, $items, $targets, $answers, $matrix, $grade, $class_id);
    }

    public function aggregate($questions, $classes, $roster, $responses, $options, $items, $targets, $answers, $matrix, $grade, $class_id)
    {
        $by_question = array();
        foreach ($questions as $question) {
            $id = (int) $question['id'];
            $by_question[$id] = array('question' => $question, 'options' => array(), 'items' => array(), 'targets' => array(), 'answers' => array(), 'matrix' => array());
        }
        foreach ($options as $option) $by_question[(int) $option['question_id']]['options'][] = $option;
        foreach ($items as $item) $by_question[(int) $item['question_id']]['items'][] = $item;
        foreach ($targets as $target) $by_question[(int) $target['question_id']]['targets'][(int) $target['class_id']] = true;

        $students = array();
        foreach ($roster as $student) {
            $id = (int) $student['id_siswa'];
            if (isset($students[$id])) continue;
            $students[$id] = $student;
        }
        $responses_by_student = array();
        foreach ($responses as $response) $responses_by_student[(int) $response['student_id']] = $response;
        $eligible = $completed = $pending = $class_stats = array();
        $counts = array('total' => 0, 'completed' => 0, 'draft' => 0, 'not_started' => 0);
        foreach ($students as $student_id => $student) {
            $cid = (int) $student['id_kelas'];
            if (($grade !== null && (string) $student['tingkat'] !== (string) $grade) || ($class_id !== null && $cid !== $class_id)) continue;
            $applies = false;
            foreach ($by_question as $entry) {
                if (!$entry['targets'] || isset($entry['targets'][$cid])) { $applies = true; break; }
            }
            if (!$applies) continue;
            $eligible[$student_id] = $student;
            if (!isset($class_stats[$cid])) $class_stats[$cid] = array('kelas' => $student['kelas'], 'tingkat' => $student['tingkat'], 'total' => 0, 'completed' => 0, 'draft' => 0, 'not_started' => 0);
            $status = isset($responses_by_student[$student_id]) ? $responses_by_student[$student_id]['status'] : '';
            $bucket = $status === 'COMPLETED' ? 'completed' : ($status === 'DRAFT' ? 'draft' : 'not_started');
            $counts['total']++; $counts[$bucket]++;
            $class_stats[$cid]['total']++; $class_stats[$cid][$bucket]++;
            if ($bucket === 'completed') {
                $response = $responses_by_student[$student_id];
                $completed[(int) $response['id']] = $student;
            } else {
                $student['status'] = $bucket;
                $pending[] = $student;
            }
        }
        $comments = array();
        $rating_sum = 0; $rating_count = 0;
        foreach ($answers as $answer) {
            $qid = (int) $answer['question_id']; $rid = (int) $answer['response_id'];
            if (!isset($by_question[$qid], $completed[$rid])) continue;
            $entry =& $by_question[$qid];
            if ($entry['targets'] && !isset($entry['targets'][(int) $completed[$rid]['id_kelas']])) { unset($entry); continue; }
            $entry['answers'][$rid] = $answer;
            $type = $entry['question']['question_type'];
            if ($type === 'RATING' && ctype_digit((string) $answer['answer']) && (int) $answer['answer'] > 0 && (int) $answer['answer'] <= count($entry['options'])) {
                $rating_sum += (int) $answer['answer']; $rating_count++;
            }
            $text = $type === 'RADIO' ? (isset($answer['comment_answer']) ? $answer['comment_answer'] : '') : (in_array($type, array('ESSAY', 'RATING_MATRIX'), true) ? $answer['answer'] : '');
            if (trim((string) $text) !== '') $comments[] = array('question_id' => $qid, 'response_id' => $rid, 'text' => $text, 'student' => $completed[$rid], 'type' => $type);
            unset($entry);
        }
        foreach ($matrix as $answer) {
            $qid = (int) $answer['question_id']; $rid = (int) $answer['response_id'];
            if (!isset($by_question[$qid], $completed[$rid])) continue;
            $entry =& $by_question[$qid];
            if ($entry['targets'] && !isset($entry['targets'][(int) $completed[$rid]['id_kelas']])) { unset($entry); continue; }
            $value = (int) $answer['rating_value'];
            if ($value > 0 && $value <= count($entry['options'])) {
                $entry['matrix'][(int) $answer['question_item_id']][$rid] = $value;
                $rating_sum += $value; $rating_count++;
            }
            unset($entry);
        }
        return array('questions' => $by_question, 'classes' => $classes, 'students' => $eligible, 'completed' => $completed,
            'counts' => $counts, 'class_stats' => $class_stats, 'pending' => $pending, 'comments' => $comments,
            'rating_average' => $rating_count ? round($rating_sum / $rating_count, 2) : null,
            'keywords' => $this->keywords($comments));
    }

    private function keywords($comments)
    {
        $stop = array_flip(explode(' ', 'dan yang untuk dari dengan pada ini itu kami saya anak sekolah di ke dalam adalah agar sangat tidak lebih the and for with this that from are was were have has you your our their school student students'));
        $words = $phrases = array();
        foreach ($comments as $comment) {
            preg_match_all('/[\p{L}\p{N}]+/u', function_exists('mb_strtolower') ? mb_strtolower($comment['text'], 'UTF-8') : strtolower($comment['text']), $matches);
            $previous = null;
            foreach ($matches[0] as $word) {
                if (isset($stop[$word]) || strlen($word) < 3) { $previous = null; continue; }
                $words[$word] = isset($words[$word]) ? $words[$word] + 1 : 1;
                if ($previous !== null) {
                    $phrase = $previous . ' ' . $word;
                    $phrases[$phrase] = isset($phrases[$phrase]) ? $phrases[$phrase] + 1 : 1;
                }
                $previous = $word;
            }
        }
        arsort($words); arsort($phrases);
        return array('words' => array_slice($words, 0, 20, true), 'phrases' => array_slice($phrases, 0, 20, true));
    }
}
