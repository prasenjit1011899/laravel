-- ENUM types
CREATE TYPE project_enum AS ENUM ('mparidarshan');

CREATE TYPE module_enum AS ENUM (
  'ptmsmc_master',
  'ptmsmc_frequency',
  'shishu_sansad_master',
  'library_books',
  'tlm_master',
  'classroom_label',
  'learning_outcome',
  'teaching_work_pertimetable',
  'reading_fluency'
);





-- Table: new_osdms_mbs_school_inspection
CREATE TABLE new_osdms_mbs_school_inspection (
  inspection_id INTEGER NOT NULL,
  school_code_fk INTEGER NOT NULL,
  frm_step SMALLINT NOT NULL DEFAULT 1, -- 1: Initial Frm, 2: Image Upload
  ptm SMALLINT NOT NULL,
  smc SMALLINT NOT NULL,
  shishu_sansad SMALLINT NOT NULL,
  student_library SMALLINT NOT NULL,
  medium_id SMALLINT NOT NULL,
  class_id SMALLINT NOT NULL,
  section_id SMALLINT NOT NULL,
  subject_id SMALLINT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Trigger for updated_at
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
  NEW.updated_at = CURRENT_TIMESTAMP;
  RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_update_school_inspection
BEFORE UPDATE ON new_osdms_mbs_school_inspection
FOR EACH ROW
EXECUTE FUNCTION update_updated_at_column();

-- Table: new_osdms_mbs_config
CREATE TABLE new_osdms_mbs_config (
  id INTEGER NOT NULL,
  project project_enum NOT NULL,
  module module_enum NOT NULL,
  order_by SMALLINT NOT NULL DEFAULT 0,
  data VARCHAR(255) NOT NULL,
  deleted_at TIMESTAMP DEFAULT NULL
);

-- Trigger for deleted_at
CREATE TRIGGER trg_update_config_deleted_at
BEFORE UPDATE ON new_osdms_mbs_config
FOR EACH ROW
WHEN (OLD.deleted_at IS DISTINCT FROM NEW.deleted_at)
EXECUTE FUNCTION update_updated_at_column();

-- Table: new_osdms_mbs_school_inspection_class
CREATE TABLE new_osdms_mbs_school_inspection_class (
  id INTEGER NOT NULL,
  inspection_id INTEGER NOT NULL,
  medium_id INTEGER NOT NULL,
  class_id INTEGER NOT NULL,
  section_id INTEGER NOT NULL,
  language_id INTEGER NOT NULL,
  subject_id INTEGER DEFAULT NULL,
  multiple_class SMALLINT NOT NULL DEFAULT 0,
  teacher_teaching SMALLINT NOT NULL,
  create_lesson_plan SMALLINT NOT NULL DEFAULT 0,
  tlm_appropriately SMALLINT NOT NULL DEFAULT 0,
  time_table SMALLINT DEFAULT 0,
  classroom_labels SMALLINT NOT NULL
);

-------------------------------------------
-- Table: new_osdms_mbs_school_inspection_details
CREATE TABLE new_osdms_mbs_school_inspection_details (
  id INTEGER NOT NULL,
  inspection_id INTEGER NOT NULL,
  ptm_frequency SMALLINT DEFAULT NULL,
  smc_frequency SMALLINT DEFAULT NULL,
  other_subject VARCHAR(255) DEFAULT NULL
);

-- Table: new_osdms_mbs_school_inspection_image
CREATE TABLE new_osdms_mbs_school_inspection_image (
  id INTEGER NOT NULL,
  img01 VARCHAR(255) DEFAULT NULL,
  img02 VARCHAR(255) DEFAULT NULL,
  created_at INTEGER NOT NULL
);

-- Table: new_osdms_mbs_school_inspection_image_map
CREATE TABLE new_osdms_mbs_school_inspection_image_map (
  id INTEGER NOT NULL,
  inspection_id INTEGER NOT NULL,
  image_id INTEGER NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);


----- HERE ----
-- Table: new_osdms_mbs_school_inspection_module

CREATE TABLE IF NOT EXISTS new_osdms_mbs_school_inspection_module (
    id SMALLINT NOT NULL,
    project project_enum NOT NULL DEFAULT 'mparidarshan',
    module module_enum DEFAULT NULL,
    order_by SMALLINT NOT NULL DEFAULT 99,
    data VARCHAR(255) DEFAULT NULL,
    title VARCHAR(255) DEFAULT NULL,
    details TEXT NOT NULL,
    description TEXT DEFAULT NULL    
);

-----------------------------------------------------------------------
-- ENUM types
CREATE TYPE msg_type_enum AS ENUM (
  'absent_other_reason',
  'other_subject'
);

CREATE TYPE reading_fluency_type_enum AS ENUM (
  'reading_words',
  'reading_number'
);

CREATE TYPE student_teacher_type_enum AS ENUM (
  'student_enrolled',
  'student_cwsn',
  'student_present',
  'student_absent_last15day',
  'teacher_listed',
  'teacher_present'
);

-- Table: new_osdms_mbs_school_inspection_module_option
CREATE TABLE new_osdms_mbs_school_inspection_module_option (
  id SMALLINT NOT NULL,
  module_id SMALLINT NOT NULL,
  multiple SMALLINT NOT NULL DEFAULT 0,
  details TEXT NOT NULL
);

-- Table: new_osdms_mbs_school_inspection_module_option_selected
CREATE TABLE new_osdms_mbs_school_inspection_module_option_selected (
  id INTEGER NOT NULL,
  option_id SMALLINT NOT NULL,
  inspection_id INTEGER NOT NULL
);

-- Table: new_osdms_mbs_school_inspection_others
CREATE TABLE new_osdms_mbs_school_inspection_others (
  id INTEGER NOT NULL,
  inspection_id INTEGER NOT NULL,
  msg_type msg_type_enum NOT NULL,
  msg INTEGER NOT NULL
);

-- Table: new_osdms_mbs_school_inspection_reading_fluency
CREATE TABLE new_osdms_mbs_school_inspection_reading_fluency (
  id INTEGER NOT NULL,
  inspection_id INTEGER NOT NULL,
  type reading_fluency_type_enum NOT NULL,
  boys_marks SMALLINT NOT NULL
);

-- Table: new_osdms_mbs_school_inspection_student_teacher
CREATE TABLE new_osdms_mbs_school_inspection_student_teacher (
  id INTEGER NOT NULL,
  inspection_id INTEGER NOT NULL,
  type student_teacher_type_enum NOT NULL,
  boys_cnt SMALLINT NOT NULL DEFAULT 0,
  girl_cnt SMALLINT NOT NULL DEFAULT 0,
  transgender_cnt SMALLINT NOT NULL DEFAULT 0
);
------------------------------------------------------------------


-- Primary keys
ALTER TABLE new_osdms_mbs_config
  ADD PRIMARY KEY (id);

ALTER TABLE new_osdms_mbs_school_inspection
  ADD PRIMARY KEY (inspection_id);

ALTER TABLE new_osdms_mbs_school_inspection_image
  ADD PRIMARY KEY (id);

ALTER TABLE new_osdms_mbs_school_inspection_module
  ADD PRIMARY KEY (id);

ALTER TABLE new_osdms_mbs_school_inspection_module_option
  ADD PRIMARY KEY (id);

ALTER TABLE new_osdms_mbs_school_inspection_module_option_selected
  ADD PRIMARY KEY (id);

ALTER TABLE new_osdms_mbs_school_inspection_reading_fluency
  ADD PRIMARY KEY (id);

ALTER TABLE new_osdms_mbs_school_inspection_student_teacher
  ADD PRIMARY KEY (id);

-- Indexes (PostgreSQL uses CREATE INDEX instead of ADD KEY)
CREATE INDEX idx_class_inspection_id 
  ON new_osdms_mbs_school_inspection_class (inspection_id);

CREATE INDEX idx_details_inspection_id 
  ON new_osdms_mbs_school_inspection_details (inspection_id);

CREATE INDEX idx_image_inspection_id 
  ON new_osdms_mbs_school_inspection_image_map (inspection_id);

CREATE INDEX idx_image_id 
  ON new_osdms_mbs_school_inspection_image_map (image_id);

CREATE INDEX idx_module_id 
  ON new_osdms_mbs_school_inspection_module_option (module_id);

CREATE INDEX idx_option_id 
  ON new_osdms_mbs_school_inspection_module_option_selected (option_id);

CREATE INDEX idx_option_inspection_id 
  ON new_osdms_mbs_school_inspection_module_option_selected (inspection_id);

CREATE INDEX idx_inspection_id_other 
  ON new_osdms_mbs_school_inspection_others (inspection_id);

CREATE INDEX idx_reading_fluency_inspection_id 
  ON new_osdms_mbs_school_inspection_reading_fluency (inspection_id);

CREATE INDEX idx_student_teacher_inspection_id 
  ON new_osdms_mbs_school_inspection_student_teacher (inspection_id);

-- Identity columns instead of AUTO_INCREMENT
ALTER TABLE new_osdms_mbs_config
  ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY;

ALTER TABLE new_osdms_mbs_school_inspection
  ALTER COLUMN inspection_id ADD GENERATED BY DEFAULT AS IDENTITY;

----------------------------------------------------------------------------
