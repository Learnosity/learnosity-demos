<?php
use LearnositySdk\Request\Init;
$responseAnalysisReportConfigExtraCredit = array_merge($responseAnalysisReportConfig, [
    'id' => 'response-analysis-extracredit',
    'show_extra_credit' => true
]);
$InitResponseAnalysisExtraCredit = new Init('reports', $security, $consumer_secret, [
    'reports' => [
        $responseAnalysisReportConfigExtraCredit
    ],
]);
?>
<div class="rabi-report" id="rabi-report-extracredit" style="display: none;">
    <div class="learnosity-report" id="response-analysis-extracredit"></div>
</div>
<script>
    const responseAnalysisAppExtraCredit = LearnosityReports.init(<?= $InitResponseAnalysisExtraCredit->generate(); ?>);
</script>
