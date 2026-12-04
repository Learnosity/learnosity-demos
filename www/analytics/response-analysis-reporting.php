<?php

//common environment attributes including search paths. not specific to Learnosity
include_once '../env_config.php';

//site scaffolding
include_once 'includes/header.php';

//common Learnosity config elements including API version control vars
include_once '../lrn_config.php';

use LearnositySdk\Request\Init;
use LearnositySdk\Utils\Uuid;

$security = [
    'consumer_key' => $consumer_key,
    'domain'       => $domain
];
?>
<script src="<?php echo $url_reports; ?>"></script>
    <div class="jumbotron section">
        <div class="toolbar">
            <ul class="list-inline">
                <li data-toggle="tooltip" data-original-title="Preview API Initialisation Object"><a href="#"  data-toggle="modal" data-target="#initialisation-preview" aria-label="Preview API Initialisation Object"><span class="glyphicon glyphicon-search"></span></a></li>
                <li data-toggle="tooltip" data-original-title="Visit the documentation"><a href="https://help.learnosity.com/hc/en-us/sections/22502724634653-Learnosity-Analytics" title="Documentation"><span class="glyphicon glyphicon-book"></span></a></li>
            </ul>
        </div>
        <div class="overview">
            <h2>Response Analysis Reporting</h2>
            <p>Our out-of-the-box response analysis report lets educators view a summary of students’ responses at a glance so they can quickly identify common misconceptions and take targeted actions to address individual or group needs.</p>
        </div>
    </div>
    <div class="section pad-sml">
        <!-- Container for the reports api to load into -->
        <h3 id="response-analysis-by-item">Response Analysis by Item</h3>
        <p>See a summary of class responses at a glance:</p>
        <ul>
            <li>Click on an Item header to drill into the detail view and see full responses.</li>
            <li>Within the detail view, click on student names to highlight groupings of students who responded the same way.</li>
            <li>Click on Show Extra Credit to display an icon for extra credit Items, in the Item header when extra credit in all sessions, or in individual cells when extra credit in only some sessions.</li>
        </ul>
        <?php require 'response-analysis-by-item/index.php'; ?>
    </div>
<?php
//the initialisation preview modal requires $signedRequest
$signedRequest = $InitResponseAnalysisDefault->generate();
include_once 'views/modals/initialisation-preview.php';
include_once 'includes/footer.php';
