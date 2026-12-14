<?php
$e = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); };
$survey_id = (int) $survey['id'];
$query = array_filter($filters, function ($value) { return $value !== null; });
$export_url = base_url('stakeholder_survey/export/' . $survey_id) . '?' . http_build_query(array_merge($query, array('dashboard' => 1)));
$responses_url = base_url('stakeholder_survey/responses/' . $survey_id) . '?' . http_build_query(array_merge($query, array('dashboard' => 1)));
$counts = $dashboard['counts'];
$rate = $counts['total'] ? round(100 * $counts['completed'] / $counts['total'], 1) : null;
$essay_count = count(array_filter($dashboard['comments'], function ($comment) { return $comment['type'] === 'ESSAY'; }));
$bilingual = function ($english, $indonesian) use ($e) {
    return '<span' . ($indonesian !== null && $indonesian !== '' ? ' class="survey-en"' : '') . '>' . $e($english) . '</span>'
        . ($indonesian !== null && $indonesian !== '' ? ' <span class="survey-id">' . $e($indonesian) . '</span>' : '');
};
$bar = function ($label, $count, $total) use ($e) {
    $percent = $total ? round($count * 100 / $total, 1) : 0;
    return '<div class="survey-bar"><span>' . $label . '</span><strong>' . (int) $count . ' (' . $e($percent) . '%)</strong>'
        . '<div class="progress"><div class="progress-bar progress-bar-info" style="width:' . $e($percent) . '%"></div></div></div>';
};
?>
<style>
.survey-kpi{padding:15px;margin-bottom:15px;border:1px solid #e4e6ea;border-radius:8px;min-height:110px}
.survey-kpi strong{display:block;font-size:25px}.survey-bar{margin:8px 0}.survey-bar strong{float:right}
.survey-bar .progress{height:8px;margin:6px 0}.survey-question{scroll-margin-top:15px}
.survey-comment{padding:10px;border-bottom:1px solid #eee;white-space:pre-wrap;overflow-wrap:anywhere}
.survey-filters{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:15px 0}
.survey-filters .form-control{width:auto}.survey-keyword{margin:3px;white-space:normal}
@media print{.survey-no-print,.navbar,.sidebar,.footer{display:none!important}.tab-content>.tab-pane{display:block!important;opacity:1!important}}
</style>
<div class="card">
  <div class="header">
    <h4 class="title"><?= $e($survey['title']); ?></h4>
    <p>
      <span class="label <?= $survey['is_active'] === 'Y' ? 'label-success' : 'label-default'; ?>"><?= $survey['is_active'] === 'Y' ? 'Active' : 'Inactive'; ?></span>
      <?= $e($tahun['tahun']); ?> &bull; <?= $e($survey['report_type']); ?> &bull;
      <?= $e($survey['start_date']); ?> &ndash; <?= $e($survey['end_date']); ?>
    </p>
    <div class="survey-no-print">
      <a class="btn btn-default btn-sm" href="<?= $e(base_url('stakeholder_survey')); ?>">Back</a>
      <a class="btn btn-info btn-sm" href="<?= $e($responses_url); ?>">Responses</a>
      <a class="btn btn-success btn-sm" href="<?= $e($export_url); ?>">Export Excel</a>
      <button type="button" class="btn btn-default btn-sm" onclick="window.print()">Print</button>
    </div>
    <form method="get" class="survey-filters survey-no-print">
      <label for="survey-grade">Grade</label>
      <select class="form-control input-sm" name="grade" id="survey-grade">
        <option value="">All grades</option>
        <?php $grades = array(); foreach ($dashboard['classes'] as $class) { if ($class['tingkat'] !== null && $class['tingkat'] !== '') $grades[(int) $class['tingkat']] = true; } ksort($grades); ?>
        <?php foreach ($grades as $grade => $unused): ?>
        <option value="<?= (int) $grade; ?>" <?= $filters['grade'] === $grade ? 'selected' : ''; ?>><?= $e($grade); ?></option>
        <?php endforeach; ?>
      </select>
      <label for="survey-class">Class</label>
      <select class="form-control input-sm" name="class_id" id="survey-class">
        <option value="">All classes</option>
        <?php foreach ($dashboard['classes'] as $class): ?>
        <option value="<?= (int) $class['id']; ?>" data-grade="<?= $e($class['tingkat']); ?>" <?= $filters['class_id'] === (int) $class['id'] ? 'selected' : ''; ?>><?= $e($class['tingkat'] . ' - ' . $class['nama']); ?></option>
        <?php endforeach; ?>
      </select>
      <button class="btn btn-info btn-sm" type="submit">Apply</button>
      <a class="btn btn-default btn-sm" href="<?= $e(base_url('stakeholder_survey/results/' . $survey_id)); ?>">Reset</a>
      <label for="survey-language">Language</label>
      <select id="survey-language" class="form-control input-sm">
        <option value="both">Bilingual</option><option value="en">English</option><option value="id">Indonesia</option>
      </select>
      <label for="survey-jump">Question</label>
      <select id="survey-jump" class="form-control input-sm">
        <option value="">Jump to question</option>
        <?php foreach ($dashboard['questions'] as $entry): ?>
        <option value="survey-question-<?= (int) $entry['question']['id']; ?>"><?= $e($entry['question']['question']); ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
  <div class="content">
    <div class="row">
      <div class="col-md-3 col-sm-6"><div class="survey-kpi">Completion<strong><?= $rate === null ? 'N/A' : $e($rate) . '%'; ?></strong><?= (int) $counts['completed']; ?> / <?= (int) $counts['total']; ?> students</div></div>
      <div class="col-md-3 col-sm-6"><div class="survey-kpi">Responses<strong><?= (int) $counts['completed']; ?> completed</strong><?= (int) $counts['draft']; ?> database drafts &bull; <?= (int) $counts['not_started']; ?> not started</div></div>
      <div class="col-md-3 col-sm-6"><div class="survey-kpi">Average rating<strong><?= $dashboard['rating_average'] === null ? 'N/A' : $e($dashboard['rating_average']); ?></strong>Across rating answers and matrix items</div></div>
      <div class="col-md-3 col-sm-6"><div class="survey-kpi">Comments and essays<strong><?= count($dashboard['comments']); ?></strong><?= count($dashboard['comments']) - $essay_count; ?> comments &bull; <?= $essay_count; ?> essays</div></div>
    </div>
    <p class="text-muted">Participation uses students enrolled in the survey academic year and eligible for at least one active question. Class filters use their latest enrollment for that year; browser-only drafts are not counted. Responses outside this roster are excluded.</p>
    <ul class="nav nav-tabs survey-no-print" role="tablist">
      <li class="active"><a href="#survey-questions" data-toggle="tab">Questions</a></li>
      <li><a href="#survey-comments" data-toggle="tab">Comment analysis</a></li>
      <li><a href="#survey-participation" data-toggle="tab">Participation</a></li>
    </ul>
    <div class="tab-content">
      <div id="survey-questions" class="tab-pane active">
        <?php if (!$dashboard['questions']): ?><p>No active questions.</p><?php endif; ?>
        <?php foreach ($dashboard['questions'] as $qid => $entry): $q = $entry['question']; $type = $q['question_type']; ?>
        <section class="panel panel-default survey-question" id="survey-question-<?= (int) $qid; ?>">
          <div class="panel-heading"><span class="label label-info"><?= $e($type === 'CHECKBOX' && $q['is_ranked'] === 'Y' ? 'RANKING' : $type); ?></span>
            <h4><?= $bilingual($q['question'], $q['question_indonesian']); ?></h4>
          </div>
          <div class="panel-body">
          <?php if ($type === 'RATING_MATRIX'): ?>
            <?php foreach ($entry['items'] as $item): $ratings = isset($entry['matrix'][(int) $item['id']]) ? $entry['matrix'][(int) $item['id']] : array(); ?>
              <h5><?= $bilingual($item['item_label'], $item['item_label_indonesian']); ?> (<?= count($ratings); ?>)</h5>
              <?php foreach ($entry['options'] as $index => $option): $n = count(array_filter($ratings, function ($rating) use ($index) { return $rating === $index + 1; })); ?>
                <?= $bar(($index + 1) . ' - ' . $bilingual($option['option_label'], $option['option_label_indonesian']), $n, count($ratings)); ?>
              <?php endforeach; ?>
            <?php endforeach; ?>
          <?php elseif (in_array($type, array('RATING', 'RADIO', 'CHECKBOX'), true)): ?>
            <?php $total_answers = count($entry['answers']); ?>
            <p><?= $total_answers; ?> answered</p>
            <?php foreach ($entry['options'] as $index => $option):
              $n = 0; $ranks = array();
              foreach ($entry['answers'] as $answer) {
                  $selected = $type === 'CHECKBOX' ? explode(',', $answer['answer']) : array((string) $answer['answer']);
                  $value = $type === 'RATING' ? (string) ($index + 1) : (string) $option['id'];
                  $rank = array_search($value, $selected, true);
                  if ($rank !== false) { $n++; $ranks[$rank + 1] = isset($ranks[$rank + 1]) ? $ranks[$rank + 1] + 1 : 1; }
              }
            ?>
              <?= $bar(($type === 'RATING' ? ($index + 1) . ' - ' : '') . $bilingual($option['option_label'], $option['option_label_indonesian']), $n, $total_answers); ?>
              <?php if ($type === 'CHECKBOX' && $q['is_ranked'] === 'Y'): ksort($ranks); ?>
              <small><?php foreach ($ranks as $rank => $number): ?>Rank <?= (int) $rank; ?>: <?= (int) $number; ?> &nbsp; <?php endforeach; ?></small>
              <?php endif; ?>
            <?php endforeach; ?>
          <?php endif; ?>
          <?php $has_comments = false; foreach ($dashboard['comments'] as $comment): if ($comment['question_id'] !== $qid) continue; $has_comments = true; ?>
            <div class="survey-comment"><?= $e($comment['text']); ?> <a href="<?= $e(base_url('stakeholder_survey/response_detail/' . $survey_id . '/' . (int) $comment['response_id'])); ?>">Response detail</a></div>
          <?php endforeach; ?>
          <?php if ($type === 'ESSAY' && !$has_comments): ?><p>No essays yet.</p><?php endif; ?>
          <?php
            $answer_ids = array_fill_keys(array_keys($entry['answers']), true);
            foreach ($entry['matrix'] as $ratings) foreach (array_keys($ratings) as $response_id) $answer_ids[$response_id] = true;
          ?>
          <?php if ($answer_ids): ?>
            <details><summary>Response details (<?= count($answer_ids); ?>)</summary>
            <ul><?php foreach ($answer_ids as $response_id => $unused): ?>
              <li><a href="<?= $e(base_url('stakeholder_survey/response_detail/' . $survey_id . '/' . (int) $response_id)); ?>"><?= $e($dashboard['completed'][$response_id]['nama']); ?></a></li>
            <?php endforeach; ?></ul></details>
          <?php endif; ?>
          </div>
        </section>
        <?php endforeach; ?>
      </div>
      <div id="survey-comments" class="tab-pane">
        <h4>Frequent words</h4>
        <?php foreach ($dashboard['keywords']['words'] as $word => $number): ?><button type="button" class="btn btn-default btn-xs survey-keyword" data-term="<?= $e($word); ?>"><?= $e($word); ?> (<?= (int) $number; ?>)</button><?php endforeach; ?>
        <h4>Frequent phrases</h4>
        <?php foreach ($dashboard['keywords']['phrases'] as $phrase => $number): ?><button type="button" class="btn btn-default btn-xs survey-keyword" data-term="<?= $e($phrase); ?>"><?= $e($phrase); ?> (<?= (int) $number; ?>)</button><?php endforeach; ?>
        <?php if (!$dashboard['comments']): ?><p>No comments or essays yet.</p><?php endif; ?>
        <div class="survey-filters survey-no-print">
          <label for="survey-comment-search">Word or phrase</label><input id="survey-comment-search" class="form-control input-sm" type="search">
          <label for="survey-comment-question">Question</label><select id="survey-comment-question" class="form-control input-sm"><option value="">All questions</option>
          <?php foreach ($dashboard['questions'] as $qid => $entry): ?><option value="<?= (int) $qid; ?>"><?= $e($entry['question']['question']); ?></option><?php endforeach; ?></select>
        </div>
        <table class="table table-striped" id="survey-comments-table"><thead><tr><th>Question</th><th>Comment / essay</th><th>Student</th><th>Response</th></tr></thead><tbody>
          <?php foreach ($dashboard['comments'] as $comment): $q = $dashboard['questions'][$comment['question_id']]['question']; ?>
          <tr data-question="<?= (int) $comment['question_id']; ?>"><td><?= $bilingual($q['question'], $q['question_indonesian']); ?></td><td><?= nl2br($e($comment['text'])); ?></td><td><?= $e($comment['student']['nama']); ?></td><td><a href="<?= $e(base_url('stakeholder_survey/response_detail/' . $survey_id . '/' . (int) $comment['response_id'])); ?>">Detail</a></td></tr>
          <?php endforeach; ?>
        </tbody></table>
      </div>
      <div id="survey-participation" class="tab-pane">
        <h4>Participation by class</h4>
        <div class="table-responsive"><table class="table table-striped"><thead><tr><th>Grade</th><th>Class</th><th>Students</th><th>Completed</th><th>Draft</th><th>Not started</th></tr></thead><tbody>
          <?php foreach ($dashboard['class_stats'] as $class): ?><tr><td><?= $e($class['tingkat']); ?></td><td><?= $e($class['kelas']); ?></td><td><?= (int) $class['total']; ?></td><td><?= (int) $class['completed']; ?></td><td><?= (int) $class['draft']; ?></td><td><?= (int) $class['not_started']; ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
        <h4>Students not completed</h4>
        <div class="table-responsive"><table class="table table-striped" id="survey-pending-table"><thead><tr><th>NIS</th><th>Student</th><th>Grade</th><th>Class</th><th>Status</th></tr></thead><tbody>
          <?php foreach ($dashboard['pending'] as $student): ?><tr><td><?= $e($student['nis']); ?></td><td><?= $e($student['nama']); ?></td><td><?= $e($student['tingkat']); ?></td><td><?= $e($student['kelas']); ?></td><td><?= $student['status'] === 'draft' ? 'Database draft' : 'Not started'; ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
      </div>
    </div>
  </div>
</div>
<script>
$(function () {
  var pending = $('#survey-pending-table').DataTable({pageLength: 10, language: {emptyTable: 'No pending students.'}});
  var comments = $('#survey-comments-table').DataTable({pageLength: 10, language: {emptyTable: 'No comments or essays.'}});
  $.fn.dataTable.ext.search.push(function (settings, data, index) {
    if (settings.nTable.id !== 'survey-comments-table') return true;
    var question = $('#survey-comment-question').val();
    return (!question || $(comments.row(index).node()).attr('data-question') === question);
  });
  $('#survey-comment-search').on('input', function () { comments.column(1).search(this.value, false, false).draw(); });
  $('#survey-comment-question').on('change', function () { comments.draw(); });
  $('.survey-keyword').on('click', function () { $('#survey-comment-search').val($(this).attr('data-term')).trigger('input'); });
  $('#survey-language').on('change', function () {
    $('.survey-en').toggle(this.value !== 'id');
    $('.survey-id').toggle(this.value !== 'en');
  });
  $('#survey-jump').on('change', function () {
    if (!this.value) return;
    $('a[href="#survey-questions"]').tab('show');
    document.getElementById(this.value).scrollIntoView();
  });
  $('#survey-grade').on('change', function () {
    var grade = this.value, selected = $('#survey-class');
    selected.find('option[data-grade]').each(function () { $(this).prop('disabled', grade !== '' && $(this).attr('data-grade') !== grade); });
    if (selected.find('option:selected').prop('disabled')) selected.val('');
  }).trigger('change');
});
</script>
