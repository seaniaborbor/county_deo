<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;

class PdfGenerator
{
    protected $dompdf;
    
    public function __construct()
    {
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Serif');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $this->dompdf = new Dompdf($options);
    }
    
    /**
     * Set paper size and orientation
     */
    public function setPaper($size = 'A4', $orientation = 'portrait')
    {
        $this->dompdf->setPaper($size, $orientation);
        return $this;
    }
    
    /**
     * Set document title
     */
    public function setTitle($title)
    {
        $this->dompdf->setTitle($title);
        return $this;
    }
    
    /**
     * Set document author
     */
    public function setAuthor($author)
    {
        $this->dompdf->setAuthor($author);
        return $this;
    }
    
    /**
     * Generate PDF from HTML
     */
    public function generate($html, $filename = 'document.pdf')
    {
        $this->dompdf->loadHtml($html);
        $this->dompdf->render();
        
        // Output PDF
        $this->dompdf->stream($filename, ['Attachment' => true]);
        exit();
    }
}