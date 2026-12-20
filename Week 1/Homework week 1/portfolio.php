<?php
$fullName = "Pham Nguyen Nguyen Anh";
$studentId = "23070270";
$role = "Management Information Systems Student";
$bio = "Management Information Systems student";
$secondBio = "I am developing my skills in programming, databases, and web development, and I aim to create practical solutions that are accessible and reliable.";
$profileInitials = "PN";

$education = [
    [
        "period" => "2023 - Present",
        "school" => "International School, Vietnam National University, Hanoi",
        "detail" => "Bachelor's degree in Management Information Systems"
    ],
    [
        "period" => "2020 - 2023",
        "school" => "Chuyen Hung Vuong High School for the Gifted",
        "detail" => "General Education"
    ],
];

$skills = [
    ["name" => "HTML & CSS", "level" => "Intermediate"],
    ["name" => "PHP", "level" => "Beginner"],
    ["name" => "JavaScript", "level" => "Beginner"],
    ["name" => "SQL", "level" => "Intermediate"],
];

$hobbies = [
    ["icon" => "&#128187;", "name" => "Coding"],
    ["icon" => "&#127925;", "name" => "Listening to music"],
    ["icon" => "&#128640;", "name" => "Exploring new technology"],
];

$pageTitle = $fullName . " | Portfolio";
$identity = "Student ID: " . $studentId;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, "UTF-8") ?></title>
    <style>
        :root {
            --navy: #16324f;
            --blue: #276fbf;
            --green: #3aafa9;
            --cream: #f7fafc;
            --white: #ffffff;
            --text: #263238;
            --muted: #667681;
            --border: #dce6ed;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(58, 175, 169, 0.15), transparent 28rem),
                var(--cream);
        }

        .page {
            max-width: 1040px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .hero,
        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(22, 50, 79, 0.08);
        }

        .hero {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 28px;
            align-items: center;
            padding: 34px;
            margin-bottom: 22px;
        }

        .profile-placeholder {
            width: 160px;
            height: 160px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: var(--white);
            background: linear-gradient(135deg, var(--navy), var(--blue));
            font-size: 3rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            box-shadow: inset 0 0 0 8px rgba(255, 255, 255, 0.12);
        }

        .eyebrow {
            margin: 0 0 6px;
            color: var(--blue);
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        h1,
        h2 {
            color: var(--navy);
        }

        h1 {
            margin: 0 0 6px;
            font-size: clamp(2rem, 5vw, 3.4rem);
        }

        h2 {
            margin: 0 0 18px;
            font-size: 1.35rem;
        }

        .role,
        .identity {
            margin: 4px 0;
        }

        .role {
            color: var(--blue);
            font-weight: 700;
        }

        .identity {
            color: var(--muted);
        }

        .bio {
            line-height: 1.75;
            margin: 14px 0 0;
            max-width: 680px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .card {
            padding: 26px;
        }

        .education-list,
        .skills-list,
        .hobby-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .education-item {
            position: relative;
            padding: 0 0 20px 24px;
            border-left: 2px solid var(--border);
        }

        .education-item:last-child {
            padding-bottom: 0;
        }

        .education-item::before {
            content: "";
            position: absolute;
            left: -7px;
            top: 4px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--green);
        }

        .education-item strong,
        .education-item span {
            display: block;
        }

        .education-item strong {
            color: var(--navy);
            margin-bottom: 4px;
        }

        .education-item span {
            color: var(--muted);
            line-height: 1.5;
        }

        .education-item .period {
            color: var(--blue);
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .skills-list {
            display: grid;
            gap: 12px;
        }

        .skill {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #f2f7fa;
        }

        .skill-level {
            border-radius: 999px;
            padding: 5px 10px;
            color: var(--navy);
            background: #dff3f1;
            font-size: 0.8rem;
            font-weight: 800;
        }

        .hobbies-card {
            grid-column: 1 / -1;
        }

        .hobby-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .hobby {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fbfdfe;
        }

        .hobby-icon {
            font-size: 1.35rem;
        }

        footer {
            padding: 24px 4px 0;
            text-align: center;
            color: var(--muted);
            font-size: 0.92rem;
        }

        @media (max-width: 720px) {
            .page {
                padding: 20px 14px;
            }

            .hero {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 26px 20px;
            }

            .profile-placeholder {
                width: 130px;
                height: 130px;
                margin: 0 auto;
            }

            .content-grid,
            .hobby-list {
                grid-template-columns: 1fr;
            }

            .hobbies-card {
                grid-column: auto;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <header class="hero">
            <div class="profile-placeholder" aria-label="Profile photo placeholder">
                <?= htmlspecialchars($profileInitials, ENT_QUOTES, "UTF-8") ?>
            </div>
            <div>
                <p class="eyebrow">My Portfolio</p>
                <h1><?= htmlspecialchars($fullName, ENT_QUOTES, "UTF-8") ?></h1>
                <p class="role"><?= htmlspecialchars($role, ENT_QUOTES, "UTF-8") ?></p>
                <p class="identity"><?= htmlspecialchars($identity, ENT_QUOTES, "UTF-8") ?></p>
                <p class="bio"><?= htmlspecialchars($bio, ENT_QUOTES, "UTF-8") ?></p>
                <p class="bio"><?= htmlspecialchars($secondBio, ENT_QUOTES, "UTF-8") ?></p>
            </div>
        </header>

        <div class="content-grid">
            <section class="card" aria-labelledby="education-title">
                <h2 id="education-title">Education</h2>
                <ul class="education-list">
                    <?php foreach ($education as $item): ?>
                        <li class="education-item">
                            <span class="period"><?= htmlspecialchars($item["period"], ENT_QUOTES, "UTF-8") ?></span>
                            <strong><?= htmlspecialchars($item["school"], ENT_QUOTES, "UTF-8") ?></strong>
                            <span><?= htmlspecialchars($item["detail"], ENT_QUOTES, "UTF-8") ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="card" aria-labelledby="skills-title">
                <h2 id="skills-title">Technical Skills</h2>
                <ul class="skills-list">
                    <?php foreach ($skills as $skill): ?>
                        <li class="skill">
                            <span><?= htmlspecialchars($skill["name"], ENT_QUOTES, "UTF-8") ?></span>
                            <span class="skill-level"><?= htmlspecialchars($skill["level"], ENT_QUOTES, "UTF-8") ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <section class="card hobbies-card" aria-labelledby="hobbies-title">
                <h2 id="hobbies-title">Hobbies &amp; Interests</h2>
                <ul class="hobby-list">
                    <?php foreach ($hobbies as $hobby): ?>
                        <li class="hobby">
                            <span class="hobby-icon"><?= $hobby["icon"] ?></span>
                            <span><?= htmlspecialchars($hobby["name"], ENT_QUOTES, "UTF-8") ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        </div>

        <footer>
            <p>Last updated: <?= date("d M Y, H:i") ?></p>
        </footer>
    </main>
</body>
</html>
