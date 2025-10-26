<?php
// latihan7a.php - final cute & pink version
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Latihan 7A - WEB (PHP) — Zhafira</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pink-1: #ffe6f2;
            --pink-2: #ffd1dc;
            --pink-3: #ffb6c1;
            --accent: #cc0066;
            --muted: rgba(0, 0, 0, 0.45);
        }

        /* page */
        html,
        body {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', Arial, sans-serif;
            background: linear-gradient(135deg, var(--pink-1), var(--pink-2) 40%, var(--pink-3));
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            color: #3b2b2b;
        }

        .wrap {
            min-height: 100%;
            padding: 48px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
            box-sizing: border-box;
        }

        /* small header card centered */
        .header-card {
            width: min(760px, 92%);
            background: rgba(255, 255, 255, 0.38);
            border: 1px solid rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 14px;
            padding: 18px 22px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(255, 140, 170, 0.16);
            transform: translateY(0);
            transition: transform .25s ease;
        }

        .header-card:hover {
            transform: translateY(-4px);
        }

        .header-title {
            margin: 0;
            font-size: clamp(20px, 3.6vw, 28px);
            color: var(--accent);
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .header-sub {
            margin: 6px 0 0 0;
            font-size: 13px;
            color: rgba(60, 20, 40, 0.55);
        }

        /* container for examples */
        .box {
            width: min(760px, 92%);
            background: rgba(255, 255, 255, 0.36);
            border-radius: 12px;
            padding: 18px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 6px 22px rgba(255, 182, 193, 0.22);
            transition: transform .2s ease;
        }

        .box:hover {
            transform: translateY(-6px);
        }

        h2.section-title {
            margin: 0 0 10px 0;
            font-size: 18px;
            color: #e60073;
            text-align: left;
        }

        .code-output {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, "Roboto Mono", monospace;
            background: rgba(255, 255, 255, 0.65);
            padding: 12px;
            border-radius: 8px;
            border: 1px dashed rgba(230, 0, 115, 0.08);
            color: #4b2b3a;
        }

        /* small helpers */
        .row {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        a.link {
            color: #c60066;
            text-decoration: none;
            font-weight: 600;
        }

        a.link:hover {
            text-decoration: underline;
        }

        input[type="text"] {
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid rgba(198, 0, 102, 0.14);
            outline: none;
            width: 220px;
        }

        input[type="submit"] {
            padding: 8px 14px;
            border-radius: 10px;
            border: none;
            font-weight: 700;
            background: linear-gradient(90deg, #ff85b3, #ff66a3);
            color: white;
            cursor: pointer;
            box-shadow: 0 6px 14px rgba(255, 102, 163, 0.18);
        }

        input[type="submit"]:hover {
            transform: translateY(-2px);
        }

        footer.small {
            margin-top: 6px;
            font-size: 12px;
            color: var(--muted);
            text-align: center;
            width: min(760px, 92%);
        }

        /* responsive */
        @media (max-width:420px) {
            .header-sub {
                font-size: 12px;
            }

            input[type="text"] {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="wrap">

        <!-- HEADER CARD (small centered glassmorphism) -->
        <div class="header-card" role="banner" aria-label="Header card">
            <h1 class="header-title">Latihan 7A - WEB (PHP)</h1>
            <div class="header-sub">
                <small>Zhafira Nur Syahdrina — 24/536317/SV/24435</small>
            </div>
        </div>

        <!-- 1. Simple Echo -->
        <div class="box" id="echo">
            <h2 class="section-title">1. Simple Echo</h2>
            <div class="code-output">
                <?php
                // cute english greeting
                echo "Hiii cutie-pies! 🌸 Hope your day is as sweet as cotton candy!<br>";
                ?>
            </div>
        </div>

        <!-- 2. Variables -->
        <div class="box" id="variables">
            <h2 class="section-title">2. Variables</h2>
            <div class="code-output">
                <?php
                $message = "tiny trial vibes";
                $lucky = 258;
                echo "Word variable = \"$message\", and the lucky number today is 💖 $lucky<br>";
                ?>
            </div>
        </div>

        <!-- 3. String -->
        <div class="box" id="string">
            <h2 class="section-title">3. String</h2>
            <div class="code-output">
                <?php
                /* ===== 1) Operator Penggabungan String ===== */
                echo "<b>Concatenation</b><br>";
                $hello = "Hello lovely souls!";
                $tag = "2026";
                echo $hello . " ✨ " . $tag . "<br><br>";

                /* ===== 2) Mengetahui Panjang String (strlen) ===== */
                echo "<b>String Length</b><br>";
                echo "Length of greeting: " . strlen($hello) . " characters<br><br>";

                /* ===== 3) Mencari Karakter di Dalam String (strpos) ===== */
                echo "<b>Search in String</b><br>";
                $pos = strpos($hello, "love");
                if ($pos !== false) {
                    echo "Word 'love' found at index: $pos<br>";
                } else {
                    echo "Word not found<br>";
                }
                ?>
            </div>
        </div>


        <!-- 4. Array -->
        <div class="box" id="array">
            <h2 class="section-title">4. Array</h2>
            <div class="code-output">
                <?php
                // ARRAY NUMERIK
                echo "<b>Array Numerik</b><br>";
                $friends = ["Luna", "Milo", "Ava"];
                echo implode(", ", $friends) . "<br><br>";

                // ARRAY ASOSIATIF
                echo "<b>Array Asosiatif</b><br>";
                $age = ["Luna" => 21, "Milo" => 20, "Ava" => 19];
                foreach ($age as $name => $val) {
                    echo "$name is $val years old<br>";
                }
                echo "<br>";

                // ARRAY MULTIDIMENSI
                echo "<b>Array Multidimensi</b><br>";
                $family = [
                    "Luna's Family" => ["Milo", "Ava"],
                    "Noah's Family" => ["Eren"]
                ];
                foreach ($family as $parent => $child) {
                    echo "$parent : " . implode(", ", $child) . "<br>";
                }
                ?>
            </div>
        </div>


        <!-- 5. If / Else -->
        <div class="box" id="ifelse">
            <h2 class="section-title">5. If / Else</h2>
            <div class="code-output">
                <?php
                /* ===== 1) IF / ELSE ===== */
                echo "<b>IF / ELSE</b><br>";
                $d = date("D");
                if ($d == "Sat") {
                    echo "Happy weekend!<br><br>";
                } else {
                    echo "Have a nice day!<br><br>";
                }

                /* ===== 2) ELSEIF ===== */
                echo "<b>ELSEIF</b><br>";
                if ($d == "Sat") {
                    echo "Happy weekend!<br><br>";
                } elseif ($d == "Sun") {
                    echo "Wishing you a pleasant Sunday!<br><br>";
                } else {
                    echo "Have a nice day!<br><br>";
                }

                /* ===== 3) SWITCH ===== */
                echo "<b>SWITCH</b><br>";
                $x = 2;
                switch ($x) {
                    case 1:
                        echo "Number 1<br>";
                        break;
                    case 2:
                        echo "Number 2<br>";
                        break;
                    case 3:
                        echo "Number 3<br>";
                        break;
                    default:
                        echo "Not a number between 1 and 3<br>";
                }
                ?>
            </div>
        </div>

        <!-- 6. Looping -->
        <div class="box" id="loop">
            <h2 class="section-title">6. Looping</h2>
            <div class="code-output">
                <?php
                /* ===== WHILE ===== */
                echo "<b>WHILE</b><br>";
                $i = 1;
                while ($i <= 5) {
                    $i++;
                }
                echo "Loop finished! Final value is $i 🎀✨<br><br>";

                /* ===== DO...WHILE ===== */
                echo "<b>DO...WHILE</b><br>";
                $i = 0;
                do {
                    $i++;
                    echo "Counting cutely → $i 🎗️<br>";
                } while ($i < 5);
                echo "<br>";

                /* ===== FOR ===== */
                echo "<b>FOR</b><br>";
                for ($i = 1; $i <= 5; $i++) {
                    echo "Hello World, round $i 🌸🌍<br>";
                }
                echo "<br>";

                /* ===== FOREACH ===== */
                echo "<b>FOREACH</b><br>";
                $arr = array("one", "two", "three");
                foreach ($arr as $val) {
                    echo "Tiny value spotted → $val 💌<br>";
                }
                ?>
            </div>
        </div>

        <!-- 7. Function -->
        <div class="box" id="function">
            <h2 class="section-title">7. Function</h2>
            <div class="code-output">
                <?php
                function writeName()
                {
                    echo "Merapi — tiny volcanic heart 💜";
                }
                writeName();
                echo "<br>";
                // function with parameter
                function cheer($who = "friend")
                {
                    return "Cheering for " . $who . " — go sparkle! ✨";
                }
                echo cheer("Luna") . "<br>";
                ?>
            </div>
        </div>

        <!-- 8. Include (replaced by inline vars for convenience) -->
        <div class="box" id="include">
            <h2 class="section-title">8. Include (inline vars)</h2>
            <div class="code-output">
                <?php
                // instead of an external vars.php, keep inline for simplicity
                $fruit = "strawberry";
                $color = "pink";
                echo "A tiny $fruit $color — sweet like your code! 🍓<br>";
                ?>
            </div>
        </div>

        <!-- 9. Passing variables via URL (GET) -->
        <div class="box" id="get">
            <h2 class="section-title">9. Passing Variables via URL (GET)</h2>
            <div class="code-output">
                <?php
                // link with cute default values
                echo '<a class="link" href="?name=Luna&from=CozyTown">Click GET (cute link)</a><br>';
                if (isset($_GET['name']) && isset($_GET['from'])) {
                    $n = htmlspecialchars($_GET['name']);
                    $f = htmlspecialchars($_GET['from']);
                    echo "Meet " . $n . " — arrived from " . $f . " with confetti! 🎉<br>";
                }
                ?>
            </div>
        </div>

        <!-- 10. Form POST -->
        <div class="box" id="post">
            <h2 class="section-title">10. Form POST</h2>
            <div class="code-output">
                <form method="post" action="#post" style="display:flex;flex-direction:column;gap:10px;max-width:520px;">
                    <label>
                        Name:
                        <input type="text" name="nama" placeholder="Your lovely name...">
                    </label>
                    <label>
                        Age:
                        <input type="text" name="umur" placeholder="Your age (optional)">
                    </label>
                    <div style="display:flex;gap:8px;">
                        <input type="submit" value="Send Hugs">
                        <a class="link" href="#echo">Back to top</a>
                    </div>
                </form>
                <div style="margin-top:10px;">
                    <?php
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $safeName = !empty($_POST['nama']) ? htmlspecialchars($_POST['nama']) : "sweet stranger";
                        $safeAge = !empty($_POST['umur']) ? htmlspecialchars($_POST['umur']) : "mystery";
                        echo "Welcome, <strong>" . $safeName . "</strong>! 🌷<br>";
                        echo "Age noted as <em>" . $safeAge . "</em> — still fabulous! 💫<br>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <footer class="small">
            Crafted with pink vibes and tiny smiles 💕 — edit freely for experiments and practice.
        </footer>
    </div>
</body>

</html>