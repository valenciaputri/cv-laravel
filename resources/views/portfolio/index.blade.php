<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Valencia Putri Krisdiana | Creative Designer</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>

    <!-- =========================
         NAVBAR
    ========================== -->

    <header class="header">

        <a href="#about" class="logo">
            Valencia<span>.</span>
        </a>

        <nav class="nav-links">

            <a href="#about">About</a>
            <a href="#education">Education</a>
            <a href="#skills">Skills</a>
            <a href="#experience">Experience</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>

            <a href="https://github.com/" target="_blank" class="github-btn">
                <i class="fa-brands fa-github"></i>
                GitHub
            </a>

        </nav>

        <div class="nav-actions">

            <button id="theme-toggle" aria-label="Toggle dark mode">
                <i class="fa-solid fa-moon"></i>
            </button>

            <i class="fa-solid fa-bars" id="menu-icon"></i>

        </div>

    </header>


    <!-- =========================
         MAIN
    ========================== -->

    <main>

        <!-- =========================
             ABOUT
        ========================== -->

        <section class="about" id="about">

            <div class="about-img">

                <div class="profile-wrapper">

                    <img src="{{ asset('assets/images/image.jpg') }}" alt="Valencia Putri Krisdiana">

                </div>

            </div>


            <div class="about-content">

                <p class="small-title">
                    Hello, I'm
                </p>

                <h1>
                    Valencia Putri<br>
                    <span>Krisdiana</span>
                </h1>

                <h3>
                    Multimedia Engineering Technology Student
                </h3>

                <p>
                    I am a Multimedia Engineering Technology student with an
                    interest in graphic design, digital art, branding, UI/UX
                    design, and interactive media. I enjoy creating visual
                    works that are not only aesthetically pleasing but also
                    communicate ideas effectively.
                </p>


                <div class="about-buttons">

                    <a href="{{ asset('assets/files/CV-Valencia.pdf') }}" class="btn" download>
                        <i class="fa-solid fa-download"></i>
                        Download CV
                    </a>

                    <a href="#contact" class="btn secondary-btn">
                        Contact Me
                    </a>

                </div>


                <!-- SOCIAL MEDIA -->

                <div class="social-icons">

                    <!-- LINKEDIN -->
                    <a href="https://www.linkedin.com/in/valenciaputrikrisdiana" target="_blank"
                        rel="noopener noreferrer" aria-label="LinkedIn">
                        <i class="fa-brands fa-linkedin"></i>
                    </a>

                    <!-- INSTAGRAM -->
                    <a href="https://www.instagram.com/imvalencc" target="_blank" rel="noopener noreferrer"
                        aria-label="Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>

                    <!-- GITHUB -->
                    <a href="https://github.com/" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                        <i class="fa-brands fa-github"></i>
                    </a>

                </div>

            </div>

        </section>


        <!-- =========================
             EDUCATION
        ========================== -->

        <section class="section education" id="education">

            <div class="section-title">

                <p>My Academic Journey</p>

                <h2>Education</h2>

            </div>


            <div class="education-grid">

                <article class="education-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-school"></i>
                    </div>

                    <div>

                        <span class="year">
                            2019 – 2022
                        </span>

                        <h3>
                            SMPN 2 Jetis
                        </h3>

                        <p>
                            Junior High School
                        </p>

                    </div>

                </article>


                <article class="education-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>

                    <div>

                        <span class="year">
                            2022 – 2025
                        </span>

                        <h3>
                            SMAN 2 Mojokerto
                        </h3>

                        <p>
                            Science – Engineering Program
                        </p>

                    </div>

                </article>


                <article class="education-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>

                    <div>

                        <span class="year">
                            2025 – Present
                        </span>

                        <h3>
                            Politeknik Elektronika Negeri Surabaya
                        </h3>

                        <p>
                            Multimedia Engineering Technology
                        </p>

                    </div>

                </article>

            </div>

        </section>


        <!-- =========================
             SKILLS
        ========================== -->

        <section class="section skills" id="skills">

            <div class="section-title">

                <p>What I Can Do</p>

                <h2>Skills</h2>

            </div>


<div class="skills-grid">

    @forelse ($skills as $skill)

        <article class="skill-card">

            <div class="card-icon">
                <i class="fa-solid fa-laptop-code"></i>
            </div>

            <h3>{{ $skill->nama_skill }}</h3>

            <div class="skill-bar">
                <span style="width: {{ $skill->tingkat }}%;"></span>
            </div>

        </article>

    @empty
        <p>Belum ada data skill.</p>
    @endforelse

</div>

        </section>


        <!-- =========================
             EXPERIENCE
        ========================== -->

        <section class="section experience" id="experience">

            <div class="section-title">

                <p>My Activities</p>

                <h2>Experience</h2>

            </div>


            <div class="experience-intro">

                <h3>
                    Creative & Organizational Experience
                </h3>

                <p>
                    I have participated in creative projects, organizational
                    activities, event committees, documentation, publication,
                    and multimedia production throughout my academic journey.
                </p>

            </div>


            <div class="experience-grid">

                <article class="experience-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-pen-nib"></i>
                    </div>

                    <span class="year">
                        2025 – Present
                    </span>

                    <h3>
                        Graphic Designer
                    </h3>

                    <p>
                        Creating logos, moodboards, brand guidelines,
                        mockups, and Instagram feed designs.
                    </p>

                </article>


                <article class="experience-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <span class="year">
                        2022 – 2024
                    </span>

                    <h3>
                        BPH SK3
                    </h3>

                    <p>
                        Served as Treasurer and supported organizational
                        administration and activities.
                    </p>

                </article>


                <article class="experience-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>

                    <span class="year">
                        2026 – Present
                    </span>

                    <h3>
                        BPH UK3
                    </h3>

                    <p>
                        Participating in organizational activities and
                        supporting student community programs.
                    </p>

                </article>


                <article class="experience-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-camera"></i>
                    </div>

                    <span class="year">
                        2022 – Present
                    </span>

                    <h3>
                        Documentation & Publication
                    </h3>

                    <p>
                        Working with cameras, handycam, video documentation,
                        editing, and publication.
                    </p>

                </article>


                <article class="experience-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-desktop"></i>
                    </div>

                    <span class="year">
                        2022 – Present
                    </span>

                    <h3>
                        Multimedia Operator
                    </h3>

                    <p>
                        Managing multimedia presentations, EasyWorship,
                        Canva, PowerPoint, and event visual materials.
                    </p>

                </article>


                <article class="experience-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-film"></i>
                    </div>

                    <span class="year">
                        2026
                    </span>

                    <h3>
                        Animator
                    </h3>

                    <p>
                        Creating animation scenes using Adobe After Effects
                        for multimedia projects.
                    </p>

                </article>

            </div>

        </section>


        <!-- =========================
             PROJECTS
        ========================== -->

        <section class="section projects" id="projects">

            <div class="section-title">

                <p>Selected Works</p>

                <h2>Projects</h2>

            </div>


            <div class="projects-grid">

                <article class="project-card">

                    <div class="project-image">

                        <img src="{{ asset('assets/images/project-1.png') }}" alt="Nexaponic Project">

                    </div>

                    <div class="project-content">

                        <span>
                            Branding · UI/UX · Technology
                        </span>

                        <h3>
                            Tanilink
                        </h3>

                        <p>
                            A digital platform that connects young farmers to communicate, share agricultural knowledge,
                            and build a supportive community.
                        </p>

                        <a href="#contact">
                            View Project
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </article>


                <article class="project-card">

                    <div class="project-image">

                        <img src="{{ asset('assets/images/project-2.png') }}" alt="Lingonusa Project">

                    </div>

                    <div class="project-content">

                        <span>
                            Creative Design Magazine
                        </span>

                        <h3>
                            Magz Creation
                        </h3>

                        <p>
                            MAGZ Creation is a creative digital magazine project that combines engaging visual design
                            and informative content, earning 3rd place in the OPP HIMA MMB competition.
                        </p>

                        <a href="#contact">
                            View Project
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </article>


                <article class="project-card">

                    <div class="project-image">

                        <img src="{{ asset('assets/images/project-3.jpg') }}" alt="Farmora Project">

                    </div>

                    <div class="project-content">

                        <span>
                            Promotion
                        </span>

                        <h3>
                            Promotion Design
                        </h3>

                        <p>
                            Onde-Onde Ketawa Krishna is a playful and modern branding design for a traditional
                            Indonesian snack, combining a cheerful visual identity with a warm local character.
                        </p>

                        <a href="#contact">
                            View Project
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </article>

            </div>

        </section>


        <!-- =========================
             CONTACT
        ========================== -->

        <section class="section contact" id="contact">

            <div class="section-title">

                <p>Get In Touch</p>

                <h2>Let's Connect</h2>

            </div>


            <div class="contact-container">


                <!-- CONTACT INFORMATION -->

                <div class="contact-info">

                    <h3>
                        Have a project in mind?
                    </h3>

                    <p>
                        I am open to creative collaborations, design projects,
                        multimedia projects, and new opportunities.
                    </p>


                    <!-- EMAIL -->

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>

                        <div>

                            <small>
                                Email
                            </small>

                            <a href="mailto:valenciakrisdiana91@gmail.com">
                                valenciakrisdiana91@gmail.com
                            </a>

                        </div>

                    </div>


                    <!-- PHONE -->

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <div>

                            <small>
                                Phone
                            </small>

                            <a href="tel:+6285806925043">
                                +62 858-0692-5043
                            </a>

                        </div>

                    </div>


                    <!-- LINKEDIN -->

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fa-brands fa-linkedin"></i>
                        </div>

                        <div>

                            <small>
                                LinkedIn
                            </small>

                            <a href="https://www.linkedin.com/in/valenciaputrikrisdiana" target="_blank"
                                rel="noopener noreferrer">
                                linkedin.com/in/valenciaputrikrisdiana
                            </a>

                        </div>

                    </div>


                    <!-- INSTAGRAM -->

                    <div class="contact-item">

                        <div class="contact-icon">
                            <i class="fa-brands fa-instagram"></i>
                        </div>

                        <div>

                            <small>
                                Instagram
                            </small>

                            <a href="https://www.instagram.com/imvalencc" target="_blank" rel="noopener noreferrer">
                                @imvalencc
                            </a>

                        </div>

                    </div>

                </div>


                <!-- CONTACT FORM -->

<form id="contact-form" action="{{ route('contact.store') }}#contact" method="POST">

                    @csrf
                    @if (session('success'))
                        <p class="success-message">{{ session('success') }}</p>
                    @endif

                    @if ($errors->any())
                        <p class="error-message">{{ $errors->first() }}</p>
                    @endif


                    <!-- NAME -->

                    <div class="form-group">

                        <i class="fa-solid fa-user"></i>

                        <input type="text" name="name" id="name" placeholder="Your Name" value="{{ old('name') }}" required>

                    </div>


                    <!-- EMAIL -->

                    <div class="form-group">

                        <i class="fa-solid fa-envelope"></i>

                        <input type="email" name="email" id="email" placeholder="Your Email" value="{{ old('email') }}" required>

                    </div>


                    <!-- MESSAGE -->

                    <div class="form-group textarea-group">

                        <i class="fa-solid fa-message"></i>

                        <textarea name="message" id="message" placeholder="Your Message" rows="6" required>{{ old('message') }}</textarea>

                    </div>


                    <button type="submit" class="btn">
                        Send Message
                    </button>

                </form>

            </div>

        </section>

    </main>


    <!-- =========================
         FOOTER
    ========================== -->

    <footer class="footer">

        <div class="footer-content">

            <h3>
                Valencia<span>.</span>
            </h3>

            <p>
                Multimedia Engineering Technology Student
                & Creative Designer
            </p>


            <div class="footer-socials">

                <!-- LINKEDIN -->

                <a href="https://www.linkedin.com/in/valenciaputrikrisdiana" target="_blank" rel="noopener noreferrer"
                    aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin"></i>
                </a>


                <!-- INSTAGRAM -->

                <a href="https://www.instagram.com/imvalencc" target="_blank" rel="noopener noreferrer"
                    aria-label="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>


                <!-- EMAIL -->

                <a href="mailto:valenciakrisdiana91@gmail.com" aria-label="Email">
                    <i class="fa-solid fa-envelope"></i>
                </a>

            </div>

        </div>


        <div class="footer-bottom">

            <p>
                © 2026 Valencia Putri Krisdiana. All Rights Reserved.
            </p>

        </div>

    </footer>


    <!-- JavaScript -->

    <script src="{{ asset('assets/js/script.js') }}"></script>

</body>

</html>