<?php

if (!function_exists('format_date')) {
    /**
     * Format date for display
     */
    function format_date($date, $format = 'd M Y')
    {
        if (empty($date)) return 'N/A';
        
        $timestamp = is_string($date) ? strtotime($date) : $date;
        return date($format, $timestamp);
    }
}

if (!function_exists('format_datetime')) {
    /**
     * Format datetime for display
     */
    function format_datetime($datetime, $format = 'd M Y h:i A')
    {
        if (empty($datetime)) return 'N/A';
        
        $timestamp = is_string($datetime) ? strtotime($datetime) : $datetime;
        return date($format, $timestamp);
    }
}

if (!function_exists('get_current_academic_year')) {
    /**
     * Get current academic year
     */
    function get_current_academic_year()
    {
        $model = model('App\Models\AcademicYearModel');
        return $model->where('is_active', 1)->first();
    }
}