Database Tables and Columns
===========================

Table: ad_media
Columns:
  - id
  - ad_id
  - url
  - media_type
  - caption
  - sort_order
  - created_at
  - updated_at
  - deleted_at

Table: ads
Columns:
  - id
  - title
  - description
  - ad_type
  - media_url
  - placement
  - start_date
  - expiration_date
  - created_by
  - is_active
  - slideshow_timer
  - is_slideshow
  - created_at
  - updated_at
  - deleted_at

Table: blank_answers
Columns:
  - id
  - question_id
  - correct_answer
  - created_at
  - updated_at
  - deleted_at

Table: blog_categories
Columns:
  - id
  - name
  - slug
  - description
  - telegram_channel_id
  - telegram_channel_username
  - created_at
  - updated_at
  - deleted_at

Table: colleges
Columns:
  - id
  - name
  - abbreviation
  - created_at
  - updated_at
  - deleted_at

Table: delta_sync_tracking
Columns:
  - id
  - model_type
  - model_id
  - deleted_at
  - created_at

Table: departments
Columns:
  - id
  - name
  - college_id
  - created_at
  - updated_at
  - deleted_at

Table: essay_answers
Columns:
  - id
  - question_id
  - reference_answer
  - created_at
  - updated_at
  - deleted_at

Table: exam_attempts
Columns:
  - id
  - user_id
  - session_id
  - exam_id
  - exam_mode_id
  - score
  - correct_answers
  - wrong_answers
  - skipped_answers
  - time_taken
  - start_time
  - end_time
  - extra_time_used
  - time_expired
  - status
  - total_questions
  - created_at
  - updated_at
  - deleted_at

Table: exam_categories
Columns:
  - id
  - name
  - slug// what is this also no need?
  - description
  - time_limit_minutes// why we need this also?
  - has_countdown// why we need this also?
  - countdown_type// why we need this also?
  - is_real_exam//why we nedd this column we already have a category called real-exam and?
  - encrypted_name//what is this also. ?? if theexam is real-exam category we encrpted that exam for security purpose that is all
  - encrypted_description// the same here why we need this 
  - created_at
  - updated_at
  - deleted_at

Table: exam_modes
Columns:
  - id
  - name// we have four exam mode[study mode,test mode,game mode,real-exam mode] we open quiz exam catgeory exams in game mode, we open real exam-category exams in real-exam mode.
  - description
  - created_at
  - updated_at
  - deleted_at

Table: exam_shuffle_settings
Columns:
  - id
  - exam_id
  - shuffle_questions
  - shuffle_options
  - shuffle_type
  - shuffle_specific_questions
  - enabled
  - created_by
  - created_at
  - updated_at
  - deleted_at

Table: exams
Columns:
  - id
  - exam_title
  - description
  - password
  - is_real_exam//why we nedd this column we already have a category called real-exam and? we know this from the exam-category
  - encrypted_title //no need to encrpte the encrption is only for real exam ,exam catgeory
  - encrypted_description// no need to encrpte the encrption is only for real exam ,exam catgeory
  - category_id
  - department_id
  - is_active
  - is_premium// this is important we cam make some exams only acces by preium users 
  - is_daily_quiz// this is not important we dientify from exam category they belong to!
  - quiz_date//only for the quiz exam catgeory 
  - total_time//by theway the admin can add the total time give to the exam even while the exam is on attemte and this change must be effective on the frontend and time must added for the studnet 
  - created_by
  - created_at
  - updated_at
  - deleted_at
  - is_public// the admin can set the setting of the exam public  and every body can access the exam without login .please make this default  exam seeting  that the admin set while creating exam
  - is_featured// this is to make the exam in font page 
  - show_in_public_list// no need of this column 
  - allow_student_access_without_login// this is to set the exam  setting where studnet can access full exam without  login  and if the admin set setting  no without login the studnet must login 
  - require_admin_approval_for_public// no need of this colu,mn it is redudant
Table: failed_jobs
Columns:
  - id
  - uuid
  - connection
  - queue
  - payload
  - exception
  - failed_at

Table: job_preferences
Columns:
  - id
  - user_id
  - position
  - department
  - min_salary
  - location
  - categories
  - skills
  - telegram_id
  - telegram_notifications
  - created_at
  - updated_at
  - deleted_at

Table: leaderboards
Columns:
  - id
  - exam_id
  - category_id
  - student_id
  - is_premium
  - score
  - correct_answers
  - wrong_answers
  - skipped_answers
  - period_start
  - period_end
  - participation_count
  - average_score
  - total_points
  - points_earned
  - total_questions
  - rank
  - time_taken
  - leaderboard_type
  - mode
  - accuracy_rate
  - created_at
  - updated_at
  - deleted_at
  - quiz_id// this is indarctly the exma id because we have exam -catgeory called quiz and all exam under this category are quiz exams 

Table: matching_pairs
Columns:
  - id
  - question_id
  - left_item
  - right_item
  - created_at
  - updated_at
  - deleted_at

Table: migrations
Columns:
  - id
  - migration
  - batch

Table: milestones
Columns:
  - id
  - encoder_id
  - title
  - description
  - target_type
  - target_count
  - current_count
  - period_start
  - period_end
  - status
  - created_at
  - updated_at
  - deleted_at

Table: notifications
Columns:
  - id
  - user_id
  - title
  - message
  - type
  - is_read
  - data
  - created_at
  - updated_at
  - deleted_at

Table: option_statistics// this table is for the stats of chocie in multiple chocie question how many studnet selected specific chocie A,BC,D...etc
Columns:
  - id
  - question_id
  - option_id
  - selected_count
  - created_at
  - updated_at
  - deleted_at

Table: password_resets
Columns:
  - email
  - token
  - created_at

Table: payment_settings// this table is not important for now untill i integrate the payment gateway
Columns:
  - id
  - service_name
  - description
  - amount
  - currency
  - status
  - created_at
  - updated_at
  - deleted_at

Table: payments//this table is not important for now untill i integrate the payment gateway
Columns:
  - id
  - user_id
  - service_name
  - amount
  - currency
  - transaction_reference
  - chapa_tx_id
  - payment_status
  - paid_at
  - created_at
  - updated_at
  - deleted_at

Table: permission_role
Columns:
  - permission_id
  - role_id

Table: permissions
Columns:
  - id
  - name
  - slug
  - description
  - created_at
  - updated_at

Table: personal_access_tokens
Columns:
  - id
  - tokenable_type
  - tokenable_id
  - name
  - token
  - abilities
  - last_used_at
  - expires_at
  - created_at
  - updated_at

Table: plans
Columns:
  - id
  - name
  - price
  - duration_days
  - trial_type
  - feature_limits
  - has_unlimited_access
  - description
  - is_active
  - created_at
  - updated_at
  - deleted_at

Table: post_categories
Columns:
  - id
  - post_id
  - category_id
  - created_at
  - updated_at

Table: post_comments
Columns:
  - id
  - post_id
  - user_id
  - comment
  - parent_id
  - created_at
  - updated_at
  - deleted_at

Table: post_likes// one post can have many likes.
Columns:
  - id
  - post_id
  - user_id
  - created_at
  - updated_at
  - deleted_at

Table: post_media// by the way one post can have many post medias so mak esure the relationship
Columns:
  - id
  - post_id
  - media_type
  - media_url
  - caption
  - order
  - created_at
  - updated_at
  - deleted_at

Table: post_tags// by the way one post can have many post tags so mak esure the relationship
Columns:
  - id
  - post_id
  - tag_id
  - created_at
  - updated_at

Table: posts
Columns:
  - id
  - title
  - slug
  - content
  - references
  - metadata
  - excerpt
  - featured_image
  - author_id
  - status
  - telegram_sent_at
  - shares_count
  - share_platforms
  - seo_title
  - seo_description
  - seo_keywords
  - is_featured
  - published_at
  - created_at
  - updated_at
  - deleted_at

Table: question_images//one question can have many question  images
Columns:
  - id
  - question_id
  - image_url
  - created_at
  - updated_at
  - deleted_at

Table: question_options
Columns:
  - id
  - question_id
  - option_label
  - option_text
  - is_correct
  - deleted_at

Table: question_shuffle_rules
Columns:
  - id
  - exam_id
  - question_id
  - shuffle_options
  - option_groups
  - keep_correct_position
  - shuffle_notes
  - created_by
  - created_at
  - updated_at
  - deleted_at
  - choice_positions
  - position_constraints
  - shuffle_strategy
  - shuffle_weights
  - position_patterns
  - preserve_relative_order
  - fixed_positions
  - enable_adaptive_shuffling
  - adaptive_rules

Table: question_stats// this table is for the stats of questions how many times it was attempted and how many times it was answered correctly and incorrectly....etc
Columns:
  - id
  - exam_id
  - question_id
  - total_attempts
  - correct_answers
  - wrong_answers
  - skipped_answers
  - average_score
  - unique_users_count
  - difficulty_index
  - created_at
  - updated_at
  - deleted_at

Table: questions
Columns:
  - id
  - exam_id
  - order_number
  - topic_id// this column is for the topic and  question relationship  one topic many question ,one question on topic and can be null
  - question_text
  - instruction
  - question_image
  - question_type
  - created_by
  - approved
  - explanation//can be null
  - answer
  - points
  - created_at
  - updated_at
  - deleted_at

Table: quiz_leaderboards
Columns:
  - id
  - user_id
  - total_points
  - correct_answers
  - incorrect_answers
  - quizzes_attempted
  - accuracy_rate
  - period_start
  - period_end
  - period_type
  - rank
  - created_at
  - updated_at

Table: roles
Columns:
  - id
  - name
  - slug
  - description
  - created_by
  - created_at
  - updated_at

Table: scholarship_images//on escholarship can have many  images
Columns:
  - id
  - scholarship_id
  - image_url
  - caption
  - sort_order
  - created_at
  - updated_at
  - deleted_at

Table: scholarship_types
Columns:
  - id
  - name
  - type_name[fully funded, partal funded, not funded]
  - description
  - telegram_channel_id// no need 
  - telegram_channel_username// no need 
  - icon//no need
  - color//no  need
  - is_active
  - deleted_at

Table: scholarships
Columns:
  - id
  - title
  - description
  - study_field
  - scholarship_type_id
  - country
  - target_countries
  - deadline
  - application_link
  - is_active
  - created_by
  - created_at
  - updated_at
  - requirements
  - benefits
  - amount
  - currency
  - status
  - telegram_sent_at
  - contact_email
  - contact_phone
  - education_level
  - is_fully_funded
  - image
  - deleted_at

Table: showcased_students// why we need this table ?
Columns:
  - id
  - student_id
  - profile_type
  - tutor_profile_id
  - start_date
  - end_date
  - status
  - created_at
  - updated_at
  - deleted_at

Table: student_activity_logs// mak eit users activity log
Columns:
  - id
  - user_id
  - activity_type
  - reference_id
  - description
  - user_agent
  - ip_address
  - session_id
  - duration_seconds
  - metadata
  - created_at
  - updated_at

Table: student_answers//make sure thi sthing work for all question type
Columns:
  - id
  - attempt_id
  - question_id
  - selected_option
  - is_correct
  - points
  - answered_at
  - selected_option_id
  - answer_text
  - deleted_at

Table: student_exam_preferences
Columns:
  - id
  - student_id
  - category_id
  - department_id
  - preferred_difficulty// this must be based on question difficult index that we have on question stat table
  - preferred_topics//no need
  - preferred_time_limit// no need
  - notification_settings
  - created_at
  - updated_at

Table: student_scholarship_preferences
Columns:
  - id
  - student_id
  - scholarship_type_id
  - preferred_amount_min
  - preferred_amount_max//this column i snot improtant
  - preferred_currency// not important
  - preferred_deadline_range
  - preferred_location
  - preferred_study_field
  - preferred_education_level
  - notification_preferences// not important
  - application_reminder_enabled
  - deadline_alert_enabled
  - new_scholarship_alert_enabled
  - auto_apply_enabled//not important
  - metadata
  - created_at
  - updated_at
  - deleted_at

Table: student_testimonials
Columns:
  - id
  - student_id
  - testimonial
  - rating
  - is_approved
  - is_featured
  - student_name
  - student_avatar
  - course_or_exam
  - created_at
  - updated_at
  - deleted_at

Table: subscription_payments
Columns:
  - id
  - user_id
  - plan_id
  - amount
  - screenshot
  - status
  - admin_id
  - created_at
  - updated_at
  - deleted_at

Table: subscriptions
Columns:
  - id
  - user_id
  - plan_id
  - start_date
  - end_date
  - status
  - source
  - created_by
  - created_at
  - updated_at
  - deleted_at

Table: system_analytics
Columns:
  - id
  - date
  - total_participants
  - total_attempts
  - completed_attempts
  - average_score
  - average_accuracy
  - new_premium_users
  - total_quizzes
  - created_at
  - updated_at

Table: system_settings//why we need this ??
Columns:
  - id
  - setting_key
  - setting_value
  - description
  - created_at
  - updated_at
  - deleted_at

Table: tags
Columns:
  - id
  - name
  - slug
  - created_at
  - updated_at
  - deleted_at

Table: teacher_students// this is for  teahc er role and the idea is we us ethis syetm as online examnation system also so for that the teacher creat exam  and assign  the studnet to the exam but the studnet is important they must have to get the user name  and password an dalso they must be assiggned to a departemnt we have in the system.adjsut base don this 
Columns:
  - id
  - teacher_id
  - student_id
  - created_at
  - updated_at
  - deleted_at

Table: telegram_scholarship_notifications
Columns:
  - id
  - scholarship_id
  - scholarship_type_id
  - notification_type
  - message_template
  - custom_message
  - target_audience
  - target_user_ids
  - scheduled_at
  - sent_at
  - priority
  - status
  - sent_by
  - include_scholarship_details
  - include_deadline_info
  - include_application_link
  - metadata
  - created_at
  - updated_at
  - deleted_at

Table: template_categories
Columns:
  - id
  - name
  - slug
  - description
  - created_at
  - updated_at

Table: template_downloads
Columns:
  - id
  - user_id
  - template_id
  - downloaded_at
  - created_at
  - updated_at

Table: templates
Columns:
  - id
  - title
  - description
  - category_id
  - file_path
  - preview_images
  - is_premium
  - downloads_count
  - created_at
  - updated_at

Table: topics
Columns:
  - id
  - topic_name
  - created_at
  - updated_at
  - deleted_at
  - is_active
  - difficulty// no need 

Table: tutor_grades
Columns:
  - id
  - tutor_profile_id
  - grade_level
  - hourly_rate
  - is_negotiable
  - created_at
  - updated_at
  - deleted_at

Table: tutor_messages
Columns:
  - id
  - sender_id
  - receiver_id
  - message
  - is_read
  - created_at
  - updated_at
  - deleted_at

Table: tutor_profiles
Columns:
  - id
  - student_id
  - bio
  - status
  - created_at
  - updated_at
  - deleted_at

Table: user_daily_analytics
Columns:
  - id
  - user_id
  - date
  - points_earned
  - correct_answers
  - incorrect_answers
  - quizzes_attempted
  - quizzes_completed
  - accuracy_rate
  - created_at
  - updated_at

Table: user_exam_attempts// this is to get detail of users on exam attemted
Columns:
  - id
  - user_id
  - exam_id
  - attempted_at
  - completed
  - completed_at
  - created_at
  - updated_at

Table: user_exams// what is this table ?
Columns:
  - id
  - exam_id
  - user_id
  - assigned_by
  - is_active
  - created_at
  - updated_at

Table: user_profiles
Columns:
  - id
  - user_id
  - cv_data
  - job_preferences
  - phone_number
  - telegram_link_code
  - created_at
  - updated_at

Table: users
Columns:
  - id
  - name
  - email
  - phone_number
  - password
  - role_id
  - is_active
  - is_premium
  - premium_expires_at
  - google_id
  - avatar
  - email_verified
  - telegram_username
  - telegram_chat_id
  - telegram_user_id
  - telegram_link_expires_at
  - created_at
  - updated_at
  - deleted_at