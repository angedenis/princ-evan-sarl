<?php

namespace App\Services;

use DocRaptor\DocApi;
use DocRaptor\Doc;
use DocRaptor\PrinceOptions;
class GeneratePdf
{
    protected $docraptor;
    protected $prince_options;

    public function __construct()
    {
        $this->docraptor = new DocApi();
        $this->prince_options = new PrinceOptions();

        $this->docraptor->getConfig()->setUsername(env('DOCRAPTOR_API_KEY'));
    }

    public function generatePDF($html, $filename)
    {
        $doc = new Doc();
        $doc->setPrinceOptions($this->prince_options);
        $doc->setJavascript(true);
        $doc->setName($filename);
        $doc->setDocumentContent($html);
        $doc->setDocumentType("pdf");

        return $this->docraptor->createDoc($doc);
    }
}
