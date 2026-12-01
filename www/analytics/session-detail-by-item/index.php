<?php
$sessionDetailReportConfig = [
    'type' => 'session-detail-by-item',
    'user_id' => '$ANONYMIZED_USER_ID',
    'session_id' => '22e797df-da86-4a1e-ac07-93b268ef349b'
];
?>
<style>
    .sdbi-button {
        height: 36px;
        font-family: 'Gilroy';
        font-style: normal;
        font-weight: 700;
        font-size: 17px;
        line-height: 100%;
        text-align: center;
        border-radius: 5px;
        border: 1px solid #0071CE ;
        padding: 8px;
        margin-right: 16px;
        margin-bottom: 16px;
        color: #0071CE;
        background-color: #FFFFFF;
    }

    .sdbi-button:hover {
        background: #E6F2FC;
    }

    .sdbi-button:focus {
        outline: 2px solid #0071CE;
        outline-offset: 2px;
    }

    .sdbi-button-selected {
        color: #FFFFFF;
        background-color: #0071CE;
    }
    .sdbi-button-selected:hover {
        background: linear-gradient(0deg, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), #0071CE;
    }
    .sdbi-button-selected:active {
        background: linear-gradient(0deg, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), linear-gradient(0deg, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), #0071CE;
    }
    .sdbi-button-selected:focus {
        outline: 2px solid #0071CE;
        outline-offset: 2px;
    }
</style>
<!-- Container for the reports api to load into -->
<h3 id="session-detail-report"><a href="#session-detail-report">Sessions Detail by Item Report</a></h3>
<p>Drill down into the student answer, score and correct answer for a session. Use the Extra Credit option to show the Extra Credit icon in the item header.</p>
<button class="sdbi-button sdbi-button-selected" id="sdbi-default">Default</button>
<button class="sdbi-button" id="sdbi-extracredit">Show Extra Credit</button>
<?php require 'session-detail-by-item-default.php' ?>
<?php require 'session-detail-by-item-extra-credit.php' ?>
<script>
const sdbiButtons = [
    {"sdbi-default": "sdbi-report-default"},
    {"sdbi-extracredit": "sdbi-report-extracredit"},
];
function hideAllSessionDetailByItemReports() {
    document.querySelectorAll('.sdbi-report').forEach((report) => {
        report.style.display = "none";
    });
}
function unselectAllSdbiButtons() {
    document.querySelectorAll('.sdbi-button').forEach((button) => {
        button.classList.remove('sdbi-button-selected');
        button.setAttribute('aria-pressed', 'false');
    });
}
sdbiButtons.forEach((button) => {
    const buttonId = Object.keys(button)[0];
    const reportId = button[buttonId];
    const reportButton = document.getElementById(buttonId);
     reportButton.setAttribute('aria-pressed', reportButton.classList.contains('sdbi-button-selected') ? 'true' : 'false');
     reportButton.addEventListener('click', function (e) {
        hideAllSessionDetailByItemReports();
        document.getElementById(reportId).style.display = 'block';
        unselectAllSdbiButtons();
         e.currentTarget.classList.add('sdbi-button-selected');
         e.currentTarget.setAttribute('aria-pressed', 'true');
    });
});
</script>
