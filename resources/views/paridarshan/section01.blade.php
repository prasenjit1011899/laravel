
<!DOCTYPE html>
<html>
<head>
    <title>mParidarshan</title>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <meta name="theme-color" content="#3335cf">
    <style>
        @-ms-viewport { width: 100vw ; zoom: 100% ; }  @viewport { width: 100vw ; zoom: 100% ; }
        @-ms-viewport { user-zoom: fixed ; }           @viewport { user-zoom: fixed ; }
    </style>
 
    <link href="http://10.5.48.193/eportal_server/assets/m_paridarshan/css/custom.css" rel="stylesheet" type="text/css">
    <link href="http://10.5.48.193/eportal_server/assets/m_paridarshan/css/montserrat.css" rel="stylesheet" type="text/css">
    <link href="http://10.5.48.193/eportal_server/assets/m_paridarshan/css/line-awesome.css" rel="stylesheet" type="text/css">
    <link href="http://10.5.48.193/eportal_server/assets/m_paridarshan/css/ionicons.css" rel="stylesheet" type="text/css">
    <link href="http://10.5.48.193/eportal_server/assets/m_paridarshan/css/nav.css" rel="stylesheet" type="text/css">
    <link href="http://10.5.48.193/eportal_server/assets/m_paridarshan/css/datatables.css" rel="stylesheet">
    <script src="http://10.5.48.193/eportal_server/assets/m_paridarshan/js/jquery-1.7.2.js"></script>
 
    <script src="http://10.5.48.193/eportal_server/assets/m_paridarshan/js/select2.full.min.js"></script>
    <style type="text/css">
        .error{
            color: red;
        }
        #divShowHide_other_challenges_dlts {display: none;}
    </style>
</head>

<body>

<div class="inner_screen_two">
    <div class="inner_header">
        <div class="width50"> 
        <span class="back"><a href="http://10.5.48.193/eportal_server/M_paridarshan/school_inspection"><i class="las la-arrow-left"></i></a></span>
        </div>

        <div class="width50">
        <button class="js-menu-show header__menu-toggle"><i class="las la-bars"></i></button>
        </div>
        <aside class="js-side-nav side-nav">
    <nav class="js-side-nav__container side-nav__container">
    
       <button class="js-menu-hide side-nav__hide material-icons"></button>
      <header class="side-nav__header">
        <a href="#"><img src="http://10.5.48.193/eportal_server/assets/m_paridarshan/images/bb-logo-small.png"></a>
        <div class="side-nav__header__title">mParidarshan</div>
      </header>
      
    <ul class="side-nav__content accordion">
                <li><span class="user"><i class="las la-user icon-user"></i></span>SANJIB SASMAL</li>
        <li><a onclick="" href="http://10.5.48.193/eportal_server/M_paridarshan/dashboard"><i class="las la-chalkboard"></i> Dashboard</a></li>
        <li><a onclick="" href="http://10.5.48.193/eportal_server/M_paridarshan/profile_info"><i class="las la-user-check"></i> Profile</a></li>
        <li><a onclick="" href="javascript:void(0);"><i class="las la-file-alt"></i> User Manual</a></li>
        <li><a onclick="" href="http://10.5.48.193/eportal_server/M_paridarshan/logout"><i class="las la-sign-out-alt"></i> Log Out</a></li>
        </ul>                     
      <div class="side-nav-bottom">
        <ul>
            <li>Version 2.0</li>
        </ul>
      </div>
    </nav>
</aside>        <div class="clearfix"></div>
    </div>
    
    <div class="container mtop30">
        <h2 style="margin-bottom: -15px;">SECTION 1 : General Information</h2>
    </div>
    
    <div class="bottom_link">
        <div class="container">
                                    <div class="width100"> 
                <form action="http://10.5.48.193/eportal_server/M_paridarshan/school_inspection_general_information" name="infrastructure_and_library" class="form-horizontal" id="infrastructure_and_library" autocomplete="off" enctype="multipart/form-data" onsubmit="return submitValidation();" method="post" accept-charset="utf-8">
<input type="hidden" name="csrf_test_name" value="6d9af094ba5c5253b8c77156f9baf3c1" />                                                                                                   
                    <div class="form-container">
                        <div class="width100 toggle-container">
                            <label>District Name</label>
                            <div class="toggle-field">
                                                                <input type="text" name="district" id="district" class="signup-input" value="NORTH TWENTY FOUR PARGANAS" placeholder = "DISTRICT" readonly = "readonly" />
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <label>Name of the Block</label>
                            <div class="toggle-field">
                                                                <input type="text" name="block" id="block" class="signup-input" value="AMDANGA" placeholder = "BLOCK/MUNC/CORP" readonly = "readonly" />
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <label>Name of the Circle</label>
                            <div class="toggle-field">
                                                                <input type="text" name="circle" id="circle" class="signup-input" value="AMDANGA" placeholder = "CIRCLE" readonly = "readonly" />
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <label>School Level</label>
                            <div class="toggle-field">
                                                                <input type="text" name="school_type" id="school_type" class="signup-input" value="Integrated" placeholder = "SCHOOL TYPE" readonly = "readonly" />
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <label>School Name</label>
                            <div class="toggle-field">
                                                                <input type="text" name="school_name" id="school_name" class="signup-input" value="ADHATA HIGH SCHOOL(H.S)" placeholder = "SCHOOL" readonly = "readonly" />
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <label>U-DISE code of the school</label>
                            <div class="toggle-field">
                                                                <input type="text" name="schcd" id="schcd" class="signup-input" value="19110100704" placeholder = "U-DISE CODE" readonly = "readonly" />
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <div class="radio-btn"> 
                                <ul>
                                    <label>Is it a co-ed school?</label>
                                    <li>
                                        <span class="txt-green">Yes</span>                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="width100 toggle-container">
                            <label>Type Of school : <strong>CO-EDUCATIONAL </strong></label>
                        </div>

                        <div class="width100 toggle-container">
                            <label>Total number of students enrolled in the school</label>
                            <div class="toggle-field">
                                <label>Boys : <strong>207</strong></label>
                                <label>Girls : <strong>150</strong></label>
                                <label>Transgender : <strong>4</strong></label>
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <label>Enrolment of students with disabilities (CWSN) in the school</label>
                            <div class="toggle-field">
                                <label>Boys : <strong>19</strong></label>
                                <label>Girls : <strong>8</strong></label>
                                <label>Transgender : <strong>2</strong></label>
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <label>Students present on the day of the visit (or on the previous day if same day’s record is not available)</label>
                            <span class="error dblock"></span>
                            <p>Boys <span class="error">*</span></p>
                            <div class="toggle-field">
                                                                <input type="text" name="stu_present_b" id="stu_present_b" class="signup-input" value="" placeholder = "BOYS" maxlength = "4" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error" id="enroll_stu_present_b"></span>
                                                        <p>Girls <span class="error">*</span></p>
                            <div class="toggle-field">
                                                                <input type="text" name="stu_present_g" id="stu_present_g" class="signup-input" value="" placeholder = "GIRLS" maxlength = "4" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error" id="enroll_stu_present_g"></span>
                                                        <p>Transgender <span class="error">*</span></p>
                            <div class="toggle-field">
                                                                <input type="text" name="stu_present_t" id="stu_present_t" class="signup-input" value="" placeholder = "TRANSGENDER" maxlength = "4" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error" id="enroll_stu_present_t"></span>
                                                    </div>

                        <div class="width100 toggle-container">
                            <label>No. of students who have not attended school in last 15 days ( consolidated data of full school)</label>
                            <p>Boys</p>
                            <div class="toggle-field">
                                                                <input type="text" name="stu_not_present_b" id="stu_not_present_b" class="signup-input" value="" placeholder = "BOYS" maxlength = "4" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error"></span>
                                                        <p>Girls</p>
                            <div class="toggle-field">
                                                                <input type="text" name="stu_not_present_g" id="stu_not_present_g" class="signup-input" value="" placeholder = "GIRLS" maxlength = "4" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error"></span>
                                                        <p>Transgender</p>
                            <div class="toggle-field">
                                                                <input type="text" name="stu_not_present_t" id="stu_not_present_t" class="signup-input" value="" placeholder = "TRANSGENDER" maxlength = "4" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error"></span>
                                                    </div>

                        <div class="width100 toggle-container">
                            <label>Reasons for students not attending school for the last 15 days</label>
                            <span class="error dblock"></span>
                            <span class="error dblock" id="reasons_for_students_not_attending_school_error"></span>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="helping_household_chores" value="2" />
                                <input type="checkbox" name="helping_household_chores" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Helping in household chores</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            
                            <label class="checkdiv">
                                                                <input type="hidden" name="looking_aft_younger_siblings" value="2" />
                                <input type="checkbox" name="looking_aft_younger_siblings" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Looking after younger siblings</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="helping_household_business" value="2" />
                                <input type="checkbox" name="helping_household_business" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Helping in household business</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="engaged_labour" value="2" />
                                <input type="checkbox" name="engaged_labour" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Engaged in labour</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="ill_health" value="2" />
                                <input type="checkbox" name="ill_health" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Ill health (fever, stomach ache, diarrhea etc)</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="distance_of_school_from_home" value="2" />
                                <input type="checkbox" name="distance_of_school_from_home" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Distance of school from home</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="stopped_from_going_to_school" value="2" />
                                <input type="checkbox" name="stopped_from_going_to_school" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Stopped from going to school</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="participation_in_festivals" value="2" />
                                <input type="checkbox" name="participation_in_festivals" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Participation in local fairs/festivals</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            
                            <label class="checkdiv">
                                                                <input type="hidden" name="seasonal_migration" value="2" />
                                <input type="checkbox" name="seasonal_migration" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Seasonal migration</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="harvesting_crops" value="2" />
                                <input type="checkbox" name="harvesting_crops" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Harvesting crops</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="illness_of_parents" value="2" />
                                <input type="checkbox" name="illness_of_parents" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Illness of parents/family members</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="visiting_relatives" value="2" />
                                <input type="checkbox" name="visiting_relatives" value="1" onclick="uncheckReasonsForStudentsNotAttendingNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Visiting relatives/family functions</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="any_other_reason" id="any_other_reason_hidden" value="2"/>
                                <input type="checkbox" name="any_other_reason" id="any_other_reason" value="1"   onclick="any_other_reason_div_show_hide(this.value),uncheckReasonsForStudentsNotAttendingNA();" />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Any other reason</label>
                            </label>
                        </div>
                        <div id="divShowHide_reason_details">
                            <div class="width100 select-container">
                                <label>Any other reason Details</label>
                                <div class="custom-select">
                                                                       <input type="text" name="other_reason_details" id="other_reason_details" class="signup-input" value=" " placeholder ="Any other reason" />
                                </div>
                                <span class="error err_other_reason_details"></span>
                            </div>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="stu_not_attending_reasons_na" id="stu_not_attending_reasons_na" value="2"/>
                                <input type="checkbox" name="stu_not_attending_reasons_na" id="stu_not_attending_reasons_na" value="1" onclick="uncheckAllReasonsForStudentsNotAttending();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">NA</label>
                            </label>
                        </div>

                        

                        <div class="width100 toggle-container">
                            <label>Number of all in-position teachers in the school (including HoI, AT, Para Teachers and others)</label>
                            <div class="toggle-field">
                                <label>Men : <strong>25</strong></label>
                                <label>Women : <strong>7</strong></label>
                                <label>Transgender : <strong>0</strong></label>
                            </div>
                        </div>

                        <div class="width100 toggle-container">
                            <label>Teachers (including HoI, AT, Para Teachers and others) present on the day of the visit (or on the previous day if same day’s record is not available)</label>
                            <p>Men <span class="error">*</span></p>
                            <div class="toggle-field">
                                                                <input type="text" name="tch_present_m" id="tch_present_m" class="signup-input" value="" placeholder = "MEN" maxlength = "3" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error" id="enroll_tch_present_m"></span>
                                                        <p>Women <span class="error">*</span></p>
                            <div class="toggle-field">
                                                                <input type="text" name="tch_present_f" id="tch_present_f" class="signup-input" value="" placeholder = "WOMEN" maxlength = "3" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error" id="enroll_tch_present_f"></span>
                                                        <p>Transgender <span class="error">*</span></p>
                            <div class="toggle-field">
                                                                <input type="text" name="tch_present_t" id="tch_present_t" class="signup-input" value="" placeholder = "TRANSGENDER" maxlength = "3" onkeypress="return isNumberKey(event);"/>
                            </div>
                            <span class="error" id="enroll_tch_present_t"></span>
                                                    </div>
                        <!-- ================================================================================= -->
                        <div class="width100 select-container">
                            <label>Does the school have a regular PTM</label>
                            <div class="custom-select">
                               <select name="school_functional_ptm_fk" class="form-control" id="school_functional_ptm_fk" onchange="funSchoolFunctionalPTM(this.value);">
<option value="" selected="selected">-Please Select-</option>
<option value="1">Yes, minutes of the meeting are available</option>
<option value="2">Yes, but minutes of the meeting are not available</option>
<option value="3">No</option>
</select>
                            </div>
                            <span class="error"></span>

                            <div class="mtop20" id="schoolFunctionalPTMMeetingFrequency" style="display:none;">
                                <label>If yes, what is the frequency of the PTM <span class="error">*</span></label>
                                <div class="custom-select">
                                   <select name="ptm_meeting_frequency_fk" class="form-control" id="ptm_meeting_frequency_fk">
<option value="" selected="selected">-Please Select-</option>
<option value="1">Once a month</option>
<option value="2">Once every two months</option>
<option value="4">Once in six months</option>
<option value="5">Annually</option>
<option value="6">Any other</option>
</select>
                                </div>
                                <span class="error err_ptm_meeting_frequency_fk"></span>
                            </div>
                        </div>
                        <!-- ================================================================================= -->
                        <div class="width100 select-container">
                            <label>Does the school have a functional SMC</label>
                            <div class="custom-select">
                               <select name="school_functional_smc_fk" class="form-control" id="school_functional_smc_fk" onchange="funSchoolFunctionalSMC(this.value);">
<option value="" selected="selected">-Please Select-</option>
<option value="1">Yes, minutes of the meeting are available</option>
<option value="2">Yes, but minutes of the meeting are not available</option>
<option value="3">No</option>
</select>
                            </div>
                            <span class="error"></span>

                            <div class="mtop20" id="schoolFunctionalSMCMeetingFrequency" style="display:none;">
                                <label>If yes, what is the frequency of the SMC meetings <span class="error">*</span></label>
                                <div class="custom-select">
                                   <select name="smc_meeting_frequency_fk" class="form-control" id="smc_meeting_frequency_fk">
<option value="" selected="selected">-Please Select-</option>
<option value="1">Once a month</option>
<option value="2">Once every two months</option>
<option value="4">Once in six months</option>
<option value="5">Annually</option>
<option value="6">Any other</option>
</select>
                                </div>
                                <span class="error err_smc_meeting_frequency_fk"></span>
                            </div>
                        </div>
                        <!-- ================================================================================= -->

                    <!-- ========== Shishu Sansad START ========== -->
                                                    <div class="width100 select-container">
                                <label>Does the school have a Shishu Sansad </label>
                                <div class="custom-select">
                                   <select name="sisu_sansad_code_fk" class="form-control" id="sisu_sansad_code_fk">
<option value="" selected="selected">-Please Select-</option>
<option value="1">Yes, activities are done</option>
<option value="2">Yes, but no activities are done</option>
<option value="4">Member students were aware of their roles and responsibilities</option>
<option value="3">No, school does not have Shishu Sansad</option>
</select>
                                </div>
                                <span class="error"></span>
                            </div>
                                            <!-- ========== Shishu Sansad END ========== -->

                    <!-- ======================= Ananda Parisar Start ========================= -->
                        <div class="width100 toggle-container">
                            <p>What is the status of Ananda Parisar in school? </p>
                            <small class="mtop10 mbotm10 dinline">After asking students and teachers: Tick all that applies-</small>
                            <span class="error dblock"></span>
                            <span class="error dblock" id="ananda_parisar_error"></span>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="school_routine_ananda_parisar_yn" value="2" />
                                <input type="checkbox" name="school_routine_ananda_parisar_yn" value="1" onclick="uncheckAnandaParisarNA()"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Ananda Parisar was marked in the school routine</label>
                            </label>
                        </div>

                        <!-- commented on 10-07-2024 -->
                        <!-- <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="nodal_tch_y_n" value="2" />
                                <input type="checkbox" name="nodal_tch_y_n" value="1" onclick="uncheckAnandaParisarNA()"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Nodal teacher has been appointed</label>
                            </label>
                        </div> -->

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="stu_familiar_ananda_parisar_yn" value="2" />
                                <input type="checkbox" name="stu_familiar_ananda_parisar_yn" value="1" onclick="uncheckAnandaParisarNA()"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Students are familiar with Ananda Parisar</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="tch_unsure_ananda_parisar_yn" value="2" />
                                <input type="checkbox" name="tch_unsure_ananda_parisar_yn" value="1" onclick="uncheckAnandaParisarNA()"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Teachers were not sure about what to do in Ananda Parisar period</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="ananda_parisar_practice_some_class_yn" value="2" />
                                <input type="checkbox" name="ananda_parisar_practice_some_class_yn" value="1" onclick="uncheckAnandaParisarNA()"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Ananda Parisar is practiced in some classes only</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="ananda_parisar_session_quiz_gk_organized_yn" value="2" />
                                <input type="checkbox" name="ananda_parisar_session_quiz_gk_organized_yn" value="1" onclick="uncheckAnandaParisarNA()"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Sessions on quiz/GK were organized</label>
                            </label>
                        </div>
                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="ananda_parisar_not_practiced_yn" value="2" />
                                <input type="checkbox" name="ananda_parisar_not_practiced_yn" value="1" onclick="uncheckAllAnandaParisar();"   />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Anand Parisar is NOT practiced in the school</label>
                            </label>
                        </div>
                        <!-- <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="sch_ananda_parisar_na" value="2" />
                                <input type="checkbox" name="sch_ananda_parisar_na" value="1"   />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">NA</label>
                            </label>
                        </div> -->
                    <!-- ======================= Ananda Parisar End ========================= -->

                    <!-- Were the following activities conducted in school as per the State guidelines? Start -->
                        <div class="width100 toggle-container">
                            <p>Were the following activities conducted in school as per the State guidelines?</p>
                            <small class="mtop10 mbotm10 dinline">Supervisior should ask HOI, teachers, students and parents to validate</small>
                            <!-- <small class="mtop10 mbotm10 dinline">Check all that applies - </small> -->
                            <span class="error dblock"></span>
                            <span class="error dblock" id="state_guidelines_activities_error"></span>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="summer_project_yn" value="2" />
                                <input type="checkbox" name="summer_project_yn" value="1" onclick="uncheckNOTA_activities_conducted();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Summer Project</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="students_week_yn" value="2" />
                                <input type="checkbox" name="students_week_yn" value="1" onclick="uncheckNOTA_activities_conducted();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Students’ Week</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="graduation_ceremony_yn" value="2" />
                                <input type="checkbox" name="graduation_ceremony_yn" value="1" onclick="uncheckNOTA_activities_conducted();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Graduation ceremony</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="activities_conducted_nota_yn" value="2" />
                                <input type="checkbox" name="activities_conducted_nota_yn" value="1" onclick="uncheckAll_activities_conducted();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">None of the above</label>
                            </label>
                        </div>

                        <!-- #### Were the following activities conducted in school as per the State guidelines? End #### -->


                        <!-- #### Passport to Earning (P2E) Questions Start #### -->
                        
                        <div class="width100 toggle-container">
                            <p>Passport to Earning (P2E)</p>
                            <small class="mtop10 mbotm10 dinline">( Appliocble for Sec. and HS school )</small>
                            <!-- <small class="mtop10 mbotm10 dinline">Check all that applies - </small> -->
                            <span class="error dblock"></span>
                            <span class="error dblock" id="passport_to_earning_error"></span>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="p2e_most_std_aware_yn" value="2" />
                                <input type="checkbox" name="p2e_most_std_aware_yn" value="1" onclick="uncheckP2E_NOTA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Most (at least 60%) students are aware of the courses</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="p2e_most_std_registered_yn" value="2" />
                                <input type="checkbox" name="p2e_most_std_registered_yn" value="1" onclick="uncheckP2E_NOTA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Most (at least 60%) students have registered in the courses</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="p2e_nota_yn" value="2" />
                                <input type="checkbox" name="p2e_nota_yn" value="1" onclick="uncheckP2E_All();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">None of the above</label>
                            </label>
                        </div>
                                                <!-- #### Passport to Earning (P2E) Questions End #### -->

                    <!-- ================= Cluster Approach Start ================= -->
                                                    <div class="width100 toggle-container">
                                <p>In which activities under Cluster Approach has the school participated in the current academic year</p>
                                <small class="mtop10 mbotm10 dinline">( Appliocble for Sec. and HS school )</small>
                                <!-- <small class="mtop10 mbotm10 dinline">Tick all that applies-</small> -->
                                <span class="error dblock"></span>
                                <span class="error dblock" id="cluster_approach_error"></span>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="ca_exposure_visits_hei_yn" value="2" />
                                    <input type="checkbox" name="ca_exposure_visits_hei_yn" value="1" onclick="uncheckClusterApproachNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">Exposure visits to HEI</label>
                                </label>
                            </div> 
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="ca_attended_counselling_programmes_yn" value="2" />
                                    <input type="checkbox" name="ca_attended_counselling_programmes_yn" value="1" onclick="uncheckClusterApproachNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">Attended Seminars/ Courses/ Project Development/ Talk/ Counselling programmes for teachers and/or students</label>
                                </label>
                            </div>   
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="ca_workshops_exchange_programmes_yn" value="2" />
                                    <input type="checkbox" name="ca_workshops_exchange_programmes_yn" value="1" onclick="uncheckClusterApproachNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">Workshops/ Talks/ Trainings/ Exchange programmes for teachers and/or students</label>
                                </label>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="ca_sharing_infrastructures_yn" value="2" />
                                    <input type="checkbox" name="ca_sharing_infrastructures_yn" value="1" onclick="uncheckClusterApproachNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">Sharing of infrastructures</label>
                                </label>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="ca_research_collaboration_yn" value="2" />
                                    <input type="checkbox" name="ca_research_collaboration_yn" value="1" onclick="uncheckClusterApproachNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">Research collaboration</label>
                                </label>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="ca_nota" value="2" />
                                    <input type="checkbox" name="ca_nota" value="1" onclick="uncheckAllClusterApproach();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">None of the above</label>
                                </label>
                            </div>
                                                <!-- ================= Cluster Approach End ================= -->

                    <!-- ================= Career Guidance Activities Start ================= -->
                                                    <div class="width100 toggle-container">
                                <p>What is the status of Career Guidance Activities in the school?</p>
                                <small class="mtop10 mbotm10 dinline">( Appliocble for Sec. and HS school ) After asking students and teachers: Tick all that applies -</small>
                                <span class="error dblock"></span>
                                <span class="error dblock" id="career_guidance_activities_error"></span>
                            </div>

                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="cga_sch_printed_career_cards_yn" value="2" />
                                    <input type="checkbox" name="cga_sch_printed_career_cards_yn" value="1" onclick="uncheckCareerGuidanceActivitiesNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">School has printed copies of career cards</label>
                                </label>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="cga_std_workbook_available_yn" value="2" />
                                    <input type="checkbox" name="cga_std_workbook_available_yn" value="1" onclick="uncheckCareerGuidanceActivitiesNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">Students’ workbooks are available</label>
                                </label>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="cga_career_week_conducted_yn" value="2" />
                                    <input type="checkbox" name="cga_career_week_conducted_yn" value="1" onclick="uncheckCareerGuidanceActivitiesNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">Career Week has been conducted in the school</label>
                                </label>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="cga_std_accessed_career_portal_yn" value="2" />
                                    <input type="checkbox" name="cga_std_accessed_career_portal_yn" value="1" onclick="uncheckCareerGuidanceActivitiesNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">Most (at least 60%) students have accessed the Career Portal in the last month</label>
                                </label>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="cga_std_done_riasec_yn" value="2" />
                                    <input type="checkbox" name="cga_std_done_riasec_yn" value="1" onclick="uncheckCareerGuidanceActivitiesNA();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">At least 50% students have done the RIASEC personality test on the Career Portal</label>
                                </label>
                            </div>
                            <div class="width100 toggle-container">
                                <label class="checkdiv">
                                                                        <input type="hidden" name="cga_nota" value="2" />
                                    <input type="checkbox" name="cga_nota" value="1" onclick="uncheckAllCareerGuidanceActivities();"  />
                                    <span class="checkmark"></span>
                                    <label class="checkbox-label">None of the above</label>
                                </label>
                            </div>
                                                <!-- ================= Career Guidance Activities End ================= -->

                    <!-- ===== Life Skills sessions conducted during Ananda Parisar Start ===== -->
                        <div class="width100 toggle-container">
                            <p>Lifeskills sessions conducted during Ananda Parisar</p>
                            <!-- <small class="mtop10 mbotm10 dinline">After asking students teachers:Tick all that applies:</small> -->
                            <span class="error dblock"></span>
                            <span class="error dblock" id="life_skills_sessions_conducted_error"></span>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="most_students_able_to_talk_yn" value="2" />
                                <input type="checkbox" name="most_students_able_to_talk_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Most students are able to talk about 1-2 of the 10 core life skills</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="most_students_show_enthusiasm_yn" value="2" />
                                <input type="checkbox" name="most_students_show_enthusiasm_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Most students show enthusiasm while talking about the Life Skills sessions</label>
                            </label>
                        </div>

                        <!-- commented on 30-07-2024 -->
                        <!-- <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="most_students_were_unaware_yn" value="2" />
                                <input type="checkbox" name="most_students_were_unaware_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Most students were unaware of the life skills</label>
                            </label>
                        </div> -->

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="plan_for_life_skill_yn" value="2" />
                                <input type="checkbox" name="plan_for_life_skill_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Teacher reported that there is a plan for Life Skill activities</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="skills_activities_are_done_sometimes_yn" value="2" />
                                <input type="checkbox" name="skills_activities_are_done_sometimes_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Life skills activities are done sometimes as reported by teacher</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="life_skills_manuals_yn" value="2" />
                                <input type="checkbox" name="life_skills_manuals_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Teacher is aware of the life skills manuals </label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="nodal_teacher_is_available_yn" value="2" />
                                <input type="checkbox" name="nodal_teacher_is_available_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Nodal teacher is available in school</label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="plan_for_all_classes_yn" value="2" />
                                <input type="checkbox" name="plan_for_all_classes_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Nodal teacher has made a plan for all classes on Life Skills activities </label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="teachers_have_been_oriented_yn" value="2" />
                                <input type="checkbox" name="teachers_have_been_oriented_yn" value="1" onclick="uncheckLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">All teachers have been oriented on Life Skills by fellow teachers or HoI </label>
                            </label>
                        </div>

                        <div class="width100 toggle-container">
                            <label class="checkdiv">
                                                                <input type="hidden" name="life_skills_sessions_na" value="2" />
                                <input type="checkbox" name="life_skills_sessions_na" value="1" onclick="uncheckAllLifeSkillsSessionsNA();"  />
                                <span class="checkmark"></span>
                                <label class="checkbox-label">Not implemented</label>
                            </label>
                        </div>
                    <!-- ===== Life Skills sessions conducted during Ananda Parisar End ===== -->

                    <!-- ===== Below Qusetion Shifted from Reading Habits to here start =====-->
                        <div class="width100 toggle-container">
                            <label>Were the students issued library books in the last two weeks?</label>
                            <div class="custom-select">
                                <select name="stu_issued_library_books_yna" class="form-control" id="stu_issued_library_books_yna">
<option value="" selected="selected">-Please Select-</option>
<option value="1">Yes, school has library/ reading corner/ is tagged to a nearby library</option>
<option value="2">No, students are not issued books</option>
<option value="3">Library books are not available</option>
<option value="4">Names of students who read maximum number of books in the last month displayed</option>
</select>
                            </div>
                            <span class="text-warning"></span>
                        </div>
                    <!-- ===== Below Qusetion Shifted from Reading Habits to here end =====-->

                    <input type="hidden" name="school_code_fk" value="420a9267bc608435fc62247f5c0841c11554f9397b28263cac7903584a4c2383a4a08f16d1a277e424d405b020a269e00f08542fbe6469695052ef9fed9ce1484o+S5Nk2UMX8iRbs63yBIF3kghmOKzLk8+njV42jkOc=">
                    <div class="width100 mbotm30 mtop30 txt-center">
                        <input type="submit" name="submit1" value="Proceed" class="login_btn"  />
                    </div>
                </form>
            </div>
            <div class="clearfix"></div>  
        </div>
    </div>
</div>

<script src="http://10.5.48.193/eportal_server/assets/m_paridarshan/js/side-nav.js" type="text/javascript"></script>

<script type="text/javascript">

    function isNumberKey(e) 
    {
        var AllowableCharacters='0123456789';
        var k = document.all?parseInt(e.keyCode): parseInt(e.which);
        if (k!=13 && k!=8 && k!=0){
            if ((e.ctrlKey==false) && (e.altKey==false)) {
            return (AllowableCharacters.indexOf(String.fromCharCode(k))!=-1);
            } else {
            return true;
            }
        } else {
            return true;
        }
    }

    function any_other_reason_div_show_hide(any_other_reason)
    {
        if(document.getElementById('any_other_reason').checked) {
            $("#divShowHide_reason_details").show();
        } else {
            $("#divShowHide_reason_details").hide();
            $("#other_reason_details").val("");
        }
    }

    $(document).ready(function(){
        /*-------------------*/
        var any_other_reason = '';
        if(any_other_reason !=''){
            any_other_reason = any_other_reason;
        }
        any_other_reason_div_show_hide(any_other_reason);
        /*-------------------*/
                var school_functional_ptm_value = '';
        funSchoolFunctionalPTM(school_functional_ptm_value);
        /*-------------------*/
                var school_functional_smc_value = '';
        funSchoolFunctionalSMC(school_functional_smc_value);
        /*-------------------*/
    });

    
    /*========== Reasons For Students Not Attending START ==========*/
        function uncheckReasonsForStudentsNotAttendingNA(){
            $("input[name='stu_not_attending_reasons_na']:checkbox").prop('checked',false);
        }
        function uncheckAllReasonsForStudentsNotAttending(){
            nota_val = $("input[name='stu_not_attending_reasons_na']:checkbox").is(":checked");
            if (nota_val == true) {
                $("input[name='helping_household_chores']:checkbox").prop('checked',false);
                $("input[name='looking_aft_younger_siblings']:checkbox").prop('checked',false);
                $("input[name='helping_household_business']:checkbox").prop('checked',false);
                $("input[name='engaged_labour']:checkbox").prop('checked',false);
                $("input[name='ill_health']:checkbox").prop('checked',false);
                $("input[name='distance_of_school_from_home']:checkbox").prop('checked',false);
                $("input[name='stopped_from_going_to_school']:checkbox").prop('checked',false);
                $("input[name='participation_in_festivals']:checkbox").prop('checked',false);
                $("input[name='seasonal_migration']:checkbox").prop('checked',false);
                $("input[name='harvesting_crops']:checkbox").prop('checked',false);
                $("input[name='illness_of_parents']:checkbox").prop('checked',false);
                $("input[name='visiting_relatives']:checkbox").prop('checked',false);
                $("input[name='any_other_reason']:checkbox").prop('checked',false);
                $("#divShowHide_reason_details").hide();
                $("#other_reason_details").val("");
            }
        }
    /*========== Reasons For Students Not Attending END ==========*/

    /*========== Ananda Parisar START ==========*/
        function uncheckAnandaParisarNA(){
            $("input[name='ananda_parisar_not_practiced_yn']:checkbox").prop('checked',false); 
            //$("input[name='sch_ananda_parisar_na']:checkbox").prop('checked',false); 

        }
        function uncheckAllAnandaParisar(){
            nota_val = $("input[name='ananda_parisar_not_practiced_yn']:checkbox").is(":checked");
            if (nota_val == true) {
                $("input[name='school_routine_ananda_parisar_yn']:checkbox").prop('checked',false);
                $("input[name='stu_familiar_ananda_parisar_yn']:checkbox").prop('checked',false);
                $("input[name='tch_unsure_ananda_parisar_yn']:checkbox").prop('checked',false);
                $("input[name='ananda_parisar_practice_some_class_yn']:checkbox").prop('checked',false);
                $("input[name='ananda_parisar_session_quiz_gk_organized_yn']:checkbox").prop('checked',false);
                
            }
        }
    /*========== Ananda Parisar END ==========*/

    /*========== Were the following activities conducted in school as per the State guidelines? start==========*/
        function uncheckAll_activities_conducted()
        {
            var activities_conducted_nota_val = $("input[name='activities_conducted_nota_yn']:checkbox").is(":checked");
            if (activities_conducted_nota_val == true) {
                $("input[name='summer_project_yn']:checkbox").prop('checked',false);
                $("input[name='students_week_yn']:checkbox").prop('checked',false);
                $("input[name='graduation_ceremony_yn']:checkbox").prop('checked',false);
            }
        }

        function uncheckNOTA_activities_conducted()
        {
            $("input[name='activities_conducted_nota_yn']:checkbox").prop('checked',false);
        }    
    /*========== Were the following activities conducted in school as per the State guidelines? end==========*/

    /*============= Passport to Earning (P2E) start=============*/
        function uncheckP2E_All()
        {
            var p2e_nota_val = $("input[name='p2e_nota_yn']:checkbox").is(":checked");
            if (p2e_nota_val == true) {
                $("input[name='p2e_most_std_aware_yn']:checkbox").prop('checked',false);
                $("input[name='p2e_most_std_registered_yn']:checkbox").prop('checked',false);
            }
        }

        function uncheckP2E_NOTA()
        {
            $("input[name='p2e_nota_yn']:checkbox").prop('checked',false);
        }
    /*============= Passport to Earning (P2E) end=============*/    

    /*========== Cluster Approach START ==========*/
        function uncheckClusterApproachNA(){
            $("input[name='ca_nota']:checkbox").prop('checked',false);
        }
        function uncheckAllClusterApproach()
        {
            var lssn_val = $("input[name='ca_nota']:checkbox").is(":checked");
            if (lssn_val == true) {
                $("input[name='ca_exposure_visits_hei_yn']:checkbox").prop('checked',false);
                $("input[name='ca_attended_counselling_programmes_yn']:checkbox").prop('checked',false);
                $("input[name='ca_workshops_exchange_programmes_yn']:checkbox").prop('checked',false);
                $("input[name='ca_sharing_infrastructures_yn']:checkbox").prop('checked',false);
                $("input[name='ca_research_collaboration_yn']:checkbox").prop('checked',false);
            }
        }
    /*========== Cluster Approach END ==========*/

    /*========== Career Guidance Activities START ==========*/
        function uncheckCareerGuidanceActivitiesNA(){
            $("input[name='cga_nota']:checkbox").prop('checked',false);
        }
        function uncheckAllCareerGuidanceActivities()
        {
            var lssn_val = $("input[name='cga_nota']:checkbox").is(":checked");
            if (lssn_val == true) {
                $("input[name='cga_sch_printed_career_cards_yn']:checkbox").prop('checked',false);
                $("input[name='cga_std_workbook_available_yn']:checkbox").prop('checked',false);
                $("input[name='cga_career_week_conducted_yn']:checkbox").prop('checked',false);
                $("input[name='cga_std_accessed_career_portal_yn']:checkbox").prop('checked',false);
                $("input[name='cga_std_done_riasec_yn']:checkbox").prop('checked',false);
            }
        }
    /*========== Career Guidance Activities END ==========*/

    /*========== Lifeskills sessions START ==========*/
        function uncheckLifeSkillsSessionsNA(){
            $("input[name='life_skills_sessions_na']:checkbox").prop('checked',false);
        }
        function uncheckAllLifeSkillsSessionsNA(){
            var lssn_val = $("input[name='life_skills_sessions_na']:checkbox").is(":checked");
            if (lssn_val == true) {
                $("input[name='most_students_able_to_talk_yn']:checkbox").prop('checked',false);
                $("input[name='most_students_show_enthusiasm_yn']:checkbox").prop('checked',false);
                /*$("input[name='most_students_were_unaware_yn']:checkbox").prop('checked',false);*/
                $("input[name='plan_for_life_skill_yn']:checkbox").prop('checked',false);
                $("input[name='skills_activities_are_done_sometimes_yn']:checkbox").prop('checked',false);
                $("input[name='life_skills_manuals_yn']:checkbox").prop('checked',false);
                $("input[name='nodal_teacher_is_available_yn']:checkbox").prop('checked',false);
                $("input[name='plan_for_all_classes_yn']:checkbox").prop('checked',false);
                $("input[name='teachers_have_been_oriented_yn']:checkbox").prop('checked',false);
            }
        }
    /*========== Lifeskills sessions END ==========*/

    /*========== PTM START ==========*/
        function funSchoolFunctionalPTM(ptmVal)
        {
            if(ptmVal!=''){
                if (ptmVal==1 || ptmVal==2) {
                    $("#schoolFunctionalPTMMeetingFrequency").show();
                }
                else{
                    $("#schoolFunctionalPTMMeetingFrequency").hide();
                    $("#ptm_meeting_frequency_fk")[0].selectedIndex = 0;
                }
            }else{
                $("#schoolFunctionalPTMMeetingFrequency").hide();
                $("#ptm_meeting_frequency_fk")[0].selectedIndex = 0;
            }
        }
    /*========== PTM END ==========*/

    /*========== SMC START ==========*/
        function funSchoolFunctionalSMC(smcVal)
        {
            if(smcVal!=''){
                if (smcVal==1 || smcVal==2) {
                    $("#schoolFunctionalSMCMeetingFrequency").show();
                }
                else{
                    $("#schoolFunctionalSMCMeetingFrequency").hide();
                    $("#smc_meeting_frequency_fk")[0].selectedIndex = 0;
                }
            }else{
                $("#schoolFunctionalSMCMeetingFrequency").hide();
                $("#smc_meeting_frequency_fk")[0].selectedIndex = 0;
            }
        }
    /*========== SMC END ==========*/

    /*========== Submit Validation START ==========*/
        function percentage_calculation()
        {
            var attended_questions = 0;
            //####### Calculate Percentage Code Start #######
            var stu_present_b = $('#stu_present_b').val();
            var stu_present_g = $('#stu_present_g').val();
            var stu_present_t = $('#stu_present_t').val();

            if(stu_present_b == '' && stu_present_g == '' && stu_present_t =='')
            {
                //alert("Plese fill Students present on the day of the visit (or on the previous day if same day’s record is not available)");
                $('#stu_present_b').css('border-color', 'red');
                $('#stu_present_g').css('border-color', 'red');
                $('#stu_present_t').css('border-color', 'red');
                $('#enroll_stu_present_b').html("This field is mandatory");
                $('#enroll_stu_present_g').html("This field is mandatory");
                $('#enroll_stu_present_t').html("This field is mandatory");
                $('#stu_present_b').focus();
                return false;
            }
            else if(stu_present_b == '' )
            {
                //alert("This is a mandatory field");
                $('#stu_present_b').css('border-color', 'red');
                $('#enroll_stu_present_b').html("This field is mandatory");
                $('#stu_present_b').focus();
                return false;
            }
            else if(stu_present_g == '' )
            {
                //alert("This is a mandatory field");
                $('#stu_present_g').css('border-color', 'red');
                $('#enroll_stu_present_g').html("This field is mandatory");
                $('#stu_present_g').focus();
                return false;
            }
            else if(stu_present_t == '' )
            {
                //alert("This is a mandatory field");
                $('#stu_present_t').css('border-color', 'red');
                $('#enroll_stu_present_t').html("This field is mandatory");
                $('#stu_present_t').focus();
                return false;
            }
            else
            {
                attended_questions = attended_questions+1;
                $('#stu_present_b').css('border-color', '#bababa');
                $('#stu_present_g').css('border-color', '#bababa');
                $('#stu_present_t').css('border-color', '#bababa');
                $('#enroll_stu_present_b').html("");
                $('#enroll_stu_present_g').html("");
                $('#enroll_stu_present_t').html("");
            }

            //Reasons for students not attending school for the last 15 days end
                //No. of students who have not attended school in last 15 days ( consolidated data of full school)
                var stu_not_present_b = $('#stu_not_present_b').val();
                var stu_not_present_g = $('#stu_not_present_g').val();
                var stu_not_present_t = $('#stu_not_present_t').val();

                if(stu_not_present_b !='' && stu_not_present_g !='' && stu_not_present_t !='')
                {
                    attended_questions = attended_questions+1;
                }

            //Reasons for students not attending school for the last 15 days start
                let helping_household_chores = $("input[name='helping_household_chores']:checkbox").is(":checked");
                let looking_aft_younger_siblings = $("input[name='looking_aft_younger_siblings']:checkbox").is(":checked");
                let helping_household_business = $("input[name='helping_household_business']:checkbox").is(":checked");
                let engaged_labour = $("input[name='engaged_labour']:checkbox").is(":checked");
                let ill_health = $("input[name='ill_health']:checkbox").is(":checked");
                let distance_of_school_from_home = $("input[name='distance_of_school_from_home']:checkbox").is(":checked");
                let stopped_from_going_to_school = $("input[name='stopped_from_going_to_school']:checkbox").is(":checked");
                let participation_in_festivals = $("input[name='participation_in_festivals']:checkbox").is(":checked");
                let seasonal_migration = $("input[name='seasonal_migration']:checkbox").is(":checked");
                let harvesting_crops = $("input[name='harvesting_crops']:checkbox").is(":checked");
                let illness_of_parents = $("input[name='illness_of_parents']:checkbox").is(":checked");
                let visiting_relatives = $("input[name='visiting_relatives']:checkbox").is(":checked");
                let any_other_reason = $("input[name='any_other_reason']:checkbox").is(":checked");
                let stu_not_attending_reasons_na = $("input[name='stu_not_attending_reasons_na']:checkbox").is(":checked");

                if (helping_household_chores == true 
                    || looking_aft_younger_siblings == true 
                    || helping_household_business == true 
                    || engaged_labour == true 
                    || ill_health == true 
                    || distance_of_school_from_home == true 
                    || stopped_from_going_to_school == true 
                    || participation_in_festivals == true 
                    || seasonal_migration == true 
                    || harvesting_crops == true 
                    || illness_of_parents == true 
                    || visiting_relatives == true 
                    || any_other_reason == true 
                    || stu_not_attending_reasons_na == true
                ) 
                {
                    attended_questions = attended_questions + 1;
                }

                // validation form above field "Any Other Reason" - "any_other_reason"
                var other_reason_details = $('#other_reason_details').val().trim();
                if(any_other_reason==true)
                {
                    if(other_reason_details == '')
                    {
                        $('#other_reason_details').css('border-color', 'red');
                        $('.err_other_reason_details').html("This is a mandatory field");
                        $('#other_reason_details').focus()
                        return false;
                    }
                    else
                    {
                        $('#other_reason_details').css('border-color', '#bababa');
                        $('.err_other_reason_details').html("");
                    }
                }

            //Teachers (including HoI, AT, Para Teachers and others) present on the day of the visit (or on the previous day if same day’s record is not available)
                var tch_present_m = $('#tch_present_m').val();
                var tch_present_f = $('#tch_present_f').val();
                var tch_present_t = $('#tch_present_t').val();

                if(tch_present_m == '' && tch_present_f == '' && tch_present_t == '')
                {
                    //alert("Teachers (including HoI, AT, Para Teachers and others) present on the day of the visit (or on the previous day if same day’s record is not available) fields cannot be empty");
                    $('#tch_present_m').css('border-color', 'red');
                    $('#tch_present_f').css('border-color', 'red');
                    $('#tch_present_t').css('border-color', 'red');
                    $('#enroll_tch_present_m').html("This field is mandatory");
                    $('#enroll_tch_present_f').html("This field is mandatory");
                    $('#enroll_tch_present_t').html("This field is mandatory");
                    $('#tch_present_m').focus();
                    return false;
                }
                else if(tch_present_m == '')
                {
                    $('#tch_present_m').css('border-color', 'red');
                    $('#enroll_tch_present_m').html("This field is mandatory");
                    $('#tch_present_m').focus();
                    return false;
                }
                else if(tch_present_f == '')
                {
                    $('#tch_present_f').css('border-color', 'red');
                    $('#enroll_tch_present_f').html("This field is mandatory");
                    $('#tch_present_f').focus();
                    return false;
                }
                else if(tch_present_t == '')
                {
                    $('#tch_present_t').css('border-color', 'red');
                    $('#enroll_tch_present_t').html("This field is mandatory");
                    $('#tch_present_t').focus();
                    return false;
                }
                else
                {
                    attended_questions = attended_questions + 1;
                    $('#tch_present_m').css('border-color', '#bababa');
                    $('#tch_present_f').css('border-color', '#bababa');
                    $('#tch_present_t').css('border-color', '#bababa');
                    $('#enroll_tch_present_m').html("");
                    $('#enroll_tch_present_f').html("");
                    $('#enroll_tch_present_t').html("");
                }
            //Does the school have a regular PTM
                var school_functional_ptm_fk = $('#school_functional_ptm_fk').val();
                if(school_functional_ptm_fk == "")
                {
                    //no validation
                }
                else
                {
                    attended_questions = attended_questions + 1;
                }
            //If yes, what is the frequency of the PTM (This question is dependent of "Does the school have a regular PTM")
                var ptm_meeting_frequency_fk = $('#ptm_meeting_frequency_fk').val();
                if(school_functional_ptm_fk == 1 || school_functional_ptm_fk ==2)
                {
                    if(ptm_meeting_frequency_fk == '')
                    {
                        $('#ptm_meeting_frequency_fk').css('border-color', 'red');
                        $(".err_ptm_meeting_frequency_fk").html("This is a mandatory field");
                        $('#ptm_meeting_frequency_fk').focus();
                        return false;
                    }
                    else
                    {
                         $('#ptm_meeting_frequency_fk').css('border-color', '#bababa');
                        $(".err_ptm_meeting_frequency_fk").html("");
                    }
                }
            //Does the school have a functional SMC
                var school_functional_smc_fk = $('#school_functional_smc_fk').val();
                if(school_functional_smc_fk == '')
                {
                    //no validation
                }
                else
                {
                    attended_questions = attended_questions + 1;
                }
            //If yes, what is the frequency of the SMC meetings
                var smc_meeting_frequency_fk = $('#smc_meeting_frequency_fk').val();    
                if(school_functional_smc_fk == 1 || school_functional_smc_fk ==2)
                {
                    if(smc_meeting_frequency_fk == '')
                    {
                        $('#smc_meeting_frequency_fk').css('border-color', 'red');
                        $('.err_smc_meeting_frequency_fk').html("This is a mandatory field");
                        $('#smc_meeting_frequency_fk').focus();
                        return false;
                    }
                    else
                    {
                         $('#smc_meeting_frequency_fk').css('border-color', '#bababa');
                         $('.err_smc_meeting_frequency_fk').html("");
                    }
                }

                
                //Does the school have a Shishu Sansad
                    var sisu_sansad_code_fk = $('#sisu_sansad_code_fk').val();
                    if(sisu_sansad_code_fk == '')
                    {
                        //no validation
                    }
                    else
                    {
                        attended_questions = attended_questions + 1;
                    }
                        //What is the status of Ananda Parisar in school?
                school_routine_ananda_parisar_yn = $("input[name='school_routine_ananda_parisar_yn']:checkbox").is(":checked");
                //nodal_tch_y_n = $("input[name='nodal_tch_y_n']:checkbox").is(":checked"); //commented on 10-07-2024
                stu_familiar_ananda_parisar_yn = $("input[name='stu_familiar_ananda_parisar_yn']:checkbox").is(":checked");
                tch_unsure_ananda_parisar_yn = $("input[name='tch_unsure_ananda_parisar_yn']:checkbox").is(":checked");
                ananda_parisar_practice_some_class_yn = $("input[name='ananda_parisar_practice_some_class_yn']:checkbox").is(":checked");
                ananda_parisar_session_quiz_gk_organized_yn = $("input[name='ananda_parisar_session_quiz_gk_organized_yn']:checkbox").is(":checked");
                ananda_parisar_not_practiced_yn = $("input[name='ananda_parisar_not_practiced_yn']:checkbox").is(":checked");

                if (school_routine_ananda_parisar_yn == true 
                    //|| nodal_tch_y_n == true //commented on 10-07-2024
                    || stu_familiar_ananda_parisar_yn == true 
                    || tch_unsure_ananda_parisar_yn == true 
                    || ananda_parisar_practice_some_class_yn == true 
                    || ananda_parisar_session_quiz_gk_organized_yn == true 
                    || ananda_parisar_not_practiced_yn == true 
                    
                )
                {
                    attended_questions = attended_questions + 1;
                }


                //Were the following activities conducted in school as per the State guidelines?
                var summer_project_yn,students_week_yn,graduation_ceremony_yn,activities_conducted_nota_yn;
                summer_project_yn = $("input[name='summer_project_yn']:checkbox").is(":checked");  
                students_week_yn = $("input[name='students_week_yn']:checkbox").is(":checked");  
                graduation_ceremony_yn = $("input[name='graduation_ceremony_yn']:checkbox").is(":checked");  
                activities_conducted_nota_yn = $("input[name='activities_conducted_nota_yn']:checkbox").is(":checked");

                if (summer_project_yn == true || students_week_yn == true || graduation_ceremony_yn == true || activities_conducted_nota_yn == true) 
                {
                    attended_questions = attended_questions + 1;
                }

                                    //Passport to Earning (P2E)
                    var p2e_most_std_aware_yn, p2e_most_std_registered_yn, p2e_nota_yn;
                    p2e_most_std_aware_yn = $("input[name='p2e_most_std_aware_yn']:checkbox").is(":checked");  
                    p2e_most_std_registered_yn = $("input[name='p2e_most_std_registered_yn']:checkbox").is(":checked");  
                    p2e_nota_yn = $("input[name='p2e_nota_yn']:checkbox").is(":checked");

                    if (p2e_most_std_aware_yn == true 
                        || p2e_most_std_registered_yn == true 
                        || p2e_nota_yn == true) 
                    {
                        attended_questions = attended_questions + 1;
                    }

                    //In which activities under Cluster Approach has the school participated in the current academic year
                    var  ca_exposure_visits_hei_yn,
                    ca_attended_counselling_programmes_yn,
                    ca_workshops_exchange_programmes_yn,
                    ca_sharing_infrastructures_yn,
                    ca_research_collaboration_yn,
                    ca_nota;
                    
                    ca_exposure_visits_hei_yn = $("input[name='ca_exposure_visits_hei_yn']:checkbox").is(":checked");
                    ca_attended_counselling_programmes_yn = $("input[name='ca_attended_counselling_programmes_yn']:checkbox").is(":checked");
                    ca_workshops_exchange_programmes_yn = $("input[name='ca_workshops_exchange_programmes_yn']:checkbox").is(":checked");
                    ca_sharing_infrastructures_yn = $("input[name='ca_sharing_infrastructures_yn']:checkbox").is(":checked");
                    ca_research_collaboration_yn = $("input[name='ca_research_collaboration_yn']:checkbox").is(":checked");
                    ca_nota = $("input[name='ca_nota']:checkbox").is(":checked");

                    if (ca_exposure_visits_hei_yn == true 
                        || ca_attended_counselling_programmes_yn == true 
                        || ca_workshops_exchange_programmes_yn == true 
                        || ca_sharing_infrastructures_yn == true 
                        || ca_research_collaboration_yn == true 
                        || ca_nota == true
                    )
                    {
                        attended_questions = attended_questions + 1;
                    }
                    //What is the status of Career Guidance Activities in the school?
                    var  cga_sch_printed_career_cards_yn,
                    cga_std_workbook_available_yn,
                    cga_career_week_conducted_yn,
                    cga_std_accessed_career_portal_yn,
                    cga_std_done_riasec_yn,
                    cga_nota;
                    
                    cga_sch_printed_career_cards_yn = $("input[name='cga_sch_printed_career_cards_yn']:checkbox").is(":checked");
                    cga_std_workbook_available_yn = $("input[name='cga_std_workbook_available_yn']:checkbox").is(":checked");
                    cga_career_week_conducted_yn = $("input[name='cga_career_week_conducted_yn']:checkbox").is(":checked");
                    cga_std_accessed_career_portal_yn = $("input[name='cga_std_accessed_career_portal_yn']:checkbox").is(":checked");
                    cga_std_done_riasec_yn = $("input[name='cga_std_done_riasec_yn']:checkbox").is(":checked");
                    cga_nota = $("input[name='cga_nota']:checkbox").is(":checked");

                    if (cga_sch_printed_career_cards_yn == true 
                        || cga_std_workbook_available_yn == true 
                        || cga_career_week_conducted_yn == true 
                        || cga_std_accessed_career_portal_yn == true 
                        || cga_std_done_riasec_yn == true 
                        || cga_nota == true
                    )
                    {
                        attended_questions = attended_questions + 1;
                    }    

                                //Lifeskills sessions conducted during Ananda Parisar
                var  most_students_able_to_talk_yn,
                most_students_show_enthusiasm_yn,
                plan_for_life_skill_yn,
                skills_activities_are_done_sometimes_yn,
                life_skills_manuals_yn,
                nodal_teacher_is_available_yn,
                plan_for_all_classes_yn,
                teachers_have_been_oriented_yn,
                life_skills_sessions_na;
                //most_students_were_unaware_yn,
                
                most_students_able_to_talk_yn = $("input[name='most_students_able_to_talk_yn']:checkbox").is(":checked");
                most_students_show_enthusiasm_yn = $("input[name='most_students_show_enthusiasm_yn']:checkbox").is(":checked");
                //most_students_were_unaware_yn = $("input[name='most_students_were_unaware_yn']:checkbox").is(":checked");
                plan_for_life_skill_yn = $("input[name='plan_for_life_skill_yn']:checkbox").is(":checked");
                skills_activities_are_done_sometimes_yn = $("input[name='skills_activities_are_done_sometimes_yn']:checkbox").is(":checked");
                life_skills_manuals_yn = $("input[name='life_skills_manuals_yn']:checkbox").is(":checked");
                nodal_teacher_is_available_yn = $("input[name='nodal_teacher_is_available_yn']:checkbox").is(":checked");
                plan_for_all_classes_yn = $("input[name='plan_for_all_classes_yn']:checkbox").is(":checked");
                teachers_have_been_oriented_yn = $("input[name='teachers_have_been_oriented_yn']:checkbox").is(":checked");
                life_skills_sessions_na = $("input[name='life_skills_sessions_na']:checkbox").is(":checked");

                if (most_students_able_to_talk_yn == true 
                    || most_students_show_enthusiasm_yn == true 
                    || plan_for_life_skill_yn == true 
                    || skills_activities_are_done_sometimes_yn == true 
                    || life_skills_manuals_yn == true 
                    || nodal_teacher_is_available_yn == true 
                    || plan_for_all_classes_yn == true 
                    || teachers_have_been_oriented_yn == true 
                    || life_skills_sessions_na == true
                    //|| most_students_were_unaware_yn == true 
                )
                {
                    attended_questions = attended_questions + 1;
                }
                //Were the students issued library books in the last two weeks?
                    var stu_issued_library_books_yna = $('#stu_issued_library_books_yna').val();
                    if(stu_issued_library_books_yna == '')
                    {
                        //no validation
                    }
                    else
                    {
                        attended_questions = attended_questions + 1;
                    } 

                return attended_questions;

            
            //####### Calculate Percentage Code end   #######
        }

        function submitValidation()
        {
            var total_questions = 11;
            
                            total_questions = 14;
            
            

            //percentage_calculation();
            if(percentage_calculation() == false)
            {
                return false;
            }
            else
            {
                var result_percentage_calculation = percentage_calculation();
                var question_answer_percentage = ((result_percentage_calculation/total_questions)*100).toFixed(2);
               //return false;
                //alert(123); return false;
                if(confirm("You have given input in respect of "+question_answer_percentage+" % of questions. Do you want to proceed ?") == true)
                {
                    return true;
                }
                else
                {
                    return false;
                }
            }
            
            //alert(total_questions); return false;
            //alert(result_percentage_calculation); 
            //return false;

            /*--- Reasons for students not attending school for the last 15 days start ---*/
                /*let reasons_for_students_not_attending_school_success_status = 0;
                let reasons_for_students_not_attending_school_err = 'Please select atleast one option from the following.';
                helping_household_chores = $("input[name='helping_household_chores']:checkbox").is(":checked");
                looking_aft_younger_siblings = $("input[name='looking_aft_younger_siblings']:checkbox").is(":checked");
                helping_household_business = $("input[name='helping_household_business']:checkbox").is(":checked");
                engaged_labour = $("input[name='engaged_labour']:checkbox").is(":checked");
                ill_health = $("input[name='ill_health']:checkbox").is(":checked");
                distance_of_school_from_home = $("input[name='distance_of_school_from_home']:checkbox").is(":checked");
                stopped_from_going_to_school = $("input[name='stopped_from_going_to_school']:checkbox").is(":checked");
                participation_in_festivals = $("input[name='participation_in_festivals']:checkbox").is(":checked");
                seasonal_migration = $("input[name='seasonal_migration']:checkbox").is(":checked");
                harvesting_crops = $("input[name='harvesting_crops']:checkbox").is(":checked");
                illness_of_parents = $("input[name='illness_of_parents']:checkbox").is(":checked");
                visiting_relatives = $("input[name='visiting_relatives']:checkbox").is(":checked");
                any_other_reason = $("input[name='any_other_reason']:checkbox").is(":checked");
                stu_not_attending_reasons_na = $("input[name='stu_not_attending_reasons_na']:checkbox").is(":checked");

                if (helping_household_chores == true 
                    || looking_aft_younger_siblings == true 
                    || helping_household_business == true 
                    || engaged_labour == true 
                    || ill_health == true 
                    || distance_of_school_from_home == true 
                    || stopped_from_going_to_school == true 
                    || participation_in_festivals == true 
                    || seasonal_migration == true 
                    || harvesting_crops == true 
                    || illness_of_parents == true 
                    || visiting_relatives == true 
                    || any_other_reason == true 
                    || stu_not_attending_reasons_na == true
                ) 
                {
                    reasons_for_students_not_attending_school_success_status = 1;
                    reasons_for_students_not_attending_school_err = '';
                }

                $('#reasons_for_students_not_attending_school_error').html(reasons_for_students_not_attending_school_err);

                if(reasons_for_students_not_attending_school_success_status==0)
                {
                    $("input[type=checkbox][name=looking_aft_younger_siblings]").focus();
                    //return false;
                }*/ //group validation commented on 5-Feb-2025
            /*--- Reasons for students not attending school for the last 15 days end ---*/

            /*--- Ananda Parisar start ---*/
                /*let ananda_parisar_success_status = 0;
                let ananda_parisar_err = 'Please select atleast one option from the following.';
                school_routine_ananda_parisar_yn = $("input[name='school_routine_ananda_parisar_yn']:checkbox").is(":checked");
                nodal_tch_y_n = $("input[name='nodal_tch_y_n']:checkbox").is(":checked"); //commented on 10-07-2024
                stu_familiar_ananda_parisar_yn = $("input[name='stu_familiar_ananda_parisar_yn']:checkbox").is(":checked");
                tch_unsure_ananda_parisar_yn = $("input[name='tch_unsure_ananda_parisar_yn']:checkbox").is(":checked");
                ananda_parisar_practice_some_class_yn = $("input[name='ananda_parisar_practice_some_class_yn']:checkbox").is(":checked");
                ananda_parisar_session_quiz_gk_organized_yn = $("input[name='ananda_parisar_session_quiz_gk_organized_yn']:checkbox").is(":checked");
                ananda_parisar_not_practiced_yn = $("input[name='ananda_parisar_not_practiced_yn']:checkbox").is(":checked");

                if (school_routine_ananda_parisar_yn == true 
                    //|| nodal_tch_y_n == true //commented on 10-07-2024
                    || stu_familiar_ananda_parisar_yn == true 
                    || tch_unsure_ananda_parisar_yn == true 
                    || ananda_parisar_practice_some_class_yn == true 
                    || ananda_parisar_session_quiz_gk_organized_yn == true 
                    || ananda_parisar_not_practiced_yn == true 
                    
                ) 
                {
                    ananda_parisar_success_status = 1;
                    ananda_parisar_err = '';
                }

                $('#ananda_parisar_error').html(ananda_parisar_err);

                if(ananda_parisar_success_status==0)
                {
                    $("input[type=checkbox][name=school_routine_ananda_parisar_yn]").focus();
                    //return false;
                }*/ //group validation commented on 5-Feb-2025
            /*--- Ananda Parisar end ---*/

            /*--- Were the following activities conducted in school as per the State guidelines? start ---*/
                /*let state_guidelines_activities_status = 0;
                let state_guidelines_activities_err = 'Please select atleast one option from the following.';

                var summer_project_yn,students_week_yn,graduation_ceremony_yn,activities_conducted_nota_yn;
                 summer_project_yn = $("input[name='summer_project_yn']:checkbox").is(":checked");  
                 students_week_yn = $("input[name='students_week_yn']:checkbox").is(":checked");  
                 graduation_ceremony_yn = $("input[name='graduation_ceremony_yn']:checkbox").is(":checked");  
                 activities_conducted_nota_yn = $("input[name='activities_conducted_nota_yn']:checkbox").is(":checked");

                if (summer_project_yn == true || students_week_yn == true || graduation_ceremony_yn == true || activities_conducted_nota_yn == true) 
                {
                    state_guidelines_activities_status = 1;
                    state_guidelines_activities_err = '';
                }

                $('#state_guidelines_activities_error').html(state_guidelines_activities_err);

                if(state_guidelines_activities_status==0)
                {
                    $("input[type=checkbox][name=summer_project_yn]").focus();
                    //return false;
                }*/  //group validation commented on 5-Feb-2025
            /*--- Were the following activities conducted in school as per the State guidelines? end ---*/

            /*--- Passport to Earning (P2E) start ---*/
                                /*let passport_to_earning_status = 0;
                let passport_to_earning_err = 'Please select atleast one option from the following.';

                var p2e_most_std_aware_yn, p2e_most_std_registered_yn, p2e_nota_yn;

                    p2e_most_std_aware_yn = $("input[name='p2e_most_std_aware_yn']:checkbox").is(":checked");  
                    p2e_most_std_registered_yn = $("input[name='p2e_most_std_registered_yn']:checkbox").is(":checked");  
                    p2e_nota_yn = $("input[name='p2e_nota_yn']:checkbox").is(":checked");

                if (p2e_most_std_aware_yn == true 
                    || p2e_most_std_registered_yn == true 
                    || p2e_nota_yn == true) 
                {
                    passport_to_earning_status = 1;
                    passport_to_earning_err = '';
                }

                $('#passport_to_earning_error').html(passport_to_earning_err);

                if(passport_to_earning_status==0)
                {
                    $("input[type=checkbox][name=p2e_most_std_aware_yn]").focus();
                    //return false;
                }*/  //group validation commented on 5-Feb-2025
                            /*--- Passport to Earning (P2E) end ---*/    

            /*--- Cluster Approach Start---*/
                                    /*let cluster_approach_success_status = 0;
                    let cluster_approach_err = 'Please select atleast one option from the following.';
                    
                    var  ca_exposure_visits_hei_yn,
                    ca_attended_counselling_programmes_yn,
                    ca_workshops_exchange_programmes_yn,
                    ca_sharing_infrastructures_yn,
                    ca_research_collaboration_yn,
                    ca_nota;
                    
                    ca_exposure_visits_hei_yn = $("input[name='ca_exposure_visits_hei_yn']:checkbox").is(":checked");
                    ca_attended_counselling_programmes_yn = $("input[name='ca_attended_counselling_programmes_yn']:checkbox").is(":checked");
                    ca_workshops_exchange_programmes_yn = $("input[name='ca_workshops_exchange_programmes_yn']:checkbox").is(":checked");
                    ca_sharing_infrastructures_yn = $("input[name='ca_sharing_infrastructures_yn']:checkbox").is(":checked");
                    ca_research_collaboration_yn = $("input[name='ca_research_collaboration_yn']:checkbox").is(":checked");
                    ca_nota = $("input[name='ca_nota']:checkbox").is(":checked");

                    if (ca_exposure_visits_hei_yn == true 
                        || ca_attended_counselling_programmes_yn == true 
                        || ca_workshops_exchange_programmes_yn == true 
                        || ca_sharing_infrastructures_yn == true 
                        || ca_research_collaboration_yn == true 
                        || ca_nota == true
                    ) 
                    {
                        cluster_approach_success_status = 1;
                        cluster_approach_err = '';
                    }

                    $('#cluster_approach_error').html(cluster_approach_err);

                    if(cluster_approach_success_status==0)
                    {
                        $("input[type=checkbox][name=ca_exposure_visits_hei_yn]").focus();
                        //return false;
                    }*/ //group validation commented on 5-Feb-2025
                            /*--- Cluster Approach End---*/

            /*--- Career Guidance Activities Start---*/
                                    /*let career_guidance_activities_success_status = 0;
                    let career_guidance_activities_err = 'Please select atleast one option from the following.';
                    
                    var  cga_sch_printed_career_cards_yn,
                    cga_std_workbook_available_yn,
                    cga_career_week_conducted_yn,
                    cga_std_accessed_career_portal_yn,
                    cga_std_done_riasec_yn,
                    cga_nota;
                    
                    cga_sch_printed_career_cards_yn = $("input[name='cga_sch_printed_career_cards_yn']:checkbox").is(":checked");
                    cga_std_workbook_available_yn = $("input[name='cga_std_workbook_available_yn']:checkbox").is(":checked");
                    cga_career_week_conducted_yn = $("input[name='cga_career_week_conducted_yn']:checkbox").is(":checked");
                    cga_std_accessed_career_portal_yn = $("input[name='cga_std_accessed_career_portal_yn']:checkbox").is(":checked");
                    cga_std_done_riasec_yn = $("input[name='cga_std_done_riasec_yn']:checkbox").is(":checked");
                    cga_nota = $("input[name='cga_nota']:checkbox").is(":checked");

                    if (cga_sch_printed_career_cards_yn == true 
                        || cga_std_workbook_available_yn == true 
                        || cga_career_week_conducted_yn == true 
                        || cga_std_accessed_career_portal_yn == true 
                        || cga_std_done_riasec_yn == true 
                        || cga_nota == true
                    ) 
                    {
                        career_guidance_activities_success_status = 1;
                        career_guidance_activities_err = '';
                    }

                    $('#career_guidance_activities_error').html(career_guidance_activities_err);

                    if(career_guidance_activities_success_status==0)
                    {
                        $("input[type=checkbox][name=cga_sch_printed_career_cards_yn]").focus();
                        //return false;
                    }*/
                            /*--- Career Guidance Activities End---*/

            /*--- Life Skills sessions conducted during Ananda Parisar Start---*/
                /*let life_skills_ananda_parisar_success_status = 0;
                let life_skills_ananda_parisar_err = 'Please select atleast one option from the following.';
                
                var  most_students_able_to_talk_yn,
                most_students_show_enthusiasm_yn,
                plan_for_life_skill_yn,
                skills_activities_are_done_sometimes_yn,
                life_skills_manuals_yn,
                nodal_teacher_is_available_yn,
                plan_for_all_classes_yn,
                teachers_have_been_oriented_yn,
                life_skills_sessions_na;
                //most_students_were_unaware_yn,
                
                most_students_able_to_talk_yn = $("input[name='most_students_able_to_talk_yn']:checkbox").is(":checked");
                most_students_show_enthusiasm_yn = $("input[name='most_students_show_enthusiasm_yn']:checkbox").is(":checked");
                //most_students_were_unaware_yn = $("input[name='most_students_were_unaware_yn']:checkbox").is(":checked");
                plan_for_life_skill_yn = $("input[name='plan_for_life_skill_yn']:checkbox").is(":checked");
                skills_activities_are_done_sometimes_yn = $("input[name='skills_activities_are_done_sometimes_yn']:checkbox").is(":checked");
                life_skills_manuals_yn = $("input[name='life_skills_manuals_yn']:checkbox").is(":checked");
                nodal_teacher_is_available_yn = $("input[name='nodal_teacher_is_available_yn']:checkbox").is(":checked");
                plan_for_all_classes_yn = $("input[name='plan_for_all_classes_yn']:checkbox").is(":checked");
                teachers_have_been_oriented_yn = $("input[name='teachers_have_been_oriented_yn']:checkbox").is(":checked");
                life_skills_sessions_na = $("input[name='life_skills_sessions_na']:checkbox").is(":checked");

                if (most_students_able_to_talk_yn == true 
                    || most_students_show_enthusiasm_yn == true 
                    || plan_for_life_skill_yn == true 
                    || skills_activities_are_done_sometimes_yn == true 
                    || life_skills_manuals_yn == true 
                    || nodal_teacher_is_available_yn == true 
                    || plan_for_all_classes_yn == true 
                    || teachers_have_been_oriented_yn == true 
                    || life_skills_sessions_na == true
                    //|| most_students_were_unaware_yn == true 
                ) 
                {
                    life_skills_ananda_parisar_success_status = 1;
                    life_skills_ananda_parisar_err = '';
                }

                $('#life_skills_sessions_conducted_error').html(life_skills_ananda_parisar_err);

                if(life_skills_ananda_parisar_success_status==0)
                {
                    $("input[type=checkbox][name=most_students_able_to_talk_yn]").focus();
                    //return false;
                }*/
            /*--- Life Skills sessions conducted during Ananda Parisar End---*/

                            /*if (reasons_for_students_not_attending_school_success_status == 0 
                    || ananda_parisar_success_status == 0 
                    || cluster_approach_success_status == 0 
                    || career_guidance_activities_success_status == 0 
                    || life_skills_ananda_parisar_success_status == 0 
                    || passport_to_earning_status == 0
                ) 
                { 
                    return false; 
                }*/
                            /*if (reasons_for_students_not_attending_school_success_status == 0 
                    || ananda_parisar_success_status == 0 
                    || life_skills_ananda_parisar_success_status == 0 
                    || state_guidelines_activities_status == 0
                ) 
                { 
                    return false; 
                }*/
                    }
    /*========== Submit Validation END ==========*/

    //below code for restrict special characters not allowed
    $('#other_reason_details').on('keypress', function(event) 
    {
        var inputValue = event.key;
        var allowedCharacters = /^[a-zA-Z0-9/ ]+$/;
        //var allowedCharacters = /^[a-zA-Z0-9-()// ]+$/;
        
        if (!allowedCharacters.test(inputValue))
        {
            event.preventDefault();
            $('.err_other_reason_details').html("special characters not allowed");
            setTimeout(function(){ $('.err_other_reason_details').html('')}, 600);
        }

        // Limit the length to 500 characters
        
        if ($(this).val().length >= 500 && event.keyCode !== 8 /* Backspace */) {
            event.preventDefault();
        }
    });
</script>
</body>
</html>


