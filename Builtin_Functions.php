<?php
declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');

$pageTitle = 'BUILT-IN FUNCTIONS BAUTISTA';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo $pageTitle; ?></title>

    <style>
    .schedule-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Helvetica Neue', Arial, sans-serif;
        font-size: 0.9rem;
        table-layout: fixed; /* ensure columns align across tables */
    }

    .schedule-table caption {
        text-align: left;
        font-size: 1.5rem;
        font-weight: bold;
        margin: 0 0 12px 0; /* tighter spacing like the template */
    }

    .schedule-table thead th {
        padding: 12px;
        background-color: #2c3e50;
        color: white;
        font-weight: 600;
        text-align: left;
    }

    /* set consistent column widths so columns line up across tables */
    .schedule-table thead th:first-child { width: 30%; }
    .schedule-table thead th:nth-child(2) { width: 35%; }
    .schedule-table thead th:nth-child(3) { width: 35%; }

    .schedule-table tbody th { /* Time column */
        padding: 12px;
        font-weight: bold;
        text-align: right;
        width: 100px; /* Give time column a fixed width */
        vertical-align: top;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
    }

    /* restore comfortable cell padding so tables don't look cramped */
    .schedule-table tbody td {
        border: 1px solid #dee2e6;
        padding: 12px; /* restore padding */
        vertical-align: top; /* Important for rowspan */
    }

    /* Session Styling */
    .session {
        padding: 10px 12px; /* slightly reduced from earlier but still roomy */
        border-radius: 6px;
        height: auto; /* allow cell to size naturally */
        box-sizing: border-box;
        display: block;
    }

    .session-title {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
    }
    .session-speaker {
        font-size: 0.85rem;
        color: #555;
        display: block;
    }
    .session-details {
        font-size: 0.85rem;
        margin-top: 8px;
        color: #666;
    }

    /* Color coding for session types */
    .session-keynote { background-color: #fdf2f2; border-left: 4px solid #e74c3c; }
    .session-talk { background-color: #ebf5fb; border-left: 4px solid #3498db; }
    .session-break { background-color: #f2f3f4; border-left: 4px solid #95a5a6; }
    .session-workshop { background-color: #fef5e7; border-left: 4px solid #f39c12; }

    /* reuse existing palette: orange for input, blue for result */
    .session-input { background-color: #fef5e7; border-left: 4px solid #f39c12; }
    .session-result { background-color: #ebf5fb; border-left: 4px solid #3498db; }

    /* keep inner text spacing for whitespace examples */
    .session .pre { white-space: pre; display: block; }

    /* remove previous input/result cell backgrounds (we'll use session blocks instead) */
    .schedule-table td.input-col { background: transparent; }
    .schedule-table td.result-col { background: transparent; }
    </style>
</head>
<body>

<?php
// Bautista, Mark Anthony A.
// CYB-201 | 15/01/2025

// CSS TABLE TEMPLATE USED: https://www.quackit.com/html/html_editors/scratchpad/?example=/html/templates/tables/event_schedule_agenda_table
$str_case      = 'HOLY ANGEL UNIVERSITY';
$name          = 'Mark Anthony Bautista'; // MY NAME
$whitespace     = "   Hamster is cool!   ";
$string_sample  = 'The quick brown hamster jumps over the lazy fox.';

function format_output($v) {
    if (is_bool($v)) return $v ? 'true' : 'false';
    if ($v === false) return 'false';
    return (string)$v;
}
?>

<main style="max-width:1000px;margin:28px auto;padding:0 16px;font-family:Arial, Helvetica, sans-serif;">
    <h1 style="margin-bottom:6px;">PHP Built-in String Functions — Bautista, Mark Anthony A.</h1>
    <p style="color:#666;margin-top:0;margin-bottom:18px;">CYB-201 | January 16, 2025</p>

    <!-- Changing the Case of Characters -->
    <table class="schedule-table" style="margin-bottom:18px;">
        <caption>Changing the Case of Characters</caption>
        <thead>
            <tr>
                <th>Actions</th>
                <th>Input</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Lowercase</td>
                <td class="input-col"><div class="session session-input"><span class="pre"><?php echo $str_case; ?></span><div class="session-details">Function Used: strtolower($str_case)</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo strtolower($str_case); ?></div></td>
            </tr>
            <tr>
                <td>Uppercase</td>
                <td class="input-col"><div class="session session-input"><span class="pre"><?php echo $str_case; ?></span><div class="session-details">Function Used: strtoupper($str_case)</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo strtoupper($str_case); ?></div></td>
            </tr>
            <tr>
                <td>Capitalize Words</td>
                <td class="input-col"><div class="session session-input"><span class="pre"><?php echo strtolower($str_case); ?></span><div class="session-details">Function Used: ucwords(strtolower($str_case))</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo ucwords(strtolower($str_case)); ?></div></td>
            </tr>
        </tbody>
    </table>

    <!-- Counting Characters and Words -->
    <table class="schedule-table" style="margin-bottom:18px;">
        <caption>Counting Characters and Words</caption>
        <thead>
            <tr>
                <th>Actions</th>
                <th>Input</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Number of Characters</td>
                <td class="input-col"><div class="session session-input"><?php echo $name; ?><div class="session-details">Function Used: strlen($name)</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo strlen($name); ?></div></td>
            </tr>
            <tr>
                <td>Number of Words</td>
                <td class="input-col"><div class="session session-input"><?php echo $name; ?><div class="session-details">Function Used: str_word_count($name)</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo str_word_count($name); ?></div></td>
            </tr>
        </tbody>
    </table>

    <!-- Removing and Replacing Characters -->
    <table class="schedule-table" style="margin-bottom:18px;">
        <caption>Removing and Replacing Characters</caption>
        <thead>
            <tr>
                <th>Actions</th>
                <th>Input</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Remove whitespace from left </td>
                <td class="input-col"><div class="session session-input"><span class="pre"><?php echo $whitespace; ?></span><div class="session-details">Function Used: ltrim($whitespace)</div></div></td>
                <td class="result-col"><div class="session session-result"><span class="pre"><?php echo ltrim($whitespace); ?></span></div></td>
            </tr>
            <tr>
                <td>Remove whitespace from right </td>
                <td class="input-col"><div class="session session-input"><span class="pre"><?php echo $whitespace; ?></span><div class="session-details">Function Used: rtrim($whitespace)</div></div></td>
                <td class="result-col"><div class="session session-result"><span class="pre"><?php echo rtrim($whitespace); ?></span></div></td>
            </tr>
            <tr>
                <td>Remove whitespace both sides </td>
                <td class="input-col"><div class="session session-input"><span class="pre"><?php echo $whitespace; ?></span><div class="session-details">Function Used: trim($whitespace)</div></div></td>
                <td class="result-col"><div class="session session-result"><span class="pre"><?php echo trim($whitespace); ?></span></div></td>
            </tr>
            <tr>
                <td>String replace </td>
                <td class="input-col"><div class="session session-input"><?php echo $string_sample; ?><div class="session-details">Function Used: str_replace('dog','cat',$string_sample)</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo str_replace('dog', 'cat', $string_sample); ?></div></td>
            </tr>
            <tr>
                <td>String ireplace </td>
                <td class="input-col"><div class="session session-input"><?php echo $string_sample; ?><div class="session-details">Function Used: str_ireplace('THE','A',$string_sample)</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo str_ireplace('THE', 'A', $string_sample); ?></div></td>
            </tr>
            <tr>
                <td>String repeat </td>
                <td class="input-col"><div class="session session-input">"Hi! "<div class="session-details">Function Used: str_repeat('Hi! ', 3)</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo str_repeat('Hi! ', 3); ?></div></td>
            </tr>
        </tbody>
    </table>

     <!-- Other Built-in Functions -->

    <table class="schedule-table" style="margin-bottom:28px;">
        <caption>10 Other Bult-in Functions</caption>
        <thead>
            <tr>
                <th>Built-in function</th>
                <th>Input</th>
                <th>Result</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>strpos($string, $substring)</td>
                <td class="input-col"><div class="session session-input"><?php echo $string_sample; ?><div class="session-details">Function Used: strpos($string_sample, 'fox')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo format_output(strpos($string_sample, 'fox')); ?></div></td>
            </tr>
            <tr>
                <td>stripos($string, $substring)</td>
                <td class="input-col"><div class="session session-input"><?php echo $string_sample; ?><div class="session-details">Function Used: stripos($string_sample, 'THE')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo format_output(stripos($string_sample, 'THE')); ?></div></td>
            </tr>
            <tr>
                <td>strrpos($string, $substring)</td>
                <td class="input-col"><div class="session session-input"><?php echo $string_sample; ?><div class="session-details">Function Used: strrpos($string_sample, 'o')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo format_output(strrpos($string_sample, 'o')); ?></div></td>
            </tr>
            <tr>
                <td>strripos($string, $substring)</td>
                <td class="input-col"><div class="session session-input"><?php echo $string_sample; ?><div class="session-details">Function Used: strripos($string_sample, 'THE')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo format_output(strripos($string_sample, 'THE')); ?></div></td>
            </tr>
            <tr>
                <td>strstr($string, $substring)</td>
                <td class="input-col"><div class="session session-input">Spongebob Big Guy Pants Okay<div class="session-details">Function Used: strstr('Spongebob Big Guy Pants Okay', 'ants')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo strstr('Spongebob Big Guy Pants Okay', 'ants'); ?></div></td>
            </tr>
            <tr>
                <td>stristr($string, $substring)</td>
                <td class="input-col"><div class="session session-input">Spongebob Big Guy Pants Okay<div class="session-details">Function Used: stristr('Spongebob Big Guy Pants Okay', 'ANTS')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo stristr('Spongebob Big Guy Pants Okay', 'ANTS'); ?></div></td>
            </tr>
            <tr>
                <td>substr($string, $offset, $length)</td>
                <td class="input-col"><div class="session session-input">Spongebob Big Guy Pants Okay (offset 5, len 5)<div class="session-details">Function Used: substr('Spongebob Big Guy Pants Okay', 5, 5)</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo substr('Spongebob Big Guy Pants Okay', 5, 5); ?></div></td>
            </tr>
            <tr>
                <td>str_contains($string, $substring)</td>
                <td class="input-col"><div class="session session-input"><?php echo $string_sample; ?><div class="session-details">Function Used: str_contains($string_sample, 'fox')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo format_output(str_contains($string_sample, 'fox')); ?></div></td>
            </tr>
            <tr>
                <td>str_starts_with($string, $substring)</td>
                <td class="input-col"><div class="session session-input"><?php echo $str_case; ?><div class="session-details">Function Used: str_starts_with($str_case, 'HOLY')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo format_output(str_starts_with($str_case, 'HOLY')); ?></div></td>
            </tr>
            <tr>
                <td>str_ends_with($string, $substring)</td>
                <td class="input-col"><div class="session session-input"><?php echo $str_case; ?><div class="session-details">Function Used: str_ends_with($str_case, 'UNIVERSITY')</div></div></td>
                <td class="result-col"><div class="session session-result"><?php echo format_output(str_ends_with($str_case, 'UNIVERSITY')); ?></div></td>
            </tr>
        </tbody>
    </table>
</main>

</body>
</html>