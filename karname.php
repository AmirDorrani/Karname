<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);


$lessons = array(
    "فارسی" => 18,
    "ریاضی" => 17,
    "تاریخ" => 19,
    "فیزیک" => 8,
    "شیمی" => 9
);

// محاسبات
$count = count($lessons);
$sum = array_sum($lessons);
$average = $sum / $count;
$max = max($lessons);
$min = min($lessons);

$pass = 0;
$fail = 0;

foreach ($lessons as $score) {
    if ($score >= 10) $pass++;
    else $fail++;
}

// HTML + CSS برای زیبایی
echo "
<!DOCTYPE html>
<html lang='fa'>
<head>
<meta charset='UTF-8'>
<title>کارنامه</title>
<style>
    body {
        background-color: #f4f6f8;
        font-family: Tahoma;
        direction: rtl;
        text-align: center;
        margin-top: 50px;
    }
    table {
        margin: 0 auto;
        border-collapse: collapse;
        width: 350px;
        box-shadow: 0 0 15px rgba(0,0,0,0.2);
        background-color: #ffffff;
    }
    th {
        background-color: #4a4a4a;
        color: white;
        padding: 10px;
        font-size: 16px;
    }
    td {
        padding: 8px;
        font-size: 15px;
    }
    tr:nth-child(even) { background-color: #f9f9f9; }
    tr:hover { background-color: #e6f2ff; }
    .pass { background-color: #d6f5d6; }
    .fail { background-color: red ; }
    .summary-row {
        background-color: ;
        font-weight: bold;
    }
    .divider {
        background-color: #ccc;
        height: 5px;
    }
    h2 {
        color: #333;
    }
</style>
</head>
<body>
<h2>📘 کارنامه</h2>

<table border='1'>
<tr>
    <th>نام درس</th>
    <th>نمره</th>
</tr>
";

// نمرات درس‌ها
foreach ($lessons as $name => $score) {
    $rowClass = ($score >= 10) ? "pass" : "fail";
    echo "<tr class='$rowClass'>
            <td>$name</td>
            <td>$score</td>
          </tr>";
}

// خط جداکننده
echo "<tr><td colspan='2' class='divider'></td></tr>";

// بخش آمار
echo "
<tr class='summary-row'><td>تعداد دروس</td><td>$count</td></tr>
<tr class='summary-row'><td>مجموع نمرات</td><td>$sum</td></tr>
<tr class='summary-row'><td>میانگین نمرات</td><td>" . round($average, 2) . "</td></tr>
<tr class='summary-row'><td>بیشترین نمره</td><td>$max</td></tr>
<tr class='summary-row'><td>کمترین نمره</td><td>$min</td></tr>
<tr class='summary-row'><td>تعداد قبول‌شده‌ها</td><td>$pass</td></tr>
<tr class='summary-row'><td>تعداد رد‌شده‌ها</td><td>$fail</td></tr>
";

echo "</table>
</body>
</html>";
?>