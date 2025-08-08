------------------ Step 1: --------------------------

CREATE TABLE `new_osdms_mbs_school_inspection` (
  `inspection_id` int(11) NOT NULL,
  `school_code_fk` int(11) NOT NULL,
  `frm_step` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1:Intial Frm, 2:Image Upload',
  `ptm` tinyint(4) NOT NULL,
  `smc` tinyint(4) NOT NULL,
  `shishu_sansad` tinyint(4) NOT NULL,
  `student_library` tinyint(4) NOT NULL,
  `medium_id` tinyint(4) NOT NULL,
  `class_id` tinyint(4) NOT NULL,
  `section_id` tinyint(4) NOT NULL,
  `subject_id` tinyint(4) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_config` (
  `id` int(11) NOT NULL,
  `project` enum('mparidarshan') NOT NULL,
  `module` enum('ptmsmc_master','ptmsmc_frequency','shishu_sansad_master','library_books','tlm_master','classroom_label','learning_outcome','teaching_work_pertimetable','reading_fluency') NOT NULL,
  `order_by` tinyint(4) NOT NULL DEFAULT 0,
  `data` varchar(255) NOT NULL,
  `deleted_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_school_inspection_class` (
  `id` int(11) NOT NULL,
  `inspection_id` int(11) NOT NULL,
  `medium_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `language_id` int(11) NOT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `multiple_class` tinyint(1) NOT NULL DEFAULT 0,
  `teacher_teaching` tinyint(4) NOT NULL,
  `create_lesson_plan` tinyint(1) NOT NULL DEFAULT 0,
  `tlm_appropriately` tinyint(4) NOT NULL DEFAULT 0,
  `time_table` tinyint(1) DEFAULT 0,
  `classroom_labels` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


------------------ Step 2: --------------------------

CREATE TABLE `new_osdms_mbs_school_inspection_details` (
  `id` int(11) NOT NULL,
  `inspection_id` int(11) NOT NULL,
  `ptm_frequency` tinyint(4) DEFAULT NULL,
  `smc_frequency` tinyint(4) DEFAULT NULL,
  `other_subject` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_school_inspection_image` (
  `id` int(11) NOT NULL,
  `img01` varchar(255) DEFAULT NULL,
  `img02` varchar(255) DEFAULT NULL,
  `created_at` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_school_inspection_image_map` (
  `id` int(11) NOT NULL,
  `inspection_id` int(11) NOT NULL,
  `image_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_school_inspection_module` (
  `id` tinyint(4) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `details` text NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

------------------ Step 3: --------------------------

CREATE TABLE `new_osdms_mbs_school_inspection_module_option` (
  `id` tinyint(11) NOT NULL,
  `module_id` tinyint(4) NOT NULL,
  `multiple` tinyint(1) NOT NULL DEFAULT 0,
  `details` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_school_inspection_module_option_selected` (
  `id` int(11) NOT NULL,
  `option_id` tinyint(4) NOT NULL,
  `inspection_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_school_inspection_others` (
  `id` int(11) NOT NULL,
  `inspection_id` int(11) NOT NULL,
  `msg_type` enum('absent_other_reason','other_subject') NOT NULL,
  `msg` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_school_inspection_reading_fluency` (
  `id` int(11) NOT NULL,
  `inspection_id` int(11) NOT NULL,
  `type` enum('reading_words','reading_number') NOT NULL,
  `boys_marks` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `new_osdms_mbs_school_inspection_student_teacher` (
  `id` int(11) NOT NULL,
  `inspection_id` int(11) NOT NULL,
  `type` enum('student_enrolled','student_cwsn','student_present','student_absent_last15day','teacher_listed','teacher_present') NOT NULL,
  `boys_cnt` tinyint(4) NOT NULL DEFAULT 0,
  `girl_cnt` tinyint(4) NOT NULL DEFAULT 0,
  `transgender_cnt` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;





------------------ Step 4: --------------------------

ALTER TABLE `new_osdms_mbs_config`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `new_osdms_mbs_school_inspection`
  ADD PRIMARY KEY (`inspection_id`);

ALTER TABLE `new_osdms_mbs_school_inspection_class`
  ADD KEY `class_inspection_id` (`inspection_id`);

ALTER TABLE `new_osdms_mbs_school_inspection_details`
  ADD KEY `details_inspection_id` (`inspection_id`);

ALTER TABLE `new_osdms_mbs_school_inspection_image`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `new_osdms_mbs_school_inspection_image_map`
  ADD KEY `image_inspection_id` (`inspection_id`),
  ADD KEY `image_id` (`image_id`);

ALTER TABLE `new_osdms_mbs_school_inspection_module`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `new_osdms_mbs_school_inspection_module_option`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module_id` (`module_id`);


ALTER TABLE `new_osdms_mbs_school_inspection_module_option_selected`
  ADD PRIMARY KEY (`id`),
  ADD KEY `option_id` (`option_id`),
  ADD KEY `option_inspection_id` (`inspection_id`);

ALTER TABLE `new_osdms_mbs_school_inspection_others`
  ADD KEY `inspection_id_other` (`inspection_id`);

ALTER TABLE `new_osdms_mbs_school_inspection_reading_fluency`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reading_fluency_inspection_id` (`inspection_id`);

ALTER TABLE `new_osdms_mbs_school_inspection_student_teacher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inspection_id` (`inspection_id`);

ALTER TABLE `new_osdms_mbs_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `new_osdms_mbs_school_inspection`
  MODIFY `inspection_id` int(11) NOT NULL AUTO_INCREMENT;




------------------- Step 5: --------------------------


ALTER TABLE `new_osdms_mbs_school_inspection_image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `new_osdms_mbs_school_inspection_module`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT;

ALTER TABLE `new_osdms_mbs_school_inspection_module_option`
  MODIFY `id` tinyint(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `new_osdms_mbs_school_inspection_module_option_selected`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `new_osdms_mbs_school_inspection_reading_fluency`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `new_osdms_mbs_school_inspection_student_teacher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `new_osdms_mbs_school_inspection_class`
  ADD CONSTRAINT `class_inspection_id` FOREIGN KEY (`inspection_id`) REFERENCES `new_osdms_mbs_school_inspection` (`inspection_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE `new_osdms_mbs_school_inspection_details`
  ADD CONSTRAINT `details_inspection_id` FOREIGN KEY (`inspection_id`) REFERENCES `new_osdms_mbs_school_inspection` (`inspection_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE `new_osdms_mbs_school_inspection_image_map`
  ADD CONSTRAINT `image_id` FOREIGN KEY (`image_id`) REFERENCES `new_osdms_mbs_school_inspection_image` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `image_inspection_id` FOREIGN KEY (`inspection_id`) REFERENCES `new_osdms_mbs_school_inspection` (`inspection_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE `new_osdms_mbs_school_inspection_module_option`
  ADD CONSTRAINT `module_id` FOREIGN KEY (`module_id`) REFERENCES `new_osdms_mbs_school_inspection_module` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE `new_osdms_mbs_school_inspection_module_option_selected`
  ADD CONSTRAINT `option_id` FOREIGN KEY (`option_id`) REFERENCES `new_osdms_mbs_school_inspection_module_option` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `option_inspection_id` FOREIGN KEY (`inspection_id`) REFERENCES `new_osdms_mbs_school_inspection` (`inspection_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE `new_osdms_mbs_school_inspection_others`
  ADD CONSTRAINT `inspection_id_other` FOREIGN KEY (`inspection_id`) REFERENCES `new_osdms_mbs_school_inspection` (`inspection_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE `new_osdms_mbs_school_inspection_reading_fluency`
  ADD CONSTRAINT `reading_fluency_inspection_id` FOREIGN KEY (`inspection_id`) REFERENCES `new_osdms_mbs_school_inspection` (`inspection_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE `new_osdms_mbs_school_inspection_student_teacher`
  ADD CONSTRAINT `inspection_id` FOREIGN KEY (`inspection_id`) REFERENCES `new_osdms_mbs_school_inspection` (`inspection_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;


-----------------------------------------------------------------------------------------

-- AUTO_INCREMENT replacements
ALTER TABLE new_osdms_mbs_school_inspection_image
  ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY;

ALTER TABLE new_osdms_mbs_school_inspection_module
  ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY;

ALTER TABLE new_osdms_mbs_school_inspection_module_option
  ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY;

ALTER TABLE new_osdms_mbs_school_inspection_module_option_selected
  ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY;

ALTER TABLE new_osdms_mbs_school_inspection_reading_fluency
  ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY;

ALTER TABLE new_osdms_mbs_school_inspection_student_teacher
  ALTER COLUMN id ADD GENERATED BY DEFAULT AS IDENTITY;

-- Foreign keys
ALTER TABLE new_osdms_mbs_school_inspection_class
  ADD CONSTRAINT class_inspection_id
  FOREIGN KEY (inspection_id)
  REFERENCES new_osdms_mbs_school_inspection (inspection_id)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE new_osdms_mbs_school_inspection_details
  ADD CONSTRAINT details_inspection_id
  FOREIGN KEY (inspection_id)
  REFERENCES new_osdms_mbs_school_inspection (inspection_id)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE new_osdms_mbs_school_inspection_image_map
  ADD CONSTRAINT image_id
  FOREIGN KEY (image_id)
  REFERENCES new_osdms_mbs_school_inspection_image (id)
  ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT image_inspection_id
  FOREIGN KEY (inspection_id)
  REFERENCES new_osdms_mbs_school_inspection (inspection_id)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE new_osdms_mbs_school_inspection_module_option
  ADD CONSTRAINT module_id
  FOREIGN KEY (module_id)
  REFERENCES new_osdms_mbs_school_inspection_module (id)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE new_osdms_mbs_school_inspection_module_option_selected
  ADD CONSTRAINT option_id
  FOREIGN KEY (option_id)
  REFERENCES new_osdms_mbs_school_inspection_module_option (id)
  ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT option_inspection_id
  FOREIGN KEY (inspection_id)
  REFERENCES new_osdms_mbs_school_inspection (inspection_id)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE new_osdms_mbs_school_inspection_others
  ADD CONSTRAINT inspection_id_other
  FOREIGN KEY (inspection_id)
  REFERENCES new_osdms_mbs_school_inspection (inspection_id)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE new_osdms_mbs_school_inspection_reading_fluency
  ADD CONSTRAINT reading_fluency_inspection_id
  FOREIGN KEY (inspection_id)
  REFERENCES new_osdms_mbs_school_inspection (inspection_id)
  ON DELETE NO ACTION ON UPDATE NO ACTION;

ALTER TABLE new_osdms_mbs_school_inspection_student_teacher
  ADD CONSTRAINT inspection_id
  FOREIGN KEY (inspection_id)
  REFERENCES new_osdms_mbs_school_inspection (inspection_id)
  ON DELETE NO ACTION ON UPDATE NO ACTION;




