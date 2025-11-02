<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Date and Time Tutorial</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        h2 {
            color: #4CAF50;
            margin-top: 30px;
        }
        h3 {
            color: #666;
            margin-top: 20px;
        }
        .example {
            background-color: #f9f9f9;
            border-left: 4px solid #4CAF50;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .output {
            background-color: #e8f5e9;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            font-family: monospace;
        }
        .code {
            background-color: #263238;
            color: #aed581;
            padding: 15px;
            border-radius: 4px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .note {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 15px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📅 PHP Date and Time Complete Tutorial</h1>
        
        <!-- SECTION 1: BASIC DATE() FUNCTION -->
        <h2>1. The date() Function</h2>
        <p>The <strong>date()</strong> function is used to format a timestamp into a human-readable date and time.</p>
        <div class="code">date(format, timestamp)</div>
        
        <div class="example">
            <h3>Current Date and Time:</h3>
            <div class="output">
                <?php echo date("Y-m-d H:i:s"); ?>
            </div>
            <div class="code">echo date("Y-m-d H:i:s");</div>
        </div>

        <!-- SECTION 2: FORMAT CHARACTERS EXPLANATION -->
        <h2>2. Date Format Characters Explained</h2>
        
        <h3>📅 Day Formats</h3>
        <table>
            <tr>
                <th>Format</th>
                <th>Description</th>
                <th>Example Output</th>
                <th>Live Output</th>
            </tr>
            <tr>
                <td><strong>d</strong></td>
                <td>Day of the month, 2 digits with leading zeros</td>
                <td>01 to 31</td>
                <td><?php echo date("d"); ?></td>
            </tr>
            <tr>
                <td><strong>D</strong></td>
                <td>A textual representation of a day, three letters</td>
                <td>Mon to Sun</td>
                <td><?php echo date("D"); ?></td>
            </tr>
            <tr>
                <td><strong>j</strong></td>
                <td>Day of the month without leading zeros</td>
                <td>1 to 31</td>
                <td><?php echo date("j"); ?></td>
            </tr>
            <tr>
                <td><strong>l</strong></td>
                <td>Full textual representation of the day</td>
                <td>Sunday to Saturday</td>
                <td><?php echo date("l"); ?></td>
            </tr>
            <tr>
                <td><strong>N</strong></td>
                <td>ISO-8601 numeric representation of the day (1-7)</td>
                <td>1 (Monday) to 7 (Sunday)</td>
                <td><?php echo date("N"); ?></td>
            </tr>
            <tr>
                <td><strong>w</strong></td>
                <td>Numeric representation of the day (0-6)</td>
                <td>0 (Sunday) to 6 (Saturday)</td>
                <td><?php echo date("w"); ?></td>
            </tr>
        </table>

        <h3>📆 Month Formats</h3>
        <table>
            <tr>
                <th>Format</th>
                <th>Description</th>
                <th>Example Output</th>
                <th>Live Output</th>
            </tr>
            <tr>
                <td><strong>m</strong></td>
                <td>Numeric representation of month with leading zeros</td>
                <td>01 to 12</td>
                <td><?php echo date("m"); ?></td>
            </tr>
            <tr>
                <td><strong>M</strong></td>
                <td>Short textual representation of month, three letters</td>
                <td>Jan to Dec</td>
                <td><?php echo date("M"); ?></td>
            </tr>
            <tr>
                <td><strong>n</strong></td>
                <td>Numeric representation of month without leading zeros</td>
                <td>1 to 12</td>
                <td><?php echo date("n"); ?></td>
            </tr>
            <tr>
                <td><strong>F</strong></td>
                <td>Full textual representation of month</td>
                <td>January to December</td>
                <td><?php echo date("F"); ?></td>
            </tr>
            <tr>
                <td><strong>t</strong></td>
                <td>Number of days in the given month</td>
                <td>28 to 31</td>
                <td><?php echo date("t"); ?></td>
            </tr>
        </table>

        <h3>📅 Year Formats</h3>
        <table>
            <tr>
                <th>Format</th>
                <th>Description</th>
                <th>Example Output</th>
                <th>Live Output</th>
            </tr>
            <tr>
                <td><strong>Y</strong></td>
                <td>Full numeric representation of year, 4 digits</td>
                <td>2025</td>
                <td><?php echo date("Y"); ?></td>
            </tr>
            <tr>
                <td><strong>y</strong></td>
                <td>Two digit representation of year</td>
                <td>25</td>
                <td><?php echo date("y"); ?></td>
            </tr>
            <tr>
                <td><strong>L</strong></td>
                <td>Whether it's a leap year (1 = yes, 0 = no)</td>
                <td>0 or 1</td>
                <td><?php echo date("L"); ?></td>
            </tr>
        </table>

        <h3>🕐 Time Formats</h3>
        <table>
            <tr>
                <th>Format</th>
                <th>Description</th>
                <th>Example Output</th>
                <th>Live Output</th>
            </tr>
            <tr>
                <td><strong>h</strong></td>
                <td>12-hour format of hour with leading zeros</td>
                <td>01 to 12</td>
                <td><?php echo date("h"); ?></td>
            </tr>
            <tr>
                <td><strong>H</strong></td>
                <td>24-hour format of hour with leading zeros</td>
                <td>00 to 23</td>
                <td><?php echo date("H"); ?></td>
            </tr>
            <tr>
                <td><strong>g</strong></td>
                <td>12-hour format without leading zeros</td>
                <td>1 to 12</td>
                <td><?php echo date("g"); ?></td>
            </tr>
            <tr>
                <td><strong>G</strong></td>
                <td>24-hour format without leading zeros</td>
                <td>0 to 23</td>
                <td><?php echo date("G"); ?></td>
            </tr>
            <tr>
                <td><strong>i</strong></td>
                <td>Minutes with leading zeros</td>
                <td>00 to 59</td>
                <td><?php echo date("i"); ?></td>
            </tr>
            <tr>
                <td><strong>s</strong></td>
                <td>Seconds with leading zeros</td>
                <td>00 to 59</td>
                <td><?php echo date("s"); ?></td>
            </tr>
            <tr>
                <td><strong>a</strong></td>
                <td>Lowercase am or pm</td>
                <td>am or pm</td>
                <td><?php echo date("a"); ?></td>
            </tr>
            <tr>
                <td><strong>A</strong></td>
                <td>Uppercase AM or PM</td>
                <td>AM or PM</td>
                <td><?php echo date("A"); ?></td>
            </tr>
        </table>

        <!-- SECTION 3: PRACTICAL EXAMPLES -->
        <h2>3. Practical Date Format Examples</h2>
        
        <div class="example">
            <h3>Common Date Formats:</h3>
            <table>
                <tr>
                    <th>Format String</th>
                    <th>Output</th>
                    <th>Description</th>
                </tr>
                <tr>
                    <td>Y-m-d</td>
                    <td><?php echo date("Y-m-d"); ?></td>
                    <td>Standard date format (ISO 8601)</td>
                </tr>
                <tr>
                    <td>d/m/Y</td>
                    <td><?php echo date("d/m/Y"); ?></td>
                    <td>European date format</td>
                </tr>
                <tr>
                    <td>m/d/Y</td>
                    <td><?php echo date("m/d/Y"); ?></td>
                    <td>American date format</td>
                </tr>
                <tr>
                    <td>F j, Y</td>
                    <td><?php echo date("F j, Y"); ?></td>
                    <td>Long date format</td>
                </tr>
                <tr>
                    <td>l, F j, Y</td>
                    <td><?php echo date("l, F j, Y"); ?></td>
                    <td>Full date with day name</td>
                </tr>
                <tr>
                    <td>D, M j, Y</td>
                    <td><?php echo date("D, M j, Y"); ?></td>
                    <td>Short date with day name</td>
                </tr>
            </table>
        </div>

        <div class="example">
            <h3>Common Time Formats:</h3>
            <table>
                <tr>
                    <th>Format String</th>
                    <th>Output</th>
                    <th>Description</th>
                </tr>
                <tr>
                    <td>H:i:s</td>
                    <td><?php echo date("H:i:s"); ?></td>
                    <td>24-hour time format</td>
                </tr>
                <tr>
                    <td>h:i:s A</td>
                    <td><?php echo date("h:i:s A"); ?></td>
                    <td>12-hour time with AM/PM</td>
                </tr>
                <tr>
                    <td>g:i A</td>
                    <td><?php echo date("g:i A"); ?></td>
                    <td>Short 12-hour time</td>
                </tr>
                <tr>
                    <td>H:i</td>
                    <td><?php echo date("H:i"); ?></td>
                    <td>24-hour without seconds</td>
                </tr>
            </table>
        </div>

        <div class="example">
            <h3>Combined Date and Time Formats:</h3>
            <table>
                <tr>
                    <th>Format String</th>
                    <th>Output</th>
                </tr>
                <tr>
                    <td>Y-m-d H:i:s</td>
                    <td><?php echo date("Y-m-d H:i:s"); ?></td>
                </tr>
                <tr>
                    <td>l, F j, Y - g:i A</td>
                    <td><?php echo date("l, F j, Y - g:i A"); ?></td>
                </tr>
                <tr>
                    <td>D M j Y H:i:s</td>
                    <td><?php echo date("D M j Y H:i:s"); ?></td>
                </tr>
            </table>
        </div>

        <!-- SECTION 4: TIME() FUNCTION -->
        <h2>4. The time() Function</h2>
        <p>The <strong>time()</strong> function returns the current Unix timestamp (number of seconds since January 1, 1970).</p>
        
        <div class="example">
            <h3>Current Timestamp:</h3>
            <div class="output">
                <?php echo "Unix Timestamp: " . time(); ?>
            </div>
            <div class="code">echo time();</div>
        </div>

        <!-- SECTION 5: STRTOTIME() FUNCTION -->
        <h2>5. The strtotime() Function</h2>
        <p>The <strong>strtotime()</strong> function converts a human-readable date string into a Unix timestamp.</p>
        
        <div class="example">
            <h3>String to Time Examples:</h3>
            <table>
                <tr>
                    <th>String</th>
                    <th>Timestamp</th>
                    <th>Formatted Date</th>
                </tr>
                <tr>
                    <td>"now"</td>
                    <td><?php echo strtotime("now"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("now")); ?></td>
                </tr>
                <tr>
                    <td>"tomorrow"</td>
                    <td><?php echo strtotime("tomorrow"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("tomorrow")); ?></td>
                </tr>
                <tr>
                    <td>"yesterday"</td>
                    <td><?php echo strtotime("yesterday"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("yesterday")); ?></td>
                </tr>
                <tr>
                    <td>"+1 day"</td>
                    <td><?php echo strtotime("+1 day"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("+1 day")); ?></td>
                </tr>
                <tr>
                    <td>"+1 week"</td>
                    <td><?php echo strtotime("+1 week"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("+1 week")); ?></td>
                </tr>
                <tr>
                    <td>"+1 month"</td>
                    <td><?php echo strtotime("+1 month"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("+1 month")); ?></td>
                </tr>
                <tr>
                    <td>"+1 year"</td>
                    <td><?php echo strtotime("+1 year"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("+1 year")); ?></td>
                </tr>
                <tr>
                    <td>"next Monday"</td>
                    <td><?php echo strtotime("next Monday"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("next Monday")); ?></td>
                </tr>
                <tr>
                    <td>"last Monday"</td>
                    <td><?php echo strtotime("last Monday"); ?></td>
                    <td><?php echo date("Y-m-d H:i:s", strtotime("last Monday")); ?></td>
                </tr>
            </table>
        </div>

        <!-- SECTION 6: mktime() FUNCTION -->
        <h2>6. The mktime() Function</h2>
        <p>The <strong>mktime()</strong> function returns the Unix timestamp for a specific date and time.</p>
        <div class="code">mktime(hour, minute, second, month, day, year)</div>
        
        <div class="example">
            <h3>Creating Specific Dates:</h3>
            <div class="output">
                <?php 
                $timestamp = mktime(10, 30, 0, 12, 25, 2025);
                echo "Christmas 2025 at 10:30 AM: " . date("l, F j, Y - g:i A", $timestamp);
                ?>
            </div>
            <div class="code">
$timestamp = mktime(10, 30, 0, 12, 25, 2025);<br>
echo date("l, F j, Y - g:i A", $timestamp);
            </div>
        </div>

        <!-- SECTION 7: DATE CALCULATIONS -->
        <h2>7. Date Calculations and Comparisons</h2>
        
        <div class="example">
            <h3>Calculate Age:</h3>
            <?php
            $birthdate = "1990-05-15";
            $birthTimestamp = strtotime($birthdate);
            $age = floor((time() - $birthTimestamp) / (365 * 24 * 60 * 60));
            ?>
            <div class="output">
                Birthdate: <?php echo date("F j, Y", $birthTimestamp); ?><br>
                Age: <?php echo $age; ?> years old
            </div>
            <div class="code">
$birthdate = "1990-05-15";<br>
$birthTimestamp = strtotime($birthdate);<br>
$age = floor((time() - $birthTimestamp) / (365 * 24 * 60 * 60));<br>
echo "Age: " . $age;
            </div>
        </div>

        <div class="example">
            <h3>Days Until/Since:</h3>
            <?php
            $eventDate = strtotime("2025-12-31");
            $today = time();
            $daysUntil = floor(($eventDate - $today) / (60 * 60 * 24));
            ?>
            <div class="output">
                Days until New Year's Eve 2025: <?php echo $daysUntil; ?> days
            </div>
        </div>

        <!-- SECTION 8: TIMEZONE -->
        <h2>8. Timezone Functions</h2>
        
        <div class="example">
            <h3>Default Timezone:</h3>
            <div class="output">
                Current Timezone: <?php echo date_default_timezone_get(); ?>
            </div>
            <div class="code">echo date_default_timezone_get();</div>
        </div>

        <div class="example">
            <h3>Setting Timezone:</h3>
            <?php
            // Save current timezone
            $originalTimezone = date_default_timezone_get();
            ?>
            <table>
                <tr>
                    <th>Timezone</th>
                    <th>Current Time</th>
                </tr>
                <tr>
                    <td>Asia/Kolkata</td>
                    <td>
                        <?php 
                        date_default_timezone_set("Asia/Kolkata");
                        echo date("Y-m-d H:i:s");
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>America/New_York</td>
                    <td>
                        <?php 
                        date_default_timezone_set("America/New_York");
                        echo date("Y-m-d H:i:s");
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Europe/London</td>
                    <td>
                        <?php 
                        date_default_timezone_set("Europe/London");
                        echo date("Y-m-d H:i:s");
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Asia/Tokyo</td>
                    <td>
                        <?php 
                        date_default_timezone_set("Asia/Tokyo");
                        echo date("Y-m-d H:i:s");
                        ?>
                    </td>
                </tr>
            </table>
            <?php
            // Restore original timezone
            date_default_timezone_set($originalTimezone);
            ?>
            <div class="code">date_default_timezone_set("Asia/Kolkata");</div>
        </div>

        <!-- SECTION 9: DateTime CLASS -->
        <h2>9. DateTime Class (Object-Oriented Approach)</h2>
        
        <div class="example">
            <h3>Creating DateTime Objects:</h3>
            <?php
            $dateTime = new DateTime();
            $specificDate = new DateTime("2025-12-25 10:30:00");
            ?>
            <div class="output">
                Current DateTime: <?php echo $dateTime->format("Y-m-d H:i:s"); ?><br>
                Specific DateTime: <?php echo $specificDate->format("l, F j, Y - g:i A"); ?>
            </div>
            <div class="code">
$dateTime = new DateTime();<br>
echo $dateTime->format("Y-m-d H:i:s");
            </div>
        </div>

        <div class="example">
            <h3>DateTime Modifications:</h3>
            <?php
            $dt = new DateTime();
            ?>
            <table>
                <tr>
                    <th>Operation</th>
                    <th>Result</th>
                </tr>
                <tr>
                    <td>Original</td>
                    <td><?php echo $dt->format("Y-m-d H:i:s"); ?></td>
                </tr>
                <tr>
                    <td>Add 7 days</td>
                    <td><?php $dt1 = clone $dt; $dt1->modify("+7 days"); echo $dt1->format("Y-m-d H:i:s"); ?></td>
                </tr>
                <tr>
                    <td>Subtract 1 month</td>
                    <td><?php $dt2 = clone $dt; $dt2->modify("-1 month"); echo $dt2->format("Y-m-d H:i:s"); ?></td>
                </tr>
                <tr>
                    <td>Add 2 years</td>
                    <td><?php $dt3 = clone $dt; $dt3->modify("+2 years"); echo $dt3->format("Y-m-d H:i:s"); ?></td>
                </tr>
            </table>
            <div class="code">
$dt = new DateTime();<br>
$dt->modify("+7 days");<br>
echo $dt->format("Y-m-d H:i:s");
            </div>
        </div>

        <!-- SECTION 10: PRACTICAL USE CASES -->
        <h2>10. Practical Use Cases</h2>
        
        <div class="example">
            <h3>Greeting Based on Time:</h3>
            <?php
            $hour = date("G");
            if ($hour >= 5 && $hour < 12) {
                $greeting = "Good Morning! ☀️";
            } elseif ($hour >= 12 && $hour < 17) {
                $greeting = "Good Afternoon! 🌤️";
            } elseif ($hour >= 17 && $hour < 21) {
                $greeting = "Good Evening! 🌆";
            } else {
                $greeting = "Good Night! 🌙";
            }
            ?>
            <div class="output">
                Current Hour: <?php echo $hour; ?><br>
                Greeting: <?php echo $greeting; ?>
            </div>
        </div>

        <div class="example">
            <h3>Check if Weekend:</h3>
            <?php
            $dayNumber = date("N"); // 1 (Monday) to 7 (Sunday)
            $isWeekend = ($dayNumber >= 6);
            ?>
            <div class="output">
                Today is: <?php echo date("l"); ?><br>
                Is Weekend? <?php echo $isWeekend ? "Yes! 🎉" : "No, it's a weekday 💼"; ?>
            </div>
        </div>

        <div class="example">
            <h3>Countdown Timer:</h3>
            <?php
            $targetDate = strtotime("2025-12-31 23:59:59");
            $now = time();
            $difference = $targetDate - $now;
            
            $days = floor($difference / (60 * 60 * 24));
            $hours = floor(($difference % (60 * 60 * 24)) / (60 * 60));
            $minutes = floor(($difference % (60 * 60)) / 60);
            $seconds = $difference % 60;
            ?>
            <div class="output">
                Time until New Year 2026:<br>
                <strong><?php echo "$days days, $hours hours, $minutes minutes, $seconds seconds"; ?></strong>
            </div>
        </div>

        <!-- SECTION 11: QUICK REFERENCE -->
        <h2>11. Quick Reference Card</h2>
        
        <div class="note">
            <h3>📝 Most Commonly Used Format Characters:</h3>
            <ul>
                <li><strong>Y</strong> - Year (4 digits): <?php echo date("Y"); ?></li>
                <li><strong>y</strong> - Year (2 digits): <?php echo date("y"); ?></li>
                <li><strong>m</strong> - Month (01-12): <?php echo date("m"); ?></li>
                <li><strong>M</strong> - Month (Jan-Dec): <?php echo date("M"); ?></li>
                <li><strong>F</strong> - Month (January-December): <?php echo date("F"); ?></li>
                <li><strong>d</strong> - Day (01-31): <?php echo date("d"); ?></li>
                <li><strong>j</strong> - Day (1-31): <?php echo date("j"); ?></li>
                <li><strong>D</strong> - Day name (Mon-Sun): <?php echo date("D"); ?></li>
                <li><strong>l</strong> - Day name (Monday-Sunday): <?php echo date("l"); ?></li>
                <li><strong>H</strong> - Hour 24-format (00-23): <?php echo date("H"); ?></li>
                <li><strong>h</strong> - Hour 12-format (01-12): <?php echo date("h"); ?></li>
                <li><strong>G</strong> - Hour 24-format (0-23): <?php echo date("G"); ?></li>
                <li><strong>g</strong> - Hour 12-format (1-12): <?php echo date("g"); ?></li>
                <li><strong>i</strong> - Minutes (00-59): <?php echo date("i"); ?></li>
                <li><strong>s</strong> - Seconds (00-59): <?php echo date("s"); ?></li>
                <li><strong>A</strong> - AM/PM: <?php echo date("A"); ?></li>
                <li><strong>a</strong> - am/pm: <?php echo date("a"); ?></li>
            </ul>
        </div>

        <div class="note">
            <h3>🔧 Essential Functions:</h3>
            <ul>
                <li><strong>date()</strong> - Format a local date/time</li>
                <li><strong>time()</strong> - Get current Unix timestamp</li>
                <li><strong>strtotime()</strong> - Convert string to timestamp</li>
                <li><strong>mktime()</strong> - Create timestamp for specific date</li>
                <li><strong>date_default_timezone_set()</strong> - Set timezone</li>
                <li><strong>date_default_timezone_get()</strong> - Get timezone</li>
            </ul>
        </div>

        <div style="margin-top: 40px; padding: 20px; background-color: #e3f2fd; border-radius: 8px; text-align: center;">
            <h3>📚 Practice Exercise for Students:</h3>
            <p>Try creating a PHP script that displays:</p>
            <ol style="text-align: left; max-width: 600px; margin: 0 auto;">
                <li>Your date of birth in different formats</li>
                <li>Your age in years, months, and days</li>
                <li>How many days until your next birthday</li>
                <li>What day of the week you were born on</li>
                <li>Current date and time in at least 3 different countries</li>
            </ol>
        </div>

    </div>
</body>
</html>
