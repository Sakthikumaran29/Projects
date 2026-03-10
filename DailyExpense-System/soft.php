<?php
include("session.php");
$currentPage = basename($_SERVER['PHP_SELF']);
$update = false;
$del = false;
$expenseamount = "";
$expensedate = date("Y-m-d");
$expensecategory = "Entertainment";

// Add Expense from extracted data
if (isset($_POST['extracted_expense'])) {
    $expenseamount = $_POST['expenseamount'];
    $expensedate = $_POST['expensedate'];
    $expensecategory = $_POST['expensecategory'];

    $expenses = "INSERT INTO expenses (user_id, expense, expensedate, expensecategory) VALUES ('$userid', '$expenseamount', '$expensedate', '$expensecategory')";
    $result = mysqli_query($con, $expenses) or die("Something Went Wrong!");
    echo json_encode(["success" => "Expense Added Successfully"]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Expense Manager - Softcopy</title>
<style>
/* Softcopy Module Styling */
.container {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    padding: 10px;
    margin-top: 10px; /* Reduced from 20px to 10px to move it upwards */
    max-width: 600px;
}

h3 {
    color: #343a40;
font-weight: bold;                                  
    margin-top: -10px; /* Moves the heading slightly upwards */
}


form {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 20px;
}

input[type="file"] {
    margin-bottom: 15px;
    padding:8px;    
    border: 1px solid #ced4da;
    border-radius: 5px;
    width: 100%;
    max-width: 350px;
    font-size: 14px;
    background: white;
    cursor: pointer;
}

button {
    background-color: #007bff;
    color: #fff;
    padding: 8px 20px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s ease-in-out;
}

button:hover {
    background-color: #0056b3;
}

#responseMessage, #extractedText {
    color: #495057;
    font-weight: 500;
    margin-top: 15px;
    text-align: center;
}

body {
    background:#f8f9fa;
}

/* Sidebar */
#sidebar-wrapper {
    width: 250px;
    min-height: 100vh;
    background: #fff;
}

/* Page content */
#page-content-wrapper {
    width: 100%;
    padding: 15px;
}

/* Bottom Nav */
.mobile-bottom-nav {
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 60px;
    background: #ffffff;
    border-top: 1px solid #ddd;
    display: flex;
    justify-content: space-around;
    align-items: center;
    z-index: 1050;
}

.mobile-bottom-nav a {
    text-align: center;
    color: #6c757d;
    font-size: 12px;
    text-decoration: none;
}

.mobile-bottom-nav a span {
    display: block;
    margin: auto;
}

.mobile-bottom-nav a.active {
    color: #28a745;
    font-weight: 600;
}

/* 🔥 MOBILE VIEW */
@media (max-width: 768px) {
    #sidebar-wrapper {
        display: none !important;
    }
    #page-content-wrapper {
        padding-bottom: 80px;
    }
}

/* 🔥 DESKTOP VIEW */
@media (min-width: 769px) {
    .mobile-bottom-nav {
        display: none;
    }
}
</style>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="js/feather.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tesseract.js/2.1.1/tesseract.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.min.js"></script>
</head>
<body>

<div class="d-flex">

<!-- ===== SIDEBAR (DESKTOP ONLY) ===== -->
<div id="sidebar-wrapper" class="border-right">
    <div class="text-center p-3">
        <img src="<?= $userprofile ?>" class="rounded-circle" width="90">
        <h6 class="mt-2"><?= $username ?></h6>
        <small><?= $useremail ?></small>
    </div>

    <div class="list-group list-group-flush">
        <a href="index.php" class="list-group-item">Dashboard</a>
        <a href="add_expense.php" class="list-group-item">Add Expense</a>
        <a href="soft.php" class="list-group-item active">Soft Copy</a>
        <a href="manage_expense.php" class="list-group-item">Manage</a>
        <a href="profile.php" class="list-group-item">Profile</a>
        <a href="logout.php" class="list-group-item text-danger">Logout</a>
    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="container"> 
<h3 class="mt-4 text-center">Softcopy Module</h3> 
<hr>
 <form id="uploadForm" enctype="multipart/form-data">
 <input type="file" id="fileInput" name="file" accept=".pdf,.jpg,.jpeg,.png">
 <button type="submit">Upload</button>
 </form> 
</div>

<!-- ===== MOBILE BOTTOM NAV ===== -->
<nav class="mobile-bottom-nav">
    <a href="index.php" class="<?=($currentPage=='index.php')?'active':''?>">
        <span data-feather="home"></span>Home
    </a>
    <a href="add_expense.php" class="<?=($currentPage=='add_expense.php')?'active':''?>">
        <span data-feather="plus-circle"></span>Add
    </a>
    <a href="soft.php" class="<?=($currentPage=='soft.php')?'active':''?>">
        <span data-feather="file-text"></span>Bill
    </a>
    <a href="manage_expense.php" class="<?=($currentPage=='manage_expense.php')?'active':''?>">
        <span data-feather="dollar-sign"></span>Manage
    </a>
    <a href="profile.php" class="<?=($currentPage=='profile.php')?'active':''?>">
        <span data-feather="user"></span>Profile
    </a>
</nav>

<script src="js/jquery.slim.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/Chart.min.js"></script>
<script>
pdfjsLib.GlobalWorkerOptions.workerSrc = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.11.338/pdf.worker.min.js";

$(document).ready(function() {
    console.log("Tesseract.js is loaded:", Tesseract);
});

$("#uploadForm").on("submit", function(event) {
    event.preventDefault();
    let file = $("#fileInput")[0].files[0];
    if (!file) {
        alert("Please select a file.");
        return;
    }
    
    let fileType = file.name.split('.').pop().toLowerCase();
    if (fileType === 'pdf') {
        detectPDFType(file);
    } else {
        processImage(file);
    }
});

function detectPDFType(file) {
    let fileReader = new FileReader();
    fileReader.onload = function() {
        let typedArray = new Uint8Array(this.result);
        pdfjsLib.getDocument(typedArray).promise.then(pdf => {
            pdf.getPage(1).then(page => {
                page.getTextContent().then(text => {
                    if (text.items.length > 0) {
                        processPDF(file);
                    } else {
                        extractTextFromPDFImages(file);
                    }
                });
            });
        });
    };
    fileReader.readAsArrayBuffer(file);
}

function processPDF(file) {
    let fileReader = new FileReader();
    fileReader.onload = function() {
        let typedArray = new Uint8Array(this.result);
        pdfjsLib.getDocument(typedArray).promise.then(pdf => {
            let textContent = "";
            let promises = [];

            for (let i = 1; i <= pdf.numPages; i++) {
                promises.push(pdf.getPage(i).then(page => {
                    return page.getTextContent().then(text => {
                        text.items.forEach(item => {
                            textContent += item.str + " ";
                        });
                    });
                }));
            }
            
            Promise.all(promises).then(() => {
                processExtractedText(textContent);
            });
        });
    };
    fileReader.readAsArrayBuffer(file);
}

function extractTextFromPDFImages(file) {
    let fileReader = new FileReader();
    fileReader.onload = function() {
        let typedArray = new Uint8Array(this.result);
        pdfjsLib.getDocument(typedArray).promise.then(pdf => {
            let promises = [];

            for (let i = 1; i <= pdf.numPages; i++) {
                promises.push(pdf.getPage(i).then(page => {
                    let scale = 2;
                    let viewport = page.getViewport({ scale: scale });
                    let canvas = document.createElement("canvas");
                    let context = canvas.getContext("2d");
                    canvas.width = viewport.width;
                    canvas.height = viewport.height;

                    let renderContext = {
                        canvasContext: context,
                        viewport: viewport
                    };
                    return page.render(renderContext).promise.then(() => {
                        return Tesseract.recognize(canvas, 'eng', { logger: m => console.log(m) })
                            .then(({ data: { text } }) => text);
                    });
                }));
            }
            
            Promise.all(promises).then(texts => {
                processExtractedText(texts.join(" "));
            });
        });
    };
    fileReader.readAsArrayBuffer(file);
}

function processImage(imageFile) {
    let reader = new FileReader();
    reader.onload = function(event) {
        Tesseract.recognize(event.target.result, 'eng', {
            logger: m => console.log(m)
        }).then(({ data: { text } }) => {
            processExtractedText(text);
        }).catch(error => console.error("OCR Error:", error));
    };
    reader.readAsDataURL(imageFile);
}

function processExtractedText(text) {
    console.log("Extracted Text:", text);
    $("#extractedText").text(text);
    analyzeExpense(text);
}

async function analyzeExpense(text) {
    try {
        const response = await fetch("https://api.openai.com/v1/chat/completions", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Authorization": "Bearer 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"
            },
            body: JSON.stringify({
                model: "gpt-4",
                messages: [
                    { role: "system", content: "You are an AI assistant that extracts key expense details from receipt text." },
                    { role: "user", content: `Extract the expense type, total amount, and date from the following receipt text:\n\n${text}` }
                ],
                max_tokens: 100
            })
        });

        const data = await response.json();

        if (!response.ok) {
            console.error("OpenAI API Error:", data);
            return;
        }

        const extractedInfo = data.choices?.[0]?.message?.content?.trim();
        if (extractedInfo) {
            const parsedData = parseExpenseData(extractedInfo);
           parsedData.expenseType = categorizeExpense(parsedData.expenseType);
            const expenseType = parsedData.expenseType || "Unknown";
            const expenseDate = parsedData.expenseDate || "Unknown";
            const totalAmount = parsedData.totalAmount || "Unknown";
            saveExpense(parsedData);
        } else {
            console.error("No valid prediction received.");
        }
    } catch (error) {
        console.error("Error fetching OpenAI API:", error);
    }
}

function categorizeExpense(expenseType) {
    if (!expenseType) return "Others";

    const categories = {
        "medicine": ["pharmacy", "medication", "prescription", "hospital", "clinic", "doctor"],
        "food": ["restaurant", "grocery", "supermarket", "snacks", "coffee", "dining", "lunch", "dinner", "breakfast"],
        "bills and recharges": ["electricity", "water", "internet", "mobile", "recharge", "utility", "subscription"],
        "entertainment": ["movie", "cinema", "concert", "game", "sports", "theater", "netflix", "spotify", "amusement"],
        "clothings": ["clothes", "shirt", "jeans", "jacket", "dress", "shoes", "fashion", "shopping"],
        "rent": ["apartment", "house rent", "lease", "rental", "landlord"],
        "household items": ["furniture", "appliance", "cleaning", "home decor", "kitchen", "utensils", "tools"]
    };

    for (const [category, keywords] of Object.entries(categories)) {
        if (keywords.some(keyword => expenseType.toLowerCase().includes(keyword))) {
            return category;
        }
    }

    return "Others"; // Default category
}

function formatDate(inputDate) {
    const dateParts = inputDate.includes("/") ? inputDate.split("/") : inputDate.split("-");
    
    if (dateParts.length === 3) {
        let [day, month, year] = dateParts;

        // Ensure the format is yyyy-MM-dd
        if (year.length === 4) { 
            // Guess the format (MM/dd/yyyy or dd/MM/yyyy)
            if (parseInt(day) > 12) {
                // Likely dd/MM/yyyy → Convert to yyyy-MM-dd
                return `${year}-${month.padStart(2, "0")}-${day.padStart(2, "0")}`;
            } else {
                // Likely MM/dd/yyyy → Convert to yyyy-MM-dd
                return `${year}-${day.padStart(2, "0")}-${month.padStart(2, "0")}`;
            }
        }
    }

    return "Invalid Date";
}

function parseExpenseData(text) {
    const lines = text.split("\n");
    let expenseType = "Unknown";
    let totalAmount = "0";
    let expenseDate = "";

    lines.forEach(line => {
        if (line.toLowerCase().includes("amount")) {
            totalAmount = line.replace(/[^0-9.]/g, "");
        }
        if (line.toLowerCase().includes("date")) {
            expenseDate = line.replace(/[^0-9-\/]/g, "");
            expenseDate = formatDate(expenseDate);
        }
        if (line.toLowerCase().includes("type")) {
            expenseType = line.split(":")[1]?.trim() || "Unknown";
        }
    });
    return { expenseType, totalAmount, expenseDate };
}

function saveExpense({ expenseType, totalAmount, expenseDate }) {
    fetch("soft.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `extracted_expense=true&expenseamount=${totalAmount}&expensedate=${expenseDate}&expensecategory=${expenseType}`
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alert("Expense added successfully!");
        } else {
            alert("Error adding expense: " + result.error);
        }
    })
    .catch(error => console.error("Fetch Error:", error));
}

    document.addEventListener("DOMContentLoaded", function () {
        feather.replace(); // This will replace all data-feather elements with actual SVG icons
    });

$("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });

</script>
<script>
    feather.replace();
</script>
</body>
</html>
