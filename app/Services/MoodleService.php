<?php

namespace App\Services;

class MoodleService
{
    // Local-only: Moodle API disabled - no active methods
    
    public function __construct()
    {
        // No API calls
    }
    
    // Stub methods to avoid errors if called
    public function getSiteInfo()
    {
        return (object) ['sitename' => 'UPEMOR Local'];
    }
    
    public function login($username, $password)
    {
        // No login, local auth used
        return null;
    }
    
    public function getCurrentUser($token, $userId)
    {
        return [];
    }
    
    public function getTeacherCourses($userId)
    {
        return [];
    }
    
    public function getEnrolledUsers($courseId)
    {
        return [];
    }
}

