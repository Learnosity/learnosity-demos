<?php
$responseAnalysisReportConfig = [
    "type" => "response-analysis-by-item",
    "session_ids" => [
        "a8df0f45-2bfd-4d6c-9de1-20200224c001",
        "a8df0f45-2bfd-4d6c-9de1-20200224c002",
        "a8df0f45-2bfd-4d6c-9de1-20200224c003",
        "a8df0f45-2bfd-4d6c-9de1-20200224c004",
        "a8df0f45-2bfd-4d6c-9de1-20200224c005",
        "a8df0f45-2bfd-4d6c-9de1-20200224c006",
        "a8df0f45-2bfd-4d6c-9de1-20200224c007",
        "a8df0f45-2bfd-4d6c-9de1-20200224c008",
        "a8df0f45-2bfd-4d6c-9de1-20200224c009",
        "a8df0f45-2bfd-4d6c-9de1-20200224c010",
        "a8df0f45-2bfd-4d6c-9de1-20200224c011",
    ],
    "users" => [
        ["id" => "user_20200224c_00001", "name" => "Milhouse Vanhouten"],
        ["id" => "user_20200224c_00002", "name" => "Bart Simpson"],
        ["id" => "user_20200224c_00003", "name" => "Sherri Mackleberry"],
        ["id" => "user_20200224c_00004", "name" => "Nelson Muntz"],
        ["id" => "user_20200224c_00005", "name" => "Terri Mackleberry"],
        ["id" => "user_20200224c_00006", "name" => "Lewis Clark"],
        ["id" => "user_20200224c_00007", "name" => "Adrian Belew"],
        ["id" => "user_20200224c_00008", "name" => "Martin Prince"],
        ["id" => "user_20200224c_00009", "name" => "Wendell Borton"],
        ["id" => "user_20200224c_00010", "name" => "Nina Skalka"],
        ["id" => "user_20200224c_00011", "name" => "Sophie Jensen"],
    ],
    "item_reference_map" => [
        ["reference" => "251b5031-c599-42eb-bb71-31618e64da7c", "name" => "Item 1" ],
        ["reference" => "e03b6848-5867-4faa-bb5b-c66c476d8d9e", "name" => "Item 2" ],
        ["reference" => "c2632a15-a6e7-4a04-8e5b-2cd4ed4f5014", "name" => "Item 3" ],
        ["reference" => "e0860cf5-96e9-4423-86ec-d5725a064c67", "name" => "Item 4" ],
        ["reference" => "2bcd812a-05a6-4eef-9fd7-bc72380d09cd", "name" => "Item 5" ],
        ["reference" => "258c7f0e-741a-4fed-81e6-806a47fc0e05", "name" => "Item 6" ],
        ["reference" => "5ec3d1b8-5f2c-4fc2-bf7d-85ac344cadc4", "name" => "Item 7" ],
        ["reference" => "58b10b76-52a2-4fe5-8240-dfd8d4f762a4", "name" => "Item 8" ],
        ["reference" => "6757382b-910c-4ab0-add3-8695371a3f38", "name" => "Item 9" ],
        ["reference" => "f5a9d072-4449-4eae-a878-082889f80757", "name" => "Item 10"]
    ]
];
?>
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
<!-- Container for the reports api to load into -->
<h3 id="response-analysis-by-item">Response Analysis by Item</h3>
<p>See a summary of class responses at a glance:</p>
<ul>
    <li>Click on an Item header to drill into the detail view and see full responses.</li>
    <li>Within the detail view, click on student names to highlight groupings of students who responded the same way.</li>
    <li>Use the Extra Credit option to show the Extra Credit icon in the item header.</li>
</ul>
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
function unselectAllSdbiButtons() {
    document.querySelectorAll('.rabi-button').forEach((button) => {
        button.classList.remove('rabi-button-selected');
    });
}
rabiButtons.forEach((button) => {
    const buttonId = Object.keys(button)[0];
    const reportId = button[buttonId];
    document.getElementById(buttonId).addEventListener('click', function (e) {
        hideAllResponseAnalysisByItemReports();
        document.getElementById(reportId).style.display = 'block';
        unselectAllSdbiButtons();
        e.target.classList.add('rabi-button-selected');
    });
});
</script>
