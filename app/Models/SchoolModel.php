<?php

namespace App\Models;

use CodeIgniter\Model;

class SchoolModel extends Model
{
    protected $table = 'schools';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'school_name',
        'school_type',
        'category',
        'phone',
        'email',
        'address',
        'county',
        'district',
        'logo',
        'principal_name',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
        'rejection_reason'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'school_name' => 'required|min_length[3]|max_length[200]',
        'school_type' => 'required|in_list[Primary,Secondary,Combined,Vocational,College]',
        'category' => 'required|in_list[Public,Private,Faith Based,Others]',
        'phone' => 'permit_empty|max_length[20]',
        'email' => 'permit_empty|valid_email',
        'county' => 'permit_empty|max_length[100]',
        'district' => 'permit_empty|max_length[100]',
        'principal_name' => 'permit_empty|max_length[100]',
        'status' => 'permit_empty|in_list[pending,approved,rejected,suspended]'
    ];

    protected $validationMessages = [
        'school_name' => [
            'required' => 'School name is required',
            'min_length' => 'School name must be at least 3 characters'
        ],
        'school_type' => [
            'required' => 'School type is required',
            'in_list' => 'Please select a valid school type'
        ],
        'category' => [
            'required' => 'School category is required',
            'in_list' => 'Please select a valid school category'
        ],
        'email' => [
            'valid_email' => 'Please provide a valid email address'
        ]
    ];

    /**
     * Get schools with status filter
     */
    public function getSchoolsByStatus($status = null, $limit = null, $offset = 0)
    {
        if ($status) {
            $this->where('status', $status);
        }
        
        if ($limit) {
            $this->limit($limit, $offset);
        }
        
        return $this->orderBy('created_at', 'DESC')->findAll();
    }

    /**
     * Get pending schools
     */
    public function getPendingSchools()
    {
        return $this->where('status', 'pending')->orderBy('created_at', 'ASC')->findAll();
    }

    /**
     * Get approved schools
     */
    public function getApprovedSchools()
    {
        return $this->where('status', 'approved')->orderBy('school_name', 'ASC')->findAll();
    }

    /**
     * Get rejected schools
     */
    public function getRejectedSchools()
    {
        return $this->where('status', 'rejected')->orderBy('updated_at', 'DESC')->findAll();
    }

    /**
     * Get school count by status
     */
    public function getCountByStatus()
    {
        $counts = [];
        
        $counts['total'] = $this->countAllResults();
        $counts['pending'] = $this->where('status', 'pending')->countAllResults();
        $counts['approved'] = $this->where('status', 'approved')->countAllResults();
        $counts['rejected'] = $this->where('status', 'rejected')->countAllResults();
        $counts['suspended'] = $this->where('status', 'suspended')->countAllResults();
        
        return $counts;
    }

    /**
     * Approve school
     */
    public function approveSchool($id, $userId = null)
    {
        return $this->update($id, [
            'status' => 'approved',
            'approved_by' => $userId,
            'approved_at' => date('Y-m-d H:i:s'),
            'rejection_reason' => null
        ]);
    }

    /**
     * Reject school
     */
    public function rejectSchool($id, $userId, $reason)
    {
        return $this->update($id, [
            'status' => 'rejected',
            'approved_by' => $userId,
            'rejection_reason' => $reason
        ]);
    }

    /**
     * Suspend school
     */
    public function suspendSchool($id, $reason = null)
    {
        return $this->update($id, [
            'status' => 'suspended',
            'rejection_reason' => $reason
        ]);
    }

    /**
     * Reinstate school
     */
    public function reinstateSchool($id)
    {
        return $this->update($id, [
            'status' => 'approved',
            'rejection_reason' => null
        ]);
    }

    /**
     * Search schools
     */
    public function searchSchools($keyword)
    {
        return $this->groupStart()
                    ->like('school_name', $keyword)
                    ->orLike('principal_name', $keyword)
                    ->orLike('district', $keyword)
                    ->orLike('county', $keyword)
                ->groupEnd()
                ->orderBy('school_name', 'ASC')
                ->findAll();
    }

    /**
     * Get schools by district
     */
    public function getSchoolsByDistrict($district)
    {
        return $this->where('district', $district)
                    ->where('status', 'approved')
                    ->orderBy('school_name', 'ASC')
                    ->findAll();
    }

    /**
     * Get unique districts
     */
    public function getDistricts()
    {
        return $this->distinct()->select('district')
                    ->where('district !=', '')
                    ->where('district IS NOT NULL')
                    ->orderBy('district', 'ASC')
                    ->findAll();
    }

    /**
     * Get unique counties
     */
    public function getCounties()
    {
        return $this->distinct()->select('county')
                    ->where('county !=', '')
                    ->where('county IS NOT NULL')
                    ->orderBy('county', 'ASC')
                    ->findAll();
    }

    /**
     * Get dropdown options for schools
     */
    public function getDropdownOptions()
    {
        $schools = $this->where('status', 'approved')->orderBy('school_name', 'ASC')->findAll();
        $options = [];
        
        foreach ($schools as $school) {
            $options[$school->id] = $school->school_name;
        }
        
        return $options;
    }

    /**
     * Get pending count
     */
    public function getPendingCount()
    {
        return $this->where('status', 'pending')->countAllResults();
    }
}
