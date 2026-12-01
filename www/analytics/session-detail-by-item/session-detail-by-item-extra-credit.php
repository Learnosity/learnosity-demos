<?php
use LearnositySdk\Request\Init;
$sessionDetailReportConfigExtraCredit = array_merge($sessionDetailReportConfig, [
    'id' => 'session-detail-extracredit',
    'show_extra_credit' => true
]);
$InitSessionDetailExtraCredit = new Init('reports', $security, $consumer_secret, [
    'reports' => [
        $sessionDetailReportConfigExtraCredit
    ],
]);
?>
<div class="sdbi-report" id="sdbi-report-extracredit" style="display: none;">
    <div class="learnosity-report" id="session-detail-extracredit"></div>
</div>
<script>
    const sessionDetailAppExtraCredit = LearnosityReports.init(<?= $InitSessionDetailExtraCredit->generate(); ?>);
</script>
