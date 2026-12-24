<?php
$people = [
    [
        "name"      => "Ahmad Hassan",
        "role"      => "Developer",
        "skills"    => ["PHP", "MySQL", "JavaScript"],
        "image_url" => "https://pravatar.cc"
    ],
    [
        "name"      => "Sara Ali",
        "role"      => "Designer",
        "skills"    => ["Figma", "CSS3", "UI/UX"],
        "image_url" => "https://pravatar.cc"
    ],
    [
        "name"      => "Omar Khalid",
        "role"      => "Manager",
        "skills"    => ["Agile", "Scrum", "Leadership"],
        "image_url" => "https://pravatar.cc"
    ],
    [
        "name"      => "Layla Ahmed",
        "role"      => "Analyst",
        "skills"    => ["SQL", "Python", "Power BI"],
        "image_url" => "https://pravatar.cc"
    ],
    [
        "name"      => "Khaled Naser",
        "role"      => "Tester",
        "skills"    => ["QA", "Selenium", "Automation"],
        "image_url" => "https://pravatar.cc"
    ]
];

function getCardColor(string $role): string {
    return match ($role) {
        "Developer" => "#7c4dff",
        "Designer"  => "#ff4081",
        "Manager"   => "#00bfa5",
        "Analyst"   => "#ff6d00",
        "Tester"    => "#2979ff",
        default     => "#757575",
    };
}

function renderCard(array $person): string {
    $color = getCardColor($person["role"]);
    $name = htmlspecialchars($person["name"]);
    $role = htmlspecialchars($person["role"]);
    $image = htmlspecialchars($person["image_url"]);
    $skillsList = htmlspecialchars(implode(", ", $person["skills"]));

    $skillsHtml = "";
    foreach ($person["skills"] as $skill) {
        $skillsHtml .= "<span>" . htmlspecialchars($skill) . "</span>";
    }

    return "
        <div class='card'>
            <div class='card-color-bar' style='background: {$color};'></div>
            <div class='card-body'>
                <img src='{$image}' alt='{$name}'>
                <h3>{$name}</h3>
                <div class='role' style='background: {$color}22; color: {$color};'>{$role}</div>
                <div class='skills' title='{$skillsList}'>{$skillsHtml}</div>
            </div>
        </div>
    ";
}

$searchQuery = trim($_GET["search"] ?? "");
if (!empty($searchQuery)) {
    $people = array_filter($people, function ($person) use ($searchQuery) {
        return stripos($person["name"], $searchQuery) !== false;
    });
}

$totalPeople = count($people);
$currentDate = date("F j, Y");
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Profile Card Generator</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0b131e;
            color: #e2e8f0;
            line-height: 1.6;
            min-height: 100vh;
        }
        .header {
            background: linear-gradient(135deg, #0f2027, #1b3b48);
            padding: 30px 20px;
            text-align: center;
            border-bottom: 3px solid #4db6ac;
        }
        .header .logo-row {
            display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 10px;
        }
        .header h1 { font-size: 1.8rem; color: #fff; margin-bottom: 5px; }
        .header h1 span { color: #4db6ac; }
        .header p { color: #94a3b8; font-size: 0.95rem; }

        .container { max-width: 1100px; margin: 0 auto; padding: 30px 20px; }

        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .stat-box {
            background: rgba(77, 182, 172, 0.06);
            border: 1px solid rgba(77, 182, 172, 0.2);
            border-radius: 12px;
            padding: 15px 30px;
            text-align: center;
        }
        .stat-box .number { font-size: 2rem; font-weight: 800; color: #4db6ac; }
        .stat-box .label { font-size: 0.85rem; color: #94a3b8; }

        .search-form {
            text-align: center;
            margin-bottom: 30px;
        }
        .search-form input[type="text"] {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(77, 182, 172, 0.25);
            color: #e2e8f0;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 1rem;
            width: 300px;
            outline: none;
            font-family: 'Inter', sans-serif;
        }
        .search-form input[type="text"]:focus {
            border-color: #4db6ac;
        }
        .search-form button {
            background: #4db6ac;
            color: #0b131e;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            margin-left: 10px;
            font-family: 'Inter', sans-serif;
        }
        .search-form button:hover { background: #80cbc4; }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        .card {
            background: #131e2e;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }
        .card-color-bar { height: 5px; }
        .card-body { padding: 25px; text-align: center; }
        .card-body img {
            width: 80px; height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid rgba(77, 182, 172, 0.3);
        }
        .card-body h3 { color: #fff; font-size: 1.2rem; margin-bottom: 5px; }
        .card-body .role {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 3px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 12px;
        }
        .card-body .skills { color: #94a3b8; font-size: 0.85rem; }
        .card-body .skills span {
            display: inline-block;
            background: rgba(255,255,255,0.06);
            padding: 3px 10px;
            border-radius: 12px;
            margin: 3px;
            font-size: 0.8rem;
        }

        .no-results {
            text-align: center;
            padding: 50px 20px;
            color: #64748b;
            font-size: 1.1rem;
            grid-column: 1 / -1;
        }

        .footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid rgba(255,255,255,0.06);
            color: #64748b;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo-row">
        <img src="https://alaqsa.edu.ps" alt="Al-Aqsa University" style="width:50px;height:50px;border-radius:10px;object-fit:contain;background:#fff;padding:3px;">
        <span style="color:#cbd5e1;font-weight:600;">Al-Aqsa University</span>
    </div>
    <h1>Profile <span>Card Generator</span></h1>
    <p>Week 11 - Task 01: PHP Arrays, Functions & Loops</p>
</div>

<div class="container">

    <div class="stats">
        <div class="stat-box">
            <div class="number"><?php echo $totalPeople; ?></div>
            <div class="label">Total People</div>
        </div>
        <div class="stat-box">
            <div class="number"><?php echo $currentDate; ?></div>
            <div class="label">Current Date</div>
        </div>
    </div>

    <form class="search-form" method="GET" action="">
        <input type="text" name="search" placeholder="Search by name..." value="<?php echo htmlspecialchars($searchQuery); ?>">
        <button type="submit">Search</button>
    </form>

    <div class="cards-grid">
        <?php if (!empty($people)): ?>
            <?php foreach ($people as $person): ?>
                <?php echo renderCard($person); ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results">
                <p>No people found matching your search.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>
