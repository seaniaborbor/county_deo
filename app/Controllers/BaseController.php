<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 */
class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = ['form', 'url', 'html', 'text', 'cookie', 'filesystem'];

    /**
     * Session instance
     *
     * @var \CodeIgniter\Session\Session
     */
    protected $session;

    /**
     * Validation instance
     *
     * @var \CodeIgniter\Validation\Validation
     */
    protected $validation;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->session = \Config\Services::session();
        $this->validation = \Config\Services::validation();
        
        // Load helpers after session is initialized
        helper(['audit', 'date', 'permission', 'ui']);
        
        // Set timezone
        date_default_timezone_set('Africa/Monrovia');
    }
    
    /**
     * Send JSON response
     */
    protected function respond($data, $status = 200)
    {
        return $this->response->setStatusCode($status)->setJSON($data);
    }
    
    /**
     * Send error response
     */
    protected function respondError($message, $status = 400)
    {
        return $this->respond(['error' => true, 'message' => $message], $status);
    }
    
    /**
     * Send success response
     */
    protected function respondSuccess($message, $data = null)
    {
        return $this->respond(['success' => true, 'message' => $message, 'data' => $data], 200);
    }
}