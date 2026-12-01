<?php
use LearnositySdk\Request\Init;
$sessionDetailReportConfigDefault = array_merge($sessionDetailReportConfig, ['id' => 'session-detail-default']);
$InitSessionDetailDefault = new Init('reports', $security, $consumer_secret, [
    'reports' => [
        $sessionDetailReportConfigDefault
    ],
]);
?>
<div class="sdbi-report" id="sdbi-report-default">
    <div class="learnosity-report" id="session-detail-default"></div>
</div>
<script>
    const sessionDetailAppDefault = LearnosityReports.init(<?= $InitSessionDetailDefault->generate(); ?>);
</script>
