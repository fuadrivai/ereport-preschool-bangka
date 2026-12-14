<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_survey_gate
{
    public function check($student_id, $tahun_code, $report_type)
    {
        $ci =& get_instance();
        $prefix = $ci->config->item('session_name_prefix');

        if ($ci->session->userdata($prefix . 'valid') !== true) {
            redirect('login');
            return;
        }

        if ($ci->session->userdata($prefix . 'level') !== 'siswa') {
            return;
        }

        if (!ctype_digit((string) $student_id) || (int) $student_id !== (int) $ci->session->userdata($prefix . 'konid')) {
            show_error('You do not have access to this student report.', 403);
            return;
        }
        if (!ctype_digit((string) $tahun_code)) {
            show_404();
            return;
        }

        if (!$ci->db->table_exists('stakeholder_surveys')) {
            return;
        }

        $tahun = $ci->db->where('tahun', $tahun_code)->get('tahun')->row_array();
        if (!$tahun) {
            show_404();
            return;
        }

        $ci->load->model('stakeholder_survey/Stakeholder_survey_model', 'survey');
        $survey = $ci->survey->get_survey((int) $tahun['id'], $report_type, false);
        if (!$survey || !$ci->survey->is_open($survey)) {
            return;
        }

        $class_id = $ci->survey->get_student_class_id($student_id, $tahun_code);
        if (!$ci->survey->get_applicable_questions($survey['id'], $class_id)) {
            return;
        }
        if (
            $ci->survey->is_completed($survey['id'], $student_id)
            && !$ci->survey->has_unanswered_questions($survey['id'], $student_id, $class_id)
        ) {
            return;
        }

        $route = $report_type === 'MIDTERM' ? 'cetak_raport_pts/cetak_preschool/' : 'cetak_raport/cetak/';
        $route .= (int) $student_id . '/' . $tahun_code;
        $ci->session->set_userdata('stakeholder_survey_redirect', $route);
        $ci->session->set_userdata('report_survey_context', array(
            'survey_id' => (int) $survey['id'],
            'student_id' => (int) $student_id,
            'route' => $route
        ));
        redirect('stakeholder_survey/form/' . (int) $survey['id'] . '/' . $report_type . '/' . (int) $student_id);
    }
}
