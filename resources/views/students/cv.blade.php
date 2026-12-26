<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CV - SIM LYLY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #eef1f7;
            font-family: Arial, Helvetica, sans-serif;
        }

        .cv-sheet {
            max-width: 860px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.14);
        }

        .cv-sidebar {
            background: linear-gradient(180deg, #5a4939 0%, #5a4939 100%);
            color: #ffffff;
        }

        .cv-header {
            background: linear-gradient(90deg, #5a4939 0%, #5a4939 100%);
            color: #ffffff;
        }

        .profile-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 4px solid #ffffff;
            background-color: #5a4939;
        }

        .sidebar-title {
            font-size: 0.82rem;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.25);
            padding-bottom: 6px;
        }

        .section-title {
            font-size: 0.95rem;
            letter-spacing: 0.8px;
            color: #7d634a;
            font-weight: 700;
        }

        @media print {
            body {
                background: #ffffff !important;
            }

            .cv-sheet {
                box-shadow: none !important;
                max-width: 100% !important;
            }

            .cv-sidebar,
            .cv-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="py-4 px-2">
    <div class="container cv-sheet p-0">
        <div class="row g-0">
            <!-- LEFT SIDEBAR -->
            <aside class="col-md-4 cv-sidebar p-4">
                <div class="text-center mb-4">
             <img src="{{ asset('https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png') }}" alt="Profile Photo" class="rounded-circle profile-image">
>
                </div>

                <section class="mb-4">
                    <h3 class="sidebar-title text-uppercase fw-bold mb-2">Profile</h3>
                    <p class="small mb-0 lh-base text-white-50 text-white">
                       **PROFILE**

I am a motivated and dedicated individual with a positive attitude and a strong sense of responsibility. 
I am passionate about learning, developing new skills, and taking on new challenges.
 I have good communication and teamwork skills, and I always strive to give my best in every task. 
 I am eager to grow professionally and contribute to a successful team.
                    </p>
                </section>

                <section class="mb-4">
                    <h3 class="sidebar-title text-uppercase fw-bold mb-2">Contact Me</h3>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-2 text-break">📞 0968929802</li>
                        <li class="mb-2 text-break">✉️simlyly1234gmail.com</li>
                        <li class="text-break">📍 Phnom Penh, Clear water, Cambodia</li>
                    </ul>
                </section>

                <section>
                    <h3 class="sidebar-title text-uppercase fw-bold mb-2">Languages</h3>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-1">Khmer</li>
                        <li>English</li>
                    </ul>
                </section>
            </aside>

            <!-- RIGHT MAIN CONTENT -->
            <main class="col-md-8 bg-white d-flex flex-column">
                <header class="cv-header px-4 py-5">
                    <h1 class="display-5 fw-bold lh-1 mb-2" style="letter-spacing: 1.5px;">
                        SIM LYLY
                    </h1>
                    <p class="fst-italic mb-0 text-white-50 fs-6">Student</p>
                </header>

                <div class="p-4 flex-grow-1">
                    <section class="mb-4">
                        <h2 class="section-title text-uppercase mb-2">❖ Education</h2>
                        <div class="small mb-2 fw-semibold text-dark">2012-2019:Brahmanimit Primary School</div>
                        <div class="small mb-2 fw-semibold text-dark">2019-2021: Lower Secondary School</div>
                        <div class="small mb-2 fw-semibold text-dark">2021-2023: Two floors High School</div>
                         <div class="small mb-2 fw-semibold text-dark">2023-2024: International Monorom High School</div>
                        <div class="small">
                            <div class="fw-semibold text-dark">2024-Present: Norton University</div>
                            <div class="text-secondary">Information and Communication Technology Management</div>
                        </div>
                    </section>

                    <section class="mb-4">
                        <h2 class="section-title text-uppercase mb-2">❖ Skills</h2>
                        <ul class="list-unstyled small text-secondary mb-0">
                            <li class="mb-1">Microsoft Word and PowerPoint</li>
                            <li class="mb-1">HTML and CSS (Basic)</li>
                            <li class="mb-1">C++ and Python (Learning)</li>
                            <li class="mb-1">Communication</li>
                            <li>Teamwork</li>
                        </ul>
                    </section>

                    <section class="mb-4">
                        <h2 class="section-title text-uppercase mb-2">❖ Projects</h2>
                        <div class="mb-2">
                            <h3 class="h6 fw-bold text-dark mb-1">Academic Projects</h3>
                            <p class="small text-secondary mb-0">
                                Participated in academic assignments, coding exercises, and data analysis projects.
                            </p>
                        </div>
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1">Web Development</h3>
                            <p class="small text-secondary mb-0">
                                Practiced basic HTML and CSS to create simple web pages.
                            </p>
                        </div>
                    </section>

                    <section>
                        <h2 class="section-title text-uppercase mb-2">❖ Training &amp; Experience</h2>
                        <p class="small text-secondary mb-0">
                            ICT Professional Training Center Student. Collaborated with peers on
                            mini-projects and coding exercises.
                        </p>
                    </section>
                </div>
            </main>
        </div>
    </div>

    <div class="text-center mt-3 d-print-none">
        <button type="button" class="btn btn-primary px-4" onclick="window.print()">
            Print / Save as PDF
        </button>
    </div>
</body>
</html>