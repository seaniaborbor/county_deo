<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SchoolReportModel;
use App\Models\RegistrationPermitModel;
use App\Models\AcademicYearModel;
use App\Services\AuditService;

class ReportReviewController extends BaseController
{
    protected $reportModel;
    protected $permitModel;
    protected $academicYearModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->reportModel = new SchoolReportModel();
        $this->permitModel = new RegistrationPermitModel();
        $this->academicYearModel = new AcademicYearModel();
        $this->auditService = new AuditService();
    }
    
/**
 * List all reports
 */
public function index()
{
    $status = $this->request->getGet('status');
    $type = $this->request->getGet('type') ?? 'statistics';
    
    if ($type == 'permits') {
        if ($status) {
            $items = $this->permitModel->getByStatus($status);
        } else {
            $items = $this->permitModel->getAllWithSchools();
        }
        $title = 'Registration Permits';
    } else {
        if ($status) {
            $items = $this->reportModel->getByStatus($status);
        } else {
            $items = $this->reportModel->getAllWithSchools();
        }
        $title = 'Annual Statistics Reports';
    }
    
    $data = [
        'title' => $title,
        'page_title' => $title,
        'items' => $items,
        'type' => $type,
        'current_status' => $status,
        'academic_years' => $this->academicYearModel->findAll()
    ];
    
    return view('admin/reports/review', $data);
}
    
    /**
     * View report details
     */
    public function view($type, $id)
    {
        if ($type == 'permit') {
            $item = $this->permitModel->select('school_registration_permits.*, schools.school_name, schools.principal_name')
                ->join('schools', 'schools.id = school_registration_permits.school_id')
                ->where('school_registration_permits.id', $id)
                ->first();
        } else {
            $item = $this->reportModel->select('school_reports.*, schools.school_name, schools.principal_name')
                ->join('schools', 'schools.id = school_reports.school_id')
                ->where('school_reports.id', $id)
                ->first();
        }
        
        if (!$item) {
            return redirect()->to('/admin/reports/review')->with('error', 'Record not found.');
        }
        
        $data = [
            'title' => 'Review Report',
            'page_title' => 'Review Submission',
            'item' => $item,
            'type' => $type
        ];
        
        return view('admin/reports/review_detail', $data);
    }
    
    /**
     * Approve report
     */
    public function approve($type, $id)
    {
        $model = $type == 'permit' ? $this->permitModel : $this->reportModel;
        $item = $model->find($id);
        
        if (!$item) {
            return $this->response->setJSON(['success' => false, 'message' => 'Record not found.']);
        }
        
        $updateData = [
            'status' => 'approved',
            'reviewed_by' => session('user_id'),
            'reviewed_at' => date('Y-m-d H:i:s'),
            'review_comments' => $this->request->getPost('comments')
        ];
        
        if ($model->update($id, $updateData)) {
            $this->auditService->logUpdate('report_review', $id, 'Approved ' . $type . ' submission');
            return $this->response->setJSON(['success' => true, 'message' => 'Submission approved successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to approve submission.']);
        }
    }
    
    /**
     * Reject report
     */
    public function reject($type, $id)
    {
        $model = $type == 'permit' ? $this->permitModel : $this->reportModel;
        $item = $model->find($id);
        
        if (!$item) {
            return $this->response->setJSON(['success' => false, 'message' => 'Record not found.']);
        }
        
        $comments = $this->request->getPost('comments');
        
        if (empty($comments)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please provide rejection comments.']);
        }
        
        $updateData = [
            'status' => 'rejected',
            'reviewed_by' => session('user_id'),
            'reviewed_at' => date('Y-m-d H:i:s'),
            'review_comments' => $comments
        ];
        
        if ($model->update($id, $updateData)) {
            $this->auditService->logUpdate('report_review', $id, 'Rejected ' . $type . ' submission');
            return $this->response->setJSON(['success' => true, 'message' => 'Submission rejected successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to reject submission.']);
        }
    }
    
    /**
     * Export reports to CSV
     */
    public function export($type)
    {
        if ($type == 'permits') {
            $items = $this->permitModel->select('school_registration_permits.*, schools.school_name')
                ->join('schools', 'schools.id = school_registration_permits.school_id')
                ->findAll();
        } else {
            $items = $this->reportModel->select('school_reports.*, schools.school_name')
                ->join('schools', 'schools.id = school_reports.school_id')
                ->findAll();
        }
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $type . '_export_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        if (!empty($items)) {
            $firstItem = (array) $items[0];
            fputcsv($output, array_keys($firstItem));
            
            foreach ($items as $item) {
                fputcsv($output, (array) $item);
            }
        }
        
        fclose($output);
        exit();
    }

    
}