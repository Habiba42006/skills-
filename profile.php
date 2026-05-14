<?php

session_start();

$conn = new mysqli("localhost", "root", "Mohamed_2006", "skill_platform");

if ($conn->connect_error) {
    die("Connection failed");
}

$name = $_SESSION['user'];

$sql = "SELECT * FROM users WHERE full_name='$name'";

$result = $conn->query($sql);

$user = $result->fetch_assoc();
$userId = $user['user_id'];

$skillsCountQuery = $conn->query("
SELECT COUNT(*) as total 
FROM skills 
WHERE user_id='$userId'
");

$skillsCount = $skillsCountQuery->fetch_assoc()['total'];

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — Skill Exchange</title>
    <style>
        /* ── CSS Variables — نفس الألوان ── */
        :root {
            --cream: #f4efe9;
            --light-brown: #e9dfd5;
            --brown: #b08968;
            --dark-brown: #8d5c3b;
            --text-dark: #5a3e2b;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--text-dark);
        }

        /* ── HEADER ── */
        header {
            background: var(--cream);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: var(--dark-brown);
        }

        nav a {
            color: var(--text-dark);
            text-decoration: none;
            margin: 0 10px;
            font-weight: bold;
            font-size: 16px;
        }

        nav a:hover {
            color: var(--dark-brown);
        }

        nav a.active-link {
            color: var(--dark-brown);
        }

        /* ── PROFILE HERO ── */
        .profile-hero {
            background: var(--white);
            border-bottom: 1px solid var(--light-brown);
            padding: 32px 40px;
            display: flex;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        .avatar-big {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: var(--dark-brown);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .profile-info h1 {
            font-size: 24px;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .profile-info p {
            font-size: 14px;
            color: #888;
            margin-bottom: 12px;
        }

        .profile-meta {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        .meta-item {
            font-size: 12px;
            color: var(--brown);
            text-align: center;
        }

        .meta-item span {
            display: block;
            font-size: 20px;
            font-weight: bold;
            color: var(--dark-brown);
            margin-bottom: 2px;
        }

        .edit-btn {
            margin-left: auto;
            padding: 10px 22px;
            background: var(--dark-brown);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .edit-btn:hover {
            opacity: 0.85;
        }

        /* ── STATS BAR ── */
        .stats-bar {
            display: flex;
            background: var(--white);
            border-bottom: 1px solid var(--light-brown);
        }

        .stat {
            flex: 1;
            text-align: center;
            padding: 16px 10px;
            border-right: 1px solid var(--light-brown);
            font-size: 13px;
            color: #888;
        }

        .stat:last-child {
            border-right: none;
        }

        .stat strong {
            display: block;
            font-size: 22px;
            color: var(--dark-brown);
            font-weight: bold;
            margin-bottom: 2px;
        }

        /* ── SECTION ── */
        .section {
            padding: 30px 40px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 20px;
            color: var(--text-dark);
        }

        .add-btn {
            padding: 9px 20px;
            background: var(--dark-brown);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: opacity 0.2s;
        }

        .add-btn:hover {
            opacity: 0.85;
        }

        /* ── SKILLS GRID ── */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
        }

        /* ── SKILL CARD ── */
        .card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.13);
        }

        .card-img {
            width: 100%;
            height: 125px;
            background: var(--light-brown);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 44px;
            overflow: hidden;
        }

        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-body {
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 9px;
            flex: 1;
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }

        .card-top h3 {
            font-size: 16px;
            color: var(--text-dark);
            flex: 1;
        }

        /* Level badge */
        .badge {
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .b-Beginner {
            background: #d4edda;
            color: #155724;
        }

        .b-Intermediate {
            background: #fff3cd;
            color: #856404;
        }

        .b-Advanced {
            background: #f8d7da;
            color: #721c24;
        }

        .card-desc {
            font-size: 13px;
            color: #777;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tag {
            width: fit-content;
            background: var(--light-brown);
            color: var(--dark-brown);
            padding: 4px 10px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
        }

        /* Card action buttons */
        .card-actions {
            display: flex;
            gap: 9px;
            padding: 0 16px 14px;
        }

        .btn-edit {
            flex: 1;
            padding: 9px;
            background: transparent;
            border: 1.5px solid var(--brown);
            color: var(--dark-brown);
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-edit:hover {
            background: var(--light-brown);
        }

        .btn-del {
            flex: 1;
            padding: 9px;
            background: transparent;
            border: 1.5px solid #e74c3c;
            color: #e74c3c;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;

            text-decoration: none;
            text-align: center;
            display: block;

        }


        .btn-del:hover {
            background: #fdecea;
        }

        /* ── EMPTY STATE ── */
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: var(--brown);
            font-size: 16px;
            line-height: 2;
        }

        /* ── TOAST ── */
        .toast {
            position: fixed;
            top: 76px;
            right: 22px;
            padding: 12px 20px;
            border-radius: 12px;
            color: var(--white);
            font-weight: bold;
            font-size: 13px;
            z-index: 999;
            display: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
        }

        .toast.success {
            background: #2ecc71;
        }

        .toast.error {
            background: #e74c3c;
        }

        /* ── FOOTER ── */
        footer {
            text-align: center;
            padding: 20px;
            font-size: 13px;
            color: var(--brown);
            border-top: 1px solid var(--light-brown);
            margin-top: 10px;
        }

        /* ── Responsive ── */
        @media (max-width: 600px) {
            .profile-hero {
                padding: 20px;
                gap: 16px;
            }

            .section {
                padding: 20px 16px;
            }

            .edit-btn {
                margin-left: 0;
                width: 100%;
            }

            .stats-bar {
                flex-wrap: wrap;
            }

            .stat {
                flex: 1 1 45%;
                border-bottom: 1px solid var(--light-brown);
            }
        }

        .btn1 {
            padding: 8px 18px;
            border-radius: 20px;
            border: 1.5px solid var(--brown);
            background: transparent;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            color: var(--text-dark);
            transition: background .2s, color .2s;
        }

        .btn1:hover {
            background: var(--brown);
            color: white;
        }

        .btn2 {
            background: var(--brown);
            color: white;
            border-color: var(--brown);
        }

        .btn2:hover {
            background: var(--dark-brown);
            border-color: var(--dark-brown);
        }

        .edit-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            width: 400px;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            display: none;
            z-index: 999;
        }

        .edit-popup h2 {
            margin-bottom: 20px;
        }

        .edit-popup input,
        .edit-popup textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
        }

        .popup-buttons {
            display: flex;
            gap: 10px;
        }

        .popup-buttons button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: #b08968;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- ── HEADER ── -->
    <header>
        <div class="logo">Skill Exchange</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="explore_skill.php">Explore</a>
            <a href="post_skill.html">Post Skill</a>
            <a href="profile.php" class="active-link">My Profile</a>
            <a href="logout.php" class="btn1 btn2">Logout</a>
        </nav>
    </header>

    <!-- ── TOAST ── -->
    <div class="toast" id="toast"></div>
    <div class="profile-hero">

        <!-- Avatar circle with first letter of name -->
        <!-- PHP: echo strtoupper(substr($user['name'], 0, 1)) -->
        <div class="avatar-big">
            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
        </div>

        <div class="profile-info">

            <!-- PHP: echo htmlspecialchars($user['name']) -->
            <h1>
                <?php echo $user['full_name']; ?>
            </h1>

            <!-- PHP: echo $user['email'] . ' · Member since ' . date('M Y', strtotime($user['created_at'])) -->
            <p>
                <?php echo $user['email']; ?>
            </p>

            <div class="profile-meta">
                <!-- PHP: echo $skills_count, $requests_sent, $exchanges_done -->
                <div class="meta-item">
                    <span>
                        <?php echo $skillsCount; ?>
                    </span>
                    Skills Posted
                </div>
                <div class="meta-item"><span>5</span>Requests Sent</div>
                <div class="meta-item"><span>2</span>Exchanges Done</div>
            </div>

        </div>

        <button class="edit-btn" onclick="openEdit()">
            ✏ Edit Profile
        </button>

        <div class="edit-popup" id="editPopup">

            <form action="update-profile.php" method="POST">

                <h2>Edit Profile</h2>

                <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" placeholder="Full Name"
                    required>
                <input type="email" name="email" value="<?php echo $user['email']; ?>" placeholder="Email" required>

                <textarea name="bio" placeholder="Your Bio"><?php echo $user['bio']; ?></textarea>

                <input type="text" name="phone" value="<?php echo $user['phone']; ?>" placeholder="Phone">

                <div class="popup-buttons">

                    <button type="submit">
                        Save Changes
                    </button>

                    <button type="button" onclick="closeEdit()">
                        Cancel
                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- ── STATS BAR ── -->
    <div class="stats-bar">
        <div class="stat">
            <strong>
                <?php echo $skillsCount; ?>
            </strong>
            My Skills
        </div>
        <div class="stat"><strong>5</strong>Requests Sent</div>
        <div class="stat"><strong>2</strong>Requests Received</div>
        <div class="stat"><strong>2</strong>Completed</div>
    </div>

    <!-- ── MY SKILLS SECTION ── -->
    <div class="section">
        <div class="section-header">
            <h2>📚 My Skills</h2>
            <a href="post_skill.html" class="add-btn">+ Add New Skill</a>
        </div>


        <div class="skills-grid">

            <?php

            $userId = $user['user_id'];

            $sqlSkills = "SELECT * FROM skills WHERE user_id='$userId'";

            $resultSkills = $conn->query($sqlSkills);

            if ($resultSkills->num_rows > 0) {

                while ($skill = $resultSkills->fetch_assoc()) {

                    ?>

                    <div class="card">

                        <div class="card-img">
                            💻
                        </div>

                        <div class="card-body">

                            <div class="card-top">

                                <h3>
                                    <?php echo $skill['skill_title']; ?>
                                </h3>

                                <span class="badge b-<?php echo $skill['skill_level']; ?>">
                                    <?php echo $skill['skill_level']; ?>
                                </span>

                            </div>

                            <p class="card-desc">
                                <?php echo $skill['skill_description']; ?>
                            </p>

                            <span class="tag">
                                Programming
                            </span>

                        </div>

                        <div class="card-actions">

                            <button class="btn-edit"
                                onclick="openSkillEdit('<?php echo $skill['skill_id']; ?>', '<?php echo addslashes($skill['skill_title']); ?>', '<?php echo addslashes($skill['skill_description']); ?>', '<?php echo $skill['skill_level']; ?>')">
                                ✏ Edit
                            </button>

                            <a href="delete-skill.php?id=<?php echo $skill['skill_id']; ?>" class="btn-del"
                                onclick="return confirm('Delete this skill?')">
                                🗑 Delete
                            </a>

                        </div>

                    </div>

                    <?php

                }

            } else {

                echo "
    <div class='empty'>
        😕 You have no skills posted yet.
    </div>
    ";

            }

            ?>

        </div>
    </div>

    <footer>
        © 2026 Skill Exchange Platform
    </footer>

    <script>
        function openEdit() {
            document.getElementById("editPopup").style.display = "block";
        }

        function closeEdit() {
            document.getElementById("editPopup").style.display = "none";
        }

        function openSkillEdit(id, title, desc, level) {

            document.getElementById("skillEditPopup").style.display = "block";

            document.getElementById("editSkillId").value = id;

            document.getElementById("editSkillTitle").value = title;

            document.getElementById("editSkillDesc").value = desc;

            document.getElementById("editSkillLevel").value = level;
        }

        function closeSkillEdit() {

            document.getElementById("skillEditPopup").style.display = "none";

        }

    </script>
    <!-- EDIT SKILL POPUP -->

    <div class="edit-popup" id="skillEditPopup">

        <form action="update-skill.php" method="POST">

            <h2>Edit Skill</h2>

            <input type="hidden" name="skill_id" id="editSkillId">

            <input type="text" name="skill_title" id="editSkillTitle" placeholder="Skill Title" required>

            <textarea name="skill_description" id="editSkillDesc" placeholder="Description"></textarea>

            <select name="skill_level" id="editSkillLevel" style="
                width:100%;
                padding:12px;
                margin-bottom:15px;
                border:1px solid #ddd;
                border-radius:10px;
            ">
                <option>Beginner</option>
                <option>Intermediate</option>
                <option>Advanced</option>
            </select>

            <div class="popup-buttons">

                <button type="submit">
                    Save
                </button>

                <button type="button" onclick="closeSkillEdit()">
                    Cancel
                </button>

            </div>

        </form>

    </div>

</body>

</html>