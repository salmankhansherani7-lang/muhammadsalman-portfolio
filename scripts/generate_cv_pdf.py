"""
Muhammad Salman - Executive Curriculum Vitae (CV) Generator
Generates an executive 1-page PDF matching the current two-column
Navy & Royal Blue CV design uploaded by the user.
"""

import os
from reportlab.lib.pagesizes import letter
from reportlab.lib import colors
from reportlab.platypus import (
    SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle
)
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle


def generate_pdf(output_path):
    os.makedirs(os.path.dirname(output_path), exist_ok=True)
    doc = SimpleDocTemplate(
        output_path,
        pagesize=letter,
        leftMargin=24,
        rightMargin=24,
        topMargin=24,
        bottomMargin=24
    )

    styles = getSampleStyleSheet()

    banner_name = ParagraphStyle(
        'BannerName',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=22,
        leading=26,
        textColor=colors.white
    )
    banner_role = ParagraphStyle(
        'BannerRole',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=11.5,
        leading=15,
        textColor=colors.HexColor('#dbeafe')
    )
    pill_heading = ParagraphStyle(
        'PillHeading',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=10.5,
        leading=13,
        textColor=colors.white
    )
    sidebar_heading = ParagraphStyle(
        'SidebarHeading',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=10.5,
        leading=14,
        textColor=colors.white,
        spaceBefore=4,
        spaceAfter=4
    )
    sidebar_text = ParagraphStyle(
        'SidebarText',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8.5,
        leading=12,
        textColor=colors.HexColor('#e2e8f0')
    )
    profile_text = ParagraphStyle(
        'ProfileText',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8.5,
        leading=12.5,
        textColor=colors.HexColor('#1e293b')
    )
    main_bold = ParagraphStyle(
        'MainBold',
        parent=styles['Normal'],
        fontName='Helvetica-Bold',
        fontSize=9.5,
        leading=13,
        textColor=colors.HexColor('#0f172a')
    )
    main_text = ParagraphStyle(
        'MainText',
        parent=styles['Normal'],
        fontName='Helvetica',
        fontSize=8.8,
        leading=12.5,
        textColor=colors.HexColor('#1e293b')
    )

    def make_pill(title_text):
        t = Table([[Paragraph(title_text, pill_heading)]], colWidths=['100%'])
        t.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor('#0339a6')),
            ('LEFTPADDING', (0, 0), (-1, -1), 10),
            ('RIGHTPADDING', (0, 0), (-1, -1), 10),
            ('TOPPADDING', (0, 0), (-1, -1), 4),
            ('BOTTOMPADDING', (0, 0), (-1, -1), 4),
            ('ROUNDEDCORNERS', [10, 10, 10, 10]),
        ]))
        return t

    banner = Table([
        [
            [
                Paragraph("MUHAMMAD SALMAN", banner_name),
                Paragraph("AI ENGINEER", banner_role),
            ]
        ]
    ], colWidths=[564])
    banner.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor('#03227a')),
        ('LEFTPADDING', (0, 0), (-1, -1), 18),
        ('RIGHTPADDING', (0, 0), (-1, -1), 18),
        ('TOPPADDING', (0, 0), (-1, -1), 18),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 18),
    ]))

    profile_block = Table([[
        [
            make_pill("PROFILE"),
            Spacer(1, 6),
            Paragraph(
                "AI Engineer passionate about Artificial Intelligence, emerging technologies, and innovative software solutions.<br/>"
                "I enjoy exploring how technology can solve real-world problems and make everyday tasks smarter and more efficient. "
                "My interests include Artificial Intelligence, Machine Learning, AI Agents, Automation, and Software Development.",
                profile_text
            )
        ]
    ]], colWidths=[214])
    profile_block.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor('#f1f5f9')),
        ('LEFTPADDING', (0, 0), (-1, -1), 12),
        ('RIGHTPADDING', (0, 0), (-1, -1), 12),
        ('TOPPADDING', (0, 0), (-1, -1), 12),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 12),
    ]))

    dark_sidebar = Table([[
        [
            Paragraph("CONTACT", sidebar_heading),
            Paragraph("• +92332-7768335", sidebar_text),
            Paragraph("• https://salmankhansherani7-lang.github.io/muhammadsalman-portfolio/cv.html", sidebar_text),
            Paragraph("• muhammadsalman779912@gmail.com", sidebar_text),
            Spacer(1, 10),
            Paragraph("CERTIFICATIONS", sidebar_heading),
            Paragraph("• Python Basics Pro — ASBots", sidebar_text),
            Paragraph("• 5G Basics: What It's All About — Huawei ICT Academy", sidebar_text),
            Paragraph("• 5G Network Architecture and Key Technologies — Huawei ICT Academy", sidebar_text),
            Paragraph("• Computer Network — Huawei ICT Academy", sidebar_text),
            Paragraph("• Development and Basic Concepts of Cloud Computing — Huawei ICT Academy", sidebar_text),
            Paragraph("• General Knowledge of Computer Networks — Huawei ICT Academy", sidebar_text),
            Paragraph("• Network Security — Huawei ICT Academy", sidebar_text),
            Spacer(1, 10),
            Paragraph("PROJECT", sidebar_heading),
            Paragraph("• AI based classroom attendance system", sidebar_text),
            Paragraph("• Dashboard for PMDU", sidebar_text),
            Paragraph("• Virtual Mouse", sidebar_text),
        ]
    ]], colWidths=[214])
    dark_sidebar.setStyle(TableStyle([
        ('BACKGROUND', (0, 0), (-1, -1), colors.HexColor('#031854')),
        ('LEFTPADDING', (0, 0), (-1, -1), 12),
        ('RIGHTPADDING', (0, 0), (-1, -1), 12),
        ('TOPPADDING', (0, 0), (-1, -1), 14),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 14),
    ]))

    left_col = [profile_block, dark_sidebar]

    right_col = [
        make_pill("WORK EXPERIENCE"),
        Spacer(1, 6),
        Paragraph("Internship in Corvit Rawalpindi : Present", main_bold),
        Spacer(1, 4),
        Paragraph("Work for :", main_text),
        Paragraph("• AI, Machine Learning &amp; Computer Vision", main_text),
        Paragraph("• Generative AI &amp; Autonomous Multi-Agents", main_text),
        Paragraph("• Programming Languages: Python (Advanced OOP/Async), C++ (Firmware &amp; Pointers), JavaScript", main_text),
        Paragraph("• Full-Stack Web &amp; API Architecture", main_text),
        Paragraph("• Prompt Engineering", main_text),
        Spacer(1, 12),
        make_pill("EDUCATION"),
        Spacer(1, 6),
        Paragraph("Intermediate in Computer Science | 2024-2026", main_text),
        Paragraph("Now,<br/>&nbsp;&nbsp;&nbsp;&nbsp;BS in Computer Science | 2026-2030", main_text),
        Spacer(1, 12),
        make_pill("SKILLS"),
        Spacer(1, 6),
        Paragraph("• AI, Machine Learning &amp; Computer Vision", main_text),
        Paragraph("• Generative AI &amp; Autonomous Multi-Agents", main_text),
        Paragraph("• Programming Languages: Python (Advanced OOP/Async), C++ (Firmware &amp; Pointers), JavaScript", main_text),
        Paragraph("• Full-Stack Web &amp; API Architecture", main_text),
        Spacer(1, 12),
        make_pill("ACHIEVEMENTS"),
        Spacer(1, 6),
        Paragraph("• <b>AI &amp; Technology Enthusiast:</b> Continuously exploring Artificial Intelligence, Machine Learning, and emerging technologies to develop innovative solutions.", main_text),
        Spacer(1, 3),
        Paragraph("• <b>Project Development:</b> Designed and developed practical technology projects, transforming creative ideas into functional applications.", main_text),
    ]

    body_table = Table([[left_col, right_col]], colWidths=[214, 350])
    body_table.setStyle(TableStyle([
        ('VALIGN', (0, 0), (-1, -1), 'TOP'),
        ('LEFTPADDING', (0, 0), (-1, -1), 0),
        ('RIGHTPADDING', (0, 0), (0, 0), 0),
        ('LEFTPADDING', (1, 0), (1, 0), 14),
        ('RIGHTPADDING', (1, 0), (1, 0), 10),
        ('TOPPADDING', (0, 0), (-1, -1), 0),
        ('TOPPADDING', (1, 0), (1, 0), 12),
        ('BOTTOMPADDING', (0, 0), (-1, -1), 0),
    ]))

    doc.build([banner, body_table])
    print(f"CV PDF successfully generated at: {output_path}")


if __name__ == "__main__":
    out_file = r"a:\My Portfolio\assets\docs\Muhammad_Salman_CV.pdf"
    generate_pdf(out_file)
