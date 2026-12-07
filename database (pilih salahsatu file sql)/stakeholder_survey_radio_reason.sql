-- Apply after stakeholder_survey.sql.
-- Adds optional follow-up essays to RADIO questions without changing existing answers.

SET @stakeholder_survey_comment_required_ddl = IF(
  (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'stakeholder_survey_questions'
      AND COLUMN_NAME = 'comment_required'
  ) = 0,
  'ALTER TABLE stakeholder_survey_questions ADD COLUMN comment_required ENUM(''Y'',''N'') NOT NULL DEFAULT ''N''',
  'SELECT 1'
);
PREPARE stakeholder_survey_comment_required_stmt FROM @stakeholder_survey_comment_required_ddl;
EXECUTE stakeholder_survey_comment_required_stmt;
DEALLOCATE PREPARE stakeholder_survey_comment_required_stmt;

SET @stakeholder_survey_comment_answer_ddl = IF(
  (
    SELECT COUNT(*)
    FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'stakeholder_survey_answers'
      AND COLUMN_NAME = 'comment_answer'
  ) = 0,
  'ALTER TABLE stakeholder_survey_answers ADD COLUMN comment_answer TEXT NULL',
  'SELECT 1'
);
PREPARE stakeholder_survey_comment_answer_stmt FROM @stakeholder_survey_comment_answer_ddl;
EXECUTE stakeholder_survey_comment_answer_stmt;
DEALLOCATE PREPARE stakeholder_survey_comment_answer_stmt;
