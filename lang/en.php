<?php

declare(strict_types=1);

/**
 * English translations
 */
return [
    // Application
    'app.name' => 'AVDers',
    
    // Navigation
    'nav.home' => 'Home',
    'nav.schedules' => 'Schedules',
    'nav.courses' => 'Courses',
    'nav.settings' => 'Settings',
    'nav.logout' => 'Logout',
    'nav.login' => 'Login',
    'nav.register' => 'Register',
    'nav.dashboard' => 'Dashboard',

    // App
    'app.title' => 'Course Schedule Planner',
    'app.tagline' => 'Smart course schedule generator',

    // Schedule
    'schedule.title' => 'Schedule',
    'schedule.generate' => 'Generate Schedule',
    'schedule.generating' => 'Generating schedules...',
    'schedule.no_results' => 'No suitable schedules found',
    'schedule.results_count' => ':count schedules found',
    'schedule.score' => 'Score: :score',
    'schedule.conflicts' => ':count conflicts detected',
    'schedule.view' => 'View Schedule',
    'schedule.save' => 'Save Schedule',
    'schedule.favorite' => 'Add to Favorites',
    'schedule.unfavorite' => 'Remove from Favorites',
    'schedule.saved' => 'Saved Schedules',
    'schedule.empty' => 'No saved schedules yet',

    // Courses
    'course.title' => 'Courses',
    'course.add' => 'Add Course',
    'course.edit' => 'Edit Course',
    'course.delete' => 'Delete Course',
    'course.name' => 'Course Name',
    'course.code' => 'Course Code',
    'course.credits' => 'Credits',
    'course.required' => 'Required',
    'course.optional' => 'Optional',
    'course.sections' => 'Sections',
    'course.no_courses' => 'No courses added yet',
    'course.no_sections_warning' => 'This course has no sections. Please add at least one section before generating a schedule.',

    // Sections
    'section.add' => 'Add Section',
    'section.edit' => 'Edit Section',
    'section.delete' => 'Delete Section',
    'section.code' => 'Section Code',
    'section.instructor' => 'Instructor',
    'section.select_instructor' => 'Select Instructor',
    'section.location' => 'Location',
    'section.capacity' => 'Capacity',
    'section.enrolled' => 'Enrolled',
    'section.times' => 'Class Times',
    'section.add_time' => 'Add Time',

    // Days
    'day.monday' => 'Monday',
    'day.tuesday' => 'Tuesday',
    'day.wednesday' => 'Wednesday',
    'day.thursday' => 'Thursday',
    'day.friday' => 'Friday',
    'day.saturday' => 'Saturday',
    'day.sunday' => 'Sunday',
    'day.mon' => 'Mon',
    'day.tue' => 'Tue',
    'day.wed' => 'Wed',
    'day.thu' => 'Thu',
    'day.fri' => 'Fri',
    'day.sat' => 'Sat',
    'day.sun' => 'Sun',

    // Preferences
    'pref.title' => 'Preferences',
    'pref.avoid_morning' => 'Avoid morning classes',
    'pref.prefer_compact' => 'Prefer compact schedule',
    'pref.max_gap' => 'Maximum gap',
    'pref.max_gap_help' => 'Maximum allowed time between classes',
    'pref.start_time' => 'Preferred start time',
    'pref.end_time' => 'Preferred end time',
    'pref.blocked_days' => 'Blocked days',
    'pref.minutes' => 'minutes',

    // Scoring
    'score.gap' => 'Gap Score',
    'score.time_pref' => 'Time Preference',
    'score.day_balance' => 'Day Balance',
    'score.compactness' => 'Compactness',
    'score.morning' => 'Morning Avoidance',

    // Actions
    'action.save' => 'Save',
    'action.delete' => 'Delete',
    'action.edit' => 'Edit',
    'action.cancel' => 'Cancel',
    'action.confirm' => 'Confirm',
    'action.close' => 'Close',
    'action.back' => 'Back',
    'action.next' => 'Next',
    'action.submit' => 'Submit',

    // Messages
    'msg.saved' => 'Saved successfully',
    'msg.deleted' => 'Deleted successfully',
    'msg.updated' => 'Updated successfully',
    'msg.error' => 'An error occurred',
    'msg.confirm_delete' => 'Are you sure you want to delete?',
    'msg.required_field' => 'This field is required',
    'msg.invalid_time' => 'Invalid time format',

    // Auth
    'auth.email' => 'Email',
    'auth.password' => 'Password',
    'auth.password_confirm' => 'Confirm Password',
    'auth.password_help' => 'Must be at least 8 characters',
    'auth.name' => 'Full Name',
    'auth.login' => 'Login',
    'auth.logout' => 'Logout',
    'auth.register' => 'Register',
    'auth.forgot_password' => 'Forgot Password',
    'auth.remember' => 'Remember Me',
    'auth.login_failed' => 'Invalid email or password',
    'auth.registered' => 'Registration successful. You can now login.',
    'auth.invalid_credentials' => 'Invalid email or password',
    'auth.no_account' => 'Don\'t have an account?',
    'auth.have_account' => 'Already have an account?',
    'auth.password_mismatch' => 'Passwords do not match',
    'auth.password_too_short' => 'Password must be at least 8 characters',
    'auth.email_exists' => 'This email is already registered',
    'auth.csrf_error' => 'Security verification failed',
    'auth.oauth_failed' => 'Login failed. Please try again.',
    'auth.google_login' => 'Login with Google',
    'auth.google_register' => 'Register with Google',
    'auth.or' => 'or',

    // Roles
    'role.admin' => 'Admin',
    'role.customer' => 'Student',
    'role.instructor' => 'Instructor',

    // Admin
    'admin.dashboard' => 'Admin Dashboard',
    'admin.users' => 'Users',
    'admin.total_users' => 'Total Users',
    'admin.premium_users' => 'Premium Users',
    'admin.total_courses' => 'Total Courses',
    'admin.total_schedules' => 'Total Schedules',
    'admin.add_user' => 'Add User',
    'admin.edit_user' => 'Edit User',
    'admin.role' => 'Role',
    'admin.created' => 'Created',
    'admin.actions' => 'Actions',
    'admin.all' => 'All',
    'admin.password_optional' => 'Leave empty to keep current password',
    'admin.premium' => 'Premium',
    'admin.create_instructor' => 'Create Instructor',

    // Instructor
    'instructor.my_schedule' => 'My Schedule',
    'instructor.schedule_subtitle' => 'Your assigned classes schedule',
    'instructor.no_sections' => 'No classes assigned to you',
    'instructor.invite' => 'Invite Instructor',
    'instructor.invite_title' => 'Invite New Instructor',
    'instructor.invite_success' => 'Instructor invited successfully',

    // Messages (additional)
    'msg.loading' => 'Loading...',
    'msg.no_data' => 'No data found',
    'msg.success' => 'Success!',

    // Validation
    'validation.required' => 'The :field field is required',
    'validation.email' => 'Please enter a valid email address',
    'validation.min' => ':field must be at least :min characters',
    'validation.max' => ':field must not exceed :max characters',
    'validation.unique' => 'This :field is already in use',

    // Pricing & Subscription
    'pricing.title' => 'Pricing',
    'pricing.upgrade_title' => 'Upgrade to Premium',
    'pricing.upgrade_subtitle' => 'Get access to all features of the smart course schedule planner',
    'pricing.popular' => 'Most Popular',
    'pricing.month' => 'month',
    'pricing.billed_monthly' => 'Billed monthly',
    'pricing.feature_unlimited' => 'Unlimited schedule generation',
    'pricing.feature_smart' => 'Smart conflict detection',
    'pricing.feature_save' => 'Save and share schedules',
    'pricing.feature_export' => 'PDF and calendar export',
    'pricing.feature_support' => 'Priority support',
    'pricing.subscribe_now' => 'Subscribe Now',
    'pricing.coming_soon' => 'Payment system coming soon!',
    'pricing.already_premium' => 'Your premium subscription is active',
    'pricing.not_premium' => 'You don\'t have a premium subscription',
    'pricing.back_home' => '← Back to Home',
    // Landing page pricing
    'pricing.free_title' => 'Free',
    'pricing.premium_title' => 'Premium',
    'pricing.max_courses' => 'Maximum 5 courses',
    'pricing.basic_schedule' => 'Basic schedule creation',
    'pricing.unlimited_courses' => 'Unlimited courses',
    'pricing.advanced_algorithm' => 'Advanced algorithm',
    'pricing.export_all' => 'All export options',
    'pricing.priority_support' => 'Priority support',
    'pricing.start_trial' => 'Start Trial',
    'pricing.all_rights' => 'All rights reserved.',

    // Settings - Test Toggle
    'settings.test_section' => 'Test Panel',
    'settings.test_description' => 'For testing only. Toggle premium status.',
    'settings.mark_paid' => 'Mark as Paid',
    'settings.mark_unpaid' => 'Mark as Unpaid',
    'settings.premium_status' => 'Premium status updated',

    // Sharing & Referral
    'share.title' => 'Share Schedule',
    'share.toggle' => 'Toggle Sharing',
    'share.enabled' => 'Sharing enabled',
    'share.disabled' => 'Sharing disabled',
    'share.copy_link' => 'Copy Link',
    'share.copied' => 'Link copied!',
    'share.with_classmates' => 'Share with classmates',
    
    'referral.title' => 'Invite Friends',
    'referral.description' => 'Share your referral link and invite friends.',
    'referral.your_code' => 'Your Referral Code',
    'referral.generate' => 'Generate Code',
    'referral.copy_link' => 'Copy Link',
    'referral.copied' => 'Referral link copied!',
    
    // Export
    'export.title' => 'Export',
    'export.pdf' => 'Download PDF',
    'export.png' => 'Download Image (PNG)',
    'export.wallpaper' => 'Save as Wallpaper',
    'export.generating' => 'Generating...',

    // CMS
    'cms.site_settings' => 'Site Settings',
    'cms.slider' => 'Slider',
    'cms.footer' => 'Footer',
    'cms.about' => 'About Us',
    'cms.contact' => 'Contact',
    'cms.add_slide' => 'Add Slide',
    'cms.contact_email' => 'Email',
    'cms.contact_phone' => 'Phone',
    'cms.contact_address' => 'Address',
    'cms.copyright' => 'Copyright',
    'cms.about_title' => 'Title',
    'cms.about_content' => 'Content',
    'cms.about_mission' => 'Mission',
    'cms.contact_title' => 'Title',
    'cms.contact_content' => 'Content',
    'cms.response_time' => 'Response Time',

    // Landing Page
    'landing.hero_title' => 'Smart Course Schedule Planner',
    'landing.hero_subtitle' => 'Conflict-free, optimized schedules in seconds',
    'landing.get_started' => 'Get Started',
    'landing.learn_more' => 'Learn More',
    'landing.features_title' => 'Features',
    'landing.feature_smart' => 'Smart Algorithm',
    'landing.feature_smart_desc' => 'Find the optimal schedule with AI-powered algorithm',
    'landing.feature_conflict' => 'Conflict Detection',
    'landing.feature_conflict_desc' => 'Automatic conflict detection and prevention',
    'landing.feature_export' => 'Easy Export',
    'landing.feature_export_desc' => 'Download as PDF, PNG or wallpaper',
    'landing.feature_share' => 'Sharing',
    'landing.feature_share_desc' => 'Share your schedule with friends',
    'landing.about_title' => 'About Us',
    'landing.contact_title' => 'Contact',
    'landing.contact_form_name' => 'Your Name',
    'landing.contact_form_email' => 'Email',
    'landing.contact_form_message' => 'Your Message',
    'landing.contact_form_send' => 'Send',

    // Navigation
    'nav.home' => 'Home',
    'nav.features' => 'Features',
    'nav.pricing' => 'Pricing',
    'nav.about' => 'About Us',
    'nav.contact' => 'Contact',
];
