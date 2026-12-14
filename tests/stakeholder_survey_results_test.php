<?php
define('BASEPATH', __DIR__);
class CI_Model {}
require __DIR__ . '/../application/modules/stakeholder_survey/models/Survey_results_model.php';

function check_results($condition, $message)
{
    if (!$condition) throw new RuntimeException($message);
}

$questions = array(
    array('id' => 1, 'question_type' => 'RADIO', 'question' => 'Why <script>', 'question_indonesian' => 'Mengapa', 'is_ranked' => 'N'),
    array('id' => 2, 'question_type' => 'RATING', 'question' => 'Rating', 'question_indonesian' => '', 'is_ranked' => 'N'),
    array('id' => 3, 'question_type' => 'RATING_MATRIX', 'question' => 'Matrix', 'question_indonesian' => '', 'is_ranked' => 'N'),
    array('id' => 4, 'question_type' => 'CHECKBOX', 'question' => 'Ranking', 'question_indonesian' => '', 'is_ranked' => 'Y'),
    array('id' => 5, 'question_type' => 'ESSAY', 'question' => 'Essay', 'question_indonesian' => '', 'is_ranked' => 'N')
);
$classes = array(array('id' => 10, 'tingkat' => 1, 'nama' => 'A'), array('id' => 20, 'tingkat' => 2, 'nama' => 'B'));
$roster = array(
    array('id' => 9, 'id_siswa' => 1, 'id_kelas' => 10, 'nis' => '1', 'nama' => 'One', 'tingkat' => 1, 'kelas' => 'A'),
    array('id' => 8, 'id_siswa' => 1, 'id_kelas' => 20, 'nis' => '1', 'nama' => 'One', 'tingkat' => 2, 'kelas' => 'B'),
    array('id' => 7, 'id_siswa' => 2, 'id_kelas' => 10, 'nis' => '2', 'nama' => 'Two', 'tingkat' => 1, 'kelas' => 'A'),
    array('id' => 6, 'id_siswa' => 3, 'id_kelas' => 20, 'nis' => '3', 'nama' => 'Three', 'tingkat' => 2, 'kelas' => 'B'),
    array('id' => 5, 'id_siswa' => 4, 'id_kelas' => 20, 'nis' => '4', 'nama' => 'Four', 'tingkat' => 2, 'kelas' => 'B')
);
$responses = array(
    array('id' => 101, 'student_id' => 1, 'class_id' => 20, 'status' => 'COMPLETED'),
    array('id' => 102, 'student_id' => 2, 'class_id' => 10, 'status' => 'DRAFT'),
    array('id' => 103, 'student_id' => 3, 'class_id' => 20, 'status' => 'COMPLETED'),
    array('id' => 104, 'student_id' => 99, 'class_id' => 20, 'status' => 'COMPLETED')
);
$options = array();
foreach (array(1, 2, 3, 4) as $qid) {
    foreach (array(1, 2, 3, 4) as $index) {
        $options[] = array('id' => $qid * 10 + $index, 'question_id' => $qid, 'option_label' => 'Option ' . $index, 'option_label_indonesian' => '');
    }
}
$items = array(array('id' => 31, 'question_id' => 3, 'item_label' => 'Item', 'item_label_indonesian' => ''));
$targets = array(array('question_id' => 1, 'class_id' => 10));
$answers = array(
    array('question_id' => 1, 'response_id' => 101, 'answer' => '11', 'comment_answer' => '0'),
    array('question_id' => 1, 'response_id' => 103, 'answer' => '11', 'comment_answer' => 'Not applicable'),
    array('question_id' => 2, 'response_id' => 101, 'answer' => '4'),
    array('question_id' => 2, 'response_id' => 102, 'answer' => '1'),
    array('question_id' => 4, 'response_id' => 101, 'answer' => '43,41'),
    array('question_id' => 5, 'response_id' => 103, 'answer' => '<b>Great teachers</b> great teachers')
);
$matrix = array(array('question_id' => 3, 'question_item_id' => 31, 'response_id' => 101, 'rating_value' => 2));
$model = new Survey_results_model();
$dashboard = $model->aggregate($questions, $classes, $roster, $responses, $options, $items, $targets, $answers, $matrix, null, null);
check_results($dashboard['counts'] === array('total' => 4, 'completed' => 2, 'draft' => 1, 'not_started' => 1), 'Participation must use unique year enrollments.');
check_results($dashboard['rating_average'] === 3.0, 'Rating average must exclude drafts.');
check_results(count($dashboard['comments']) === 2 && $dashboard['comments'][0]['text'] === '0', 'Comments must use completed applicable answers, including zero.');
check_results($dashboard['questions'][4]['answers'][101]['answer'] === '43,41', 'Ranking order must be preserved.');
check_results($dashboard['keywords']['phrases']['great teachers'] === 2, 'Repeated phrases must be counted.');
$filtered = $model->aggregate($questions, $classes, $roster, $responses, $options, $items, $targets, $answers, $matrix, 1, 10);
check_results($filtered['counts'] === array('total' => 2, 'completed' => 1, 'draft' => 1, 'not_started' => 0), 'Grade and class filters must apply consistently.');
check_results(array_keys($filtered['completed']) === array(101) && count($filtered['comments']) === 1, 'Filtered answers and export IDs must use the same cohort.');
$empty = $model->aggregate($questions, $classes, $roster, $responses, $options, $items, $targets, $answers, $matrix, 1, 20);
check_results($empty['counts']['total'] === 0 && $empty['rating_average'] === null, 'Contradictory filters must be empty.');

function base_url($path = '') { return 'http://localhost/ereport-preschool-bangka/' . $path; }
$survey = array('id' => 7, 'title' => 'Dashboard <test>', 'is_active' => 'Y', 'report_type' => 'FINAL', 'start_date' => '2026-01-01', 'end_date' => '2026-12-31');
$tahun = array('tahun' => '20261');
$filters = array('grade' => 1, 'class_id' => 10);
$dashboard = $filtered;
if (isset($argv[1]) && $argv[1] === 'fixture') {
    for ($i = 0; $i < 15; $i++) {
        $dashboard['pending'][] = array('nis' => (string) $i, 'nama' => 'Pending ' . $i, 'tingkat' => 1, 'kelas' => 'A', 'status' => 'not_started');
    }
    $dashboard['comments'][] = array('question_id' => 5, 'response_id' => 101, 'text' => 'Wonderful teachers', 'student' => array('nama' => 'One'), 'type' => 'ESSAY');
}
ob_start();
require __DIR__ . '/../application/modules/stakeholder_survey/views/admin/results.php';
$html = ob_get_clean();
check_results(strpos($html, 'Why &lt;script&gt;') !== false && strpos($html, 'Why <script>') === false, 'Question text must be escaped.');
check_results(strpos($html, 'response_detail/7/101') !== false, 'Comments must link to the matching response.');
check_results(strpos($html, 'export/7?grade=1&amp;class_id=10') !== false, 'Export must retain filters.');
check_results(strpos($html, 'responses/7?grade=1&amp;class_id=10&amp;dashboard=1') !== false, 'Responses must retain filters.');
if (isset($argv[1]) && $argv[1] === 'fixture') {
    echo '<!doctype html><html><head><script src="' . base_url('aset/js/jquery-1.10.2.js') . '"></script><script src="' . base_url('aset/js/bootstrap.min.js') . '"></script><script src="' . base_url('aset/plugins/datatables/jquery.dataTables.min.js') . '"></script></head><body>' . $html . '</body></html>';
} else {
    echo "Stakeholder survey dashboard tests passed.\n";
}
