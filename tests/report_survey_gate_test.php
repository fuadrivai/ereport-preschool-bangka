<?php
define('BASEPATH', __DIR__);

function &get_instance()
{
    global $app;
    return $app;
}

function redirect($route)
{
    throw new RuntimeException('redirect:' . $route);
}

function show_error($message, $status)
{
    throw new RuntimeException('error:' . $status);
}

function show_404()
{
    throw new RuntimeException('error:404');
}

class TestSession
{
    public $data = array('app_valid' => true, 'app_level' => 'siswa', 'app_konid' => 95);
    public function userdata($key) { return isset($this->data[$key]) ? $this->data[$key] : null; }
    public function set_userdata($key, $value) { $this->data[$key] = $value; }
}

class TestDatabase
{
    public $installed = true;
    public $year = array('id' => 3);
    public function table_exists($table) { return $this->installed; }
    public function where($key, $value) { return $this; }
    public function get($table) { return $this; }
    public function row_array() { return $this->year; }
}

class TestSurvey
{
    public $survey = array('id' => 7, 'is_mandatory' => 'N');
    public $open = true;
    public $questions = array(array('id' => 1));
    public $completed = false;
    public $unanswered = false;
    public $requested;
    public function get_survey($year, $type, $mandatory_only)
    {
        $this->requested = array($year, $type, $mandatory_only);
        return $this->survey;
    }
    public function is_open($survey) { return $this->open; }
    public function get_student_class_id($student, $year) { return 12; }
    public function get_applicable_questions($survey, $class) { return $this->questions; }
    public function is_completed($survey, $student) { return $this->completed; }
    public function has_unanswered_questions($survey, $student, $class) { return $this->unanswered; }
}

class TestConfig
{
    public function item($key) { return 'app_'; }
}

class TestLoader
{
    public function model($path, $alias) {}
}

class CI_Model
{
    public $db;
}

class SurveyQuery
{
    public $conditions = array();
    public function where($key, $value)
    {
        $this->conditions[$key] = $value;
        return $this;
    }
    public function get($table) { return $this; }
    public function row_array() { return null; }
}

function new_app()
{
    $app = new stdClass();
    $app->session = new TestSession();
    $app->db = new TestDatabase();
    $app->survey = new TestSurvey();
    $app->config = new TestConfig();
    $app->load = new TestLoader();
    return $app;
}

function expect($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function outcome($gate, $student, $year, $type)
{
    try {
        $gate->check($student, $year, $type);
        return 'allowed';
    } catch (RuntimeException $exception) {
        return $exception->getMessage();
    }
}

require __DIR__ . '/../application/libraries/Report_survey_gate.php';
$gate = new Report_survey_gate();

foreach (array('FINAL' => 'cetak_raport/cetak/', 'MIDTERM' => 'cetak_raport_pts/cetak_preschool/') as $type => $route) {
    $app = new_app();
    expect(outcome($gate, 95, '20261', $type) === 'redirect:stakeholder_survey/form/7/' . $type . '/95', 'Pending survey must redirect.');
    expect($app->survey->requested === array(3, $type, false), 'Optional surveys must be included for the matching period.');
    expect($app->session->data['report_survey_context']['route'] === $route . '95/20261', 'Report return route must match the request.');

    $app->survey->completed = true;
    expect(outcome($gate, 95, '20261', $type) === 'allowed', 'Completed survey must allow report.');
    $app->survey->unanswered = true;
    expect(outcome($gate, 95, '20261', $type) === 'redirect:stakeholder_survey/form/7/' . $type . '/95', 'New unanswered questions must redirect.');
}

$app = new_app();
$app->survey->survey = null;
expect(outcome($gate, 95, '20261', 'FINAL') === 'allowed', 'Missing survey must not block report.');
$app->survey->survey = array('id' => 7);
$app->survey->open = false;
expect(outcome($gate, 95, '20261', 'FINAL') === 'allowed', 'Closed survey must not block report.');
$app->survey->open = true;
$app->survey->questions = array();
expect(outcome($gate, 95, '20261', 'FINAL') === 'allowed', 'Survey without applicable questions must not block report.');
$app->db->installed = false;
expect(outcome($gate, 95, '20261', 'FINAL') === 'allowed', 'An uninstalled survey module must not block report.');
expect(outcome($gate, 96, '20261', 'FINAL') === 'error:403', 'Students must not access another student report.');
$app->session->data['app_level'] = 'guru';
expect(outcome($gate, 96, '20261', 'FINAL') === 'allowed', 'Staff must retain report access.');
$app->session->data['app_valid'] = false;
expect(outcome($gate, 95, '20261', 'FINAL') === 'redirect:login', 'Unauthenticated users must log in.');

require __DIR__ . '/../application/modules/stakeholder_survey/models/Stakeholder_survey_model.php';
$model = new Stakeholder_survey_model();
$model->db = new SurveyQuery();
$model->get_survey(3, 'FINAL');
expect(isset($model->db->conditions['is_mandatory']), 'Existing survey lookups must remain mandatory-only.');
$model->db = new SurveyQuery();
$model->get_survey(3, 'FINAL', false);
expect(!isset($model->db->conditions['is_mandatory']), 'Report lookups must include optional surveys.');

echo "Report survey gate tests passed.\n";
