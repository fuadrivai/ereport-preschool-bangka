<?php
if (PHP_SAPI !== 'cli') {
    exit;
}

function base_url($path = '')
{
    return 'http://localhost/ereport-preschool-bangka/' . $path;
}

if (isset($argv[1]) && $argv[1] === 'success') {
    $draft_key = 'stakeholder-survey-draft:1:95:7';
    $report_url = base_url('lihat_raport');
    require __DIR__ . '/../application/modules/stakeholder_survey/views/parent/success.php';
    exit;
}

$option = function ($id, $label) {
    return array('id' => $id, 'option_label' => $label, 'option_label_indonesian' => '');
};
$question = function ($id, $type, $options = array()) {
    return array(
        'id' => $id, 'question_type' => $type, 'question' => 'Question ' . $id,
        'question_indonesian' => '', 'is_required' => 'N', 'comment_prompt' => '',
        'comment_prompt_indonesian' => '', 'comment_required' => 'N', 'max_length' => 100,
        'min_choices' => null, 'max_choices' => null, 'is_ranked' => 'N',
        'options' => $options, 'items' => array()
    );
};
$options = array($option(11, 'First'), $option(12, 'Second'), $option(13, 'Third'));
$questions = array(
    $question(1, 'RADIO', $options),
    $question(2, 'CHECKBOX', $options),
    $question(3, 'CHECKBOX', $options),
    $question(4, 'RATING', $options),
    $question(5, 'RATING_MATRIX', $options),
    $question(6, 'ESSAY')
);
$questions[0]['comment_prompt'] = 'Reason';
$questions[2]['is_ranked'] = 'Y';
$questions[2]['max_choices'] = 2;
$questions[4]['items'] = array(
    array('id' => 51, 'item_label' => 'Item 1', 'item_label_indonesian' => ''),
    array('id' => 52, 'item_label' => 'Item 2', 'item_label_indonesian' => '')
);
$survey = array('id' => 7, 'title' => 'Test survey', 'description' => '');
$tahun = array('tahun' => '20261');
$report_type = 'FINAL';
$student = array('nama' => 'Test student');
$student_class = 'Test class';
$old_answers = array();
$old_matrix_answers = array();
$old_comment_answers = array();
$survey_error = '';
$draft_key = 'stakeholder-survey-draft:1:95:7';
$draft_version = isset($argv[1]) ? $argv[1] : 'version-a';
$draft_server_answers = isset($argv[2]) && $argv[2] === 'server';
if ($draft_server_answers) {
    $old_answers = array(1 => '12', 6 => 'Server essay');
    $old_comment_answers = array(1 => 'Server reason');
}
require __DIR__ . '/../application/modules/stakeholder_survey/views/parent/form.php';
