<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enrollment Home</title>
  <!-- Tailwind CSS CDN -->
  <script src="Resources/tailwind.js"></script>
  <style>
    #page-loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(255, 255, 255, 0.85);
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      color: #1e3a8a;
      transition: opacity 0.3s;
    }

    .loader-spinner {
      border: 6px solid #e5e7eb;
      border-top: 6px solid #facc15;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      animation: spin 1s linear infinite;
      margin-bottom: 1rem;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    /* Navbar animated gradient */
    .navbar-animated-gradient {
      background: linear-gradient(270deg, rgba(53, 76, 138, 0.95), rgba(252, 221, 97, 0.92), rgba(53, 76, 138, 0.95), rgba(252, 221, 97, 0.92));
      background-size: 400% 400%;
      animation: navbarGradientMove 8s ease-in-out infinite;
      position: relative;
      box-shadow: 0 4px 24px 0 rgba(30, 58, 138, 0.18);
    }

    .navbar-animated-gradient::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(20, 30, 60, 0.45);
      z-index: 0;
      pointer-events: none;
    }

    @keyframes navbarGradientMove {
      0% {
        background-position: 0% 50%;
      }

      50% {
        background-position: 100% 50%;
      }

      100% {
        background-position: 0% 50%;
      }
    }

    /* Navbar text visibility enhancement */
    .navbar-link,
    .navbar-link * {
      color: #fff !important;
      font-weight: bold;
      text-shadow: 0 1px 4px rgba(30, 58, 138, 0.7), 0 0px 2px #000;
      transition: color 0.2s;
    }

    .navbar-link:hover,
    .navbar-link:focus {
      color: #facc15 !important;
      text-shadow: 0 2px 8px #1e3a8a, 0 0px 2px #000;
    }

    .navbar-divider {
      color: #fff !important;
      opacity: 0.7;
    }

    /* Yellow hover for About and Campus Life parent buttons */
    .navbar-link.group:hover>button,
    .navbar-link.group:focus-within>button {
      color: #facc15 !important;
      text-shadow: 0 2px 8px #1e3a8a, 0 0px 2px #000;
    }

    /* Remove text shadow for About dropdown and submenus */
    .about-dropdown-link,
    .about-dropdown-link * {
      text-shadow: none !important;
      color: #1e3a8a !important;
      font-weight: bold;
    }

    .about-dropdown-link:hover,
    .about-dropdown-link:focus {
      color: #facc15 !important;
    }

    /* Remove text shadow for Campus Life dropdown and submenus */
    .campuslife-dropdown-link,
    .campuslife-dropdown-link * {
      text-shadow: none !important;
      color: #1e3a8a !important;
      font-weight: bold;
    }

    .campuslife-dropdown-link:hover,
    .campuslife-dropdown-link:focus {
      color: #facc15 !important;
    }

    /* Card scroll animation */
    .scroll-animate {
      opacity: 0;
      transform: translateY(40px) scale(0.98);
      transition: opacity 0.7s cubic-bezier(.4, 0, .2, 1), transform 0.7s cubic-bezier(.4, 0, .2, 1);
    }

    .scroll-animate.visible {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    /* Floating cards hover animation */
    .floating-card-hover {
      transition: transform 0.35s cubic-bezier(.4, 0, .2, 1), box-shadow 0.35s cubic-bezier(.4, 0, .2, 1);
    }

    .floating-card-hover:hover,
    .floating-card-hover:focus {
      transform: translateY(-12px) scale(1.06);
      box-shadow: 0 12px 32px 0 rgba(30, 58, 138, 0.18), 0 2px 8px 0 rgba(0, 0, 0, 0.10);
      z-index: 2;
    }
  </style>
</head>

<body class="bg-gray-50 font-sans">
  <!-- Header/Navbar -->
  <header class="navbar-animated-gradient backdrop-blur shadow sticky top-0 z-50" style="overflow:visible;">
    <div class="container mx-auto flex justify-between items-center py-3 px-4 relative z-10">
      <div class="flex items-center gap-2">
        <img src="Images/ncstlogo.png" alt="Logo" class="h-10 w-20 rounded-full">
        <span class="text-xl font-bold text-blue-900 navbar-link">NCST Education System</span>
      </div>
      <!-- Search Bar -->
      <form id="searchForm" class="relative mr-4 hidden md:block" onsubmit="return false;">
        <input id="searchInput" type="text" placeholder="Search..." class="pl-8 pr-3 py-1.5 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 bg-white/80 text-gray-800 w-48 shadow-sm text-sm" />
        <svg class="absolute left-2 top-1.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8" />
          <line x1="21" y1="21" x2="16.65" y2="16.65" />
        </svg>
      </form>
      <nav class="space-x-4 font-medium text-sm">
        <a href="#" class="navbar-link">HOME</a>
        <span class="navbar-divider">|</span>
        <div class="relative group inline-block navbar-link group">
          <button class="focus:outline-none flex items-center gap-1">ABOUT
            <svg class="w-4 h-4 ml-1 inline-block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div class="absolute left-0 w-48 bg-white border border-gray-200 rounded shadow-lg opacity-0 group-hover:opacity-100 transition pointer-events-none group-hover:pointer-events-auto z-50">
            <div class="relative group/aboutncst">
              <a href="#about-ncst" class="block px-4 py-2 navbar-link about-dropdown-link flex items-center justify-between group-hover/aboutncst:text-yellow-300">
                ABOUT NCST-D
                <svg class="w-3 h-3 ml-2 text-white group-hover/aboutncst:text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
              </a>
              <div class="absolute left-full top-0 w-48 bg-white border border-gray-200 rounded shadow-lg opacity-0 group-hover/aboutncst:opacity-100 transition pointer-events-none group-hover/aboutncst:pointer-events-auto z-50">
                <a href="#NCST-D-LOGO" class="block px-4 py-2 navbar-link about-dropdown-link">NCST-D LOGO</a>
                <a href="#VISION-&-MISSION" class="block px-4 py-2 navbar-link about-dropdown-link">VISION & MISSION</a>
                <a href="#HISTORY" class="block px-4 py-2 navbar-link about-dropdown-link">HISTORY</a>
                <a href="#HYMN-&-MANTRA" class="block px-4 py-2 navbar-link about-dropdown-link">HYMN & MANTRA</a>
                <a href="#CORE-VALUES" class="block px-4 py-2 navbar-link about-dropdown-link">CORE VALUES</a>
              </div>
            </div>
            <a href="#ACADEMIC-CALENDAR" class="block px-4 py-2 navbar-link about-dropdown-link">ACADEMIC CALENDAR</a>
            <a href="#PRESIDENTS-OFFICE" class="block px-4 py-2 navbar-link about-dropdown-link">PRESIDENT'S OFFICE</a>
          </div>
        </div>
        <span class="navbar-divider">|</span>
        <div class="relative group inline-block navbar-link group">
          <button class="focus:outline-none flex items-center gap-1">CAMPUS LIFE
            <svg class="w-4 h-4 ml-1 inline-block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div class="absolute left-0 w-56 bg-white border border-gray-200 rounded shadow-lg opacity-0 group-hover:opacity-100 transition pointer-events-none group-hover:pointer-events-auto z-50">
            <a href="#NEWS-&-EVENTS" class="block px-4 py-2 navbar-link campuslife-dropdown-link">NEWS & EVENTS</a>
            <a href="#STUDENT-LIFE" class="block px-4 py-2 navbar-link campuslife-dropdown-link">STUDENT LIFE</a>
            <a href="#FACILITIES" class="block px-4 py-2 navbar-link campuslife-dropdown-link">FACILITIES</a>
            <a href="#GETTING-TO-NCST-D" class="block px-4 py-2 navbar-link campuslife-dropdown-link">GETTING TO NCST-D</a>
            <a href="#NCST-LIBRARY" class="block px-4 py-2 navbar-link campuslife-dropdown-link">NCST LIBRARY</a>
          </div>
        </div>
        <span class="navbar-divider">|</span>
        <a href="#courses" class="navbar-link">COURSES</a>
        <span class="navbar-divider">|</span>
        <a href="#contact" class="navbar-link">CONTACTS</a>
        <span class="navbar-divider">|</span>
        <a href="#enroll" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800 transition navbar-link" id="enroll-now-navbar">Enroll Now</a>
      </nav>
    </div>
  </header>

  <!-- Dynamic NCST-D Logo Content (hidden by default) -->
  <section id="ncst-logo-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-3xl p-8">
    <div class="flex flex-col items-center">
      <img src="Images/ncstlogo.png" alt="NCST-D Logo" class="h-32 w-32 mb-6 rounded-full shadow-lg border-4 border-blue-200">
      <h2 class="text-2xl font-bold text-blue-900 mb-4">About the NCST-D Logo</h2>
      <p class="text-gray-700 mb-4 text-center max-w-2xl">
        The NCST-D logo symbolizes the institution's commitment to excellence in science, technology, and holistic education. The circular design represents unity and inclusivity, while the blue and gold colors reflect integrity, wisdom, and the pursuit of knowledge. The torch at the center signifies enlightenment and the guiding light of education, empowering students to achieve their highest potential. The laurel leaves stand for honor and achievement, and the gear highlights the focus on technology and innovation. Together, these elements embody NCST's mission to nurture globally competitive professionals and leaders.<br><br>
        <span class="font-semibold text-blue-800">Logo Elements:</span>
      </p>
      <ul class="list-disc pl-8 text-gray-700 text-left mb-4 max-w-2xl">
        <li><b>Circle:</b> Unity, inclusivity, and the global reach of NCST.</li>
        <li><b>Blue & Gold Colors:</b> Integrity, wisdom, and academic excellence.</li>
        <li><b>Torch:</b> Enlightenment, knowledge, and the guiding light of education.</li>
        <li><b>Laurel Leaves:</b> Honor, achievement, and the celebration of success.</li>
        <li><b>Gear:</b> Focus on technology, engineering, and innovation.</li>
      </ul>
      <a href="https://ncst.edu.ph/about/logo/" target="_blank" class="text-blue-700 font-bold hover:underline mt-2">Learn more about the NCST-D Logo</a>
    </div>
  </section>

  <!-- Dynamic NCST Academic Calendar Content (hidden by default) -->
  <section id="ncst-academic-calendar-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-4xl p-8">
    <div class="flex flex-col items-center">
      <h2 class="text-2xl font-bold text-blue-900 mb-4">NCST Academic Calendar</h2>
      <p class="text-gray-700 mb-4 text-center max-w-2xl">
        The National College of Science and Technology (NCST) follows a semester-based academic calendar, with key dates for enrollment, class openings, examinations, and holidays. Below is a sample schedule for a typical academic year. For the most up-to-date and official calendar, please visit the NCST website.
      </p>
      <div class="w-full overflow-x-auto mb-4">
        <table class="min-w-full text-sm text-left border border-gray-200 rounded-lg">
          <thead class="bg-blue-100">
            <tr>
              <th class="px-4 py-2 border-b">Event</th>
              <th class="px-4 py-2 border-b">Date</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="px-4 py-2 border-b">Enrollment Period (1st Semester)</td>
              <td class="px-4 py-2 border-b">July 15 - August 10, 2024</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Start of Classes (1st Semester)</td>
              <td class="px-4 py-2 border-b">August 12, 2024</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Midterm Examinations</td>
              <td class="px-4 py-2 border-b">October 7-11, 2024</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Final Examinations (1st Semester)</td>
              <td class="px-4 py-2 border-b">December 9-13, 2024</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Christmas Break</td>
              <td class="px-4 py-2 border-b">December 16, 2024 - January 5, 2025</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Enrollment Period (2nd Semester)</td>
              <td class="px-4 py-2 border-b">January 6-17, 2025</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Start of Classes (2nd Semester)</td>
              <td class="px-4 py-2 border-b">January 20, 2025</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Midterm Examinations</td>
              <td class="px-4 py-2 border-b">March 17-21, 2025</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Final Examinations (2nd Semester)</td>
              <td class="px-4 py-2 border-b">May 19-23, 2025</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Summer Term Enrollment</td>
              <td class="px-4 py-2 border-b">June 2-6, 2025</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Start of Summer Classes</td>
              <td class="px-4 py-2 border-b">June 9, 2025</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">End of Summer Classes</td>
              <td class="px-4 py-2 border-b">July 18, 2025</td>
            </tr>
          </tbody>
        </table>
      </div>
      <a href="https://ncst.edu.ph/academic-calendar/" target="_blank" class="text-blue-700 font-bold hover:underline mt-2">View the official NCST Academic Calendar</a>
    </div>
  </section>

  <!-- Dynamic NCST President's Office Content (hidden by default) -->
  <section id="ncst-presidents-office-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-4xl p-8">
    <div class="flex flex-col items-center">
      <img src="Images/president-ncst.jpg" alt="Dr. Emerson B. Atanacio, NCST President" class="h-36 w-36 mb-6 rounded-full shadow-lg border-4 border-blue-200 object-cover">
      <h2 class="text-2xl font-bold text-blue-900 mb-2">Office of the President</h2>
      <h3 class="text-lg font-semibold text-blue-800 mb-4">Dr. Emerson B. Atanacio, MPM, MAEd</h3>
      <p class="text-gray-700 mb-4 text-center max-w-2xl">
        As the President of the National College of Science and Technology (NCST), Dr. Emerson B. Atanacio, MPM, MAEd, leads the institution in its mission to provide quality education in science, technology, engineering, and business. With a strong background in educational management and public administration, Dr. Atanacio is committed to fostering academic excellence, industry partnerships, and holistic student development at NCST.
      </p>
      <div class="w-full mb-4">
        <h4 class="text-blue-900 font-bold mb-2">About the Office</h4>
        <p class="text-gray-700 mb-2">The Office of the President manages all efforts of the college in carrying out its mission, vision, and values. It oversees strategic planning, institutional development, and ensures that NCST remains at the forefront of innovation and service to the community.</p>
      </div>
      <div class="w-full mb-4">
        <h4 class="text-blue-900 font-bold mb-2">Key Functions & Initiatives</h4>
        <ul class="list-disc pl-8 text-gray-700">
          <li>Strategic leadership and institutional development</li>
          <li>Strengthening industry-academe linkages for student employability</li>
          <li>Promoting research, innovation, and technology-driven education</li>
          <li>Enhancing campus facilities and learning environments</li>
          <li>Championing student welfare and holistic development</li>
          <li>Expanding community engagement and outreach programs</li>
          <li>Upholding NCST's mission, vision, and values</li>
        </ul>
      </div>
      <a href="https://ncst.edu.ph/about/president/" target="_blank" class="text-blue-700 font-bold hover:underline mt-2">Learn more about the NCST President's Office</a>
    </div>
  </section>

  <!-- Dynamic NCST Vision & Mission Content (hidden by default) -->
  <section id="ncst-vision-mission-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-4xl p-8">
    <div class="flex flex-col items-center">
      <h2 class="text-2xl font-bold text-blue-900 mb-4">NCST Vision & Mission</h2>
      <img src="Images/ncst-campus.jpg" alt="NCST Campus" class="rounded-lg shadow mb-6 w-full max-w-2xl object-cover" style="max-height:260px;">
      <div class="w-full mb-6 p-6 bg-gray-50 rounded-lg border border-gray-200">
        <h3 class="text-xl font-bold text-green-700 text-center mb-2">NCST's Education Philosophy</h3>
        <p class="text-gray-800 text-center">
          NCST promotes inclusive, innovative, and industry-driven education that fosters transformative learning, lifelong engagement, and social responsibility. Instilling the values of integrity, service, and excellence, NCST empowers students to become catalysts for positive change and leaders in their chosen fields. The college's learner-centered pedagogy cultivates introspection, responsible citizenship, and readiness to contribute to society's sustainable development.
        </p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full mb-6">
        <div class="bg-white border rounded-lg p-4 text-center">
          <h4 class="text-green-700 font-bold mb-2">Our Identity</h4>
          <p class="text-gray-700">NCST is a premier institution in Cavite, committed to providing quality education in science, technology, engineering, and business, with a focus on holistic student development and industry partnerships.</p>
        </div>
        <div class="bg-white border rounded-lg p-4 text-center">
          <h4 class="text-green-700 font-bold mb-2">Our Vision</h4>
          <p class="text-gray-700">To be a leading institution of higher learning that inspires excellence, innovation, and service, producing globally competitive graduates who drive progress in their communities and industries.</p>
        </div>
        <div class="bg-white border rounded-lg p-4 text-center">
          <h4 class="text-green-700 font-bold mb-2">Our Mission</h4>
          <p class="text-gray-700">To champion transformative education and lifelong learning, equipping students with the knowledge, skills, and values needed to excel in a dynamic world through responsive academic, research, and extension programs.</p>
        </div>
      </div>
      <div class="w-full mb-6">
        <h3 class="text-xl font-bold text-green-700 text-center mb-2">Our Core Values</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="bg-white border rounded-lg p-4 text-center">
            <h5 class="font-bold text-gray-800 mb-1">Integrity</h5>
            <p class="text-gray-700">Upholding honesty, transparency, and ethical conduct in all endeavors.</p>
          </div>
          <div class="bg-white border rounded-lg p-4 text-center">
            <h5 class="font-bold text-gray-800 mb-1">Excellence</h5>
            <p class="text-gray-700">Striving for the highest standards in teaching, research, and service.</p>
          </div>
          <div class="bg-white border rounded-lg p-4 text-center">
            <h5 class="font-bold text-gray-800 mb-1">Service</h5>
            <p class="text-gray-700">Fostering a culture of service, leadership, and social responsibility.</p>
          </div>
        </div>
      </div>
      <div class="w-full mb-4 p-6 bg-gray-50 rounded-lg border border-gray-200">
        <h3 class="text-xl font-bold text-green-700 text-center mb-2">NCST Quality Policy</h3>
        <p class="text-gray-800">
          The National College of Science and Technology is committed to providing quality education and services that meet or exceed the expectations of its stakeholders. Through continuous improvement, innovation, and adherence to national and international standards, NCST shapes future leaders and professionals dedicated to nation-building and global citizenship.
        </p>
        <ul class="list-disc pl-8 text-gray-700 mt-3">
          <li>Empowering learners academically, ethically, and socially while ensuring equitable access for all.</li>
          <li>Providing excellent education through efficient services and modern facilities.</li>
          <li>Promoting research, innovation, and industry collaboration for societal impact.</li>
          <li>Enhancing programs to remain adaptable to technological advancements and global trends.</li>
          <li>Ensuring transparent, accountable, and innovative leadership and governance.</li>
          <li>Advocating sustainability, community engagement, and continuous quality improvement.</li>
        </ul>
      </div>
      <a href="https://ncst.edu.ph/about/vision-mission/" target="_blank" class="text-blue-700 font-bold hover:underline mt-2">Learn more about NCST Vision & Mission</a>
    </div>
  </section>

  <!-- Dynamic NCST History Content (hidden by default) -->
  <section id="ncst-history-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-4xl p-8">
    <div class="flex flex-col md:flex-row items-center gap-8 mb-6">
      <img src="Images/ncst.jpg" alt="NCST Monument" class="h-48 w-48 object-contain rounded-lg bg-white">
      <div>
        <h2 class="text-2xl font-bold text-blue-900 mb-2">The National College of Science and Technology</h2>
        <p class="text-gray-800 mb-2"><b>The National College of Science and Technology (NCST)</b> is a leading private educational institution in Cavite, Philippines, established in 1998. NCST was founded with the vision of providing quality education in science, technology, engineering, and business to empower students for the demands of the modern workforce.</p>
        <p class="text-gray-800 mb-2">Since its inception, NCST has grown to become one of the most respected colleges in the region, known for its strong industry linkages, hands-on learning, and commitment to holistic student development. The college has expanded its academic offerings and facilities to meet the evolving needs of students and the community.</p>
        <p class="text-gray-800 mb-2">NCST continues to uphold its mission of producing globally competitive graduates who are equipped with the knowledge, skills, and values necessary to excel in their chosen fields and contribute to national development.</p>
      </div>
    </div>
    <div class="flex flex-col md:flex-row items-center gap-8">
      <div class="flex-1">
        <h3 class="text-lg font-bold text-blue-800 mb-2">NCST Seal</h3>
        <p class="text-gray-700 mb-2">The NCST seal represents the institution's dedication to academic excellence, innovation, and service. The elements of the seal symbolize unity, integrity, and the pursuit of knowledge in science and technology.</p>
        <a href="https://ncst.edu.ph/about/history/" target="_blank" class="text-blue-700 font-bold hover:underline mt-2 inline-block">Learn more about NCST History</a>
      </div>
      <img src="Images/ncstlogo.png" alt="NCST Seal" class="h-80 w-80 object-contain rounded-lg bg-white">
    </div>
  </section>

  <!-- Dynamic NCST Hymn & Mantra Content (hidden by default) -->
  <section id="ncst-hymn-mantra-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-6xl p-12">
    <div class="flex flex-col items-center">
      <h2 class="text-3xl font-bold text-blue-900 mb-10">NCST Hymn & Mantra</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-12 w-full mb-10">
        <!-- NCST Hymn Card -->
        <div class="bg-white border rounded-3xl p-12 flex flex-col items-center shadow-2xl w-full flex-1 justify-end">
          <h3 class="text-3xl font-semibold text-green-700 mb-6">NCST Hymn</h3>
          <div class="text-center mb-2 text-lg flex-1">
            <p class="text-base">Inang paaralan gabay ng aming diwa,<br>
              Dunong mong dulot hindi malilimutan<br>
              Ng dahil say'yo, ay nagkulay<br>
              Umakay ng tapat sa bagong umaga<br>
              Inang paaralan gabay ng kabataan<br>
              Hatid mo sa ami'y magandang kinabukasan<br>
              Abot tanaw na ang aming tagumpa<br>
              Ika'y paaralang nagsisilbing tanglaw<br>
              <br>
              <span class="font-bold">Chorus:</span><br>
              NCST... Pangako ko'y di malilimutan<br>
              Kahit saan pangalan mo<br>
              Na tulad mong mapagmahal<br>
              Makatao't makabayan<br>
              At... Higit sa lahat<br>
              MakaDiyos, makakalikasan<br>
              <br>
              <span class="font-bold">Repeat Chorus:</span><br>
              At... Higit sa lahat<br>
              MakaDiyos, makakalikasan...
            </p>
          </div>
          <div class="w-full flex justify-center mb-2">
            <video width="420" height="236" controls class="rounded-xl shadow-2xl">
              <source src="Video/ncst_hymn.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
        </div>
        <!-- NCST Mantra Card -->
        <div class="bg-white border rounded-3xl p-12 flex flex-col items-center shadow-2xl w-full flex-1 justify-end">
          <h3 class="text-3xl font-semibold text-green-700 mb-6">NCST Mantra</h3>
          <div class="text-center mb-8 text-lg flex-1 mt-16">
            <p class="text-base">I am proud to be an ncst student<br>
              I will excel for god for country and for ncst<br>
              <br>
              Panahon na para ikarangal ako<br>
              ng aking magulang at ng aking bansa<br>
              Kaya gagawinn ko ang tama,<br>
              may nakakakita man o wala<br>
              <br>
              Ako ang makabagong pilipino,<br>
              may disiplina,<br>
              may tiyaga at masipag<br>
              Ito ay paninindigan ko
            </p>
          </div>
          <div class="w-full flex justify-center mb-2">
            <video width="420" height="236" controls class="rounded-xl shadow-2xl">
              <source src="Video/ncst_mantra.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
        </div>
      </div>
      <a href="https://ncst.edu.ph/about/hymn/" target="_blank" class="text-blue-700 font-bold hover:underline mt-2 text-lg">Learn more about the NCST Hymn & Mantra</a>
    </div>
  </section>

  <!-- Dynamic NCST Core Values Content (hidden by default) -->
  <section id="ncst-core-values-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-6xl p-8">
    <div class="flex flex-col items-center">
      <img src="Images/ncst-core-values.jpg" alt="NCST Core Values" class="rounded-lg shadow mb-8 w-full max-h-72 object-cover" style="object-position: center;">
      <div class="w-full bg-yellow-300 py-6 mb-8 rounded-lg shadow text-center">
        <h2 class="text-4xl font-bold text-black tracking-wide">CORE VALUES</h2>
      </div>
      <div class="w-full mb-10">
        <h3 class="text-2xl font-semibold text-center mb-4">NCST Identity</h3>
        <p class="text-lg text-gray-800 text-center max-w-3xl mx-auto mb-8">
          The National College of Science and Technology (NCST) is committed to nurturing students who embody integrity, excellence, commitment, social responsibility, leadership, and innovation. These core values guide the institution in its mission to produce globally competitive graduates who are dedicated to nation-building and positive social transformation.
        </p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full mb-10">
        <div class="bg-white border rounded-xl p-8 shadow text-center">
          <h4 class="text-2xl font-bold text-green-900 mb-2">Integrity</h4>
          <div class="w-16 h-1 bg-green-700 mx-auto mb-4"></div>
          <p class="text-gray-700">NCSTians uphold honesty, transparency, and ethical conduct in all personal and professional endeavors, reflecting the ideals of a responsible academic community.</p>
        </div>
        <div class="bg-white border rounded-xl p-8 shadow text-center">
          <h4 class="text-2xl font-bold text-green-900 mb-2">Excellence</h4>
          <div class="w-16 h-1 bg-green-700 mx-auto mb-4"></div>
          <p class="text-gray-700">NCSTians strive for the highest standards in their fields, constantly seeking improvement and innovation in academics, research, and service.</p>
        </div>
        <div class="bg-white border rounded-xl p-8 shadow text-center">
          <h4 class="text-2xl font-bold text-green-900 mb-2">Commitment</h4>
          <div class="w-16 h-1 bg-green-700 mx-auto mb-4"></div>
          <p class="text-gray-700">NCSTians are dedicated to the transformation of communities and the nation through quality education, service, and leadership.</p>
        </div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full mb-10">
        <div class="bg-white border rounded-xl p-8 shadow text-center">
          <h4 class="text-2xl font-bold text-green-900 mb-2">Social Responsibility</h4>
          <div class="w-16 h-1 bg-green-700 mx-auto mb-4"></div>
          <p class="text-gray-700">NCSTians contribute to society by engaging in civic programs, community outreach, and initiatives that address social realities and promote the common good.</p>
        </div>
        <div class="bg-white border rounded-xl p-8 shadow text-center">
          <h4 class="text-2xl font-bold text-green-900 mb-2">Innovation</h4>
          <div class="w-16 h-1 bg-green-700 mx-auto mb-4"></div>
          <p class="text-gray-700">NCSTians foster a culture of creativity, adaptability, and forward-thinking, embracing new ideas and technologies to drive progress.</p>
        </div>
        <div class="bg-white border rounded-xl p-8 shadow text-center">
          <h4 class="text-2xl font-bold text-green-900 mb-2">Leadership</h4>
          <div class="w-16 h-1 bg-green-700 mx-auto mb-4"></div>
          <p class="text-gray-700">NCSTians lead by example, inspiring others through ethical behavior, service, and a commitment to lifelong learning and personal growth.</p>
        </div>
      </div>
      <a href="https://ncst.edu.ph/about/core-values/" target="_blank" class="text-blue-700 font-bold hover:underline mt-2 text-lg">Learn more about NCST Core Values</a>
    </div>
  </section>

  <!-- Dynamic NCST News & Events Content (hidden by default) -->
  <section id="ncst-news-events-section" style="display:none; min-height: 60vh;" class="bg-gray-50 rounded-xl shadow-lg mx-auto my-10 max-w-7xl p-8">
    <div class="flex flex-col items-center">
      <h2 class="text-4xl font-bold text-blue-900 mb-8">NCST News & Events</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 w-full">
        <!-- News Card 1 -->
        <div class="bg-white border rounded-xl shadow p-6 flex flex-col justify-between">
          <img src="Images/news1.jpg" alt="NCST Launches Tech Innovation Hub" class="rounded-lg mb-4 h-40 w-full object-cover">
          <div>
            <div class="text-xs text-gray-500 mb-1">June 24, 2025 &nbsp; | &nbsp; News</div>
            <h3 class="text-xl font-bold mb-2">NCST Launches Tech Innovation Hub</h3>
            <p class="text-gray-700 mb-4">NCST recently inaugurated its new Tech Innovation Hub, providing students and faculty with state-of-the-art facilities for research, development, and industry collaboration.</p>
          </div>
          <a href="https://ncst.edu.ph/news/innovation-hub" target="_blank" class="mt-auto text-white bg-blue-700 hover:bg-blue-800 font-bold py-2 px-4 rounded transition">Read more</a>
        </div>
        <!-- News Card 2 -->
        <div class="bg-white border rounded-xl shadow p-6 flex flex-col justify-between">
          <img src="Images/news2.jpg" alt="NCST Students Win National Robotics Competition" class="rounded-lg mb-4 h-40 w-full object-cover">
          <div>
            <div class="text-xs text-gray-500 mb-1">June 18, 2025 &nbsp; | &nbsp; News</div>
            <h3 class="text-xl font-bold mb-2">NCST Students Win National Robotics Competition</h3>
            <p class="text-gray-700 mb-4">A team of NCST engineering students clinched the top prize at the National Robotics Competition, showcasing their skills in automation and creative problem-solving.</p>
          </div>
          <a href="https://ncst.edu.ph/news/robotics-win" target="_blank" class="mt-auto text-white bg-blue-700 hover:bg-blue-800 font-bold py-2 px-4 rounded transition">Read more</a>
        </div>
        <!-- News Card 3 -->
        <div class="bg-white border rounded-xl shadow p-6 flex flex-col justify-between">
          <img src="Images/news3.jpg" alt="NCST Hosts Career Fair 2025" class="rounded-lg mb-4 h-40 w-full object-cover">
          <div>
            <div class="text-xs text-gray-500 mb-1">June 17, 2025 &nbsp; | &nbsp; News</div>
            <h3 class="text-xl font-bold mb-2">NCST Hosts Career Fair 2025</h3>
            <p class="text-gray-700 mb-4">NCST welcomed top employers and industry partners for its annual Career Fair, connecting students and alumni with job opportunities and career guidance.</p>
          </div>
          <a href="https://ncst.edu.ph/news/career-fair-2025" target="_blank" class="mt-auto text-white bg-blue-700 hover:bg-blue-800 font-bold py-2 px-4 rounded transition">Read more</a>
        </div>
        <!-- News Card 4 -->
        <div class="bg-white border rounded-xl shadow p-6 flex flex-col justify-between">
          <img src="Images/news4.jpg" alt="NCST Opens New Scholarship Programs" class="rounded-lg mb-4 h-40 w-full object-cover">
          <div>
            <div class="text-xs text-gray-500 mb-1">June 10, 2025 &nbsp; | &nbsp; News</div>
            <h3 class="text-xl font-bold mb-2">NCST Opens New Scholarship Programs</h3>
            <p class="text-gray-700 mb-4">NCST is now accepting applications for new scholarship programs aimed at supporting deserving students in STEM and business fields.</p>
          </div>
          <a href="https://ncst.edu.ph/news/scholarships-2025" target="_blank" class="mt-auto text-white bg-blue-700 hover:bg-blue-800 font-bold py-2 px-4 rounded transition">Read more</a>
        </div>
        <!-- News Card 5 -->
        <div class="bg-white border rounded-xl shadow p-6 flex flex-col justify-between">
          <img src="Images/news5.jpg" alt="NCST Alumni Excel in CPA Licensure Exam" class="rounded-lg mb-4 h-40 w-full object-cover">
          <div>
            <div class="text-xs text-gray-500 mb-1">June 9, 2025 &nbsp; | &nbsp; News</div>
            <h3 class="text-xl font-bold mb-2">NCST Alumni Excel in CPA Licensure Exam</h3>
            <p class="text-gray-700 mb-4">NCST celebrates the success of its alumni in the 2025 CPA Licensure Examination, with several graduates earning top spots nationwide.</p>
          </div>
          <a href="https://ncst.edu.ph/news/cpa-exam-2025" target="_blank" class="mt-auto text-white bg-blue-700 hover:bg-blue-800 font-bold py-2 px-4 rounded transition">Read more</a>
        </div>
        <!-- News Card 6 -->
        <div class="bg-white border rounded-xl shadow p-6 flex flex-col justify-between">
          <img src="Images/news6.jpg" alt="NCST Community Outreach Program" class="rounded-lg mb-4 h-40 w-full object-cover">
          <div>
            <div class="text-xs text-gray-500 mb-1">June 4, 2025 &nbsp; | &nbsp; News</div>
            <h3 class="text-xl font-bold mb-2">NCST Community Outreach Program</h3>
            <p class="text-gray-700 mb-4">NCST recently organized a series of community outreach activities, demonstrating its commitment to service and social responsibility.</p>
          </div>
          <a href="https://ncst.edu.ph/news/community-outreach-2025" target="_blank" class="mt-auto text-white bg-blue-700 hover:bg-blue-800 font-bold py-2 px-4 rounded transition">Read more</a>
        </div>
      </div>
      <a href="https://ncst.edu.ph/news/" target="_blank" class="text-blue-700 font-bold hover:underline mt-8 text-lg">See all NCST News & Events</a>
    </div>
  </section>

  <!-- Dynamic NCST Campus Life Content (hidden by default) -->
  <section id="ncst-campus-life-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-4xl p-8">
    <div class="flex flex-col items-center">
      <img src="Images/ncst-student-life.jpg" alt="NCST Student Life" class="rounded-lg shadow mb-8 w-full max-w-lg object-cover">
      <h2 class="text-3xl font-bold text-blue-900 mb-4">Student Life</h2>
      <p class="text-lg text-gray-800 text-center max-w-2xl mb-8">
        To be in college at NCST is to embrace exceptional education and holistic training, while enjoying a vibrant campus environment that inspires learning, growth, and lifelong friendships. NCST is the best venue for your professional and personal development.
      </p>
      <p class="text-gray-700 text-center max-w-2xl mb-10">
        NCST offers a unique approach to education, allowing students to learn in a supportive community surrounded by modern facilities and green spaces. Students are encouraged to participate in academic, cultural, and socially responsible projects throughout their stay at the college.
      </p>
      <div class="w-full space-y-6">
        <div class="bg-gray-50 border rounded-lg p-6">
          <h3 class="text-xl font-bold text-green-800 mb-2">Sustainable Campus</h3>
          <p class="text-gray-700">NCST is committed to sustainability, with initiatives that promote environmental responsibility and green practices across campus. The college is recognized for its eco-friendly programs and efforts to create a healthy, sustainable learning environment.</p>
        </div>
        <div class="bg-gray-50 border rounded-lg p-6">
          <h3 class="text-xl font-bold text-green-800 mb-2">Wide Range of Programs</h3>
          <p class="text-gray-700">NCST offers a diverse selection of programs in science, technology, engineering, business, and hospitality. The curriculum is designed to be academically challenging and industry-relevant, preparing graduates for success in the job market.</p>
        </div>
        <div class="bg-gray-50 border rounded-lg p-6">
          <h3 class="text-xl font-bold text-green-800 mb-2">Complete Library Resources</h3>
          <p class="text-gray-700">NCST students have access to a modern library with the latest books, journals, and digital resources. Online journals and eBooks are available for research and study, both on and off campus.</p>
        </div>
        <div class="bg-gray-50 border rounded-lg p-6">
          <h3 class="text-xl font-bold text-green-800 mb-2">Facilities for Every Need</h3>
          <p class="text-gray-700">The NCST campus features state-of-the-art facilities, including laboratories, sports venues, event halls, and medical services. Outdoor spaces and specialized venues support a wide range of student activities and events.</p>
        </div>
        <div class="bg-gray-50 border rounded-lg p-6">
          <h3 class="text-xl font-bold text-green-800 mb-2">Accommodation</h3>
          <p class="text-gray-700">NCST provides a variety of accommodation options, from student dormitories to guest rooms for visitors. The campus is designed to be a comfortable and safe home for students, with spaces for rest, reflection, and recreation.</p>
        </div>
      </div>
      <a href="https://ncst.edu.ph/campus-life/" target="_blank" class="text-blue-700 font-bold hover:underline mt-8 text-lg">Learn more about NCST Campus Life</a>
    </div>
  </section>

  <!-- Dynamic NCST Facilities Content (hidden by default) -->
  <section id="ncst-facilities-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-7xl p-0">
    <div class="flex flex-col">
      <div class="flex flex-col md:flex-row w-full">
        <img src="Images/ncst-campus-facility.jpg" alt="NCST Campus" class="w-full md:w-1/2 h-96 object-cover rounded-t-xl md:rounded-l-xl md:rounded-tr-none">
        <div class="bg-gray-800 text-white flex-1 flex flex-col justify-center p-8 rounded-b-xl md:rounded-r-xl md:rounded-bl-none">
          <p class="text-lg mb-4 font-semibold">With a sprawling campus like the National College of Science and Technology (NCST), one can expect an extraordinary campus experience. From classrooms to state-of-the-art laboratories, and even recreational venues available at every corner, students get their pick of venues to hold their events, whether it be outdoors to soak in the beauty of nature, or indoors with a selection of formal ballrooms, conference halls, auditoriums, study nooks, and viewing rooms.</p>
          <p class="mb-4">NCST offers a blend of modern and classic facilities, including a Cultural Heritage Complex that provides a sense of history and tradition. Students can enjoy a conducive learning environment inside the library, inspired by the best in academic design, and access a wide range of resources for research and study.</p>
          <p class="mb-4">For health and wellness, NCST boasts a medical clinic, gymnasium, and outdoor sports venues. The campus is also home to food hubs, shops, and spaces for relaxation and socialization, ensuring that every need is met for a vibrant student life.</p>
        </div>
      </div>
      <div class="mt-10 px-6">
        <h2 class="text-3xl font-bold text-blue-900 mb-8 text-center">University Facilities</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
          <div class="flex flex-col items-center">
            <img src="Images/facility-housing.jpg" alt="Housing & Accommodation" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Housing & Accommodation</h3>
            <p class="text-gray-700 text-center">Whether it's dormitory facilities or booking accommodation for a conference or meeting, NCST offers a wealth of options for students and guests.</p>
          </div>
          <div class="flex flex-col items-center">
            <img src="Images/facility-library.jpg" alt="Library" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Library</h3>
            <p class="text-gray-700 text-center">With thousands of books and journals available, the NCST Library is a hub for learning and research, offering both physical and digital resources.</p>
          </div>
          <div class="flex flex-col items-center">
            <img src="Images/facility-sports.jpg" alt="Sports & Recreation" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Sports & Recreation</h3>
            <p class="text-gray-700 text-center">With a gymnasium, basketball courts, and outdoor sports venues, NCST is an ideal venue for sporting and athletic events.</p>
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
          <div class="flex flex-col items-center">
            <img src="Images/facility-heritage.jpg" alt="Cultural Heritage Complex" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Cultural Heritage Complex</h3>
            <p class="text-gray-700 text-center">History and culture meet at the NCST Cultural Heritage Complex, with an extensive collection of artwork and spaces for events and exhibits.</p>
          </div>
          <div class="flex flex-col items-center">
            <img src="Images/facility-food.jpg" alt="Shops & Food Hub" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Shops & Food Hub</h3>
            <p class="text-gray-700 text-center">Enjoy a variety of food trips and shopping experiences at the NCST Food Square and campus shops.</p>
          </div>
          <div class="flex flex-col items-center">
            <img src="Images/facility-health.jpg" alt="Health and Wellness" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Health and Wellness</h3>
            <p class="text-gray-700 text-center">With clinics and counseling centers dedicated to students' health and wellness, NCST ensures the best care possible for its community.</p>
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
          <div class="flex flex-col items-center">
            <img src="Images/facility-faith.jpg" alt="Faith & Recollection" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Faith & Recollection</h3>
            <p class="text-gray-700 text-center">Find time to pray at the NCST Chapel and join retreat and recollection activities for spiritual growth and reflection.</p>
          </div>
          <div class="flex flex-col items-center">
            <img src="Images/facility-events.jpg" alt="Event Venues" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Event Venues</h3>
            <p class="text-gray-700 text-center">With a wide selection of venues for events, meetings, and gatherings, NCST offers the best options for your needs.</p>
          </div>
          <div class="flex flex-col items-center">
            <img src="Images/facility-eco.jpg" alt="Eco-friendly Centers" class="rounded-lg mb-4 h-32 w-full object-cover">
            <h3 class="text-xl font-bold text-green-800 mb-2">Eco-friendly Centers</h3>
            <p class="text-gray-700 text-center">NCST is dedicated to sustainability, with areas and programs focused on biodiversity and environmental protection.</p>
          </div>
        </div>
      </div>
      <a href="https://ncst.edu.ph/facilities/" target="_blank" class="text-blue-700 font-bold hover:underline mt-8 text-lg text-center">Learn more about NCST Facilities</a>
    </div>
  </section>

  <!-- Dynamic Getting to NCST-D Content (hidden by default) -->
  <section id="ncst-getting-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-5xl p-8">
    <div class="flex flex-col items-center">
      <div class="w-full flex justify-center mb-8">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3858.393964073964!2d120.9389643153547!3d14.329964989999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397c9e2b1e2b1e3%3A0x7e2b1e2b1e2b1e2b!2sNational%20College%20of%20Science%20and%20Technology%20Dasmari%C3%B1as!5e0!3m2!1sen!2sph!4v1680000000000!5m2!1sen!2sph" width="800" height="400" style="border:0; border-radius:1rem; width:100%; max-width:800px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      <h2 class="text-3xl font-bold text-blue-900 mb-4">Get in Touch</h2>
      <p class="text-gray-800 text-center max-w-2xl mb-8">
        The National College of Science and Technology (NCST) is located in the heart of Cavite, offering a unique learning environment with modern facilities and easy access to key landmarks. Whether you're visiting for the first time or returning, here's how to get to NCST-D.
      </p>
      <div class="w-full flex flex-col md:flex-row gap-8 mb-8">
        <div class="flex-1">
          <h3 class="text-xl font-bold text-green-800 mb-2">Landmarks</h3>
          <ul class="mb-4">
            <li class="mb-2 border rounded p-2">NCST - Main Campus (Dasmariñas, Cavite)</li>
            <li class="mb-2 border rounded p-2">SM City Dasmariñas (1.5 km from NCST)</li>
            <li class="mb-2 border rounded p-2">Kadiwa Park (1 km from NCST)</li>
            <li class="mb-2 border rounded p-2">Dasmariñas National High School (500 meters from NCST)</li>
          </ul>
          <h3 class="text-xl font-bold text-green-800 mb-2">Entrance Gates</h3>
          <ul>
            <li class="mb-2 border rounded p-2">Gate 1 - Main Entrance (vehicles & pedestrians)</li>
            <li class="mb-2 border rounded p-2">Gate 2 - Side Entrance (vehicles only)</li>
            <li class="mb-2 border rounded p-2">Gate 3 - Pedestrian Entrance</li>
            <li class="mb-2 border rounded p-2">Gate 4 - Service Entrance (vehicles only)</li>
          </ul>
        </div>
        <div class="flex-1">
          <h3 class="text-xl font-bold text-green-800 mb-2">Contact Info</h3>
          <div class="mb-4">
            <span class="font-bold">ADDRESS</span><br>
            National College of Science and Technology<br>
            Amuntay Road, Brgy. Burol Main, Dasmariñas, Cavite<br>
            Philippines 4114
          </div>
          <div class="mb-4">
            <span class="font-bold">EMAIL</span><br>
            info@ncst.edu.ph
          </div>
          <div class="mb-4">
            <span class="font-bold">PHONE</span><br>
            Cavite: +63 (46) 416-7827<br>
            Manila: +63 (2) 8888-8888
          </div>
          <div class="flex gap-4 mt-4">
            <a href="https://facebook.com/ncstph" target="_blank" aria-label="Facebook"><img src="Images/facebook-icon.png" alt="Facebook" class="h-6 w-6"></a>
            <a href="https://twitter.com/ncstph" target="_blank" aria-label="Twitter"><img src="Images/twitter-icon.png" alt="Twitter" class="h-6 w-6"></a>
            <a href="https://instagram.com/ncstph" target="_blank" aria-label="Instagram"><img src="Images/instagram-icon.png" alt="Instagram" class="h-6 w-6"></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Dynamic NCST Library Content (hidden by default) -->
  <section id="ncst-library-section" style="display:none; min-height: 60vh;" class="bg-white rounded-xl shadow-lg mx-auto my-10 max-w-4xl p-8">
    <div class="flex flex-col items-center">
      <img src="Images/ncst-library.jpg" alt="NCST Library" class="rounded-lg shadow mb-8 w-full max-w-lg object-cover">
      <h2 class="text-2xl font-bold text-blue-900 mb-4">About</h2>
      <p class="text-lg text-gray-800 text-center max-w-2xl mb-4">
        <b>The NCST Library - Information Resource Center (IRC)</b> is the college's primary source of resource materials and services for research and development.
      </p>
      <p class="text-gray-700 text-center max-w-2xl mb-6">
        With a wide collection of books, periodicals, and journals from local and international sources, the NCST Library continuously updates and upgrades its collection to meet the growing needs of the NCST community. With modern facilities and new technologies, it promotes innovation and interaction among students, faculty, and guests.
      </p>
      <a href="https://irc.ncst.edu.ph/" target="_blank" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-full mb-8 flex items-center gap-2"><span class="material-icons">login</span> Enter E-Services Site</a>
      <div class="w-full max-w-2xl">
        <h3 class="text-xl font-bold text-green-800 mb-2">Library Hours</h3>
        <table class="min-w-full text-sm text-left border border-gray-200 rounded-lg mb-4">
          <thead class="bg-blue-100">
            <tr>
              <th class="px-4 py-2 border-b">Day</th>
              <th class="px-4 py-2 border-b">Time</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="px-4 py-2 border-b">Monday - Friday</td>
              <td class="px-4 py-2 border-b">7:00 am - 8:00 pm</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Saturday</td>
              <td class="px-4 py-2 border-b">7:00 am - 5:00 pm</td>
            </tr>
          </tbody>
        </table>
        <h4 class="text-lg font-semibold text-green-700 mt-4 mb-2">Summer / Semestral Break</h4>
        <table class="min-w-full text-sm text-left border border-gray-200 rounded-lg">
          <thead class="bg-blue-50">
            <tr>
              <th class="px-4 py-2 border-b">Day</th>
              <th class="px-4 py-2 border-b">Time</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="px-4 py-2 border-b">Monday - Friday</td>
              <td class="px-4 py-2 border-b">8:00 am - 6:00 pm</td>
            </tr>
            <tr>
              <td class="px-4 py-2 border-b">Saturday</td>
              <td class="px-4 py-2 border-b">8:00 am - 5:00 pm</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Hero Section -->
  <section id="hero-section" class="relative text-white py-20 bg-fixed" style="background: url('Images/ncstbg.jpg') center/cover no-repeat fixed; transition: background-image 1s;">
    <div class="container mx-auto flex flex-col md:flex-row items-center justify-between px-6">
      <div class="md:w-1/2 mb-10 md:mb-0">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Start Your Bright Future at <span class="text-yellow-300">NCST</span></h1>
        <p class="mb-6 text-lg">Empowering students with world-class education, modern facilities, and a vibrant campus life. Enroll now and be part of our growing community!</p>
        <a href="#enroll" class="bg-yellow-400 text-blue-900 px-6 py-3 rounded font-bold shadow hover:bg-yellow-300 transition" id="get-started-btn">Get Started</a>
      </div>
      <div class="md:w-1/2 flex justify-center">
        <img src="Images/7498.png" alt="Students" class="rounded-lg shadow-lg w-full max-w-md -mb-20">
      </div>
    </div>
    <!-- Features Floating Cards -->
    <div class="absolute left-1/2 transform -translate-x-1/2 bottom-[-60px] w-full max-w-4xl flex justify-center gap-6">
      <div class="bg-white rounded-xl shadow-lg p-6 w-48 text-center floating-card-hover">
        <img src="Images/gradcaplogo.jpg" alt="Scholarship" class="mx-auto mb-2 h-12 w-12 object-contain rounded-full shadow">
        <h3 class="font-bold text-lg mb-1 text-gray-900">Scholarship</h3>
        <p class="text-gray-800 text-sm">Various scholarship programs for deserving students.</p>
      </div>
      <div class="bg-white rounded-xl shadow-lg p-6 w-48 text-center floating-card-hover">
        <img src="Images/tclogo.jpg" alt="Expert Faculty" class="mx-auto mb-2 h-12 w-12 object-contain rounded-full shadow">
        <h3 class="font-bold text-lg mb-1 text-gray-900">Expert Faculty</h3>
        <p class="text-gray-800 text-sm">Learn from experienced and passionate educators.</p>
      </div>
      <div class="bg-white rounded-xl shadow-lg p-6 w-48 text-center floating-card-hover">
        <img src="Images/booklogo.jpg" alt="Modern Library" class="mx-auto mb-2 h-12 w-12 object-contain rounded-full shadow">
        <h3 class="font-bold text-lg mb-1 text-gray-900">Modern Library</h3>
        <p class="text-gray-800 text-sm">Access to thousands of books and digital resources.</p>
      </div>
      <div class="bg-white rounded-xl shadow-lg p-6 w-48 text-center floating-card-hover">
        <img src="Images/moneylogo.jpg" alt="Affordable Fees" class="mx-auto mb-2 h-12 w-12 object-contain rounded-full shadow">
        <h3 class="font-bold text-lg mb-1 text-gray-900">Affordable Fees</h3>
        <p class="text-gray-800 text-sm">Quality education at a reasonable cost.</p>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="pt-32 pb-16">
    <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-10">
      <div class="md:w-1/2 flex flex-col gap-4">
        <h2 class="text-3xl font-bold text-blue-900 mb-2">About Our Enrollment System</h2>
        <p class="text-gray-700 mb-2">Our online enrollment system is designed to make your application process seamless and efficient. Join a community that values innovation, inclusivity, and academic excellence.</p>
        <ul class="list-disc pl-5 text-gray-600">
          <li>Easy online application</li>
          <li>Real-time status updates</li>
          <li>Secure document uploads</li>
          <li>Personalized support</li>
        </ul>
      </div>
      <div class="md:w-1/2 flex flex-col items-center justify-center">
        <h3 class="text-lg font-semibold mb-2 text-blue-900">Featured Video</h3>
        <video controls autoplay loop muted class="rounded-lg shadow-lg w-full max-w-md min-h-[260px]">
          <source src="Video/ncstEducvid.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>
      </div>
    </div>
  </section>

  <!-- Portal Cards Section -->
  <section class="pb-10" id="portal-cards">
    <div class="container mx-auto px-6">
      <div class="flex flex-col md:flex-row justify-center gap-8 -mt-8">
        <!-- Portal Card -->
        <a href="Pages/portal_login.php" class="flex-1 bg-blue-50 hover:bg-blue-100 transition rounded-xl shadow-lg p-8 flex flex-col items-center text-center border-t-4 border-blue-700 scroll-animate">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-700 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
          </svg>
          <h3 class="font-bold text-xl mb-2">Portal</h3>
          <p class="text-gray-600">Access your grades, schedules, and more.</p>
        </a>
        <!-- Admission Card -->
        <a href="Pages/admission_portal.php" class="flex-1 bg-yellow-50 hover:bg-yellow-100 transition rounded-xl shadow-lg p-8 flex flex-col items-center text-center border-t-4 border-yellow-500 scroll-animate">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-yellow-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
          </svg>
          <h3 class="font-bold text-xl mb-2">Admission</h3>
          <p class="text-gray-600">Apply for enrollment and check requirements.</p>
        </a>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section id="stats-section" class="text-white py-16 bg-fixed" style="background: url('Images/ncstbg.jpg') center/cover no-repeat fixed; transition: background-image 1s;">
    <div class="container mx-auto px-6 flex flex-wrap justify-center gap-10">
      <div class="text-center">
        <div class="text-4xl font-bold mb-2">5,000+</div>
        <div class="text-lg">Enrolled Students</div>
      </div>
      <div class="text-center">
        <div class="text-4xl font-bold mb-2">120+</div>
        <div class="text-lg">Expert Faculty</div>
      </div>
      <div class="text-center">
        <div class="text-4xl font-bold mb-2">50+</div>
        <div class="text-lg">Programs Offered</div>
      </div>
      <div class="text-center">
        <div class="text-4xl font-bold mb-2">25</div>
        <div class="text-lg">Years of Excellence</div>
      </div>
    </div>
  </section>

  <!-- Courses Section -->
  <section id="courses" class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
      <h2 class="text-3xl font-bold text-blue-900 mb-10 text-center">Our Popular Courses</h2>
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden scroll-animate">
          <img src="https://images.unsplash.com/photo-1503676382389-4809596d5290?auto=format&fit=cover&w=400&q=80" alt="Course 1" class="w-full h-48 object-cover">
          <div class="p-6">
            <h3 class="font-bold text-xl mb-2">Bachelor of Science in Information Technology</h3>
            <p class="text-gray-600 mb-4">Learn the latest in software development, networking, and cybersecurity.</p>
            <a href="#enroll" class="text-blue-700 font-bold hover:underline">Enroll Now</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden scroll-animate">
          <img src="https://images.unsplash.com/photo-1465101046530-73398c7f28ca?auto=format&fit=cover&w=400&q=80" alt="Course 2" class="w-full h-48 object-cover">
          <div class="p-6">
            <h3 class="font-bold text-xl mb-2">Bachelor of Science in Business Administration</h3>
            <p class="text-gray-600 mb-4">Develop leadership and management skills for the modern workplace.</p>
            <a href="#enroll" class="text-blue-700 font-bold hover:underline">Enroll Now</a>
          </div>
        </div>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden scroll-animate">
          <img src="https://images.unsplash.com/photo-1517520287167-4bbf64a00d66?auto=format&fit=cover&w=400&q=80" alt="Course 3" class="w-full h-48 object-cover">
          <div class="p-6">
            <h3 class="font-bold text-xl mb-2">Bachelor of Science in Hospitality Management</h3>
            <p class="text-gray-600 mb-4">Master the art of hospitality and tourism management.</p>
            <a href="#enroll" class="text-blue-700 font-bold hover:underline">Enroll Now</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contact" class="bg-blue-900 text-white py-8 mt-10">
    <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
      <div class="mb-4 md:mb-0">
        <span class="font-bold">NCST Education System</span> &copy; 2024. All rights reserved.
      </div>
      <div class="space-x-4">
        <a href="#" class="hover:underline">Privacy Policy</a>
        <a href="#" class="hover:underline">Terms of Service</a>
      </div>
    </div>
  </footer>
  <div id="page-loader" style="display:none;">
    <div class="flex flex-col items-center">
      <div class="loader-spinner"></div>
      <span>Loading...</span>
    </div>
  </div>
  <script>
    // Simple client-side search: scrolls to matching sections (no outline)
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
      searchInput.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        const sections = document.querySelectorAll('section, footer');
        let found = false;
        sections.forEach(section => {
          // Remove previous highlight (no outline now)
          // section.style.outline = '';
          // Check if section contains the query
          if (query && section.innerText.toLowerCase().includes(query)) {
            if (!found) {
              section.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
              });
              found = true;
            }
            // No outline applied
          }
        });
        // if (!query) {
        //   sections.forEach(section => section.style.outline = '');
        // }
      });
    }

    // Page loader on navigation
    function showLoaderAndGo(href) {
      const loader = document.getElementById('page-loader');
      loader.style.display = 'flex';
      setTimeout(() => {
        window.location = href;
      }, 1000);
    }
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (
          href &&
          !href.startsWith('#') &&
          !href.startsWith('javascript:') &&
          this.target !== '_blank'
        ) {
          e.preventDefault();
          showLoaderAndGo(href);
        }
      });
    });

    window.addEventListener('pageshow', function() {
      var loader = document.getElementById('page-loader');
      if (loader) loader.style.display = 'none';
    });
    window.addEventListener('DOMContentLoaded', function() {
      var loader = document.getElementById('page-loader');
      if (loader) loader.style.display = 'none';
    });
    // Background slideshow for hero and stats sections
    const bgImages = [
      'Images/ncstbg.jpg',
      'Images/ncstbg3.jpg',
      'Images/ncstbg4.jpg',
      'Images/ncstbg5.jpg'
    ];
    let bgIndex = 0;

    function updateBgSlideshow() {
      bgIndex = (bgIndex + 1) % bgImages.length;
      document.getElementById('hero-section').style.backgroundImage = `url('${bgImages[bgIndex]}')`;
      document.getElementById('stats-section').style.backgroundImage = `url('${bgImages[bgIndex]}')`;
    }
    setInterval(updateBgSlideshow, 4000);

    // Smooth scroll for Enroll Now button in navbar
    const enrollNowBtn = document.getElementById('enroll-now-navbar');
    if (enrollNowBtn) {
      enrollNowBtn.addEventListener('click', function(e) {
        const target = document.getElementById('portal-cards');
        if (target) {
          e.preventDefault();
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
          });
        }
      });
    }
    // Smooth scroll for Get Started button in hero section
    const getStartedBtn = document.getElementById('get-started-btn');
    if (getStartedBtn) {
      getStartedBtn.addEventListener('click', function(e) {
        const target = document.getElementById('courses');
        if (target) {
          e.preventDefault();
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
          });
        }
      });
    }

    // Scroll animation for cards
    function handleScrollAnimation(entries, observer) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        } else {
          entry.target.classList.remove('visible');
        }
      });
    }
    const observer = new IntersectionObserver(handleScrollAnimation, {
      threshold: 0.15
    });
    document.querySelectorAll('.scroll-animate').forEach(card => {
      observer.observe(card);
    });

    // NCST-D LOGO button dynamic content
    const ncstLogoBtn = document.querySelector('a[href="#NCST-D-LOGO"]');
    const ncstLogoSection = document.getElementById('ncst-logo-section');
    const mainSections = Array.from(document.querySelectorAll('section')).filter(s => s.id !== 'ncst-logo-section');
    if (ncstLogoBtn && ncstLogoSection) {
      ncstLogoBtn.addEventListener('click', function(e) {
        e.preventDefault();
        // Hide all main sections except logo
        mainSections.forEach(sec => sec.style.display = 'none');
        ncstLogoSection.style.display = '';
        window.scrollTo({
          top: ncstLogoSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // Home button restores main page content
    const homeBtn = document.querySelector('a.navbar-link[href="#"]');
    if (homeBtn && ncstLogoSection) {
      homeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        // Hide all dynamic sections for ABOUT and CAMPUS LIFE
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        if (historySection) historySection.style.display = 'none';
        if (hymnMantraSection) hymnMantraSection.style.display = 'none';
        if (coreValuesSection) coreValuesSection.style.display = 'none';
        if (newsEventsSection) newsEventsSection.style.display = 'none';
        if (campusLifeSection) campusLifeSection.style.display = 'none';
        if (facilitiesSection) facilitiesSection.style.display = 'none';
        if (gettingSection) gettingSection.style.display = 'none';
        if (librarySection) librarySection.style.display = 'none';
        mainSections.forEach(sec => {
          if (
            sec.id !== 'ncst-logo-section' &&
            sec.id !== 'ncst-academic-calendar-section' &&
            sec.id !== 'ncst-presidents-office-section' &&
            sec.id !== 'ncst-vision-mission-section' &&
            sec.id !== 'ncst-history-section' &&
            sec.id !== 'ncst-hymn-mantra-section' &&
            sec.id !== 'ncst-core-values-section' &&
            sec.id !== 'ncst-news-events-section' &&
            sec.id !== 'ncst-campus-life-section' &&
            sec.id !== 'ncst-facilities-section' &&
            sec.id !== 'ncst-getting-section' &&
            sec.id !== 'ncst-library-section'
          ) {
            sec.style.display = '';
          }
        });
        window.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
      });
    }
    // Academic Calendar button dynamic content
    const acadCalBtn = document.querySelector('a[href="#ACADEMIC-CALENDAR"]');
    const acadCalSection = document.getElementById('ncst-academic-calendar-section');
    if (acadCalBtn && acadCalSection) {
      acadCalBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        acadCalSection.style.display = '';
        window.scrollTo({
          top: acadCalSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // President's Office button dynamic content
    const presidentsOfficeBtn = document.querySelector('a[href="#PRESIDENTS-OFFICE"]');
    const presidentsOfficeSection = document.getElementById('ncst-presidents-office-section');
    if (presidentsOfficeBtn && presidentsOfficeSection) {
      presidentsOfficeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        presidentsOfficeSection.style.display = '';
        window.scrollTo({
          top: presidentsOfficeSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // Vision & Mission button dynamic content
    const visionMissionBtn = document.querySelector('a[href="#VISION-&-MISSION"]');
    const visionMissionSection = document.getElementById('ncst-vision-mission-section');
    if (visionMissionBtn && visionMissionSection) {
      visionMissionBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        visionMissionSection.style.display = '';
        window.scrollTo({
          top: visionMissionSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // History button dynamic content
    const historyBtn = document.querySelector('a[href="#HISTORY"]');
    const historySection = document.getElementById('ncst-history-section');
    if (historyBtn && historySection) {
      historyBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        historySection.style.display = '';
        window.scrollTo({
          top: historySection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // Hymn & Mantra button dynamic content
    const hymnMantraBtn = document.querySelector('a[href="#HYMN-&-MANTRA"]');
    const hymnMantraSection = document.getElementById('ncst-hymn-mantra-section');
    if (hymnMantraBtn && hymnMantraSection) {
      hymnMantraBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        if (historySection) historySection.style.display = 'none';
        hymnMantraSection.style.display = '';
        window.scrollTo({
          top: hymnMantraSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // Core Values button dynamic content
    const coreValuesBtn = document.querySelector('a[href="#CORE-VALUES"]');
    const coreValuesSection = document.getElementById('ncst-core-values-section');
    if (coreValuesBtn && coreValuesSection) {
      coreValuesBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        if (historySection) historySection.style.display = 'none';
        if (hymnMantraSection) hymnMantraSection.style.display = 'none';
        coreValuesSection.style.display = '';
        window.scrollTo({
          top: coreValuesSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // News & Events button dynamic content
    const newsEventsBtn = document.querySelector('a[href="#NEWS-&-EVENTS"]');
    const newsEventsSection = document.getElementById('ncst-news-events-section');
    if (newsEventsBtn && newsEventsSection) {
      newsEventsBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        if (historySection) historySection.style.display = 'none';
        if (hymnMantraSection) hymnMantraSection.style.display = 'none';
        if (coreValuesSection) coreValuesSection.style.display = 'none';
        newsEventsSection.style.display = '';
        window.scrollTo({
          top: newsEventsSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // Campus Life button dynamic content
    const campusLifeBtn = document.querySelector('a[href="#STUDENT-LIFE"]');
    const campusLifeSection = document.getElementById('ncst-campus-life-section');
    if (campusLifeBtn && campusLifeSection) {
      campusLifeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        if (historySection) historySection.style.display = 'none';
        if (hymnMantraSection) hymnMantraSection.style.display = 'none';
        if (coreValuesSection) coreValuesSection.style.display = 'none';
        if (newsEventsSection) newsEventsSection.style.display = 'none';
        campusLifeSection.style.display = '';
        window.scrollTo({
          top: campusLifeSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // Facilities button dynamic content
    const facilitiesBtn = document.querySelector('a[href="#FACILITIES"]');
    const facilitiesSection = document.getElementById('ncst-facilities-section');
    if (facilitiesBtn && facilitiesSection) {
      facilitiesBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        if (historySection) historySection.style.display = 'none';
        if (hymnMantraSection) hymnMantraSection.style.display = 'none';
        if (coreValuesSection) coreValuesSection.style.display = 'none';
        if (newsEventsSection) newsEventsSection.style.display = 'none';
        if (campusLifeSection) campusLifeSection.style.display = 'none';
        facilitiesSection.style.display = '';
        window.scrollTo({
          top: facilitiesSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // Getting to NCST-D button dynamic content
    const gettingBtn = document.querySelector('a[href="#GETTING-TO-NCST-D"]');
    const gettingSection = document.getElementById('ncst-getting-section');
    if (gettingBtn && gettingSection) {
      gettingBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        if (historySection) historySection.style.display = 'none';
        if (hymnMantraSection) hymnMantraSection.style.display = 'none';
        if (coreValuesSection) coreValuesSection.style.display = 'none';
        if (newsEventsSection) newsEventsSection.style.display = 'none';
        if (campusLifeSection) campusLifeSection.style.display = 'none';
        if (facilitiesSection) facilitiesSection.style.display = 'none';
        gettingSection.style.display = '';
        window.scrollTo({
          top: gettingSection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
    // NCST Library button dynamic content
    const libraryBtn = document.querySelector('a[href="#NCST-LIBRARY"]');
    const librarySection = document.getElementById('ncst-library-section');
    if (libraryBtn && librarySection) {
      libraryBtn.addEventListener('click', function(e) {
        e.preventDefault();
        mainSections.forEach(sec => sec.style.display = 'none');
        if (ncstLogoSection) ncstLogoSection.style.display = 'none';
        if (acadCalSection) acadCalSection.style.display = 'none';
        if (presidentsOfficeSection) presidentsOfficeSection.style.display = 'none';
        if (visionMissionSection) visionMissionSection.style.display = 'none';
        if (historySection) historySection.style.display = 'none';
        if (hymnMantraSection) hymnMantraSection.style.display = 'none';
        if (coreValuesSection) coreValuesSection.style.display = 'none';
        if (newsEventsSection) newsEventsSection.style.display = 'none';
        if (campusLifeSection) campusLifeSection.style.display = 'none';
        if (facilitiesSection) facilitiesSection.style.display = 'none';
        if (gettingSection) gettingSection.style.display = 'none';
        librarySection.style.display = '';
        window.scrollTo({
          top: librarySection.offsetTop - 40,
          behavior: 'smooth'
        });
      });
    }
  </script>
</body>

</html> 