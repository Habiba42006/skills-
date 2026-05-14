<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="skill change">
    <title>Skill Exchange Platform</title>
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

        nav a {
            color: var(--text-dark);
            text-decoration: none;
            margin: 0 10px;
            font-weight: bold;
            font-size: 16px;
        }

        nav a.active-link {
            color: var(--dark-brown);
        }

        .auth-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-link {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
        }

        .profile-link:hover {
            color: var(--dark-brown);
        }

        .logout-btn {
            background: var(--brown);
            color: white;
            padding: 10px 22px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: var(--dark-brown);
        }
@media (max-width: 768px) {

    nav a {
        font-size: 14px;
        margin: 0 6px;
    }

    .auth-buttons {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start;
    }

    .profile-link {
        font-size: 14px;
    }

    .logout-btn {
        padding: 8px 16px;
        font-size: 14px;
    }
}
    </style>

</head>

<body>

    <header>

        <div class="logo">
            <img src="skill e.png" alt="Skill Platform Logo">
        </div>

        <nav>
            <a href="explore_skill.php">Explore</a>
            <a href="#faq">FAQ</a>
            <a href="chat.html">Chat</a>
            <a href="review.html">Reviews</a>
            <a href="#contact">Contact</a>
        </nav>

        <div class="auth-buttons">

            <?php if (isset($_SESSION['user'])) { ?>

                <a href="profile.php" class="profile-link">
                    My Profile
                </a>

                <a href="logout.php" class="logout-btn">
                    Logout
                </a>

            <?php } else { ?>

                <a href="login.html" class="btn1">
                    Login
                </a>

                <a href="signup.html" class="btn1 btn2">
                    SignUp
                </a>

            <?php } ?>

        </div>

    </header>

    <section class="hero">

        <div class="hero-text">
            <h1>Exchange Skills.<br>Inspire Growth.</h1>
            <p>Share what you know, learn what you love.</p>

            <div class="buttons">
                <a href="Post_Skill.html" class="btn-primary">Post Your Skill</a>
                <a href="#popular-skills" class="btn-outline">Popular skills</a>
            </div>
        </div>

        <img src="s.jpeg" alt="exchange Image">

    </section>

    <div class="f">
        <h2>Our Features</h2>

        <section class="features">
            <div class="feature">
                <h3>🔄 Skill Swap</h3>
                <p>Exchange skills without money</p>
            </div>

            <div class="feature">
                <h3>👩‍🏫 Mentorship</h3>
                <p>Learn from experts</p>
            </div>

            <div class="feature">
                <h3>💬 Chat</h3>
                <p>Easy communication</p>
            </div>

            <div class="feature">
                <h3>⭐ Ratings</h3>
                <p>Review users</p>
            </div>
        </section>
    </div>

    <section class="skills" id="popular-skills">
        <h2>Popular Skills</h2>

        <div class="grid">
            <div class="card web"></div>
            <div class="card graphic"></div>
            <div class="card programming"></div>
            <div class="card languages"></div>
            <div class="card dataanalysis"></div>
            <div class="card cooking"></div>
        </div>
    </section>

    <section class="faq" id="faq">

        <h2>Frequently Asked Questions</h2>

        <div class="faq-item">
            <button class="faq-question">What is this platform?</button>
            <div class="faq-answer">
                <p>This platform allows users to exchange skills and learn from each other.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">How can I benefit?</button>
            <div class="faq-answer">
                <p>You can learn new skills and teach others while building connections.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Is it safe?</button>
            <div class="faq-answer">
                <p>Yes, we provide a secure environment for all users.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">What happens after posting a skill?</button>
            <div class="faq-answer">
                <p>Other users can contact you and request a skill exchange.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">What if I'm not satisfied?</button>
            <div class="faq-answer">
                <p>You can leave feedback and choose another match.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">How it works?</button>
            <div class="faq-answer">
                <a href="how it works.html">Learn more about skills section.</a>
            </div>
        </div>

    </section>

    <section class="post-skill">
        <h2>Start Now</h2>
        <p>Join and exchange skills today</p>

        <div class="buttons">
            <a href="signup.html" class="btn-primary">Create your account</a>
        </div>
    </section>

    <section class="skills" id="contact">
        <h2>Contact Us</h2>
        <p>Email: skillplatform@gmail.com</p>
        <p>Phone: +123 456 7890</p>
    </section>

    <footer class="footer">
        <p>© 2026 Skill Exchange Platform</p>
    </footer>

    <script>
        document.querySelectorAll(".faq-question").forEach(q => {
            q.addEventListener("click", () => {
                const answer = q.nextElementSibling;

                document.querySelectorAll(".faq-answer").forEach(a => {
                    if (a !== answer) a.classList.remove("active");
                });

                answer.classList.toggle("active");
            });
        });


    </script>
</body>

</html>