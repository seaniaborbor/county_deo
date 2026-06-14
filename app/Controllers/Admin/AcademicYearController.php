<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AcademicYearModel;
use App\Services\AuditService;

class AcademicYearController extends BaseController
{
    protected $academicYearModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->academicYearModel = new AcademicYearModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * Display list of academic years
     */
    public function index()
    {
        if (!has_permission('academic_year.view')) {
            return redirect()->back()->with('error', 'You do not have permission to view academic years.');
        }
        
        $data = [
            'title' => 'Academic Years',
            'page_title' => 'Manage Academic Years',
            'years' => $this->academicYearModel->getYearsWithStats(),
            'active_year' => $this->academicYearModel->getActiveYear()
        ];
        
        return view('admin/academic_years/index', $data);
    }
    
    /**
     * Show create form
     */
    public function create()
    {
        if (!has_permission('academic_year.create')) {
            return redirect()->back()->with('error', 'You do not have permission to create academic years.');
        }
        
        $data = [
            'title' => 'Create Academic Year',
            'page_title' => 'Add New Academic Year'
        ];
        
        return view('admin/academic_years/create', $data);
    }
    
    /**
     * Store new academic year
     */
    public function store()
    {
        if (!has_permission('academic_year.create')) {
            return redirect()->back()->with('error', 'You do not have permission to create academic years.');
        }
        
        $rules = [
            'year_name' => 'required|min_length[4]|max_length[20]',
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $startDate = $this->request->getPost('start_date');
        $endDate = $this->request->getPost('end_date');
        
        // Validate date range
        if (strtotime($endDate) < strtotime($startDate)) {
            return redirect()->back()
                ->with('error', 'End date must be after start date.')
                ->withInput();
        }
        
        $data = [
            'year_name' => $this->request->getPost('year_name'),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ];
        
        // If setting as active, deactivate others
        if ($data['is_active'] == 1) {
            $this->academicYearModel->activateYear(null);
        }
        
        if ($this->academicYearModel->insert($data)) {
            $id = $this->academicYearModel->getInsertID();
            
            // Log audit
            $this->auditService->logCreate('academic_year', $id, 'Created academic year: ' . $data['year_name']);
            
            return redirect()->to('/admin/academic-years')
                ->with('success', 'Academic year created successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to create academic year.')
                ->withInput();
        }
    }
    
    /**
     * Show edit form
     */
    public function edit($id = null)
    {
        if (!has_permission('academic_year.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to edit academic years.');
        }
        
        $year = $this->academicYearModel->find($id);
        
        if (!$year) {
            return redirect()->to('/admin/academic-years')
                ->with('error', 'Academic year not found.');
        }
        
        $data = [
            'title' => 'Edit Academic Year',
            'page_title' => 'Edit Academic Year',
            'year' => $year
        ];
        
        return view('admin/academic_years/edit', $data);
    }
    
    /**
     * Update academic year
     */
    public function update($id = null)
    {
        if (!has_permission('academic_year.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to edit academic years.');
        }
        
        $year = $this->academicYearModel->find($id);
        
        if (!$year) {
            return redirect()->to('/admin/academic-years')
                ->with('error', 'Academic year not found.');
        }
        
        $rules = [
            'year_name' => "required|min_length[4]|max_length[20]|is_unique[academic_years.year_name,id,{$id}]",
            'start_date' => 'required|valid_date',
            'end_date' => 'required|valid_date'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();
        }
        
        $startDate = $this->request->getPost('start_date');
        $endDate = $this->request->getPost('end_date');
        
        // Validate date range
        if (strtotime($endDate) < strtotime($startDate)) {
            return redirect()->back()
                ->with('error', 'End date must be after start date.')
                ->withInput();
        }
        
        $data = [
            'year_name' => $this->request->getPost('year_name'),
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        $wasActive = $year->is_active;
        $isActive = $this->request->getPost('is_active') ? 1 : 0;
        
        // If setting as active, deactivate others
        if ($isActive == 1 && $wasActive == 0) {
            $this->academicYearModel->activateYear($id);
        } elseif ($isActive == 0 && $wasActive == 1) {
            // If deactivating, ensure there's another active year
            $activeYear = $this->academicYearModel->getActiveYear();
            if ($activeYear && $activeYear->id == $id) {
                $data['is_active'] = 0;
            }
        } else {
            $data['is_active'] = $isActive;
        }
        
        if ($this->academicYearModel->update($id, $data)) {
            // Log audit
            $this->auditService->logUpdate('academic_year', $id, 'Updated academic year: ' . $data['year_name']);
            
            return redirect()->to('/admin/academic-years')
                ->with('success', 'Academic year updated successfully.');
        } else {
            return redirect()->back()
                ->with('error', 'Failed to update academic year.')
                ->withInput();
        }
    }
    
    /**
     * Activate academic year
     */
    public function activate($id = null)
    {
        if (!has_permission('academic_year.activate')) {
            return redirect()->back()->with('error', 'You do not have permission to activate academic years.');
        }
        
        $year = $this->academicYearModel->find($id);
        
        if (!$year) {
            return redirect()->to('/admin/academic-years')
                ->with('error', 'Academic year not found.');
        }
        
        if ($this->academicYearModel->activateYear($id)) {
            // Log audit
            $this->auditService->logUpdate('academic_year', $id, 'Activated academic year: ' . $year->year_name);
            
            return redirect()->to('/admin/academic-years')
                ->with('success', 'Academic year activated successfully.');
        } else {
            return redirect()->to('/admin/academic-years')
                ->with('error', 'Failed to activate academic year.');
        }
    }
    
    /**
     * Deactivate academic year
     */
    public function deactivate($id = null)
    {
        if (!has_permission('academic_year.edit')) {
            return redirect()->back()->with('error', 'You do not have permission to deactivate academic years.');
        }
        
        $year = $this->academicYearModel->find($id);
        
        if (!$year) {
            return redirect()->to('/admin/academic-years')
                ->with('error', 'Academic year not found.');
        }
        
        // Check if there's another active year
        $activeYear = $this->academicYearModel->getActiveYear();
        
        if ($activeYear && $activeYear->id == $id) {
            return redirect()->to('/admin/academic-years')
                ->with('error', 'Cannot deactivate the only active academic year. Please activate another year first.');
        }
        
        if ($this->academicYearModel->deactivateYear($id)) {
            // Log audit
            $this->auditService->logUpdate('academic_year', $id, 'Deactivated academic year: ' . $year->year_name);
            
            return redirect()->to('/admin/academic-years')
                ->with('success', 'Academic year deactivated successfully.');
        } else {
            return redirect()->to('/admin/academic-years')
                ->with('error', 'Failed to deactivate academic year.');
        }
    }
    
    /**
     * Delete academic year
     */
    public function delete($id = null)
    {
        if (!has_permission('academic_year.delete')) {
            return $this->response->setJSON(['success' => false, 'message' => 'You do not have permission to delete academic years.']);
        }
        
        $year = $this->academicYearModel->find($id);
        
        if (!$year) {
            return $this->response->setJSON(['success' => false, 'message' => 'Academic year not found.']);
        }
        
        if (!$this->academicYearModel->canDelete($id)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cannot delete this academic year. It is either active or has associated instructors/students.']);
        }
        
        $yearName = $year->year_name;
        
        if ($this->academicYearModel->delete($id)) {
            // Log audit
            $this->auditService->logDelete('academic_year', $id, 'Deleted academic year: ' . $yearName);
            
            return $this->response->setJSON(['success' => true, 'message' => 'Academic year deleted successfully.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to delete academic year.']);
        }
    }
}