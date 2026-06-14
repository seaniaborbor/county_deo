<?php

/*
 | --------------------------------------------------------------------
 | App Namespace
 | --------------------------------------------------------------------
 |
 | This defines the default Namespace that is used throughout
 | CodeIgniter to refer to the Application directory. Change
 | this constant to change the namespace that all application
 | classes should use.
 |
 | NOTE: changing this will require manually modifying the
 | existing namespaces of App\* namespaced-classes.
 */
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');

/*
 | --------------------------------------------------------------------------
 | Composer Path
 | --------------------------------------------------------------------------
 |
 | The path that Composer's autoload file is expected to live. By default,
 | the vendor folder is in the Root directory, but you can customize that here.
 */
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
 |--------------------------------------------------------------------------
 | Timing Constants
 |--------------------------------------------------------------------------
 |
 | Provide simple ways to work with the myriad of PHP functions that
 | require information to be in seconds.
 */
defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2_592_000);
defined('YEAR')   || define('YEAR', 31_536_000);
defined('DECADE') || define('DECADE', 315_360_000);

/*
 | --------------------------------------------------------------------------
 | Exit Status Codes
 | --------------------------------------------------------------------------
 |
 | Used to indicate the conditions under which the script is exit()ing.
 | While there is no universal standard for error codes, there are some
 | broad conventions.  Three such conventions are mentioned below, for
 | those who wish to make use of them.  The CodeIgniter defaults were
 | chosen for the least overlap with these conventions, while still
 | leaving room for others to be defined in future versions and user
 | applications.
 |
 | The three main conventions used for determining exit status codes
 | are as follows:
 |
 |    Standard C/C++ Library (stdlibc):
 |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
 |       (This link also contains other GNU-specific conventions)
 |    BSD sysexits.h:
 |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
 |    Bash scripting:
 |       http://tldp.org/LDP/abs/html/exitcodes.html
 |
 */
defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0);        // no errors
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1);          // generic error
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3);         // configuration error
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4);   // file not found
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5);  // unknown class
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7);     // invalid user input
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8);       // database error
defined('EXIT__AUTO_MIN')      || define('EXIT__AUTO_MIN', 9);      // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      || define('EXIT__AUTO_MAX', 125);    // highest automatically-assigned error code

/*
 | --------------------------------------------------------------------
 | DEO System Custom Constants
 | --------------------------------------------------------------------
 | Application-specific constants for the DEO School Management System
 */

// User Roles
defined('ROLE_SUPER_ADMIN') || define('ROLE_SUPER_ADMIN', 'super_admin');
defined('ROLE_SCHOOL_ADMIN') || define('ROLE_SCHOOL_ADMIN', 'school_admin');
defined('ROLE_PUBLIC') || define('ROLE_PUBLIC', 'public');

// School Statuses
defined('SCHOOL_STATUS_PENDING') || define('SCHOOL_STATUS_PENDING', 'pending');
defined('SCHOOL_STATUS_APPROVED') || define('SCHOOL_STATUS_APPROVED', 'approved');
defined('SCHOOL_STATUS_SUSPENDED') || define('SCHOOL_STATUS_SUSPENDED', 'suspended');

// School Types
defined('SCHOOL_TYPES') || define('SCHOOL_TYPES', serialize([
    'Primary',
    'Secondary',
    'Combined',
    'Vocational',
    'College'
]));

// Qualifications
defined('QUALIFICATIONS') || define('QUALIFICATIONS', serialize([
    'High School Diploma',
    'C Certificate',
    'AA Degree',
    'A Degree',
    'BSc',
    'BA',
    'Master Degree',
    'PhD'
]));

// Teaching Levels
defined('TEACHING_LEVELS') || define('TEACHING_LEVELS', serialize([
    'Early Childhood',
    'Kindergarten',
    'Elementary',
    'Junior High',
    'Senior High',
    'Vocational'
]));

// Positions
defined('POSITIONS') || define('POSITIONS', serialize([
    'Principal',
    'Vice Principal',
    'Dean',
    'Registrar',
    'Instructor'
]));

// Student Remarks
defined('STUDENT_REMARKS') || define('STUDENT_REMARKS', serialize([
    'Failed',
    'Expelled',
    'Dropped',
    'Not Promoted'
]));

// Audit Actions
defined('AUDIT_LOGIN') || define('AUDIT_LOGIN', 'login');
defined('AUDIT_LOGOUT') || define('AUDIT_LOGOUT', 'logout');
defined('AUDIT_CREATE') || define('AUDIT_CREATE', 'create');
defined('AUDIT_UPDATE') || define('AUDIT_UPDATE', 'update');
defined('AUDIT_DELETE') || define('AUDIT_DELETE', 'delete');
defined('AUDIT_UPLOAD') || define('AUDIT_UPLOAD', 'upload');
defined('AUDIT_EXPORT') || define('AUDIT_EXPORT', 'export');
defined('AUDIT_IMPORT') || define('AUDIT_IMPORT', 'import');

// Pagination
defined('PER_PAGE') || define('PER_PAGE', 15);

// Upload Limits (in bytes)
defined('MAX_LOGO_SIZE') || define('MAX_LOGO_SIZE', 2097152); // 2MB
defined('MAX_PHOTO_SIZE') || define('MAX_PHOTO_SIZE', 5242880); // 5MB

// Allowed Image Types
defined('ALLOWED_IMAGE_TYPES') || define('ALLOWED_IMAGE_TYPES', serialize([
    'image/jpeg',
    'image/png',
    'image/jpg'
]));

// Thumbnail Dimensions
defined('THUMBNAIL_WIDTH') || define('THUMBNAIL_WIDTH', 150);
defined('THUMBNAIL_HEIGHT') || define('THUMBNAIL_HEIGHT', 150);

// System Name
defined('SYSTEM_NAME') || define('SYSTEM_NAME', 'DEO School Management & Verification System');
defined('SYSTEM_SHORT_NAME') || define('SYSTEM_SHORT_NAME', 'DEO SMVS');

// Liberia Branding Colors
defined('LIBERIA_BLUE') || define('LIBERIA_BLUE', '#002868');
defined('LIBERIA_RED') || define('LIBERIA_RED', '#BF0A30');
defined('VINTAGE_CREAM') || define('VINTAGE_CREAM', '#F8F4E9');
defined('VINTAGE_BROWN') || define('VINTAGE_BROWN', '#8B5E3C');