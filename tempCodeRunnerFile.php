<?php
<link rel="stylesheet" href="style.css">

    <style>
        :root {
            --cream: #f4efe9;
            --light-brown: #e9dfd5;
            --brown: #b08968;
            --dark-brown: #8d5c3b;
            --text-dark: #5a3e2b;
            --text-mid: #7a6a5a;
            --white: #ffffff;
            --shadow: 0 8px 30px rgba(90, 62, 43, 0.10);
            --radius: 18px;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--text-dark);
        }
    </style>

</head>

<body>

    <header>

        <div class="logo">
            <img src="skill e.png" alt="Skill Platform Logo">
        </div>

        <nav>
            <a href="explore skill.html">Explore</a>
            <a href="#faq">FAQ</a>
            <a href="chat.html">Chat</a>
            <a href="review.html">Reviews</a>
            <a href="#contact">Contact</a>
        </nav>

        <div>
            <?php if (isset($_SESSION['user'])) { ?>

                <a href="logout.php" class="btn1 btn2">Logout</a>

            <?php } else { ?>