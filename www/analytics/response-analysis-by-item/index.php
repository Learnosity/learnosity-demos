<?php require 'response-analysis-by-item-config.php'; ?>
<style>
    .rabi-button {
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

    .rabi-button:hover {
        background: #E6F2FC;
    }

    .rabi-button:focus {
        outline: 2px solid #0071CE;
        outline-offset: 2px;
    }

    .rabi-button-selected {
        color: #FFFFFF;
        background-color: #0071CE;
    }
    .rabi-button-selected:hover {
        background: linear-gradient(0deg, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), #0071CE;
    }
    .rabi-button-selected:active {
        background: linear-gradient(0deg, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), linear-gradient(0deg, rgba(0, 0, 0, 0.2), rgba(0, 0, 0, 0.2)), #0071CE;
    }
    .rabi-button-selected:focus {
        outline: 2px solid #0071CE;
        outline-offset: 2px;
    }
</style>
<button class="rabi-button rabi-button-selected" id="rabi-default">Default</button>
<button class="rabi-button" id="rabi-extracredit">Show Extra Credit</button>
<?php require 'response-analysis-by-item-default.php' ?>
<?php require 'response-analysis-by-item-extra-credit.php' ?>
<script>
const rabiButtons = [
    {"rabi-default": "rabi-report-default"},
    {"rabi-extracredit": "rabi-report-extracredit"},
];
function hideAllResponseAnalysisByItemReports() {
    document.querySelectorAll('.rabi-report').forEach((report) => {
        report.style.display = "none";
    });
}
function unselectAllRabiButtons() {
    document.querySelectorAll('.rabi-button').forEach((button) => {
        button.classList.remove('rabi-button-selected');
        button.setAttribute('aria-pressed', 'false');
    });
}
rabiButtons.forEach((button) => {
    const buttonId = Object.keys(button)[0];
    const reportId = button[buttonId];
    const reportButton = document.getElementById(buttonId);
    reportButton.setAttribute('aria-pressed', reportButton.classList.contains('rabi-button-selected') ? 'true' : 'false');
    reportButton.addEventListener('click', function (e) {
        hideAllResponseAnalysisByItemReports();
        document.getElementById(reportId).style.display = 'block';
        unselectAllRabiButtons();
        e.currentTarget.classList.add('rabi-button-selected');
        e.currentTarget.setAttribute('aria-pressed', 'true');
    });
});
</script>
