<?php
/* 
=====================================================
Programmer: Dela Cruz, Cloie Sofia R.
Course / Section: ITS122L/BM1
Date Created: January 12, 2026
Laboratory Exercise: 2 – FLAMES Form
Problem Description: This program computes the FLAMES result
based on the names and birthdays provided by the user.
 =====================================================
*/

function getZodiac($month, $day) {
    if (($month == 3 && $day >= 21) || ($month == 4 && $day <= 19)) return "Aries";
    if (($month == 4 && $day >= 20) || ($month == 5 && $day <= 20)) return "Taurus";
    if (($month == 5 && $day >= 21) || ($month == 6 && $day <= 20)) return "Gemini";
    if (($month == 6 && $day >= 21) || ($month == 7 && $day <= 22)) return "Cancer";
    if (($month == 7 && $day >= 23) || ($month == 8 && $day <= 22)) return "Leo";
    if (($month == 8 && $day >= 23) || ($month == 9 && $day <= 22)) return "Virgo";
    if (($month == 9 && $day >= 23) || ($month == 10 && $day <= 22)) return "Libra";
    if (($month == 10 && $day >= 23) || ($month == 11 && $day <= 21)) return "Scorpio";
    if (($month == 11 && $day >= 22) || ($month == 12 && $day <= 21)) return "Sagittarius";
    if (($month == 12 && $day >= 22) || ($month == 1 && $day <= 19)) return "Capricorn";
    if (($month == 1 && $day >= 20) || ($month == 2 && $day <= 18)) return "Aquarius";
    return "Pisces";
}

function computeFlames($name1, $name2) {
    // Convert names to lowercase and remove spaces for comparison
    $name1 = strtolower($name1);
    $name2 = strtolower($name2);

    // keep letters only (removes spaces, dots, hyphens, etc.)
    $name1 = preg_replace('/[^a-z]/', '', $name1);
    $name2 = preg_replace('/[^a-z]/', '', $name2);


    //This counts the common letters in both names.
    $count1 = 0;
    $count2 = 0;

    //This is the array to hold common letters.
    $commonLetters = [];

    //This is the name1 loop for checking.
    for ($i = 0; $i < strlen($name1); $i++) {
        $ch = $name1[$i];
        if (strpos($name2, $ch) !== false) {
            $count1++;

            //Adds common letters to the array.
            if (!in_array($ch, $commonLetters)) {
                $commonLetters[] = $ch;
            }
        }
    }

    //This is the name2 loop for checking, but unique list is already handled in name1 loop.
    for ($i = 0; $i < strlen($name2); $i++) {
        if (strpos($name1, $name2[$i]) !== false) {
            $count2++;
        }
    }

    $total = $count1 + $count2;
    $mod = $total % 6;

    //This holds the FLAMES result.
    $flames = [
        1 => "Friends",
        2 => "Lovers",
        3 => "Anger",
        4 => "Married",
        5 => "Engaged",
        0 => "Soulmates",
        -1 => "Star-Crossed Lovers"
    ];

    $commonDisplay = "";
    if (count($commonLetters) == 0) {
        $commonDisplay = "No Common Letters.";
        $mod = -1; 
    } elseif (count($commonLetters) == 1) {
        $commonDisplay = strtoupper($commonLetters[0]);
    } else {
        $upper = array_map("strtoupper", $commonLetters);
        $last = array_pop($upper);
        $commonDisplay = implode(", ", $upper) . " and " . $last;
    }

    return [$flames[$mod], $count1, $count2, $total, $commonDisplay];
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: LE2_DelaCruzCloieSofiaR.html");
    exit();
}

// Retrieve input values sent from the HTML form
$name1 = $_POST["name1"];
$name2 = $_POST["name2"];

$name1 = trim($name1);
$name2 = trim($name2);

$firstName1 = preg_split('/\s+/', $name1)[0] ?? $name1;
$firstName2 = preg_split('/\s+/', $name2)[0] ?? $name2;

$bday1 = explode("-", $_POST["bday1"]);
$bday2 = explode("-", $_POST["bday2"]);

$zodiac1 = getZodiac((int)$bday1[1], (int)$bday1[2]);
$zodiac2 = getZodiac((int)$bday2[1], (int)$bday2[2]);

// Format birthdays for display
$rawBday1 = $_POST["bday1"];
$rawBday2 = $_POST["bday2"];
$prettyBday1 = date("F j, Y", strtotime($rawBday1));
$prettyBday2 = date("F j, Y", strtotime($rawBday2));


list($result, $c1, $c2, $total, $commonDisplay) = computeFlames($name1, $name2);

// Images map for each FLAMES result
$tarotMap = [
  "Friends"   => "assets/images/friends.png",
  "Lovers"    => "assets/images/lovers.png",
  "Anger"     => "assets/images/anger.png",
  "Married"   => "assets/images/married.png",
  "Engaged"   => "assets/images/engaged.png",
  "Soulmates" => "assets/images/soulmates.png",
  "Star-Crossed Lovers" => "assets/images/starcrossed.png"
];

// Fallback image if something unexpected happens
$tarotImg = $tarotMap[$result] ?? "assets/default.png";

?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>FLAMES</title>
  <link rel="stylesheet" href="LE2_DelaCruzCloieSofiaR.css">
  <link rel="icon" type="image/png" href="assets/images/logo2.png">
</head>
<body class="cosmic">
  <div class="overlay"></div>

  <main class="stage">
    <h1 class="title-results">Decided by Destiny</h1>

    <!-- Tarot Card Display -->
    <div class="tarot-wrap">
    <img class="tarot-img tarot-animate"
        src="<?php echo htmlspecialchars($tarotImg); ?>"
        alt="FLAMES Card for <?php echo htmlspecialchars($result); ?>">
    </div>

    <!-- FLAMES Result Display -->
    <div class="tarot-label"><?php echo htmlspecialchars($result); ?></div>
    <div class="tarot-sub"><?php echo htmlspecialchars($firstName1); ?> and <?php echo htmlspecialchars($firstName2); ?> are
            <strong><?php echo htmlspecialchars($result); ?></strong>.</div>

    <!-- Names and Birthdays Display -->
    <section class="panel results-wrap">
      <div class="pair-wrap">
        <div class="field">
          <label>You</label>
          <div class="value"><?php echo htmlspecialchars($name1); ?></div>
          <div class="value small"><?php echo htmlspecialchars($prettyBday1); ?> · <?php echo htmlspecialchars($zodiac1); ?></div>
        </div>

        <div class="field">
          <label>Your Destiny</label>
          <div class="value"><?php echo htmlspecialchars($name2); ?></div>
          <div class="value small"><?php echo htmlspecialchars($prettyBday2); ?> · <?php echo htmlspecialchars($zodiac2); ?></div>
        </div>
      </div>
    </section>

    <!-- Common Letters Display -->
    <section class="panel common-panel">
        <div class="common-letters">
          <label>Common Letters</label>
          <div class="value big"><?php echo htmlspecialchars($commonDisplay); ?></div>
          <div class="value small common-total">
            (Total: <?php echo (int)$total; ?>)
        </div>
          <div class="value small common-names">
            <span>
                <!-- Count of common letters for first person -->
                “<?php echo htmlspecialchars($firstName1); ?>” has <?php echo (int)$c1; ?>
            </span>
            <span>
                <!-- Count of common letters for second person -->
                “<?php echo htmlspecialchars($firstName2); ?>” has <?php echo (int)$c2; ?>
            </span>
        </div>
      </div>
    </section>

    <!-- Return Button -->
    <div class="back-wrap">
        <a class="cta back" href="LE2_DelaCruzCloieSofiaR.html">Go Back</a>
    </div>
  </main>
</body>
</html>