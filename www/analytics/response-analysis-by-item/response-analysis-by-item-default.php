<?php
use LearnositySdk\Request\Init;
$responseAnalysisReportConfigDefault = array_merge($responseAnalysisReportConfig, [
    'id' => 'response-analysis-default'
]);
$InitResponseAnalysisDefault = new Init('reports', $security, $consumer_secret, [
    'reports' => [
        $responseAnalysisReportConfigDefault
    ],
]);
//used by the initialisation preview modal on the page
$signedRequest = $InitResponseAnalysisDefault->generate();
?>
<div class="rabi-report" id="rabi-report-default">
    <div class="learnosity-report" id="response-analysis-default"></div>
</div>
<script>
    const responseAnalysisAppDefault = LearnosityReports.init(<?= $InitResponseAnalysisDefault->generate(); ?>);
</script>
