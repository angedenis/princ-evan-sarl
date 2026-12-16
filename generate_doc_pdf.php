<?php
require_once __DIR__ . '/vendor/autoload.php';
use Mpdf\Mpdf;

$doc = file_get_contents(__DIR__ . '/DOC_QUESTIONS_CHAT_SOGEMAD.md');
$mpdf = new Mpdf();
$mpdf->WriteHTML('<h1>Documentation des questions prises en charge par le chat SOGEMAD</h1>');
$mpdf->WriteHTML(nl2br(htmlentities($doc)));
$mpdf->Output(__DIR__ . '/DOC_QUESTIONS_CHAT_SOGEMAD.pdf', \Mpdf\Output\Destination::FILE);
echo "PDF généré : DOC_QUESTIONS_CHAT_SOGEMAD.pdf";
