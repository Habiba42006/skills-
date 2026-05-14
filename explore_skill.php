<?php

$conn = new mysqli("localhost", "root", "Mohamed_2006", "skill_platform");

if ($conn->connect_error) {
    die("Connection failed");
}

$result = $conn->query("
SELECT * FROM skills
ORDER BY skill_id DESC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Skills</title>
    <style>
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

        nav a {
            color: #5a3e2b;
            text-decoration: none;
            margin: 0 10px;
            font-weight: bold;
            font-size: 18px;
        }

        nav a:hover {
            color: var(--dark-brown);
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: var(--dark-brown);
        }

        /* ── SEARCH BAR ── */
        .search-box {
            text-align: center;
            padding: 30px 20px 10px;
        }

        .search-box input {
            width: 60%;
            padding: 12px 20px;
            border-radius: 25px;
            border: 1px solid var(--light-brown);
            outline: none;
            font-size: 14px;
            background: var(--white);
            color: var(--text-dark);
        }

        /* ── CATEGORY FILTER BUTTONS ── */
        .filter-area {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            padding: 10px 30px 18px;
        }

        .filter-btn {
            padding: 7px 18px;
            border-radius: 20px;
            border: 1.5px solid var(--brown);
            background: transparent;
            color: var(--dark-brown);
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--dark-brown);
            color: var(--white);
            border-color: var(--dark-brown);
        }

    
        .skills {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            padding: 10px 30px 50px;
        }

    
        .card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.13);
        }

        /* Card image / emoji placeholder */
        .card-img {
            width: 100%;
            height: 145px;
            background: var(--light-brown);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 46px;
            overflow: hidden;
        }

        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Card body */
        .card-body {
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }

        /* Title row */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }

        .card-header h3 {
            margin: 0;
            font-size: 17px;
            color: var(--text-dark);
            flex: 1;
        }

        /* Level badge */
        .level-badge {
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-Beginner {
            background: #d4edda;
            color: #155724;
        }

        .badge-Intermediate {
            background: #fff3cd;
            color: #856404;
        }

        .badge-Advanced {
            background: #f8d7da;
            color: #721c24;
        }

        .desc {
            color: #777;
            font-size: 13.5px;
            line-height: 1.5;
            /* limit to 2 lines */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .tag {
            width: fit-content;
            background: var(--light-brown);
            color: var(--dark-brown);
            padding: 5px 10px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-top: 8px;
            border-top: 1px solid var(--light-brown);
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--brown);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
            flex-shrink: 0;
        }

        .user-info strong {
            font-size: 13px;
            color: var(--text-dark);
            display: block;
        }

        .user-info small {
            font-size: 11px;
            color: #999;
        }

        /* ── ACTION BUTTONS ── */
        .actions {
            display: flex;
            gap: 10px;
            padding: 0 18px 16px;
        }

        .view-btn,
        .request-btn {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 10px;
            color: var(--white);
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: opacity 0.2s;
        }

        .view-btn {
            background: var(--light-brown);
            color: var(--dark-brown);
        }

        .request-btn {
            background: var(--dark-brown);
            color: var(--white);
        }

        .view-btn:hover,
        .request-btn:hover {
            opacity: 0.85;
        }

        .request-btn:disabled {
            opacity: 0.6;
            cursor: default;
        }

        /* ── EMPTY STATE ── */
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: var(--brown);
            font-size: 17px;
        }

        /* ── TOAST NOTIFICATION ── */
        .toast {
            position: fixed;
            top: 76px;
            right: 22px;
            padding: 13px 20px;
            border-radius: 12px;
            color: var(--white);
            font-weight: bold;
            font-size: 13px;
            z-index: 999;
            display: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
            max-width: 280px;
        }

        .toast.success {
            background: #2ecc71;
        }

        .toast.error {
            background: #e74c3c;
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(90, 62, 43, 0.45);
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .overlay.open {
            display: flex;
        }

        .modal {
            background: var(--white);
            border-radius: 18px;
            padding: 28px;
            max-width: 480px;
            width: 100%;
            position: relative;
            animation: slideUp 0.22s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(24px);
                opacity: 0;
            }

            to {
                transform: none;
                opacity: 1;
            }
        }

        .modal-close {
            position: absolute;
            top: 14px;
            right: 18px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: var(--brown);
            font-weight: bold;
        }

        .modal-close:hover {
            color: #e74c3c;
        }

        .modal-img {
            width: 100%;
            height: 160px;
            background: var(--light-brown);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 54px;
            margin-bottom: 16px;
            overflow: hidden;
        }

        .modal-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
        }

        .modal h2 {
            font-size: 22px;
            color: var(--text-dark);
            margin-bottom: 14px;
        }

        .modal-row {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 13.5px;
        }

        .modal-row strong {
            min-width: 118px;
            color: var(--dark-brown);
        }

        .modal-row span {
            color: #555;
        }

        .modal-desc {
            margin-top: 10px;
            padding: 12px;
            background: var(--cream);
            border-radius: 10px;
            font-size: 13.5px;
            color: #555;
            line-height: 1.6;
        }
        .logo img {
            width: 90px;
        }
        footer {
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: var(--brown);
            border-top: 1px solid var(--light-brown);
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
@media (max-width: 768px) {

    /* HEADER */
    header {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }

    nav a {
        font-size: 14px;
        margin: 5px;
    }

    .logo img {
        width: 70px;
    }

    /* SEARCH */
    .search-box input {
        width: 90%;
        font-size: 13px;
    }

    .filter-area {
        gap: 6px;
        padding: 10px;
    }

    .filter-btn {
        font-size: 12px;
        padding: 6px 12px;
    }

    .skills {
        grid-template-columns: 1fr;
        padding: 10px 15px 40px;
    }
    .card-header h3 {
        font-size: 15px;
    }

    .desc {
        font-size: 12.5px;
    }

    .actions {
        flex-direction: column;
    }

    .view-btn,
    .request-btn {
        font-size: 12px;
        padding: 9px;
    }
    .modal {
        padding: 20px;
    }

    .modal h2 {
        font-size: 18px;
    }

    .modal-img {
        height: 130px;
        font-size: 40px;
    }
    .toast {
        right: 10px;
        left: 10px;
        top: 70px;
        max-width: none;
        font-size: 12px;
    }
}
    </style>
</head>

<body>

    
    <header>
        <div class="logo">
               Skill Exchange
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="post_skill.html">Post Skill</a>
            <a href="profile.php" class="active-link">My Profile</a>
            <a href="logout.php" class="btn1 btn2">Logout</a>
        </nav>
    </header>
    <div class="toast" id="toast"></div>
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search for skills..." oninput="applyFilters()">
    </div>

   
    <div class="filter-area" id="filterArea">
   
    </div>

   
    <section class="skills" id="skillsGrid">
   
    </section>

    <div class="overlay" id="overlay" onclick="closeOnOverlay(event)">
        <div class="modal">
            <button class="modal-close" onclick="closeModal()">✕</button>
            <div class="modal-img" id="mImg"></div>
            <h2 id="mTitle"></h2>
            <div class="modal-row"><strong>👤 Posted by</strong><span id="mOwner"></span></div>
            <div class="modal-row"><strong>🗂 Category</strong><span id="mCat"></span></div>
            <div class="modal-row"><strong>📊 Level</strong><span id="mLevel"></span></div>
            <div class="modal-row"><strong>🔄 Looking for</strong><span id="mReturn"></span></div>
            <div class="modal-desc" id="mDesc"></div>
        </div>
    </div>

    <footer>
        © 2026 Skill Exchange Platform
    </footer>

    <script>
        var skills = [
            {
                id: 1,
                title: "Web Development",
                desc: "I can teach HTML, CSS, and JavaScript from scratch to building full real websites.",
                level: "Intermediate",
                category: "Programming",
                owner: "John Doe",
                returnSkill: "Graphic Design",
                image: "",
                posted: "2025-12-01 10:00:00"
            },
            {
                id: 2,
                title: "Graphic Design",
                desc: "Expert in Photoshop and Illustrator. I design logos, posters, and social media content.",
                level: "Advanced",
                category: "Design",
                owner: "Sarah Ali",
                returnSkill: "Photography",
                image: "",
                posted: "2025-12-02 09:30:00"
            },
            {
                id: 3,
                title: "Arabic Tutoring",
                desc: "Native Arabic speaker offering lessons in reading, writing, and conversation for all levels.",
                level: "Beginner",
                category: "Languages",
                owner: "Ahmed Hassan",
                returnSkill: "English Tutoring",
                image: "",
                posted: "2025-12-03 14:00:00"
            },
            {
                id: 4,
                title: "Guitar Lessons",
                desc: "I teach acoustic guitar for beginners — chords, strumming patterns, and popular songs.",
                level: "Beginner",
                category: "Music",
                owner: "Mona Karim",
                returnSkill: "Drawing",
                image: "",
                posted: "2025-12-04 11:00:00"
            },
            {
                id: 5,
                title: "Python Programming",
                desc: "Learn Python basics: variables, loops, functions, and simple beginner projects.",
                level: "Beginner",
                category: "Programming",
                owner: "John Doe",
                returnSkill: "Music Lessons",
                image: "",
                posted: "2025-12-05 08:00:00"
            },
            {
                id: 6,
                title: "Logo Design",
                desc: "I create clean, professional logos using Illustrator and Figma tailored to your brand.",
                level: "Advanced",
                category: "Design",
                owner: "Sarah Ali",
                returnSkill: "Web Development",
                image: "",
                posted: "2025-12-06 16:00:00"
            }

                <?php

                while ($row = $result->fetch_assoc()) {

                    echo ",

{
    id: " . $row['skill_id'] . ",
    title: '" . addslashes($row['skill_title']) . "',
    desc: '" . addslashes($row['skill_description']) . "',
    level: '" . addslashes($row['skill_level']) . "',
    category: 'Programming',
    owner: 'User',
    returnSkill: 'Not specified',
    image: '',
    posted: '2026-01-01 10:00:00'
}";
                }

                ?>

        ];

        var icons = {
            "Programming": "💻",
            "Design": "🎨",
            "Languages": "🌍",
            "Music": "🎵",
            "Photography": "📷",
            "Cooking": "🍳",
            "Sports": "⚽"
        };

        var activeCategory = "All";

        var sentRequests = {};

        function timeAgo(dateStr) {
            var now = new Date();
            var past = new Date(dateStr);
            var diff = Math.floor((now - past) / 1000); // seconds

            if (diff < 60) return "Just now";
            if (diff < 3600) return Math.floor(diff / 60) + " min ago";
            if (diff < 86400) return Math.floor(diff / 3600) + " hour" + (Math.floor(diff / 3600) > 1 ? "s" : "") + " ago";
            return Math.floor(diff / 86400) + " day" + (Math.floor(diff / 86400) > 1 ? "s" : "") + " ago";
        }

        function buildFilters() {
            // Collect unique categories from skills array
            var cats = ["All"];
            for (var i = 0; i < skills.length; i++) {
                if (cats.indexOf(skills[i].category) === -1) {
                    cats.push(skills[i].category);
                }
            }

            var area = document.getElementById("filterArea");
            area.innerHTML = "";

            for (var j = 0; j < cats.length; j++) {
                var btn = document.createElement("button");
                btn.className = "filter-btn" + (cats[j] === activeCategory ? " active" : "");
                btn.textContent = cats[j];
                btn.setAttribute("data-cat", cats[j]);
                btn.onclick = function () {
                    activeCategory = this.getAttribute("data-cat");
                    buildFilters();   
                    applyFilters();   
                };
                area.appendChild(btn);
            }
        }

        function applyFilters() {
            var query = document.getElementById("searchInput").value.toLowerCase();

            var filtered = skills.filter(function (s) {
                var matchCat = (activeCategory === "All" || s.category === activeCategory);
                var matchSearch = (
                    s.title.toLowerCase().indexOf(query) !== -1 ||
                    s.desc.toLowerCase().indexOf(query) !== -1 ||
                    s.category.toLowerCase().indexOf(query) !== -1
                );
                return matchCat && matchSearch;
            });

            renderCards(filtered);
        }

        function renderCards(list) {
            var grid = document.getElementById("skillsGrid");

            if (list.length === 0) {
                grid.innerHTML = '<div class="empty">🔍 No skills found. Try a different search or category.</div>';
                return;
            }

            grid.innerHTML = "";

            for (var i = 0; i < list.length; i++) {
                var s = list[i];
                var initial = s.owner.charAt(0).toUpperCase();
                var icon = icons[s.category] || "📚";
                var imgHtml = s.image ? '<img src="uploads/' + s.image + '" alt="">' : icon;
                var alreadySent = sentRequests[s.id] ? true : false;

                var card = document.createElement("div");
                card.className = "card";

                card.innerHTML =
                    /* Image */
                    '<div class="card-img">' + imgHtml + '</div>' +
                    '<div class="card-body">' +
                    '<div class="card-header">' +
                    '<h3>' + s.title + '</h3>' +
                    '<span class="level-badge badge-' + s.level + '">' + s.level + '</span>' +
                    '</div>' +
                    '<p class="desc">' + s.desc + '</p>' +
                    '<span class="tag">' + s.category + '</span>' +
                    '<div class="user">' +
                    '<div class="avatar">' + initial + '</div>' +
                    '<div class="user-info">' +
                    '<strong>' + s.owner + '</strong>' +
                    '<small>Posted ' + timeAgo(s.posted) + '</small>' +
                    '</div>' +
                    '</div>' +
                    '</div>' +

                    /* Buttons */
                    '<div class="actions">' +
                    '<button class="view-btn">👁 View Details</button>' +
                    '<button class="request-btn" ' + (alreadySent ? 'disabled' : '') + '>' +
                    (alreadySent ? '✅ Sent' : '🔄 Request Exchange') +
                    '</button>' +
                    '</div>';

                /* Attach click events */
                (function (skill, cardEl) {
                    cardEl.querySelector(".view-btn").onclick = function () {
                        openModal(skill);
                    };
                    cardEl.querySelector(".request-btn").onclick = function () {
                        sendRequest(skill, this);
                    };
                })(s, card);

                grid.appendChild(card);
            }
        }

        function openModal(s) {
            var icon = icons[s.category] || "📚";

            if (s.image) {
                document.getElementById("mImg").innerHTML = '<img src="uploads/' + s.image + '" alt="">';
            } else {
                document.getElementById("mImg").innerHTML = icon;
            }

            document.getElementById("mTitle").textContent = s.title;
            document.getElementById("mOwner").textContent = s.owner;
            document.getElementById("mCat").textContent = s.category;
            document.getElementById("mLevel").textContent = s.level;
            document.getElementById("mReturn").textContent = s.returnSkill || "Not specified";
            document.getElementById("mDesc").textContent = s.desc;

            document.getElementById("overlay").classList.add("open");
            document.body.style.overflow = "hidden";
        }

        function closeModal() {
            document.getElementById("overlay").classList.remove("open");
            document.body.style.overflow = "";
        }

      
        function closeOnOverlay(event) {
            if (event.target === document.getElementById("overlay")) {
                closeModal();
            }
        }

 
        document.addEventListener("keydown", function (e) {
            if (e.key === "Escape") closeModal();
        });

        function sendRequest(s, btn) {
            if (sentRequests[s.id]) {
                showToast("You already sent a request for this skill.", "error");
                return;
            }

            if (!confirm("Send an exchange request for '" + s.title + "'?")) {
                return;
            }

          
            sentRequests[s.id] = true;
            btn.textContent = "✅ Sent";
            btn.disabled = true;

            showToast("Request sent to " + s.owner + "!", "success");
        }

        function showToast(message, type) {
            var toast = document.getElementById("toast");
            toast.textContent = message;
            toast.className = "toast " + type;
            toast.style.display = "block";
            setTimeout(function () {
                toast.style.display = "none";
            }, 3500);
        }

        buildFilters();
        applyFilters();

    </script>

</body>

</html>