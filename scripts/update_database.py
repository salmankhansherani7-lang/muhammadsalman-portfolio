import sqlite3
import json

DB_PATH = r"a:\My Portfolio\database\portfolio.sqlite"


def update_db():
    conn = sqlite3.connect(DB_PATH)
    cur = conn.cursor()

    # 1. Update Profile (removing all old/first CV content)
    cur.execute("""
        UPDATE profile SET
            full_name = 'Muhammad Salman',
            profession = 'AI Engineer',
            headline_titles = 'AI Engineer | Machine Learning & Computer Vision | Generative AI & Multi-Agents | Prompt Engineering',
            short_bio = 'AI Engineer passionate about Artificial Intelligence, emerging technologies, and innovative software solutions in Machine Learning, AI Agents, Automation, and Software Development.',
            full_bio = 'AI Engineer passionate about Artificial Intelligence, emerging technologies, and innovative software solutions. I enjoy exploring how technology can solve real-world problems and make everyday tasks smarter and more efficient. My focus spans Artificial Intelligence, Machine Learning & Computer Vision, Generative AI & Autonomous Multi-Agents, Prompt Engineering, and Full-Stack Web & API Architecture.',
            avatar_url = 'assets/images/profile.jpg',
            location = 'Rawalpindi / Islamabad, Pakistan',
            academic_degree = 'BS in Computer Science (2026–2030)',
            direct_email = 'muhammadsalman779912@gmail.com',
            direct_phone = '+92332-7768335',
            availability_status = 'Available for Opportunities • Corvit Rawalpindi Intern (Present)',
            availability_badge = 'Open',
            cv_download_url = 'assets/docs/Muhammad_Salman_CV.pdf',
            updated_at = CURRENT_TIMESTAMP
        WHERE id = 1
    """)

    # 2. Update Work Experience (replace old Dropshipping role with Corvit Rawalpindi Internship)
    cur.execute("DELETE FROM experience")
    cur.execute("""
        INSERT INTO experience (role_title, company_name, location, start_date, end_date, is_current, description, tech_stack, sort_order)
        VALUES (
            'AI Engineering Intern',
            'Corvit',
            'Rawalpindi, Pakistan',
            '',
            'Present',
            1,
            '• AI, Machine Learning & Computer Vision
• Generative AI & Autonomous Multi-Agents
• Programming Languages: Python (Advanced OOP/Async), C++ (Firmware & Pointers), JavaScript
• Full-Stack Web & API Architecture
• Prompt Engineering',
            'Python, C++, JavaScript, AI / ML, Computer Vision, Generative AI, Prompt Engineering',
            1
        )
    """)

    # 3. Update Education (2024-2026 ICS, 2026-2030 BSCS)
    cur.execute("DELETE FROM education")
    cur.execute("""
        INSERT INTO education (degree_title, institution, location, start_year, end_year, grade_or_honors, description, sort_order)
        VALUES
        (
            'BS in Computer Science',
            'Higher Education Program',
            'Pakistan',
            '2026',
            '2030',
            'In Progress',
            'Pursuing BS in Computer Science focusing on Artificial Intelligence, Machine Learning, AI Agents, and Software Development.',
            1
        ),
        (
            'Intermediate in Computer Science',
            'Intermediate Education Board',
            'Pakistan',
            '2024',
            '2026',
            'Completed',
            'Foundational curriculum in Computer Science, Mathematics, and analytical problem-solving.',
            2
        )
    """)

    # 4. Update Certifications (preserve verified Huawei cert images + include all new CV certs)
    cur.execute("DELETE FROM certifications")
    cur.execute("""
        INSERT INTO certifications (title, issuer, issue_year, credential_id, credential_url, badge_color, sort_order)
        VALUES
        ('Python Basics Pro', 'ASBots', 'Verified', 'Course Completion', '#', 'emerald', 1),
        ('5G Basics: What It''s All About', 'Huawei ICT Academy', '2026', 'ICT20261121000162', 'assets/images/certificates/5g-basics.jpg', 'magenta', 2),
        ('5G Network Architecture and Key Technologies', 'Huawei ICT Academy', '2026', 'ICT20261121000029', 'assets/images/certificates/5g-network-architecture.jpg', 'purple', 3),
        ('Development and Basic Concepts of Cloud Computing', 'Huawei ICT Academy', '2026', 'ICT20261122000289', 'assets/images/certificates/cloud-computing-concepts.jpg', 'cyan', 4),
        ('Overview of AI', 'Huawei ICT Academy', '2026', 'ICT20261121116239', 'assets/images/certificates/overview-of-ai.jpg', 'violet', 5),
        ('Search and AI', 'Huawei ICT Academy', '2026', 'ICT20261122000909', 'assets/images/certificates/search-and-ai.jpg', 'blue', 6),
        ('Computer Network', 'Huawei ICT Academy', 'Verified', 'Course Completion', '#', 'blue', 7),
        ('General Knowledge of Computer Networks', 'Huawei ICT Academy', 'Verified', 'Course Completion', '#', 'cyan', 8),
        ('Network Security', 'Huawei ICT Academy', 'Verified', 'Course Completion', '#', 'violet', 9)
    """)

    # 5. Ensure new CV Projects ('Dashboard for PMDU' and 'Virtual Mouse') are featured in Portfolio
    pmdu_exists = cur.execute("SELECT id FROM projects WHERE slug = 'dashboard-for-pmdu'").fetchone()
    if not pmdu_exists:
        cur.execute("""
            INSERT INTO projects (
                title, slug, short_desc, full_desc, category, thumbnail_url, tech_stack,
                live_demo_url, github_url, domain_label, badge_text, is_featured, is_published, sort_order
            ) VALUES (
                'Dashboard for PMDU',
                'dashboard-for-pmdu',
                'Interactive analytics and workflow tracking dashboard built to monitor, triage, and streamline public service requests.',
                'Full-stack operational dashboard designed for the PMDU workflow ecosystem. Provides structured metric tracking, case status monitoring, clean tabular filtering, and real-time analytics reporting.',
                'Web Development',
                'assets/images/projects/pmdu-dashboard.svg',
                'Python, JavaScript, HTML5, CSS3, REST API',
                '#',
                'https://github.com/salmankhansherani7-lang/pmdu-setup-',
                'Full-Stack Dashboard',
                'WEB DASHBOARD',
                1, 1, 2
            )
        """)

    vm_exists = cur.execute("SELECT id FROM projects WHERE slug = 'virtual-mouse'").fetchone()
    if not vm_exists:
        cur.execute("""
            INSERT INTO projects (
                title, slug, short_desc, full_desc, category, thumbnail_url, tech_stack,
                live_demo_url, github_url, domain_label, badge_text, is_featured, is_published, sort_order
            ) VALUES (
                'Virtual Mouse',
                'virtual-mouse',
                'Touchless computer-vision cursor controller translating real-time webcam hand gestures into OS mouse actions.',
                'Built a real-time Computer Vision interface using OpenCV and MediaPipe hand landmarks to track fingertip coordinates, smooth cursor movement, and execute click and scroll gestures touchlessly.',
                'AI / Machine Learning',
                'assets/images/projects/virtual-mouse.svg',
                'Python, OpenCV, MediaPipe, Computer Vision',
                '#',
                'https://github.com/salmankhansherani7-lang',
                'Computer Vision UI',
                'COMPUTER VISION',
                1, 1, 3
            )
        """)

    # Ensure classroom attendance stays top alongside PMDU and Virtual Mouse
    cur.execute("UPDATE projects SET sort_order = 1 WHERE slug = 'classroom-attendance-ai'")
    cur.execute("UPDATE projects SET sort_order = 4 WHERE slug = 'laptop-price-prediction'")
    cur.execute("UPDATE projects SET sort_order = 5 WHERE slug = 'rag-multi-agent-research-assistant'")
    cur.execute("UPDATE projects SET sort_order = 6 WHERE slug = 'whatsapp-chat-analysis'")
    cur.execute("UPDATE projects SET sort_order = 7 WHERE slug = 'autonomous-delivery-rover'")
    cur.execute("UPDATE projects SET sort_order = 8 WHERE slug = 'enterprise-telemetry-dashboard'")
    cur.execute("UPDATE projects SET sort_order = 9 WHERE slug = 'smart-iot-hotel-mesh'")
    cur.execute("UPDATE projects SET sort_order = 10 WHERE slug = 'certifai-document-engine'")

    # 6. Update Social Links & Site Settings
    cur.execute("UPDATE social_links SET url = 'mailto:muhammadsalman779912@gmail.com' WHERE platform_name = 'Email'")
    cur.execute("UPDATE social_links SET url = 'https://wa.me/923327768335' WHERE platform_name = 'WhatsApp'")

    cur.execute("UPDATE site_settings SET setting_value = 'Muhammad Salman | AI Engineer Portfolio' WHERE setting_key = 'site_name'")
    cur.execute("UPDATE site_settings SET setting_value = 'Muhammad Salman — AI Developer & AI Engineer Portfolio. Explore Machine Learning Developer projects, Generative AI, Autonomous Agents, AI Automation, Computer Vision, and Python Developer expertise.' WHERE setting_key = 'meta_description'")
    cur.execute("UPDATE site_settings SET setting_value = 'muhammadsalman779912@gmail.com' WHERE setting_key = 'contact_email_target'")
    cur.execute("UPDATE site_settings SET setting_value = 'muhammadsalman779912@gmail.com' WHERE setting_key = 'admin_email'")
    site_url_exists = cur.execute("SELECT id FROM site_settings WHERE setting_key = 'site_url'").fetchone()
    if not site_url_exists:
        cur.execute(
            "INSERT INTO site_settings (setting_key, setting_value, setting_group, description) VALUES (?, ?, ?, ?)",
            ('site_url', 'https://salmankhansherani7-lang.github.io/muhammadsalman-portfolio', 'seo', 'Canonical public portfolio URL')
        )

    # 7. Sync cv_sections for admin/cv.php
    summary_text = (
        "AI Engineer passionate about Artificial Intelligence, emerging technologies, and innovative software solutions.\n"
        "I enjoy exploring how technology can solve real-world problems and make everyday tasks smarter and more efficient. "
        "My interests include Artificial Intelligence, Machine Learning, AI Agents, Automation, and Software Development."
    )
    cur.execute(
        "UPDATE cv_sections SET content_json = ? WHERE section_key = 'summary'",
        (json.dumps({"text": summary_text}),)
    )

    # 8. Remove Robotics & Embedded IoT and DevOps, Tools & Professional Skills categories
    cur.execute("""
        DELETE FROM skills
        WHERE category_id IN (
            SELECT id FROM skill_categories
            WHERE slug IN ('robotics-iot', 'devops-tools')
               OR name IN ('Robotics & Embedded IoT', 'DevOps, Tools & Professional Skills')
        )
    """)
    cur.execute("""
        DELETE FROM skill_categories
        WHERE slug IN ('robotics-iot', 'devops-tools')
           OR name IN ('Robotics & Embedded IoT', 'DevOps, Tools & Professional Skills')
    """)

    header_data = {
        "full_name": "MUHAMMAD SALMAN",
        "profession": "AI ENGINEER",
        "specialization": "AI, Machine Learning & Computer Vision • Generative AI & Multi-Agents • Prompt Engineering",
        "location": "Rawalpindi / Islamabad, Pakistan",
        "status": "Corvit Rawalpindi Intern (Present)",
        "phone": "+92332-7768335",
        "email": "muhammadsalman779912@gmail.com",
        "website": "https://salmankhansherani7-lang.github.io/muhammadsalman-portfolio/cv.html",
        "linkedin": "in/muhammad-salman-ai",
        "github": "github.com/salmankhansherani7-lang"
    }
    cur.execute(
        "UPDATE cv_sections SET content_json = ? WHERE section_key = 'header'",
        (json.dumps(header_data),)
    )

    conn.commit()
    conn.close()
    print("Database updated cleanly with new CV and portfolio data!")


if __name__ == '__main__':
    update_db()
