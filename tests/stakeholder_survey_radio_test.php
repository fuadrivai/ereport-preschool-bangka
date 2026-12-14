<?php
define('BASEPATH', __DIR__);

class CI_Model { public $db; }
class CI_Controller { public $db, $input, $session, $survey, $survey_results, $load, $d, $excel; }

function redirect($route) { throw new RuntimeException('redirect:' . $route); }
function show_error($message, $status = 500) { throw new RuntimeException('error:' . $status . ':' . $message); }
function show_404() { throw new RuntimeException('error:404'); }
function base_url($path = '') { return 'http://example.test/' . $path; }
function j($data) { $GLOBALS['table_output'] = $data; }

class RadioResult
{
    private $row;
    public function __construct($row) { $this->row = $row; }
    public function row_array() { return $this->row; }
    public function result_array() { return $this->row ? array($this->row) : array(); }
}

class RadioDatabase
{
    public $inserted = array();
    public $questions = array();
    public $legacy = false;
    public $where_in_calls = array();
    public $like_calls = array();
    public $limit_args;
    private $from;
    public function where($key, $value) { return $this; }
    public function where_in($key, $value) { $this->where_in_calls[] = array($key, $value); return $this; }
    public function group_start() { return $this; }
    public function group_end() { return $this; }
    public function like($field, $value) { $this->like_calls[] = array($field, $value); return $this; }
    public function or_like($field, $value) { return $this; }
    public function limit($length, $start) { $this->limit_args = array($length, $start); return $this; }
    public function select($fields) { return $this; }
    public function order_by($key, $direction) { return $this; }
    public function join($table, $condition, $type = '') { return $this; }
    public function from($table) { $this->from = $table; return $this; }
    public function get($table = null)
    {
        if ($table === null) {
            $table = $this->from;
            $this->from = null;
        }
        switch ($table) {
            case 'stakeholder_surveys':
                return new RadioResult(array('id' => 7, 'tahun_id' => 3, 'is_active' => 'Y', 'title' => 'Survey', 'description' => '', 'report_type' => 'FINAL'));
            case 'tahun':
                return new RadioResult(array('id' => 3, 'tahun' => '20261'));
            case 'm_siswa':
                return new RadioResult(array('id' => 95, 'nama' => 'Student'));
            case 'm_kelas':
                return new RadioResult(array('nama' => 'Class', 'tingkat' => 1));
            case 'm_admin':
                return new RadioResult(array('username' => 'student'));
            case 'stakeholder_survey_question_options':
                return new RadioResult(array('id' => 11, 'question_id' => 1, 'option_label' => 'Yes', 'option_label_indonesian' => ''));
            case 'stakeholder_survey_questions':
                return new RadioResult(isset($this->questions[0]) ? $this->questions[0] : null);
            case 'stakeholder_survey_question_items':
            case 'stakeholder_survey_question_classes':
            case 'stakeholder_survey_matrix_answers ma':
                return new RadioResult(null);
            case 'stakeholder_survey_responses r':
                if (!isset($this->inserted['stakeholder_survey_responses'])) return new RadioResult(null);
                $row = $this->inserted['stakeholder_survey_responses'];
                $row['id'] = 42;
                $row['student_name'] = 'Student';
                $row['class_name'] = 'Class';
                $row['tingkat'] = 1;
                $row['survey_title'] = 'Survey';
                $row['survey_report_type'] = 'FINAL';
                $row['academic_year_code'] = '20261';
                if ($this->legacy) $row['response_snapshot'] = null;
                return new RadioResult($row);
            case 'stakeholder_survey_responses':
                return new RadioResult(isset($this->inserted['stakeholder_survey_responses'])
                    ? array('id' => 42) : null);
            case 'stakeholder_survey_answers a':
            case 'stakeholder_survey_answers':
                return new RadioResult(isset($this->inserted['stakeholder_survey_answers'])
                    ? $this->inserted['stakeholder_survey_answers'] : null);
        }
        throw new RuntimeException('Unexpected table: ' . $table);
    }
    public function count_all_results($table = '') { return 1; }
    public function trans_start() {}
    public function trans_complete() {}
    public function trans_status() { return true; }
    public function insert($table, $values) { $this->inserted[$table] = $values; }
    public function insert_id() { return 42; }
}

class RadioSession
{
    public $data = array('app_valid' => true, 'app_level' => 'siswa', 'app_konid' => 95, 'app_id' => 5, 'app_user' => 'student');
    public $flash = array();
    public function userdata($key) { return isset($this->data[$key]) ? $this->data[$key] : null; }
    public function set_userdata($key, $value) { $this->data[$key] = $value; }
    public function unset_userdata($key) { unset($this->data[$key]); }
    public function set_flashdata($key, $value) { $this->flash[$key] = $value; }
    public function flashdata($key)
    {
        $value = isset($this->flash[$key]) ? $this->flash[$key] : null;
        unset($this->flash[$key]);
        return $value;
    }
}

class RadioInput
{
    public $values = array();
    public $query = array();
    public function post($key) { return isset($this->values[$key]) ? $this->values[$key] : null; }
    public function get($key) { return isset($this->query[$key]) ? $this->query[$key] : null; }
    public function method($upper) { return 'POST'; }
}

class RadioLoader
{
    public $view;
    public $data;
    public function view($view, $data) { $this->view = $view; $this->data = $data; }
    public function library($name) {}
    public function model($name, $alias) {}
}

class RadioDashboard
{
    public $filters;
    public $db;
    public function build($survey, $tahun, $grade, $class_id) {
        $this->filters = array($grade, $class_id);
        return array(
            'completed' => array(42 => array('kelas' => 'Current class', 'tingkat' => 1)),
            'questions' => array(1 => array('question' => $this->db->questions[0], 'answers' => array(42 => $this->db->inserted['stakeholder_survey_answers'])))
        );
    }
}
class RadioSheet
{
    public $cells = array();
    public function setCellValueByColumnAndRow($column, $row, $value) { $this->cells[$row][$column] = $value; }
    public function setTitle($title) {}
    public function setActiveSheetIndex($index) {}
    public function getActiveSheet() { return $this; }
}

class PHPExcel_IOFactory
{
    public static function createWriter($sheet, $type) { return new RadioWriter(); }
}

class RadioWriter
{
    public function save($path) { throw new RuntimeException('export-captured'); }
}

require __DIR__ . '/../application/modules/stakeholder_survey/models/Stakeholder_survey_model.php';
require __DIR__ . '/../application/modules/stakeholder_survey/controllers/Stakeholder_survey.php';

class RadioSurvey extends Stakeholder_survey_model
{
    public $questions;
    public $completed = false;
    public function is_open($survey) { return true; }
    public function is_completed($survey_id, $student_id) { return $this->completed; }
    public function get_student_class_id($student_id, $tahun_code) { return 12; }
    public function get_applicable_questions($survey_id, $class_id) { return $this->questions; }
}

function expect_radio($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

function expect_redirect($callback, $route)
{
    try {
        $callback();
    } catch (RuntimeException $exception) {
        expect_radio($exception->getMessage() === 'redirect:' . $route, $exception->getMessage());
        return;
    }
    throw new RuntimeException('Expected redirect to ' . $route);
}

$db = new RadioDatabase();
$survey = new RadioSurvey();
$survey->db = $db;
$survey->questions = array(array(
    'id' => 1, 'question' => 'Question', 'question_indonesian' => '',
    'question_type' => 'RADIO', 'is_required' => 'N', 'comment_prompt' => 'Reason',
    'comment_prompt_indonesian' => '', 'comment_required' => 'N', 'max_length' => 100,
    'options' => array(array('id' => 11, 'option_label' => 'Yes', 'option_label_indonesian' => '')),
    'items' => array()
));
$session = new RadioSession();
$input = new RadioInput();
$loader = new RadioLoader();
$reflection = new ReflectionClass('Stakeholder_survey');
$controller = $reflection->newInstanceWithoutConstructor();
$prefix = $reflection->getProperty('sespre');
$prefix->setAccessible(true);
$prefix->setValue($controller, 'app_');
$controller->db = $db;
$controller->session = $session;
$controller->input = $input;
$controller->survey = $survey;
$controller->survey_results = new RadioDashboard();
$controller->survey_results->db = $db;
$controller->load = $loader;
$controller->d = array();

$input->values = array('answers' => array(), 'comment_answers' => array(1 => 'Keep this reason'));
$input->values['survey_version'] = hash('sha256', json_encode($survey->questions, JSON_UNESCAPED_UNICODE));
expect_redirect(function () use ($controller) { $controller->submit(7); }, 'stakeholder_survey/form/7/FINAL/95');
$controller->form(7, 'FINAL', 95);
expect_radio($loader->data['old_answers'] === array(), 'Empty server answers must be retained.');
expect_radio($loader->data['old_comment_answers'][1] === 'Keep this reason', 'Validation failure must retain the reason.');
expect_radio($loader->data['draft_server_answers'] === true, 'Server validation answers must override draft.');
expect_radio(!isset($session->flash['survey_draft_completed']), 'Validation failure must not clear the draft.');

$survey->questions[] = array(
    'id' => 2, 'question' => 'Required essay', 'question_indonesian' => '',
    'question_type' => 'ESSAY', 'is_required' => 'Y', 'comment_prompt' => '',
    'comment_prompt_indonesian' => '', 'max_length' => 100, 'options' => array(), 'items' => array()
);
$input->values = array('answers' => array(1 => '11'), 'comment_answers' => array(1 => 'Reason with selected option'));
$input->values['survey_version'] = hash('sha256', json_encode($survey->questions, JSON_UNESCAPED_UNICODE));
expect_redirect(function () use ($controller) { $controller->submit(7); }, 'stakeholder_survey/form/7/FINAL/95');
$controller->form(7, 'FINAL', 95);
expect_radio($loader->data['old_answers'][1] === '11', 'Validation failure must retain radio selection.');
expect_radio($loader->data['old_comment_answers'][1] === 'Reason with selected option', 'Validation failure must retain the selected reason.');
array_pop($survey->questions);

$input->values = array('answers' => array(1 => '11'), 'comment_answers' => array(1 => ''));
$input->values['survey_version'] = hash('sha256', json_encode($survey->questions, JSON_UNESCAPED_UNICODE));
$controller->submit(7);
expect_radio($loader->view === 'parent/confirm', 'Optional blank reason must be accepted.');
$survey->questions[0]['comment_required'] = 'Y';
$result = $survey->save_submission(7, 5, 95, array(1 => '11'), array(), array(1 => ''), true);
expect_radio(!$result['ok'], 'Required reason must be validated.');
$survey->questions[0]['comment_required'] = 'N';

$input->values = array('answers' => array(1 => '11'), 'comment_answers' => array(1 => 'A reason'));
$input->values['survey_version'] = hash('sha256', json_encode($survey->questions, JSON_UNESCAPED_UNICODE));
$survey->questions[0]['question'] = 'Changed question';
expect_redirect(function () use ($controller) { $controller->submit(7); }, 'stakeholder_survey/form/7/FINAL/95');
$controller->form(7, 'FINAL', 95);
expect_radio($loader->data['old_comment_answers'] === array(), 'Changed questions must not restore stale submitted answers.');
expect_radio(strpos($loader->data['survey_error'], 'changed') !== false, 'Changed questions must show a notice.');
$survey->questions[0]['question'] = 'Question';

$controller->submit(7);
expect_radio($loader->data['answer_review'][0]['answers'][1]['value'] === 'A reason', 'Review must show reason.');
$confirmation = (function ($data) {
    extract($data);
    ob_start();
    require __DIR__ . '/../application/modules/stakeholder_survey/views/parent/confirm.php';
    return ob_get_clean();
})($loader->data);
expect_radio(strpos($confirmation, 'name="comment_answers[1]" value="A reason"') !== false, 'Confirmation must retain reason field.');
expect_redirect(function () use ($controller) { $controller->edit_answers(7); }, 'stakeholder_survey/form/7/FINAL/95');
$controller->form(7, 'FINAL', 95);
expect_radio($loader->data['old_comment_answers'][1] === 'A reason', 'Edit must retain reason.');
expect_radio($loader->data['draft_server_answers'] === true, 'Edited server answers must override draft.');

$controller->submit(7);
$survey->questions[0]['question'] = 'Changed after review';
expect_redirect(function () use ($controller) { $controller->complete(7); }, 'stakeholder_survey/form/7/FINAL/95');
$controller->form(7, 'FINAL', 95);
expect_radio($loader->data['old_comment_answers'] === array(), 'Changed review questions must not restore stale answers.');
expect_radio(strpos($loader->data['survey_error'], 'changed') !== false, 'Changed review questions must show a notice.');
$survey->questions[0]['question'] = 'Question';
$controller->submit(7);
expect_redirect(function () use ($controller) { $controller->complete(7); }, 'stakeholder_survey/success/7');
expect_radio($db->inserted['stakeholder_survey_answers']['comment_answer'] === 'A reason', 'Structured answer must contain reason.');
$snapshot = json_decode($db->inserted['stakeholder_survey_responses']['response_snapshot'], true);
expect_radio($snapshot['questions'][0]['display_answers'][1]['value'] === 'A reason', 'Snapshot must contain reason.');
expect_radio($survey->get_old_comment_answers(7, 95)[1] === 'A reason', 'Saved reason must be readable for editing.');
expect_radio($session->flash['survey_draft_completed']['survey_id'] === 7, 'Draft must only be cleared after successful confirmation.');
$survey->completed = true;
$controller->success(7);
expect_radio($loader->data['draft_key'] === 'stakeholder-survey-draft:5:95:7', 'Success must clear only this account, student and survey draft.');

$session->data['app_level'] = 'admin';
$db->questions = $survey->questions;
$controller->response_detail(7, 42);
expect_radio($loader->data['questions'][0]['display_answers'][1]['value'] === 'A reason', 'Response detail must read the snapshot reason.');
$db->legacy = true;
$db->inserted['stakeholder_survey_answers']['comment_answer'] = '0';
$controller->response_detail(7, 42);
expect_radio($loader->data['questions'][0]['display_answers'][1]['value'] === '0', 'Legacy detail must read the structured reason.');
$controller->excel = new RadioSheet();
$input->query = array('grade' => '1', 'class_id' => '10', 'dashboard' => '1');
try {
    $controller->export(7);
    throw new RuntimeException('Export did not run.');
} catch (RuntimeException $exception) {
    expect_radio($exception->getMessage() === 'export-captured', $exception->getMessage());
}
expect_radio($controller->excel->cells[2][4] === 'Yes - 0', 'Export must include the option and reason.');
expect_radio($controller->excel->cells[2][1] === 'Current class', 'Dashboard export must use the filtered roster class.');
expect_radio($controller->survey_results->filters === array(1, 10), 'Export must pass dashboard filters to the cohort calculation.');
expect_radio(in_array(array('r.id', array(42)), $db->where_in_calls, true), 'Export must restrict rows to filtered completed responses.');
$input->values = array('draw' => '3', 'start' => '10', 'length' => '10', 'search' => array('value' => 'Student'));
$controller->responses_datatable(7);
expect_radio($db->limit_args === array(10, 10), 'Response pagination must pass the requested offset and length.');
expect_radio(count($db->like_calls) === 2, 'Response search must apply to the count and page queries.');
expect_radio($GLOBALS['table_output']['data'][0][0] === 11 && strpos($GLOBALS['table_output']['data'][0][5], 'response_detail/7/42') !== false, 'Response page must include the correct index and detail link.');
expect_radio($GLOBALS['table_output']['data'][0][2] === 'Grade 1 - Current class', 'Filtered responses must show the class used by the dashboard.');
$session->data['app_level'] = 'siswa';
foreach (array('results', 'export', 'responses', 'responses_datatable') as $method) {
    try {
        $controller->$method(7);
        throw new RuntimeException('Non-admin access was allowed: ' . $method);
    } catch (RuntimeException $exception) {
        expect_radio(strpos($exception->getMessage(), 'error:403:') === 0, 'Non-admin must be denied: ' . $method);
    }
}
echo "Stakeholder survey radio tests passed.\n";
