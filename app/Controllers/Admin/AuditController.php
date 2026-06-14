<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AuditTrailModel;
use App\Models\UserModel;
use App\Services\AuditService;

class AuditController extends BaseController
{
    protected $auditModel;
    protected $userModel;
    protected $auditService;
    
    public function __construct()
    {
        $this->auditModel = new AuditTrailModel();
        $this->userModel = new UserModel();
        $this->auditService = new AuditService();
    }
    
    /**
     * Display audit trail
     */
    public function index()
    {
        $perPage = 20;
        $page = $this->request->getGet('page') ?? 1;
        $offset = ($page - 1) * $perPage;
        
        $action = $this->request->getGet('action');
        $module = $this->request->getGet('module');
        $userId = $this->request->getGet('user_id');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        
        // Build query
        $query = $this->auditModel->select('audit_trails.*, users.username, users.email')
            ->join('users', 'users.id = audit_trails.user_id', 'left');
        
        if ($action) {
            $query->where('audit_trails.action', $action);
        }
        
        if ($module) {
            $query->where('audit_trails.module', $module);
        }
        
        if ($userId) {
            $query->where('audit_trails.user_id', $userId);
        }
        
        if ($dateFrom) {
            $query->where('audit_trails.created_at >=', $dateFrom . ' 00:00:00');
        }
        
        if ($dateTo) {
            $query->where('audit_trails.created_at <=', $dateTo . ' 23:59:59');
        }
        
        $total = clone $query;
        $totalCount = $total->countAllResults(false);
        
        $auditLogs = $query->orderBy('audit_trails.created_at', 'DESC')
            ->limit($perPage, $offset)
            ->findAll();
        
        // Get filter options
        $actions = $this->auditModel->distinct()->select('action')->findAll();
        $modules = $this->auditModel->distinct()->select('module')->findAll();
        $users = $this->userModel->select('id, username, email')->findAll();
        
        // Get statistics
        $stats = [
            'total' => $this->auditModel->countAllResults(),
            'today' => $this->auditModel->where('DATE(created_at)', date('Y-m-d'))->countAllResults(),
            'this_week' => $this->auditModel->where('created_at >=', date('Y-m-d', strtotime('-7 days')))->countAllResults(),
            'this_month' => $this->auditModel->where('MONTH(created_at)', date('m'))->where('YEAR(created_at)', date('Y'))->countAllResults(),
            'by_action' => [],
            'by_module' => []
        ];
        
        // Get counts by action
        foreach ($actions as $act) {
            $stats['by_action'][$act->action] = $this->auditModel->where('action', $act->action)->countAllResults();
        }
        
        // Get counts by module
        foreach ($modules as $mod) {
            $stats['by_module'][$mod->module] = $this->auditModel->where('module', $mod->module)->countAllResults();
        }
        
        $data = [
            'title' => 'Audit Trail',
            'page_title' => 'System Audit Log',
            'audit_logs' => $auditLogs,
            'total_count' => $totalCount,
            'per_page' => $perPage,
            'current_page' => $page,
            'pager' => \Config\Services::pager(),
            'stats' => $stats,
            'actions' => $actions,
            'modules' => $modules,
            'users' => $users,
            'filters' => [
                'action' => $action,
                'module' => $module,
                'user_id' => $userId,
                'date_from' => $dateFrom,
                'date_to' => $dateTo
            ]
        ];
        
        return view('admin/audit/index', $data);
    }
    
    /**
     * View audit log details
     */
    public function view($id = null)
    {
        $log = $this->auditModel->select('audit_trails.*, users.username, users.email')
            ->join('users', 'users.id = audit_trails.user_id', 'left')
            ->where('audit_trails.id', $id)
            ->first();
        
        if (!$log) {
            return redirect()->to('/admin/audit')
                ->with('error', 'Audit log not found.');
        }
        
        $data = [
            'title' => 'Audit Log Details',
            'page_title' => 'Audit Log Details',
            'log' => $log
        ];
        
        return view('admin/audit/view', $data);
    }
    
    /**
     * Clear old audit logs
     */
    public function clearOld()
    {
        $days = $this->request->getPost('days') ?? 90;
        
        $date = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        $deleted = $this->auditModel->where('created_at <', $date)->delete();
        
        $this->auditService->logDelete('audit', 0, "Cleared audit logs older than {$days} days. {$deleted} records deleted.");
        
        return redirect()->to('/admin/audit')
            ->with('success', "{$deleted} old audit records cleared successfully.");
    }
    
    /**
     * Export audit logs
     */
    public function export()
    {
        $action = $this->request->getGet('action');
        $module = $this->request->getGet('module');
        $dateFrom = $this->request->getGet('date_from');
        $dateTo = $this->request->getGet('date_to');
        $format = $this->request->getGet('format') ?? 'csv';
        
        // Build query
        $query = $this->auditModel->select('audit_trails.*, users.username, users.email')
            ->join('users', 'users.id = audit_trails.user_id', 'left');
        
        if ($action) {
            $query->where('audit_trails.action', $action);
        }
        
        if ($module) {
            $query->where('audit_trails.module', $module);
        }
        
        if ($dateFrom) {
            $query->where('audit_trails.created_at >=', $dateFrom . ' 00:00:00');
        }
        
        if ($dateTo) {
            $query->where('audit_trails.created_at <=', $dateTo . ' 23:59:59');
        }
        
        $logs = $query->orderBy('audit_trails.created_at', 'DESC')->findAll();
        
        $this->auditService->logExport('audit', 'Exported audit logs');
        
        if ($format == 'csv') {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="audit_logs_' . date('Y-m-d') . '.csv"');
            
            $output = fopen('php://output', 'w');
            
            // Headers
            fputcsv($output, ['ID', 'User', 'Email', 'Action', 'Module', 'Record ID', 'Description', 'IP Address', 'Timestamp']);
            
            // Data
            foreach ($logs as $log) {
                fputcsv($output, [
                    $log->id,
                    $log->username ?? 'System',
                    $log->email ?? 'N/A',
                    $log->action,
                    $log->module,
                    $log->record_id ?? 'N/A',
                    $log->description ?? 'N/A',
                    $log->ip_address ?? 'N/A',
                    $log->created_at
                ]);
            }
            
            fclose($output);
            exit();
        }
        
        return redirect()->to('/admin/audit')
            ->with('error', 'Export format not supported.');
    }
    
    /**
     * Get activity chart data (AJAX)
     */
    public function chartData()
    {
        $days = $this->request->getGet('days') ?? 30;
        
        $data = $this->auditModel->getActivitySummary($days);
        
        $labels = [];
        $values = [];
        
        foreach ($data as $item) {
            $labels[] = date('d M', strtotime($item->date));
            $values[] = $item->total;
        }
        
        return $this->response->setJSON([
            'labels' => $labels,
            'values' => $values
        ]);
    }
}